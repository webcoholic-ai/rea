<?php
declare(strict_types=1);

/**
 * JaipurPulse intent engine v1.
 * Converts natural-language searches into a canonical, privacy-minimised intent object.
 * No raw query, phone number, email, IP address or exact address is persisted.
 */

function jp_intent_catalog(): array {
    return [
        'property' => [
            'label' => 'Property',
            'terms' => ['property','plot','plots','land','villa','duplex','house','home to buy','buy a home','buy house','apartment','flat','builder floor','commercial property','shop for rent','office space','warehouse','farmhouse','agricultural land','rent a house','rental property','resale','real estate','investment property','property dealer','broker'],
            'services' => ['plot','villa','duplex','independent house','apartment','flat','commercial property','rental','resale','farmhouse','property investment'],
            'tools' => ['home_loan_emi','rent_vs_buy','property_affordability','rental_yield','locality_comparison']
        ],
        'home' => [
            'label' => 'Home & Construction',
            'terms' => ['construction','build','house construction','house','build a house','building a house','builder','contractor','civil work','renovation','renovate','interior','interiors','interior designer','modular kitchen','kitchen','wardrobe','furniture','tiles','marble','granite','paint','plumbing','electrician','solar','solar panel','solar system','lift','elevator','waterproofing','architect','floor plan','home automation','cctv','home improvement'],
            'services' => ['construction','architecture','interior design','modular kitchen','renovation','solar','lift','flooring','painting','waterproofing','furniture'],
            'tools' => ['construction_budget','interior_budget','solar_savings','material_estimator','quote_comparison']
        ],
        'fitness' => [
            'label' => 'Health & Fitness',
            'terms' => ['gym','fitness','personal trainer','yoga','pilates','swimming','sports academy','sports coaching','fitness coach','strength training','dance fitness','wellness class','meditation','physiotherapy','sports recovery'],
            'services' => ['gym','personal training','yoga','pilates','swimming','sports coaching','fitness classes'],
            'tools' => ['fitness_membership','trainer_comparison','class_finder']
        ],
        'food' => [
            'label' => 'Food & Bakers',
            'terms' => ['home baker','bakery','cake','custom cake','birthday cake','catering','caterer','tiffin','meal subscription','home chef','home cooked food','cloud kitchen','restaurant','cafe','food delivery','party food','snacks','namkeen'],
            'services' => ['custom cakes','home baking','tiffin','home chef','catering','restaurant','cloud kitchen'],
            'tools' => ['catering_estimator','cake_servings','tiffin_budget','menu_comparison']
        ],
        'events' => [
            'label' => 'Events & Weddings',
            'terms' => ['wedding','marriage','engagement','birthday party','party planner','event planner','event management','venue','banquet','wedding venue','decorator','decoration','mandap','dj','anchor','band','photography','videography','pre wedding','corporate event','exhibition','destination wedding','tent house'],
            'services' => ['wedding planning','venue','decoration','photography','videography','catering','entertainment','corporate events'],
            'tools' => ['wedding_budget','event_budget','venue_matcher','guest_estimator','event_checklist']
        ],
        'beauty' => [
            'label' => 'Beauty & Grooming',
            'terms' => ['salon','beauty parlour','beauty parlor','makeup','make up','bridal makeup','makeup artist','hair stylist','haircut','hair colour','nail art','nails','mehendi','henna','grooming','barber','spa','at home beauty','stylist'],
            'services' => ['salon','bridal makeup','party makeup','hair styling','nails','mehendi','grooming','spa'],
            'tools' => ['beauty_budget','salon_comparison','makeup_package_comparison']
        ],
        'kids' => [
            'label' => 'Kids & Learning',
            'terms' => ['school','preschool','pre school','daycare','day care','creche','tuition','tutor','home tutor','coaching','exam preparation','coding classes','robotics','stem','music classes','dance classes','art classes','swimming classes','chess classes','kids activities','summer camp','day camp','after school'],
            'services' => ['preschool','daycare','tuition','coaching','coding','robotics','music','dance','sports','camps'],
            'tools' => ['kids_activity_budget','tuition_comparison','class_finder','schedule_planner']
        ],
        'digital' => [
            'label' => 'Digital & Business Services',
            'terms' => ['website','web development','ecommerce','e-commerce','mobile app','app development','software','saas','crm','automation','ai automation','artificial intelligence','digital marketing','marketing agency','seo','local seo','google ads','meta ads','social media','branding','graphic design','video editing','cybersecurity','cloud hosting','it support','business consultant','business growth','get more customers','more customers','leads for my business'],
            'services' => ['website','ecommerce','mobile app','software','crm','automation','digital marketing','seo','paid ads','branding','business consulting'],
            'tools' => ['website_estimator','marketing_budget','cac_calculator','seo_checklist','crm_readiness']
        ],
        'creators' => [
            'label' => 'Creators & Influencers',
            'terms' => ['influencer','influencers','creator','creators','ugc','user generated content','reel','reels','content creator','photographer','videographer','video creator','social media manager','campaign creator','brand collaboration','collaboration','micro influencer','influencer marketing','content shoot'],
            'services' => ['influencer campaign','ugc','reels','photography','videography','content production','social media management'],
            'tools' => ['creator_rate_estimator','campaign_planner','usage_rights_calculator','media_kit']
        ],
        'local_life' => [
            'label' => 'Everyday Local & City Needs',
            'terms' => ['pet','pets','pet grooming','pet boarding','pet sitter','dog trainer','veterinary','vet clinic','maid','house help','domestic help','cook for home','housekeeping','cleaning service','deep cleaning','laundry','dry cleaning','pest control','ac repair','air conditioner repair','appliance repair','fridge repair','washing machine repair','water purifier service','ro service','car repair','car service','bike repair','mechanic','packers and movers','courier','travel agent','tour package','hotel booking','grocery','kirana','boutique','mobile repair','laptop repair','stationery','tailor','shoe repair','plumber','electrician','carpenter','road problem','pothole','garbage collection','street light','water supply','public park','civic issue'],
            'services' => ['pet services','home help','cleaning','laundry','repairs','automotive','travel','local retail','civic issue'],
            'tools' => ['local_service_finder','locality_guide']
        ],
    ];
}

