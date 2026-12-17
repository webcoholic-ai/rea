<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$private = getenv('JP_PRIVATE_PATH') ?: dirname(__DIR__) . '/private';
$configFile = rtrim($private, DIRECTORY_SEPARATOR) . '/config.php';
if (!is_file($configFile)) { fwrite(STDERR, "Create private/config.php first.\n"); exit(1); }
require_once $private . '/core.php';
$email = strtolower(trim($argv[1] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { fwrite(STDERR, "Usage: php tools/create_admin.php admin@example.com\n"); exit(1); }
$existing = jp_store_read('admins');
foreach ($existing as $admin) if (($admin['email'] ?? '') === $email) { fwrite(STDERR, "That admin already exists.\n"); exit(1); }
$password = bin2hex(random_bytes(12));
$record = ['id'=>bin2hex(random_bytes(8)), 'email'=>$email, 'password_hash'=>password_hash($password, PASSWORD_DEFAULT), 'created_at'=>date(DATE_ATOM), 'active'=>true];
jp_store_mutate('admins', function(array &$rows) use ($record): void { $rows[] = $record; });
fwrite(STDOUT, "Admin created. Save this one-time password now:\n{$password}\n");
fwrite(STDOUT, "Sign in and change it using your password manager; rotate it by creating a new admin if needed.\n");
