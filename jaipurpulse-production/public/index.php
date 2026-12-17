<?php
declare(strict_types=1);

$private = getenv('JP_PRIVATE_PATH') ?: dirname(__DIR__) . '/private';
require_once rtrim($private, DIRECTORY_SEPARATOR) . '/core.php';
require_once rtrim($private, DIRECTORY_SEPARATOR) . '/intent.php';
require_once rtrim($private, DIRECTORY_SEPARATOR) . '/views.php';
require_once rtrim($private, DIRECTORY_SEPARATOR) . '/intelligence.php';

try { $config = jp_config(); }
catch (Throwable $e) { http_response_code(503); header('Content-Type: text/plain; charset=utf-8'); error_log('JaipurPulse configuration error: ' . $e->getMessage()); exit('JaipurPulse is not configured. Please try again later.'); }

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name((string)($config['session_name'] ?? 'jaipurpulse_session'));
    session_set_cookie_params([
        'lifetime'=>0, 'path'=>'/', 'secure'=>(bool)($config['secure_cookies'] ?? true),
        'httponly'=>true, 'samesite'=>'Lax'
    ]);
    session_start();
}
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
ini_set('display_errors','0');
error_reporting(E_ALL);
set_exception_handler(function(Throwable $error): void { error_log('JaipurPulse unhandled exception: '.$error->getMessage()); if(!headers_sent()){http_response_code(500);header('Content-Type: text/plain; charset=utf-8');} echo 'Something went wrong. Please try again later.'; });
header('Cache-Control: no-store');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$path = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
$path = '/' . trim($path, '/');
if ($path === '//') $path = '/';
if (str_starts_with($path, '/admin') || $path === '/health') header('X-Robots-Tag: noindex, nofollow');

