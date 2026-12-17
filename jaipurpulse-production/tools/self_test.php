<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root=sys_get_temp_dir().'/jaipurpulse-test-'.bin2hex(random_bytes(5));
mkdir($root,0700,true);mkdir($root.'/data',0700,true);
$config=['app_name'=>'JaipurPulse Test','base_url'=>'https://example.test','app_key'=>bin2hex(random_bytes(32)),'timezone'=>'Asia/Kolkata','session_name'=>'jp_test','secure_cookies'=>false,'admin_session_minutes'=>30,'lead_retention_days'=>365,'send_email_notifications'=>false];
file_put_contents($root.'/config.php',"<?php\nreturn ".var_export($config,true).";\n");
putenv('JP_PRIVATE_PATH='.$root);
require_once dirname(__DIR__).'/private/core.php';
$checks=[];
try{
 $id=jp_store_mutate('leads',function(array &$rows):string{$record=['id'=>'test-1','status'=>'new'];array_unshift($rows,$record);return $record['id'];});
 $checks['locked_json_write']=$id==='test-1'&&count(jp_store_read('leads'))===1;
 $second=jp_store_mutate('leads',function(array &$rows):int{$rows[]=['id'=>'test-2'];return count($rows);});
 $checks['atomic_update']=$second===2&&count(jp_store_read('leads'))===2;
 $checks['slug_normalization']=jp_slug('Solar & Home Services Jaipur')==='solar-home-services-jaipur';
 $checks['csv_formula_guard']=str_starts_with(jp_safe_csv('=1+1'),"'") && str_starts_with(jp_safe_csv('  =1+1'),"'");
 $attr=jp_capture_attribution(['utm_source'=>'newsletter','utm_medium'=>'email','utm_campaign'=>'winter','landing_path'=>'/business/jaipur-studio','referrer_host'=>'example.com']);
 $checks['campaign_attribution']=$attr['source']==='newsletter'&&$attr['medium']==='email'&&$attr['landing_path']==='/business/jaipur-studio'&&$attr['referrer_host']==='example.com';
 $checks['rate_limit']=jp_rate_limit('self_test',1,60)&&!jp_rate_limit('self_test',1,60);
 $checks['private_path_outside_public']=is_dir(jp_private_path().'/data');
 foreach($checks as $name=>$ok)printf("%s: %s\n",$name,$ok?'PASS':'FAIL');
 if(in_array(false,$checks,true))exit(1);
 echo "All JaipurPulse self-tests passed.\n";
}finally{
 $iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);
 foreach($iterator as $item){$item->isDir()?rmdir($item->getPathname()):unlink($item->getPathname());}
 rmdir($root);
}