function jp_intent_match_term(string $text, string $term): bool {
    $quoted = preg_quote($term, '/');
    $quoted = str_replace('\ ', '[\s-]+', $quoted);
    return preg_match('/(?<![\pL\pN])' . $quoted . '(?![\pL\pN])/iu', $text) === 1;
}

function jp_intent_extract_budget(string $text): array {
    if (!preg_match('/(?:₹\s*)?(\d+(?:[,.]\d+)?)\s*(crore|crores|cr|lakh|lakhs|lac|lacs|l|thousand|k)\b/iu', $text, $m)) {
        if (preg_match('/₹\s*(\d[\d,]*(?:\.\d+)?)/u', $text, $m)) return ['amount_inr'=>(int)str_replace(',', '', $m[1]), 'label'=>'₹' . number_format((float)str_replace(',', '', $m[1]), 0, '.', ',')];
        return ['amount_inr'=>null, 'label'=>null];
    }
    $number = (float)str_replace(',', '', $m[1]);
    $unit = strtolower($m[2]);
    $factor = match ($unit) {
        'crore','crores','cr' => 10000000,
        'lakh','lakhs','lac','lacs','l' => 100000,
        'thousand','k' => 1000,
        default => 1
    };
    $amount = (int)round($number * $factor);
    if ($factor >= 10000000) $label = '₹' . rtrim(rtrim(number_format($amount / 10000000, 2, '.', ''), '0'), '.') . ' crore';
    elseif ($factor >= 100000) $label = '₹' . rtrim(rtrim(number_format($amount / 100000, 2, '.', ''), '0'), '.') . ' lakh';
    else $label = '₹' . number_format($amount, 0, '.', ',');
    return ['amount_inr'=>$amount, 'label'=>$label];
}