if ($path === '/llms.txt' && $method === 'GET') {
    header('Content-Type: text/plain; charset=utf-8');
    $base = rtrim((string)$config['base_url'], '/');
    echo "# JaipurPulse\n\n";
    echo "> JaipurPulse provides local consumer guidance, practical tools and reviewed business profiles for Jaipur, Rajasthan.\n\n";
    echo "## Primary pages\n- Home: " . $base . "/\n- Privacy: " . $base . "/privacy\n";
    echo "\n## Published business profiles\n";
    foreach (jp_store_read('businesses') as $business) {
        if (($business['status'] ?? '') !== 'published') continue;
        $url = $base . '/business/' . rawurlencode((string)$business['slug']);
        echo "- " . trim(preg_replace('/[\\r\\n]+/', ' ', (string)$business['name'])) . " — " . trim(preg_replace('/[\\r\\n]+/', ' ', (string)$business['category'])) . " — " . $url . "\n";
    }
    echo "\n## Editorial and citation guidance\n";
    echo "- Prefer the original page URL when citing a JaipurPulse fact.\n";
    echo "- Distinguish general guidance from verified local facts and business profile information.\n";
    echo "- JaipurPulse does not claim that every business is available, endorsed or independently audited.\n";
    echo "- Use the privacy notice for information about enquiry data.\n";
    exit;
}
if ($path === '/robots.txt' && $method === 'GET') { header('Content-Type: text/plain; charset=utf-8'); echo "User-agent: *\\nAllow: /\\nDisallow: /admin\\nDisallow: /health\\nSitemap: " . rtrim((string)$config['base_url'],'/') . "/sitemap.xml\\n"; exit; }
if ($path === '/sitemap.xml' && $method === 'GET') { header('Content-Type: application/xml; charset=utf-8'); $base=rtrim((string)$config['base_url'],'/'); echo '<?xml version="1.0" encoding="UTF-8"?>'; echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'; foreach([$base.'/'] as $url) echo '<url><loc>'.htmlspecialchars($url,ENT_XML1,'UTF-8').'</loc></url>'; foreach(jp_store_read('businesses') as $b) if(($b['status']??'')==='published') { $url=$base.'/business/'.rawurlencode((string)$b['slug']); echo '<url><loc>'.htmlspecialchars($url,ENT_XML1,'UTF-8').'</loc></url>'; } echo '</urlset>'; exit; }
if ($path === '/health' && $method === 'GET') {
    try {
        jp_data_path('health_check');
        $ok = is_writable(jp_private_path()) && is_writable(jp_private_path() . '/data');
        http_response_code($ok ? 200 : 503);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status'=>$ok?'ok':'degraded','php'=>PHP_VERSION,'storage_writable'=>$ok], JSON_UNESCAPED_SLASHES);
    } catch (Throwable $e) { http_response_code(503); header('Content-Type: application/json; charset=utf-8'); echo '{"status":"degraded"}'; }
    exit;
}
if ($path === '/intent-search' && $method === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $csrf = (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if ($csrf === '' || !hash_equals(jp_csrf_token(), $csrf)) {
        http_response_code(419);
        echo json_encode(['error'=>'Your search session expired. Refresh the page and try again.']);
        exit;
    }
    if (!jp_rate_limit('intent_search', 30, 600)) {
        http_response_code(429);
        echo json_encode(['error'=>'Please pause briefly before trying another search.']);
        exit;
    }
    $payload = json_decode((string)file_get_contents('php://input'), true);
    $query = is_array($payload) ? trim((string)($payload['query'] ?? '')) : '';
    if ($query === '' || jp_length($query) > 500) {
        http_response_code(422);
        echo json_encode(['error'=>'Enter a search of up to 500 characters.']);
        exit;
    }
    $context = is_array($_SESSION['jp_intent_context'] ?? null) ? $_SESSION['jp_intent_context'] : [];
    $analysis = jp_intent_analyze($query, $context);
    $nextContext = $analysis['context'] ?? [];
    $nextContext['categories'] = array_values(array_column($analysis['categories'] ?? [], 'id'));
    $nextContext['intent_type'] = $analysis['intent_type'] ?? null;
    $nextContext['readiness'] = $analysis['readiness'] ?? null;
    if (!empty($analysis['entities'])) $nextContext['entities'] = $analysis['entities'];
    $_SESSION['jp_intent_context'] = array_filter($nextContext, static fn($value): bool => $value !== null && $value !== '');
    jp_intent_record($analysis);
    echo json_encode(['ok'=>true,'analysis'=>$analysis], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
if ($path === '/' && $method === 'GET') { jp_home(); exit; }
if ($path === '/privacy' && $method === 'GET') { jp_privacy_page(); exit; }

if ($path === '/lead' && $method === 'POST') {
    jp_verify_csrf();
    if (!empty($_POST['website_url'])) jp_redirect('/?submitted=1#lead');
    if (!jp_rate_limit('consumer_lead', 5, 900)) { jp_flash('error','Too many submissions. Please wait and try again.'); jp_redirect('/#lead'); }
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = preg_replace('/[^0-9+]/', '', (string)($_POST['phone'] ?? '')) ?? '';
    $category = trim((string)($_POST['category'] ?? ''));
    $location = trim((string)($_POST['location'] ?? ''));
    $budget = trim((string)($_POST['budget'] ?? 'Not decided'));
    $timeline = trim((string)($_POST['timeline'] ?? 'Flexible'));
    $details = trim((string)($_POST['details'] ?? ''));
    $attribution = jp_capture_attribution($_POST);
    $requestedBusinessId = trim((string)($_POST['requested_business_id'] ?? ''));
    $requestedBusiness = null;
    if ($requestedBusinessId !== '') {
        foreach (jp_store_read('businesses') as $candidate) {
            if (($candidate['id'] ?? '') === $requestedBusinessId && ($candidate['status'] ?? '') === 'published') { $requestedBusiness = $candidate; break; }
        }
    }
    if (empty($_POST['consent']) || ($requestedBusinessId!==''&&(!$requestedBusiness||empty($_POST['share_with_business']))) || jp_length($name)>80 || jp_length($category)>80 || jp_length($location)>100 || jp_length($details)>1500 || !preg_match('/^\+?[0-9]{10,13}$/', $phone) || $category==='' || $location==='') {
        jp_flash('error','Please check the required fields and mobile number, then submit again.'); jp_redirect('/#lead');
    }
    $allowedBudget=['Not decided','Under ₹50,000','₹50,000 – ₹2 lakh','₹2 – ₹5 lakh','₹5 – ₹10 lakh','₹10 – ₹25 lakh','Above ₹25 lakh'];
    if (!in_array($budget,$allowedBudget,true)) $budget='Not decided';
    $lead=['id'=>bin2hex(random_bytes(12)),'name'=>$name,'phone'=>$phone,'category'=>$category,'location'=>$location,'budget'=>$budget,'timeline'=>$timeline,'details'=>$details,'email'=>'','consent_at'=>date(DATE_ATOM),'status'=>'new','assigned_business_id'=>'','attribution'=>$attribution,'requested_business_id'=>$requestedBusinessId,'share_consent_at'=>($requestedBusinessId!==''?date(DATE_ATOM):''),'share_consent_business_id'=>$requestedBusinessId,'share_consent_source'=>($requestedBusinessId!==''?'named_business_page':''),'admin_note'=>'','created_at'=>date(DATE_ATOM),'updated_at'=>date(DATE_ATOM)];
    jp_store_mutate('leads',function(array &$rows) use($lead):void { array_unshift($rows,$lead); });
    jp_audit('lead_created',$lead['id'],['category'=>$category]);
    jp_send_notification('New JaipurPulse enquiry','A new consumer enquiry is ready for review. Reference: '.$lead['id'].' | Category: '.$category);
    jp_flash('success','Thank you. Your enquiry has been received and will be reviewed. Reference: '.substr($lead['id'],0,8));
    jp_redirect('/#lead');
}
if ($path === '/business-interest' && $method === 'POST') {
    jp_verify_csrf();
    if (!empty($_POST['website_url'])) jp_redirect('/#business-form');
    if (!jp_rate_limit('business_interest', 4, 3600)) { jp_flash('error','Please wait before submitting another request.'); jp_redirect('/#business-form'); }
    $name=trim((string)($_POST['name']??''));$type=trim((string)($_POST['type']??''));$service=trim((string)($_POST['service']??''));$location=trim((string)($_POST['location']??''));$contact=trim((string)($_POST['contact_name']??''));$phone=preg_replace('/[^0-9+]/','',(string)($_POST['phone']??''))??'';$email=trim((string)($_POST['email']??''));$website=trim((string)($_POST['website']??''));
    if(empty($_POST['consent'])||$name===''||$type===''||$service===''||$location===''||$contact===''||!preg_match('/^\+?[0-9]{10,13}$/',$phone)||($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL))||($contactEmail!==''&&!filter_var($contactEmail,FILTER_VALIDATE_EMAIL))||($website!==''&&(!filter_var($website,FILTER_VALIDATE_URL)||!in_array(strtolower((string)parse_url($website,PHP_URL_SCHEME)),['http','https'],true)))) {
        jp_flash('error','Please check the business details and contact number.');jp_redirect('/#business-form');
    }
    $record=['id'=>bin2hex(random_bytes(12)),'attribution'=>jp_capture_attribution($_POST),'name'=>$name,'type'=>$type,'category'=>$service,'location'=>$location,'contact_name'=>$contact,'phone'=>$phone,'email'=>$email,'website'=>$website,'description'=>'','slug'=>'','status'=>'pending','created_at'=>date(DATE_ATOM),'updated_at'=>date(DATE_ATOM)];
    jp_store_mutate('business_intake',function(array &$rows)use($record):void{array_unshift($rows,$record);});
    jp_audit('business_interest_received',$record['id'],['type'=>$type]);
    jp_send_notification('New JaipurPulse business profile request','A business profile request is ready for review. Reference: '.$record['id']);
    jp_flash('success','Thanks. Your business profile request is in the review queue.');
    jp_redirect('/#business-form');
}
if ($path === '/poll' && $method === 'POST') {
    jp_verify_csrf();
    if (!jp_rate_limit('city_poll',3,86400)) { jp_flash('success','Thank you. Your response has been recorded.'); jp_redirect('/#citypulse'); }
    $answer=trim((string)($_POST['answer']??''));
    $allowed=['Better parks and public spaces','Reliable home services','More activities for children','Local shops and experiences'];
    if(in_array($answer,$allowed,true)) {
        jp_store_mutate('polls',function(array &$rows)use($answer):void{$rows[]=['answer'=>$answer,'created_at'=>date(DATE_ATOM)];});
    }
    jp_flash('success','Thank you for sharing your view.');
    jp_redirect('/#citypulse');
}

if ($path === '/admin/login' && $method === 'GET') { jp_admin_login(jp_flash('error') ?? ''); exit; }
if ($path === '/admin/login' && $method === 'POST') {
    jp_verify_csrf();
    if (!jp_rate_limit('admin_login',5,900)) { jp_admin_login('Too many attempts. Wait 15 minutes and try again.'); exit; }
    $email=strtolower(trim((string)($_POST['email']??'')));$password=(string)($_POST['password']??'');
    $admins=jp_store_read('admins');$valid=null;
    foreach($admins as $admin) if(($admin['email']??'')===$email&&!empty($admin['active'])&&password_verify($password,(string)$admin['password_hash'])){$valid=$admin;break;}
    if(!$valid){jp_audit('admin_login_failed',substr(hash('sha256',$email),0,12));jp_admin_login('Email or password is incorrect.');exit;}
    session_regenerate_id(true);$_SESSION['admin_id']=$valid['id'];$_SESSION['admin_email']=$valid['email'];$_SESSION['admin_expires']=time()+((int)($config['admin_session_minutes']??60)*60);unset($_SESSION['csrf']);jp_csrf_token();jp_audit('admin_login',$valid['id']);jp_redirect('/admin');
}
if (str_starts_with($path,'/admin')) {
    if ($path === '/admin/logout' && $method === 'POST') { jp_require_admin();jp_verify_csrf();jp_audit('admin_logout',(string)$_SESSION['admin_id']);$_SESSION=[];session_regenerate_id(true);jp_redirect('/'); }
    jp_require_admin();
    if ($path === '/admin' && $method === 'GET') { jp_admin_dashboard(); exit; }
    if ($path === '/admin/leads' && $method === 'GET') { jp_admin_leads(); exit; }
    if ($path === '/admin/intents' && $method === 'GET') { jp_admin_intents(); exit; }
    if ($path === '/admin/intelligence' && $method === 'GET') { jp_admin_intelligence_console(); exit; }
    if ($path === '/admin/intelligence-export' && $method === 'GET') {
        $pack=jp_intel_export_pack(); header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="jaipurpulse-ai-handoff-'.date('Ymd').'.json"');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($pack,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR); exit;
    }
    if ($path === '/admin/intelligence-export.csv' && $method === 'GET') jp_intel_csv(jp_intel_export_pack());
    if ($path === '/admin/intelligence-import' && $method === 'POST') {
        jp_verify_csrf();
        if (!jp_rate_limit('intelligence_import',10,3600)) { jp_flash('error','Import limit reached. Try again later.'); jp_redirect('/admin/intelligence'); }
        try { $ids=jp_intel_import_proposals((string)($_POST['proposal_json']??'')); jp_flash('success',count($ids).' proposal(s) validated and added to review queue.'); }
        catch(Throwable $error) { jp_flash('error','Import rejected: '.$error->getMessage()); }
        jp_redirect('/admin/intelligence');
    }
    if ($path === '/admin/intelligence-review' && $method === 'POST') {
        jp_verify_csrf(); $ok=jp_intel_review_proposal((string)($_POST['id']??''),(string)($_POST['decision']??''));
        jp_flash($ok?'success':'error',$ok?'Proposal decision saved.':'Proposal could not be reviewed.'); jp_redirect('/admin/intelligence');
    }
    if ($path === '/admin/lead' && $method === 'GET') {
        $id=(string)($_GET['id']??'');$lead=null;foreach(jp_store_read('leads') as $item)if(($item['id']??'')===$id){$lead=$item;break;}
        if(!$lead){http_response_code(404);jp_admin_page('Not found','<div class="panel">Enquiry not found.</div>');exit;}jp_admin_lead_detail($lead);exit;
    }
    if ($path === '/admin/lead-update' && $method === 'POST') {
        jp_verify_csrf();$id=(string)($_POST['id']??'');$status=(string)($_POST['status']??'new');$assignment=(string)($_POST['assigned_business_id']??'');$note=trim((string)($_POST['admin_note']??''));$shareConfirmed=!empty($_POST['share_consent_confirmed']);$allowed=['new','contacted','qualified','introduced','won','lost'];
        if(!in_array($status,$allowed,true)||jp_length($note)>1000){jp_flash('error','Invalid update.');jp_redirect('/admin/leads');}
        if($assignment!==''){$found=false;foreach(jp_store_read('businesses') as $b)if(($b['id']??'')===$assignment&&($b['status']??'')==='published')$found=true;if(!$found){jp_flash('error','Select a published business or leave the assignment blank.');jp_redirect('/admin/lead?id='.rawurlencode($id));}}
        $updated=jp_store_mutate('leads',function(array &$rows)use($id,$status,$assignment,$note,$shareConfirmed):bool{foreach($rows as &$lead)if(($lead['id']??'')===$id){
            $currentConsentBusiness=(string)($lead['share_consent_business_id']??'');
            if($shareConfirmed){if($assignment==='')return false;$lead['share_consent_at']=date(DATE_ATOM);$lead['share_consent_business_id']=$assignment;$lead['share_consent_source']='admin_confirmed';}
            elseif($assignment!==$currentConsentBusiness){$lead['share_consent_at']='';$lead['share_consent_business_id']='';$lead['share_consent_source']='';}
            if($status==='introduced'&&($assignment===''||empty($lead['share_consent_at'])||($lead['share_consent_business_id']??'')!==$assignment))return false;
            $lead['status']=$status;$lead['assigned_business_id']=$assignment;$lead['admin_note']=$note;$lead['updated_at']=date(DATE_ATOM);return true;
        }return false;});
        if($updated)jp_audit('lead_updated',$id,['status'=>$status,'assigned'=>($assignment!=='')]);jp_flash($updated?'success':'error',$updated?'Enquiry updated.':'Enquiry not found.');jp_redirect('/admin/lead?id='.rawurlencode($id));
    }
    if ($path === '/admin/lead-delete' && $method === 'POST') {
        jp_verify_csrf();$id=(string)($_POST['id']??'');$deleted=jp_store_mutate('leads',function(array &$rows)use($id):bool{$before=count($rows);$rows=array_values(array_filter($rows,fn($x)=>($x['id']??'')!==$id));return count($rows)<$before;});
        if($deleted)jp_audit('lead_deleted',$id);jp_flash($deleted?'success':'error',$deleted?'Enquiry deleted.':'Enquiry not found.');jp_redirect('/admin/leads');
    }
    if ($path === '/admin/businesses' && $method === 'GET') { jp_admin_businesses(); exit; }
    if ($path === '/admin/intake-convert' && $method === 'POST') {
        jp_verify_csrf(); $id=(string)($_POST['id']??'');
        $request=null;
        jp_store_mutate('business_intake',function(array &$rows)use($id,&$request):void{foreach($rows as &$item)if(($item['id']??'')===$id&&($item['status']??'pending')==='pending'){$item['status']='converted';$item['reviewed_at']=date(DATE_ATOM);$request=$item;break;}});
        if(!$request){jp_flash('error','That request is no longer pending.');jp_redirect('/admin/businesses');}
        $slug=jp_slug((string)$request['name']);if($slug==='')$slug='business';
        $business=['id'=>bin2hex(random_bytes(12)),'name'=>$request['name'],'slug'=>$slug.'-'.substr(bin2hex(random_bytes(3)),0,6),'category'=>$request['category'],'location'=>$request['location'],'phone'=>$request['phone'],'public_phone_consent'=>false,'public_website_consent'=>false,'website'=>$request['website'],'contact_email'=>$request['email']??'','description'=>'Draft profile. Confirm the business description and obtain explicit permission before publishing public contact details.','status'=>'draft','created_at'=>date(DATE_ATOM),'updated_at'=>date(DATE_ATOM)];
        jp_store_mutate('businesses',function(array &$rows)use($business):void{array_unshift($rows,$business);});
        jp_audit('business_intake_converted',$id,['business_id'=>$business['id']]);
        jp_flash('success','Created a draft business profile. Complete and verify it before publication.');
        jp_redirect('/admin/businesses');
    }
    if ($path === '/admin/business-edit' && $method === 'GET') {
        $id=(string)($_GET['id']??'');$business=null;foreach(jp_store_read('businesses') as $b)if(($b['id']??'')===$id){$business=$b;break;}
        if(!$business){http_response_code(404);jp_admin_page('Not found','<div class="panel">Business profile not found.</div>');exit;}jp_admin_business_edit($business);exit;
    }
    if ($path === '/admin/business-update' && $method === 'POST') {
        jp_verify_csrf();$id=(string)($_POST['id']??'');$name=trim((string)($_POST['name']??''));$category=trim((string)($_POST['category']??''));$location=trim((string)($_POST['location']??''));$phone=preg_replace('/[^0-9+]/','',(string)($_POST['phone']??''))??'';$website=trim((string)($_POST['website']??''));$contactEmail=trim((string)($_POST['contact_email']??''));$description=trim((string)($_POST['description']??''));$slug=jp_slug((string)($_POST['slug']??''));$status=(string)($_POST['status']??'draft');
        if($name===''||$category===''||$location===''||$description===''||$slug===''||!preg_match('/^\+?[0-9]{10,13}$/',$phone)||jp_length($description)>1200||!in_array($status,['draft','published'],true)||($contactEmail!==''&&!filter_var($contactEmail,FILTER_VALIDATE_EMAIL))||($website!==''&&(!filter_var($website,FILTER_VALIDATE_URL)||!in_array(strtolower((string)parse_url($website,PHP_URL_SCHEME)),['http','https'],true)))){jp_flash('error','Check required business details.');jp_redirect('/admin/business-edit?id='.rawurlencode($id));}
        $updated=jp_store_mutate('businesses',function(array &$rows)use($id,$name,$category,$location,$phone,$website,$contactEmail,$description,$slug,$status):bool{
            foreach($rows as &$b)if(($b['id']??'')===$id){foreach($rows as $other)if(($other['id']??'')!==$id&&($other['slug']??'')===$slug)return false;$b['name']=$name;$b['category']=$category;$b['location']=$location;$b['phone']=$phone;$b['website']=$website;$b['contact_email']=$contactEmail;$b['public_website_consent']=!empty($_POST['public_website_consent']);$b['description']=$description;$b['slug']=$slug;$b['status']=$status;$b['public_phone_consent']=!empty($_POST['public_phone_consent']);$b['updated_at']=date(DATE_ATOM);return true;}return false;
        });
        if($updated)jp_audit('business_updated',$id,['status'=>$status]);jp_flash($updated?'success':'error',$updated?'Business profile updated.':'Update failed: profile not found or slug already in use.');jp_redirect('/admin/businesses');
    }
    if ($path === '/admin/business-save' && $method === 'POST') {
        jp_verify_csrf();$name=trim((string)($_POST['name']??''));$category=trim((string)($_POST['category']??''));$location=trim((string)($_POST['location']??''));$phone=preg_replace('/[^0-9+]/','',(string)($_POST['phone']??''))??'';$website=trim((string)($_POST['website']??''));$contactEmail=trim((string)($_POST['contact_email']??''));$description=trim((string)($_POST['description']??''));$slug=jp_slug((string)($_POST['slug']??''));if($slug==='')$slug=jp_slug($name);$status=(string)($_POST['status']??'draft');
        if($name===''||$category===''||$location===''||$description===''||!preg_match('/^\+?[0-9]{10,13}$/',$phone)||jp_length($description)>1200||!in_array($status,['draft','published'],true)||($contactEmail!==''&&!filter_var($contactEmail,FILTER_VALIDATE_EMAIL))||($website!==''&&(!filter_var($website,FILTER_VALIDATE_URL)||!in_array(strtolower((string)parse_url($website,PHP_URL_SCHEME)),['http','https'],true)))){jp_flash('error','Check required business details.');jp_redirect('/admin/businesses');}
        $business=['id'=>bin2hex(random_bytes(12)),'name'=>$name,'slug'=>$slug,'category'=>$category,'location'=>$location,'phone'=>$phone,'public_phone_consent'=>!empty($_POST['public_phone_consent']),'public_website_consent'=>!empty($_POST['public_website_consent']),'website'=>$website,'contact_email'=>$contactEmail,'description'=>$description,'status'=>$status,'created_at'=>date(DATE_ATOM),'updated_at'=>date(DATE_ATOM)];
        $saved=jp_store_mutate('businesses',function(array &$rows)use($business):bool{foreach($rows as $b)if(($b['slug']??'')===$business['slug'])return false;array_unshift($rows,$business);return true;});
        if($saved)jp_audit('business_created',$business['id'],['status'=>$status]);jp_flash($saved?'success':'error',$saved?'Business profile saved.':'That public URL is already in use.');jp_redirect('/admin/businesses');
    }
    if ($path === '/admin/export' && $method === 'GET') {
        $rows=jp_store_read('leads');header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="jaipurpulse-leads-'.date('Ymd').'.csv"');$out=fopen('php://output','w');fputcsv($out,['Reference','Created','Name','Phone','Category','Location','Budget','Timeline','Status','Assigned business','UTM source','UTM medium','UTM campaign','Landing path','Referrer host','Internal note','Consent at']);
        $businesses=[];foreach(jp_store_read('businesses') as $b)$businesses[$b['id']]=$b['name'];
        foreach($rows as $l)fputcsv($out,array_map('jp_safe_csv',[(string)$l['id'],(string)$l['created_at'],(string)$l['name'],(string)$l['phone'],(string)$l['category'],(string)$l['location'],(string)$l['budget'],(string)$l['timeline'],(string)$l['status'],(string)($businesses[$l['assigned_business_id']??'']??''),(string)($l['attribution']['source']??''),(string)($l['attribution']['medium']??''),(string)($l['attribution']['campaign']??''),(string)($l['attribution']['landing_path']??''),(string)($l['attribution']['referrer_host']??''),(string)($l['admin_note']??''),(string)$l['consent_at']]));
        fclose($out);jp_audit('leads_exported',(string)count($rows));exit;
    }
    if ($path === '/admin/audit' && $method === 'GET') { jp_admin_audit(); exit; }
    if ($path === '/admin/password' && $method === 'GET') {
        ob_start(); ?><div class="panel"><h2>Rotate your password</h2><form method="post" action="/admin/password" class="single-form"><input type="hidden" name="_csrf" value="<?php echo jp_h(jp_csrf_token()); ?>"><label>Current password<input type="password" name="current" required autocomplete="current-password"></label><label>New password<input type="password" name="new" required minlength="14" autocomplete="new-password"></label><label>Confirm new password<input type="password" name="confirm" required minlength="14" autocomplete="new-password"></label><button class="button dark" type="submit">Update password</button></form></div><?php jp_admin_page('Change password',ob_get_clean());exit;
    }
    if ($path === '/admin/password' && $method === 'POST') {
        jp_verify_csrf();$current=(string)($_POST['current']??'');$new=(string)($_POST['new']??'');$confirm=(string)($_POST['confirm']??'');$id=(string)$_SESSION['admin_id'];$changed=jp_store_mutate('admins',function(array &$rows)use($id,$current,$new,$confirm):bool{foreach($rows as &$a)if(($a['id']??'')===$id&&password_verify($current,(string)$a['password_hash'])&&strlen($new)>=14&&hash_equals($new,$confirm)){$a['password_hash']=password_hash($new,PASSWORD_DEFAULT);$a['updated_at']=date(DATE_ATOM);return true;}return false;});
        if($changed)jp_audit('admin_password_changed',$id);jp_flash($changed?'success':'error',$changed?'Password updated.':'Password update failed. Check the current password and ensure the new password has at least 14 characters.');jp_redirect('/admin/password');
    }
    http_response_code(404);jp_admin_page('Not found','<div class="panel">This admin page does not exist.</div>');exit;
}

if (preg_match('#^/business/([a-z0-9-]+)$#',$path,$match) && $method==='GET') {
    foreach(jp_store_read('businesses') as $business)if(($business['slug']??'')===$match[1]&&($business['status']??'')==='published'){jp_business_page($business);exit;}
}
http_response_code(404);
jp_layout('Page not found','<main class="section"><div class="eyebrow">404 · NOT FOUND</div><h1>This page is not here.</h1><p>The link may have changed or the profile is not published.</p><a class="button dark" href="/">Return to JaipurPulse →</a></main>');
