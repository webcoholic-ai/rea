<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root=sys_get_temp_dir().'/jaipurpulse-test-'.bin2hex(random_bytes(5));
mkdir($root,0700,true);mkdir($root.'/data',0700,true);
$config=['app_name'=>'JaipurPulse Test','base_url'=>'https://example.test','app_key'=>bin2hex(random_bytes(32)),'timezone'=>'Asia/Kolkata','session_name'=>'jp_test','secure_cookies'=>false,'admin_session_minutes'=>30,'lead_retention_days'=>365,'send_email_notifications'=>false];
file_put_contents($root.'/config.php',"<?php\nreturn ".var_export($config,true).";\n");
putenv('JP_PRIVATE_PATH='.$root);
require_once dirname(__DIR__).'/private/core.php';
require_once dirname(__DIR__).'/private/intent.php';
require_once dirname(__DIR__).'/private/intelligence.php';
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

 $analysis=jp_intent_analyze('I want to build a 4 bedroom house in Mansarovar for 80 lakh within six months');
 $checks['multi_intent_home_build']=$analysis['primary_category']==='home' && in_array('property',array_column($analysis['categories'],'id'),true);
 $checks['intent_entity_extraction']=($analysis['entities']['bedrooms']??0)===4 && ($analysis['context']['locality']??'')==='Mansarovar' && ($analysis['context']['budget']??'')==='₹80 lakh';
 $checks['intent_readiness_and_timeline']=$analysis['readiness']==='planning' && ($analysis['context']['timeline']??'')==='3–6 months';
 $eventAnalysis=jp_intent_analyze('Compare a wedding venue and catering for 300 guests');
 $checks['cross_category_journey']=($eventAnalysis['journey']['id']??'')==='event_planning' && ($eventAnalysis['entities']['guest_count']??0)===300;
 $followUp=jp_intent_analyze('Actually 90 lakh',['categories'=>['home','property'],'budget'=>'₹80 lakh','locality'=>'Mansarovar','entities'=>['bedrooms'=>4],'intent_type'=>'planning','readiness'=>'planning']);
 $checks['session_follow_up_context']=($followUp['primary_category']??'')==='home' && ($followUp['context']['budget']??'')==='₹90 lakh' && ($followUp['context']['locality']??'')==='Mansarovar' && ($followUp['entities']['bedrooms']??0)===4 && $followUp['intent_type']==='planning' && $followUp['readiness']==='planning';

 $research=jp_intent_analyze('I am just researching yoga classes near me');
 $checks['research_and_clarification']=$research['readiness']==='researching' && $research['clarifying_question']!==null;
 jp_intent_record($analysis);
 $savedEvent=jp_store_read('intent_events')[0]??[];
 $checks['privacy_minimised_intent_capture']=isset($savedEvent['primary_category'])&&!isset($savedEvent['query'])&&!isset($savedEvent['phone'])&&!isset($savedEvent['session_id']);

 $pack=jp_intel_export_pack();
 $checks['intelligence_export_aggregated']=isset($pack['schema_version'],$pack['demand'],$pack['taxonomy'])&&!isset($pack['raw_queries'])&&!isset($pack['leads']);
 $proposal=['type'=>'taxonomy_synonyms','title'=>'Hinglish home terms','rationale'=>'Common local phrasing for evaluation.','evidence'=>'Manual research note.','confidence'=>'medium','changes'=>['category_id'=>'home','language'=>'hinglish','synonyms'=>['ghar banwana','makan construction']]];
 $validated=jp_intel_validate_proposal($proposal);
 $checks['intelligence_allowlist']=$validated['changes']['category_id']==='home'&&count($validated['changes']['synonyms'])===2;
 $bad=$proposal;$bad['changes']['category_id']='../../leads';
 try{jp_intel_validate_proposal($bad);$checks['intelligence_rejects_unknown_category']=false;}catch(InvalidArgumentException $e){$checks['intelligence_rejects_unknown_category']=true;}
 $ids=jp_intel_import_proposals(json_encode(['schema_version'=>1,'proposals'=>[$proposal]],JSON_THROW_ON_ERROR));
 $checks['intelligence_import_queue']=count($ids)===1&&count(jp_store_read('intelligence_proposals'))===1;
 $approved=jp_intel_review_proposal($ids[0],'approved');$library=jp_store_read('intelligence_taxonomy');
 $checks['intelligence_approval_versioned']=$approved&&in_array('ghar banwana',$library['home']['hinglish']??[],true)&&count(jp_store_read('intelligence_versions'))===1;
 $checks['intelligence_status_saved']=(jp_store_read('intelligence_proposals')[0]['status']??'')==='approved';

 $checks['private_path_outside_public']=is_dir(jp_private_path().'/data');
 foreach($checks as $name=>$ok)printf("%s: %s\n",$name,$ok?'PASS':'FAIL');
 if(in_array(false,$checks,true))exit(1);
 echo "All JaipurPulse self-tests passed.\n";
}finally{
 $iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);
 foreach($iterator as $item){$item->isDir()?rmdir($item->getPathname()):unlink($item->getPathname());}
 rmdir($root);
}
