<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$private=getenv('JP_PRIVATE_PATH')?:dirname(__DIR__).'/private';
if(!is_file(rtrim($private,DIRECTORY_SEPARATOR).'/config.php')){fwrite(STDERR,"Private configuration missing.\n");exit(1);}
require_once rtrim($private,DIRECTORY_SEPARATOR).'/core.php';
$days=max(30,(int)(jp_config()['lead_retention_days']??365));
$leadCutoff=time()-($days*86400);$pollCutoff=time()-(90*86400);$now=time();
$deletedLeads=jp_store_mutate('leads',function(array &$rows)use($leadCutoff):int{$before=count($rows);$rows=array_values(array_filter($rows,fn($x)=>strtotime((string)($x['created_at']??'now')) >= $leadCutoff));return $before-count($rows);});
$deletedIntake=jp_store_mutate('business_intake',function(array &$rows)use($leadCutoff):int{$before=count($rows);$rows=array_values(array_filter($rows,fn($x)=>strtotime((string)($x['created_at']??'now')) >= $leadCutoff));return $before-count($rows);});
$deletedPolls=jp_store_mutate('polls',function(array &$rows)use($pollCutoff):int{$before=count($rows);$rows=array_values(array_filter($rows,fn($x)=>strtotime((string)($x['created_at']??'now')) >= $pollCutoff));return $before-count($rows);});
$expiredLimits=jp_store_mutate('rate_limits',function(array &$rows)use($now):int{$before=count($rows);foreach($rows as $key=>$entry)if($now-(int)($entry['start']??0)>86400)unset($rows[$key]);return $before-count($rows);});
printf("Retention complete. Leads: %d; business requests: %d; polls: %d; rate-limit buckets: %d removed.\n",$deletedLeads,$deletedIntake,$deletedPolls,$expiredLimits);