function jp_intent_analyze(string $query, array $context = []): array {
    $query = trim(preg_replace('/[\x00-\x1F\x7F]/u', ' ', $query) ?? '');
    $query = preg_replace('/\s+/u', ' ', $query) ?? '';
    $text = function_exists('mb_strtolower') ? mb_strtolower($query, 'UTF-8') : strtolower($query);
    $catalog = jp_intent_catalog();
    $scores = [];
    $matched = [];
    foreach ($catalog as $id => $definition) {
        $scores[$id] = 0;
        $matched[$id] = [];
        foreach ($definition['terms'] as $term) {
            if (jp_intent_match_term($text, $term)) {
                $weight = str_contains($term, ' ') ? 2 : 1;
                $scores[$id] += $weight;
                $matched[$id][] = $term;
            }
        }
    }
    arsort($scores);
    $active = [];
    foreach ($scores as $id => $score) if ($score > 0) $active[] = $id;
    $isFollowUp = count(preg_split('/\s+/u', $text) ?: []) <= 12 && preg_match('/\b(actually|also|instead|what about|and|make it|change|increase|decrease|that|this|same|it|there|within|budget)\b/i', $text) === 1;
    if (!$active && $isFollowUp && !empty($context['categories']) && is_array($context['categories'])) {
        foreach ($context['categories'] as $contextCategory) if (isset($catalog[$contextCategory])) $active[] = $contextCategory;
    }
    $primary = $active[0] ?? null;
    $secondary = array_slice($active, 1, 5);
    $totalScore = array_sum($scores);
    $confidence = $totalScore > 0 ? min(0.96, 0.48 + (($scores[$primary] ?? 0) / max(1, $totalScore)) * 0.45) : ($active ? 0.62 : 0.18);

    $intentType = 'exploratory';
    if (preg_match('/\b(compare|comparison|versus|vs\.?|better|difference|which one|cheaper)\b/i', $text)) $intentType = 'comparative';
    elseif (preg_match('/\b(how much|cost|budget|estimate|calculate|plan|planning|afford|emi|payback)\b/i', $text)) $intentType = 'planning';
    elseif (preg_match('/\b(problem|issue|broken|not working|repair|fix|leak|complaint|overcharged|too expensive)\b/i', $text)) $intentType = 'problem_solving';
    elseif (preg_match('/\b(what is|what are|how do|how does|explain|meaning|guide|requirements|rules|documents)\b/i', $text)) $intentType = 'informational';
    elseif (preg_match('/\b(book|hire|find|need|looking for|want to|buy|sell|rent|order|get a quote|contact|start|launch|enrol|enroll)\b/i', $text)) $intentType = 'transactional';
    if ($isFollowUp && $intentType === 'exploratory' && !empty($context['intent_type'])) $intentType = (string)$context['intent_type'];

    $readiness = 'researching';
    if (preg_match('/\b(just researching|just exploring|not ready|maybe later|someday|thinking about)\b/i', $text)) $readiness = 'researching';
    elseif (preg_match('/\b(compare|shortlist|finalise|finalize|deciding|evaluating)\b/i', $text)) $readiness = 'comparing';
    elseif (preg_match('/\b(within 7 days|this week|tomorrow|urgent|immediately|asap|ready to book|ready to buy|start next week)\b/i', $text)) $readiness = 'ready_soon';
    elseif (preg_match('/\b(within 30 days|this month|next month|within a month)\b/i', $text)) $readiness = 'ready_soon';
    elseif (preg_match('/\b(within 3 months|3-6 months|six months|next quarter)\b/i', $text)) $readiness = 'planning';
    if ($isFollowUp && $readiness === 'researching' && !empty($context['readiness'])) $readiness = (string)$context['readiness'];

    $localities = ['Jaipur','Mansarovar','Vaishali Nagar','Jagatpura','Malviya Nagar','Pratap Nagar','C-Scheme','Jhotwara','Sanganer','Sitapura','Tonk Road','Ajmer Road','Raja Park','Bani Park','Civil Lines','Vidhyadhar Nagar','Murlipura','Sodala','Shyam Nagar','Durgapura','Patrakar Colony','Dadu Dayal Nagar','Gopalpura','JLN Marg','Nirman Nagar','Pink City'];
    $locality = null;
    foreach ($localities as $candidate) if (jp_intent_match_term($text, $candidate)) { $locality = $candidate; break; }
    if ($locality === null && !empty($context['locality'])) $locality = (string)$context['locality'];

    $budget = jp_intent_extract_budget($text);
    $budgetLabel = $budget['label'];
    if ($budget['amount_inr'] === null && !empty($context['budget'])) $budgetLabel = (string)$context['budget'];
    $timeline = null;
    if (preg_match('/\b(tomorrow|today|this week|within 7 days|urgent|asap)\b/i', $text)) $timeline = 'Within 7 days';
    elseif (preg_match('/\b(within 30 days|this month|next month|within a month)\b/i', $text)) $timeline = 'Within 30 days';
    elseif (preg_match('/\b(1-3 months|within 3 months|next quarter)\b/i', $text)) $timeline = '1–3 months';
    elseif (preg_match('/\b(3-6 months|six months|within six months)\b/i', $text)) $timeline = '3–6 months';
    elseif (preg_match('/\b(flexible|no rush|not decided)\b/i', $text)) $timeline = 'Flexible';
    if ($timeline === null && !empty($context['timeline'])) $timeline = (string)$context['timeline'];

    $entities = [];
    if (preg_match('/\b(\d{1,2})\s*(?:bhk|bedroom|bedrooms)\b/i', $text, $m)) $entities['bedrooms'] = (int)$m[1];
    if (preg_match('/\b(\d{2,6})\s*(?:sq\.?\s*ft|sqft|square feet)\b/i', $text, $m)) $entities['area_sqft'] = (int)$m[1];
    if (preg_match('/\b(\d{1,4})\s*(?:guests|people|persons)\b/i', $text, $m)) $entities['guest_count'] = (int)$m[1];
    if (preg_match('/\b(\d{1,2})\s*(?:year old|years old|yr old)\b/i', $text, $m)) $entities['age_years'] = (int)$m[1];
    if (preg_match('/\b(plot|land)\s*(?:of\s*)?(\d{2,4})\s*(?:sq\.?\s*yd|square yards|yards|yard)\b/i', $text, $m)) $entities['plot_area_sqyd'] = (int)$m[2];

    if (!empty($context['entities']) && is_array($context['entities'])) $entities = array_merge($context['entities'], $entities);

    $journey = null;
    if (in_array('property', $active, true) && in_array('home', $active, true)) $journey = ['id'=>'buy_and_build','label'=>'Property to home project','steps'=>['Property shortlist and affordability','Locality and due-diligence checklist','Architect and floor-plan planning','Construction budget and BOQ','Materials, interiors and solar planning']];
    elseif (in_array('events', $active, true) && (in_array('food', $active, true) || in_array('beauty', $active, true) || in_array('creators', $active, true))) $journey = ['id'=>'event_planning','label'=>'Event planning journey','steps'=>['Event scope and guest estimate','Budget and venue planning','Food, decor and service planning','Photography and creator requirements']];
    elseif (in_array('digital', $active, true) && in_array('creators', $active, true)) $journey = ['id'=>'business_growth','label'=>'Business growth journey','steps'=>['Business goal and audience','Website and discoverability','Content and creator campaigns','Enquiry and conversion measurement']];

    $toolMap = [
        'property' => [['id'=>'home_loan_emi','label'=>'Home loan EMI calculator'],['id'=>'rent_vs_buy','label'=>'Rent vs buy planner'],['id'=>'property_affordability','label'=>'Property affordability planner']],
        'home' => [['id'=>'construction_budget','label'=>'Construction cost planner'],['id'=>'interior_budget','label'=>'Interior budget planner'],['id'=>'solar_savings','label'=>'Solar savings estimator']],
        'fitness' => [['id'=>'fitness_membership','label'=>'Fitness membership comparison'],['id'=>'class_finder','label'=>'Class and trainer planner']],
        'food' => [['id'=>'catering_estimator','label'=>'Catering quantity and budget planner'],['id'=>'cake_servings','label'=>'Cake servings calculator']],
        'events' => [['id'=>'wedding_budget','label'=>'Wedding and event budget planner'],['id'=>'guest_estimator','label'=>'Guest and catering estimator']],
        'beauty' => [['id'=>'beauty_budget','label'=>'Beauty occasion budget planner'],['id'=>'makeup_package_comparison','label'=>'Makeup package comparison']],
        'kids' => [['id'=>'kids_activity_budget','label'=>'Kids activity budget planner'],['id'=>'class_finder','label'=>'Class and tuition comparison']],
        'digital' => [['id'=>'marketing_budget','label'=>'Marketing budget planner'],['id'=>'website_estimator','label'=>'Website project estimator']],
        'creators' => [['id'=>'creator_rate_estimator','label'=>'Creator rate estimator'],['id'=>'campaign_planner','label'=>'Creator campaign planner']],
    ];
    $recommendedTools = [];
    foreach (array_slice($active, 0, 3) as $id) foreach (($toolMap[$id] ?? []) as $tool) $recommendedTools[$tool['id']] = $tool;
    $recommendedTools = array_slice(array_values($recommendedTools), 0, 6);

    $service = null;
    foreach (array_slice($active, 0, 2) as $id) {
        foreach ($catalog[$id]['services'] as $candidate) if (jp_intent_match_term($text, $candidate)) { $service = $candidate; break 2; }
    }
    $question = null;
    if ($primary === null) $question = 'Which part of life or work does this relate to? Try describing the outcome you want.';
    elseif (count($active) > 1 && $confidence < 0.64) $question = 'Which of these is the main thing you want to solve first?';
    elseif (preg_match('/\b(near me|nearby|close to me|in my area)\b/i', $text) && $locality === null) $question = 'Which Jaipur locality should I use as your reference point?';
    elseif ($intentType === 'exploratory' && !preg_match('/\b(learn|understand|research|explore|ideas|options)\b/i', $text)) $question = 'Are you mainly researching, comparing options or ready to take the next step?';

    $categoryResults = [];
    foreach (array_slice($active, 0, 4) as $id) {
        $categoryResults[] = ['id'=>$id,'label'=>$catalog[$id]['label'],'matched_terms'=>array_slice($matched[$id],0,5),'relevance'=>round(($scores[$id] / max(1,$scores[$primary])) * 100)];
    }

    return [
        'version'=>'1.0',
        'query_understood'=> $primary !== null,
        'primary_category'=>$primary,
        'categories'=>$categoryResults,
        'service'=>$service,
        'intent_type'=>$intentType,
        'readiness'=>$readiness,
        'confidence'=>round($confidence,2),
        'entities'=>$entities,
        'context'=>['locality'=>$locality,'budget'=>$budgetLabel,'timeline'=>$timeline],
        'journey'=>$journey,
        'recommended_tools'=>$recommendedTools,
        'clarifying_question'=>$question,
        'contextual_follow_up'=>$isFollowUp && !empty($context['categories']) && !array_filter($scores),
        'coverage'=>['status'=>'not_checked','message'=>'Provider coverage is not yet connected to this search. No provider availability is implied.'],
        'privacy'=>['raw_query_stored'=>false,'contact_details_requested'=>false,'analytics'=>'Aggregated intent signals only']
    ];
}

