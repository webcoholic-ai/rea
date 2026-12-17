<?php
declare(strict_types=1);

/** Founder-operated manual AI workflow. Treat all model output as untrusted. */
function jp_intel_recent_events(int $days=30): array {
    $cutoff=time()-max(1,min(90,$days))*86400;
    return array_values(array_filter(jp_store_read('intent_events'),static fn($e):bool=>is_array($e)&&(strtotime((string)($e['at']??''))?:0)>=$cutoff));
}
function jp_intel_aggregate(array $events): array {
    $c=['categories'=>[],'localities'=>[],'intent_types'=>[],'readiness'=>[],'journeys'=>[],'unmapped'=>0];
    foreach($events as $e){
        if(empty($e['primary_category']))$c['unmapped']++;
        foreach(($e['categories']??[]) as $id)if(is_string($id)&&$id!=='')$c['categories'][$id]=($c['categories'][$id]??0)+1;
        foreach(['locality'=>'localities','intent_type'=>'intent_types','readiness'=>'readiness','journey'=>'journeys'] as $field=>$bucket){$v=trim((string)($e[$field]??''));if($v!=='')$c[$bucket][$v]=($c[$bucket][$v]??0)+1;}
    }
    foreach(['categories','localities','intent_types','readiness','journeys'] as $bucket){$c[$bucket]=array_filter($c[$bucket],static fn($n):bool=>$n>=3);arsort($c[$bucket]);}
    if($c['unmapped']<3)$c['unmapped']=0;
    return $c;
}
function jp_intel_export_pack(): array {
    $events=jp_intel_recent_events(30);
    $polls=array_values(array_filter(jp_store_read('polls'),static fn($p):bool=>is_array($p)&&(strtotime((string)($p['created_at']??''))?:0)>=time()-90*86400));
    $pollCounts=[];foreach($polls as $p){$a=trim((string)($p['answer']??''));if($a!=='')$pollCounts[$a]=($pollCounts[$a]??0)+1;}
    $pollCounts=array_filter($pollCounts,static fn($n):bool=>$n>=3);arsort($pollCounts);
    $taxonomy=[];foreach(jp_intent_catalog() as $id=>$item)$taxonomy[$id]=(string)($item['label']??$id);
    $d=jp_intel_aggregate($events);
    return ['schema_version'=>1,'exported_at'=>date(DATE_ATOM),'coverage'=>['intent_window_days'=>30,'poll_window_days'=>90],
      'privacy'=>['aggregation_only'=>true,'raw_queries_included'=>false,'names_phones_emails_exact_addresses_session_ids_and_ip_addresses_included'=>false,'minimum_group_size'=>3,'note'=>'First-party product signals, not verified market demand. Small groups are suppressed.'],
      'summary'=>['intent_events'=>count($events),'unmapped_intents'=>$d['unmapped'],'poll_responses'=>count($polls)],
      'taxonomy'=>$taxonomy,'demand'=>$d,'community_polls'=>$pollCounts];
}
function jp_intel_csv(array $p): never {
    header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="jaipurpulse-demand-'.date('Ymd').'.csv"');header('X-Content-Type-Options: nosniff');
    $o=fopen('php://output','w');fputcsv($o,['signal_type','signal','count','window_days']);
    foreach(($p['demand']['categories']??[]) as $k=>$v)fputcsv($o,['category',$k,(int)$v,30]);
    foreach(($p['demand']['localities']??[]) as $k=>$v)fputcsv($o,['locality',$k,(int)$v,30]);
    foreach(($p['demand']['intent_types']??[]) as $k=>$v)fputcsv($o,['intent_type',$k,(int)$v,30]);
    foreach(($p['demand']['readiness']??[]) as $k=>$v)fputcsv($o,['readiness',$k,(int)$v,30]);
    foreach(($p['demand']['journeys']??[]) as $k=>$v)fputcsv($o,['journey',$k,(int)$v,30]);
    foreach(($p['community_polls']??[]) as $k=>$v)fputcsv($o,['community_poll',$k,(int)$v,90]);
    fclose($o);exit;
}
function jp_intel_clean_text(mixed $v,int $max=500): string {
    if(!is_string($v))return '';
    $v=trim(preg_replace('/[[:cntrl:]]/u',' ',$v)??'');
    return function_exists('mb_substr')?mb_substr($v,0,$max,'UTF-8'):substr($v,0,$max);
}
function jp_intel_validate_proposal(array $p): array {
    $type=(string)($p['type']??'');
    if(!in_array($type,['taxonomy_synonyms','research_note','product_opportunity'],true))throw new InvalidArgumentException('Unsupported proposal type.');
    $title=jp_intel_clean_text($p['title']??'',120);$why=jp_intel_clean_text($p['rationale']??'',1200);$evidence=jp_intel_clean_text($p['evidence']??'',1600);
    $confidence=(string)($p['confidence']??'unrated');if(!in_array($confidence,['low','medium','high','unrated'],true))$confidence='unrated';
    if($title===''||$why==='')throw new InvalidArgumentException('Every proposal needs a title and rationale.');
    $out=['type'=>$type,'title'=>$title,'rationale'=>$why,'evidence'=>$evidence,'confidence'=>$confidence,'changes'=>[]];
    if($type==='taxonomy_synonyms'){
        $ch=is_array($p['changes']??null)?$p['changes']:[];$cat=(string)($ch['category_id']??'');
        if(!isset(jp_intent_catalog()[$cat]))throw new InvalidArgumentException('Unknown category_id.');
        $lang=(string)($ch['language']??'');if(!in_array($lang,['en','hi','hinglish'],true))throw new InvalidArgumentException('Language must be en, hi or hinglish.');
        $terms=$ch['synonyms']??null;if(!is_array($terms)||count($terms)<1||count($terms)>30)throw new InvalidArgumentException('Provide 1 to 30 synonyms.');
        $clean=[];foreach($terms as $term){$s=jp_intel_clean_text($term,70);if(jp_length($s)<2)throw new InvalidArgumentException('Each synonym must contain at least two characters.');if(!in_array($s,$clean,true))$clean[]=$s;}
        $out['changes']=['category_id'=>$cat,'language'=>$lang,'synonyms'=>$clean];
    }
    return $out;
}
function jp_intel_import_proposals(string $raw): array {
    if(strlen($raw)>262144)throw new InvalidArgumentException('Import is limited to 256 KB.');
    $p=json_decode($raw,true,64,JSON_THROW_ON_ERROR);
    if(!is_array($p)||(int)($p['schema_version']??0)!==1||!is_array($p['proposals']??null))throw new InvalidArgumentException('Expected schema_version 1 and proposals array.');
    if(count($p['proposals'])<1||count($p['proposals'])>25)throw new InvalidArgumentException('Import between 1 and 25 proposals.');
    $validated=[];foreach($p['proposals'] as $candidate){if(!is_array($candidate))throw new InvalidArgumentException('Each proposal must be an object.');$validated[]=jp_intel_validate_proposal($candidate);}
    $ids=[];foreach($validated as $clean){$id=bin2hex(random_bytes(12));
        $row=$clean+['id'=>$id,'status'=>'pending','source'=>'manual_model_import','imported_at'=>date(DATE_ATOM),'reviewed_at'=>null,'reviewed_by'=>null];
        jp_store_mutate('intelligence_proposals',static function(array &$rows)use($row):void{array_unshift($rows,$row);});$ids[]=$id;}
    jp_audit('intelligence_proposals_imported',(string)count($ids),['proposal_ids'=>$ids]);return $ids;
}
function jp_intel_review_proposal(string $id,string $decision): bool {
    if(!preg_match('/^[a-f0-9]{24}$/',$id)||!in_array($decision,['approved','rejected'],true))return false;
    $all=jp_store_read('intelligence_proposals');$p=null;foreach($all as $row)if(($row['id']??'')===$id){$p=$row;break;}
    if(!$p||($p['status']??'')!=='pending')return false;
    if($decision==='approved'&&($p['type']??'')==='taxonomy_synonyms'){
        $ch=$p['changes']??[];$cat=(string)($ch['category_id']??'');$lang=(string)($ch['language']??'');
        if(!isset(jp_intent_catalog()[$cat])||!in_array($lang,['en','hi','hinglish'],true)||!is_array($ch['synonyms']??null))return false;
        $lib=jp_store_read('intelligence_taxonomy');if(!isset($lib[$cat])||!is_array($lib[$cat]))$lib[$cat]=[];
        if(!isset($lib[$cat][$lang])||!is_array($lib[$cat][$lang]))$lib[$cat][$lang]=[];
        $lib[$cat][$lang]=array_values(array_unique(array_merge($lib[$cat][$lang],$ch['synonyms'])));
        $versions=jp_store_read('intelligence_versions');$snap=['version'=>count($versions)+1,'created_at'=>date(DATE_ATOM),'proposal_id'=>$id,'category_id'=>$cat,'language'=>$lang,'synonyms'=>$ch['synonyms']];
        jp_store_mutate('intelligence_taxonomy',static function(array &$r)use($lib):void{$r=$lib;});
        jp_store_mutate('intelligence_versions',static function(array &$r)use($snap):void{array_unshift($r,$snap);});
    }elseif($decision==='approved'&&!in_array(($p['type']??''),['research_note','product_opportunity'],true))return false;
    $ok=jp_store_mutate('intelligence_proposals',static function(array &$rows)use($id,$decision):bool{foreach($rows as &$r)if(($r['id']??'')===$id&&($r['status']??'')==='pending'){$r['status']=$decision;$r['reviewed_at']=date(DATE_ATOM);$r['reviewed_by']=(string)($_SESSION['admin_email']??'admin');return true;}return false;});
    if($ok)jp_audit('intelligence_proposal_'.$decision,$id,['type'=>$p['type']??'unknown']);return $ok;
}
function jp_admin_intelligence_console(): void {
    $pack=jp_intel_export_pack();$all=jp_store_read('intelligence_proposals');
    $pending=array_values(array_filter($all,static fn($p):bool=>($p['status']??'')==='pending'));
    $approved=count(array_filter($all,static fn($p):bool=>($p['status']??'')==='approved'));$lib=jp_store_read('intelligence_taxonomy');
    ob_start(); ?>
    <div class="stats"><div><small>Intent events · 30 days</small><strong><?php echo (int)$pack['summary']['intent_events']; ?></strong></div><div><small>Unmapped intents</small><strong><?php echo (int)$pack['summary']['unmapped_intents']; ?></strong></div><div><small>Poll responses · 90 days</small><strong><?php echo (int)$pack['summary']['poll_responses']; ?></strong></div><div><small>Pending proposals</small><strong><?php echo count($pending); ?></strong></div><div><small>Approved proposals</small><strong><?php echo $approved; ?></strong></div></div>
    <div class="panel"><div class="panel-head"><h2>1. Export AI handoff pack</h2><div><a class="button small dark" href="/admin/intelligence-export">Download JSON</a> <a class="button small" href="/admin/intelligence-export.csv">Download CSV</a></div></div><p>Aggregated categories, localities, intent types, readiness, journeys and poll counts. No raw queries or lead contact data. Groups below three observations are suppressed.</p></div>
    <div class="panel"><h2>2. Import model recommendations</h2><p>Paste a schema-version-1 JSON response from Gemini or ChatGPT. Only allowlisted data is accepted.</p><form method="post" action="/admin/intelligence-import" class="business-form"><input type="hidden" name="_csrf" value="<?php echo jp_h(jp_csrf_token()); ?>"><label class="wide">Structured JSON response<textarea name="proposal_json" rows="12" maxlength="262144" required placeholder='{"schema_version":1,"proposals":[{"type":"taxonomy_synonyms","title":"Hinglish home terms","rationale":"...","evidence":"...","confidence":"medium","changes":{"category_id":"home","language":"hinglish","synonyms":["ghar banwana","makan construction"]}}]}'></textarea></label><button class="button dark" type="submit">Validate and import →</button></form></div>
    <div class="panel"><h2>3. Review proposals</h2><?php if(!$pending): ?><p class="empty">No pending proposals.</p><?php else: foreach($pending as $p): ?><article class="proposal-card"><div class="panel-head"><div><span class="status">Pending · <?php echo jp_h((string)$p['type']); ?></span><h3><?php echo jp_h((string)$p['title']); ?></h3></div><small><?php echo jp_h((string)$p['confidence']); ?> confidence</small></div><p><?php echo nl2br(jp_h((string)$p['rationale'])); ?></p><?php if(!empty($p['evidence'])): ?><p class="fine-print"><b>Evidence:</b> <?php echo nl2br(jp_h((string)$p['evidence'])); ?></p><?php endif; ?><?php if(($p['type']??'')==='taxonomy_synonyms'): ?><p><b>Proposed:</b> <?php echo jp_h((string)$p['changes']['category_id']); ?> / <?php echo jp_h((string)$p['changes']['language']); ?> — <?php echo jp_h(implode(', ',$p['changes']['synonyms'])); ?></p><?php endif; ?><div class="proposal-actions"><form method="post" action="/admin/intelligence-review"><input type="hidden" name="_csrf" value="<?php echo jp_h(jp_csrf_token()); ?>"><input type="hidden" name="id" value="<?php echo jp_h((string)$p['id']); ?>"><input type="hidden" name="decision" value="approved"><button class="button dark" type="submit">Approve</button></form><form method="post" action="/admin/intelligence-review"><input type="hidden" name="_csrf" value="<?php echo jp_h(jp_csrf_token()); ?>"><input type="hidden" name="id" value="<?php echo jp_h((string)$p['id']); ?>"><input type="hidden" name="decision" value="rejected"><button class="danger-button" type="submit">Reject</button></form></div></article><?php endforeach; endif; ?></div>
    <div class="panel"><h2>4. Approved taxonomy library</h2><?php if(!$lib): ?><p class="empty">No approved additions yet.</p><?php else: foreach($lib as $cat=>$langs): foreach($langs as $lang=>$terms): ?><p class="insight-row"><span><?php echo jp_h($cat.' · '.$lang); ?></span><b><?php echo jp_h(implode(', ',$terms)); ?></b></p><?php endforeach; endforeach; endif; ?><p class="fine-print">The approved library is versioned but is not silently injected into the live parser. Integrate it through a reviewed parser release.</p></div>
    <div class="panel"><h2>Operating controls</h2><ul><li>AI output is untrusted and evidence must be checked.</li><li>No code execution, arbitrary file paths or automatic publishing.</li><li>Imports and review decisions are recorded in the admin audit log.</li><li>Do not upload identifiable consumer or vendor data to consumer AI tools.</li></ul></div>
    <?php jp_admin_page('Intelligence console',ob_get_clean());
}
