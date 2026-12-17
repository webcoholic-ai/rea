<?php
declare(strict_types=1);

function jp_length(string $value): int { return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value); }

function jp_config(): array {
    static $config = null;
    if ($config !== null) return $config;
    $private = getenv('JP_PRIVATE_PATH') ?: dirname(__DIR__) . '/private';
    $file = rtrim($private, DIRECTORY_SEPARATOR) . '/config.php';
    if (!is_file($file)) throw new RuntimeException('Private configuration is missing. Follow the deployment guide.');
    $config = require $file;
    if (!is_array($config) || strlen((string)($config['app_key'] ?? '')) < 32 || str_contains((string)$config['app_key'], 'REPLACE_')) {
        throw new RuntimeException('Set a unique APP_KEY in private/config.php before starting the application.');
    }
    date_default_timezone_set($config['timezone'] ?? 'Asia/Kolkata');
    return $config;
}
function jp_private_path(): string {
    return rtrim(getenv('JP_PRIVATE_PATH') ?: dirname(__DIR__) . '/private', DIRECTORY_SEPARATOR);
}
function jp_data_path(string $name): string {
    if (!preg_match('/^[a-z_]+$/', $name)) throw new InvalidArgumentException('Invalid data store.');
    $dir = jp_private_path() . '/data';
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) throw new RuntimeException('Cannot create private data directory.');
    return $dir . '/' . $name . '.json';
}
function jp_store_read(string $name): array {
    $path = jp_data_path($name);
    if (!is_file($path)) return [];
    $raw = file_get_contents($path);
    if ($raw === false) throw new RuntimeException('Cannot read private data store.');
    $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    return is_array($data) ? $data : [];
}
function jp_store_mutate(string $name, callable $callback): mixed {
    $path = jp_data_path($name);
    $lock = fopen($path . '.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) throw new RuntimeException('Cannot lock private data store.');
    try {
        $current = is_file($path) ? json_decode((string)file_get_contents($path), true, 512, JSON_THROW_ON_ERROR) : [];
        if (!is_array($current)) $current = [];
        $result = $callback($current);
        $json = json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
        $temp = $path . '.' . bin2hex(random_bytes(6)) . '.tmp';
        if (file_put_contents($temp, $json, LOCK_EX) === false) throw new RuntimeException('Cannot write private data store.');
        chmod($temp, 0600);
        if (!rename($temp, $path)) { @unlink($temp); throw new RuntimeException('Cannot commit private data store.'); }
        return $result;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}
function jp_h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function jp_csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return (string)$_SESSION['csrf'];
}
function jp_verify_csrf(): void {
    $sent = (string)($_POST['_csrf'] ?? '');
    if ($sent === '' || !hash_equals(jp_csrf_token(), $sent)) { http_response_code(419); exit('Your form session expired. Go back, refresh the page and try again.'); }
}
function jp_redirect(string $path): never {
    header('Location: ' . $path, true, 303);
    exit;
}
function jp_flash(string $key, ?string $value = null): ?string {
    if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; }
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return is_string($message) ? $message : null;
}
function jp_client_fingerprint(): string {
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    return hash_hmac('sha256', $ip, (string)jp_config()['app_key']);
}
function jp_rate_limit(string $bucket, int $limit, int $windowSeconds): bool {
    $now = time(); $key = hash('sha256', $bucket . ':' . jp_client_fingerprint());
    return jp_store_mutate('rate_limits', function(array &$rows) use ($key, $now, $limit, $windowSeconds): bool {
        $entry = $rows[$key] ?? ['count'=>0, 'start'=>$now];
        if (($now - (int)$entry['start']) >= $windowSeconds) $entry = ['count'=>0, 'start'=>$now];
        $entry['count']++;
        $rows[$key] = $entry;
        foreach ($rows as $k=>$v) if ($now - (int)($v['start'] ?? 0) > 86400) unset($rows[$k]);
        return $entry['count'] <= $limit;
    });
}
function jp_audit(string $action, string $subject, array $metadata = []): void {
    jp_store_mutate('audit', function(array &$rows) use ($action, $subject, $metadata): void {
        array_unshift($rows, ['at'=>date(DATE_ATOM), 'actor'=>$_SESSION['admin_email'] ?? 'public', 'action'=>$action, 'subject'=>$subject, 'metadata'=>$metadata]);
        $rows = array_slice($rows, 0, 2000);
    });
}
function jp_require_admin(): void {
    $expires = (int)($_SESSION['admin_expires'] ?? 0);
    if (empty($_SESSION['admin_id']) || $expires < time()) {
        unset($_SESSION['admin_id'], $_SESSION['admin_email'], $_SESSION['admin_expires']);
        jp_flash('error', 'Please sign in to continue.');
        jp_redirect('/admin/login');
    }
    $_SESSION['admin_expires'] = time() + ((int)(jp_config()['admin_session_minutes'] ?? 60) * 60);
}
function jp_slug(string $value): string {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
}
function jp_capture_attribution(array $input): array {
    $clean = static function(string $key, int $limit) use ($input): string {
        $value = trim((string)($input[$key] ?? ''));
        $value = preg_replace('/[\\x00-\\x1F\\x7F]/u', '', $value) ?? '';
        return substr($value, 0, $limit);
    };
    $source = $clean('utm_source', 100);
    $referrer = strtolower($clean('referrer_host', 180));
    if ($referrer !== '' && !preg_match('/^[a-z0-9.-]+$/', $referrer)) $referrer = '';
    $landing = $clean('landing_path', 180);
    if ($landing !== '' && (!str_starts_with($landing, '/') || str_contains($landing, '?') || str_contains($landing, '#'))) $landing = '';
    return [
        'source' => $source !== '' ? $source : 'direct',
        'medium' => $clean('utm_medium', 100),
        'campaign' => $clean('utm_campaign', 120),
        'term' => $clean('utm_term', 120),
        'content' => $clean('utm_content', 120),
        'landing_path' => $landing,
        'referrer_host' => $referrer,
    ];
}

function jp_safe_csv(string $value): string {
    $value = str_replace(["\r", "\n"], ' ', $value);
    return preg_match('/^[\s\x00-\x20]*[=+\-@]/', $value) ? "'" . $value : $value;
}
function jp_send_notification(string $subject, string $body): void {
    $config = jp_config();
    if (empty($config['send_email_notifications'])) return;
    $to = filter_var((string)($config['mail_to'] ?? ''), FILTER_VALIDATE_EMAIL);
    $from = filter_var((string)($config['mail_from'] ?? ''), FILTER_VALIDATE_EMAIL);
    if (!$to || !$from) return;
    @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, "From: {$from}\r\nContent-Type: text/plain; charset=UTF-8");
}