function jp_intent_record(array $analysis): void {
    $event = [
        'at'=>date(DATE_ATOM),
        'categories'=>array_values(array_map(static fn(array $item): string => (string)$item['id'], $analysis['categories'] ?? [])),
        'primary_category'=>$analysis['primary_category'] ?? null,
        'intent_type'=>(string)($analysis['intent_type'] ?? 'unknown'),
        'readiness'=>(string)($analysis['readiness'] ?? 'researching'),
        'locality'=>$analysis['context']['locality'] ?? null,
        'budget_band'=>isset($analysis['context']['budget']) ? jp_intent_budget_band((string)$analysis['context']['budget']) : null,
        'timeline'=>$analysis['context']['timeline'] ?? null,
        'confidence'=>(float)($analysis['confidence'] ?? 0),
        'journey'=>$analysis['journey']['id'] ?? null
    ];
    jp_store_mutate('intent_events', static function(array &$rows) use ($event): void {
        array_unshift($rows, $event);
        $cutoff = time() - 90 * 86400;
        $rows = array_values(array_filter($rows, static fn(array $row): bool => (strtotime((string)($row['at'] ?? '')) ?: 0) >= $cutoff));
        $rows = array_slice($rows, 0, 10000);
    });
}

function jp_intent_budget_band(string $label): string {
    $value = (float)preg_replace('/[^0-9.]/', '', $label);
    if (str_contains(strtolower($label), 'crore')) $value *= 10000000;
    elseif (str_contains(strtolower($label), 'lakh')) $value *= 100000;
    if ($value <= 0) return 'unspecified';
    if ($value < 50000) return 'under_50k';
    if ($value < 200000) return '50k_2l';
    if ($value < 1000000) return '2l_10l';
    if ($value < 5000000) return '10l_50l';
    return '50l_plus';
}
