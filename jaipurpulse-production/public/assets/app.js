(() => {
  const $ = (s) => document.querySelector(s);
  const params = new URLSearchParams(window.location.search);
  const attribution = {utm_source:params.get('utm_source')||'',utm_medium:params.get('utm_medium')||'',utm_campaign:params.get('utm_campaign')||'',utm_term:params.get('utm_term')||'',utm_content:params.get('utm_content')||'',landing_path:window.location.pathname,referrer_host:(()=>{try{return document.referrer?new URL(document.referrer).hostname:'';}catch{return '';}})()};
  document.querySelectorAll('form[action="/lead"],form[action="/business-interest"]').forEach(form=>Object.entries(attribution).forEach(([key,value])=>{const input=document.createElement('input');input.type='hidden';input.name=key;input.value=String(value).slice(0,180);form.append(input);}));
  const formatINR = (n) => new Intl.NumberFormat('en-IN',{style:'currency',currency:'INR',maximumFractionDigits:0}).format(Number.isFinite(n)?n:0);
  const tabs = document.querySelectorAll('.tool-tab');
  const fields = $('#calc-fields');
  if (tabs.length && fields) {
    const tools = {
      interior:{title:'Plan your interior budget',desc:'Start with your home size and finish level.',html:'<label>Home configuration<select id="home-config"><option>2 BHK</option><option selected>3 BHK</option><option>4 BHK</option><option>Villa</option></select></label><div class="field-row"><label>Approx. area (sq. ft.)<input id="home-area" type="number" min="300" max="10000" value="1500"></label><label>Finish level<select id="finish-level"><option value="basic">Essential</option><option value="standard" selected>Comfort</option><option value="premium">Premium</option></select></label></div>',calc:()=>{const area=Math.max(300,Math.min(10000,Number($('#home-area')?.value)||1500));const f={basic:900,standard:1300,premium:1900}[$('#finish-level')?.value||'standard'];return {value:formatINR(area*f*.8)+' – '+formatINR(area*f*1.25),caption:'Indicative planning range',note:'Illustrative range only. Actual quotes depend on scope, materials, site conditions and provider terms.'};}},
      solar:{title:'Explore rooftop solar savings',desc:'Estimate a possible bill offset from your monthly electricity bill.',html:'<label>Monthly electricity bill (₹)<input id="solar-bill" type="number" min="0" value="3500"></label><label>Roof suitability<select id="roof"><option>Needs assessment</option><option>Mostly unshaded</option><option>Partially shaded</option></select></label>',calc:()=>({value:formatINR(Math.max(0,Number($('#solar-bill')?.value)||0)*12*.55)+'/year',caption:'Illustrative annual bill offset',note:'Assumes a 55% offset for planning only. Actual output depends on roof, system size, tariff, usage and applicable subsidy rules.'})},
      emi:{title:'Understand your home loan EMI',desc:'Estimate monthly repayment using principal, rate and tenure.',html:'<label>Loan amount (₹)<input id="loan" type="number" min="100000" value="5000000"></label><div class="field-row"><label>Annual interest (%)<input id="rate" type="number" min="0" max="30" step=".1" value="8.5"></label><label>Tenure (years)<input id="tenure" type="number" min="1" max="40" value="20"></label></div>',calc:()=>{const p=Math.max(0,Number($('#loan')?.value)||0),r=Math.max(0,Number($('#rate')?.value)||0)/1200,n=Math.max(1,Number($('#tenure')?.value)||20)*12;const emi=r===0?p/n:p*r*Math.pow(1+r,n)/(Math.pow(1+r,n)-1);return {value:formatINR(emi)+'/month',caption:'Estimated monthly EMI',note:'Excludes processing fees, insurance, rate resets and lender-specific terms. Not a loan offer.'};}},
      marketing:{title:'Check your marketing costs',desc:'Understand cost per enquiry and cost per acquired customer.',html:'<div class="field-row"><label>Monthly marketing spend (₹)<input id="spend" type="number" min="0" value="60000"></label><label>Monthly enquiries<input id="enquiries" type="number" min="0" value="40"></label></div><label>Customers acquired<input id="customers" type="number" min="0" value="2"></label>',calc:()=>{const spend=Math.max(0,Number($('#spend')?.value)||0),leads=Math.max(0,Number($('#enquiries')?.value)||0),customers=Math.max(0,Number($('#customers')?.value)||0);const cpl=leads?formatINR(spend/leads):'—';return {value:customers?formatINR(spend/customers):'Add customer count',caption:'Cost per customer · cost per enquiry: '+cpl,note:'Marketing spend divided by reported outcomes. Include agency fees, creative production, sales costs and refunds for a fuller CAC calculation.'};}}
    };
    let active='interior';
    function render(){
      const t=tools[active];$('#calc-title').textContent=t.title;$('#calc-description').textContent=t.desc;fields.innerHTML=t.html;
      const result=t.calc();$('#estimate-value').textContent=result.value;$('#estimate-caption').textContent=result.caption;$('#estimate-note').textContent=result.note;
    }
    tabs.forEach(btn=>btn.addEventListener('click',()=>{tabs.forEach(t=>t.classList.toggle('active',t===btn));active=btn.dataset.tool;$('#calc-label').textContent='FREE TOOL / 0'+(Array.from(tabs).indexOf(btn)+1);render();}));
    fields.addEventListener('input',()=>{const r=tools[active].calc();$('#estimate-value').textContent=r.value;$('#estimate-caption').textContent=r.caption;$('#estimate-note').textContent=r.note;});
    render();
  }
  const search=$('#site-search');
  const intentPanel=$('#intent-results');
  const intentContent=$('#intent-result-content');
  const intentInput=$('#search-query');
  const intentToken=$('#intent-csrf');
  const escapeHtml=(value)=>String(value??'').replace(/[&<>"']/g,ch=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
  const toolRoutes={interior_budget:'interior',solar_savings:'solar',home_loan_emi:'emi',marketing_budget:'marketing',construction_budget:'interior'};
  function renderIntent(data){
    if(!intentPanel||!intentContent)return;
    const categories=(data.categories||[]).map(c=>'<span class="intent-chip">'+escapeHtml(c.label)+'</span>').join('');
    const context=data.context||{};
    const contextItems=[context.locality,context.budget,context.timeline].filter(Boolean);
    const entities=data.entities||{};
    const entityLabels=[];
    if(entities.bedrooms)entityLabels.push(entities.bedrooms+' bedrooms');
    if(entities.area_sqft)entityLabels.push(Number(entities.area_sqft).toLocaleString('en-IN')+' sq ft');
    if(entities.plot_area_sqyd)entityLabels.push(entities.plot_area_sqyd+' sq yd plot');
    if(entities.guest_count)entityLabels.push(entities.guest_count+' guests');
    const journey=data.journey;
    const journeyHtml=journey?'<div class="intent-journey"><b>'+escapeHtml(journey.label)+'</b><ol>'+journey.steps.map(x=>'<li>'+escapeHtml(x)+'</li>').join('')+'</ol></div>':'';
    const tools=(data.recommended_tools||[]).map(t=>{
      const route=toolRoutes[t.id]||'';
      return '<button type="button" class="intent-tool" '+(route?'data-open-tool="'+route+'"':'data-tool-planned="1"')+'><span>'+escapeHtml(t.label)+'</span><small>'+(route?'Open utility →':'Planned utility')+'</small></button>';
    }).join('');
    const question=data.clarifying_question?'<div class="intent-question"><b>One useful question</b><p>'+escapeHtml(data.clarifying_question)+'</p><small>Reply in the search box above; your search context is kept for this session.</small></div>':'';
    const primary=(data.categories||[])[0];
    const confidence=Math.round((Number(data.confidence)||0)*100);
    intentContent.innerHTML=
      '<div class="intent-summary"><h3>'+(data.query_understood?'Here is what we understood':'Let us narrow that down')+'</h3><p>'+(primary?'Your main area is <b>'+escapeHtml(primary.label)+'</b>. We also found these connected needs:':'We could not confidently map this to a supported category yet.')+'</p><div class="intent-chips">'+categories+'</div></div>'+
      (contextItems.length||entityLabels.length?'<div class="intent-context"><b>Context detected</b><div class="intent-chips">'+contextItems.concat(entityLabels).map(x=>'<span class="intent-context-chip">'+escapeHtml(x)+'</span>').join('')+'</div></div>':'')+
      '<div class="intent-meta"><span>'+escapeHtml(String(data.intent_type||'exploratory').replace(/_/g,' '))+'</span><span>'+escapeHtml(String(data.readiness||'researching').replace(/_/g,' '))+'</span><span>'+confidence+'% classification confidence</span></div>'+
      journeyHtml+
      (tools?'<div class="intent-tools"><b>Useful next steps</b><div class="intent-tool-grid">'+tools+'</div></div>':'')+
      question+
      '<div class="intent-coverage"><b>Provider availability</b><p>'+escapeHtml(data.coverage?.message||'No live provider availability is connected to this search yet.')+'</p></div>'+
      '<p class="intent-privacy">Your raw search text is not stored in intent analytics. No contact details are requested.</p>';
    intentPanel.hidden=false;
  }
  if(search) search.addEventListener('submit',async e=>{
    e.preventDefault();
    const query=(intentInput?.value||'').trim();
    if(!query||!intentContent)return;
    const button=search.querySelector('button[type="submit"]');
    const original=button?.textContent||'Understand →';
    if(button){button.disabled=true;button.textContent='Understanding…';}
    intentPanel.hidden=false;
    intentContent.innerHTML='<p class="intent-loading">Understanding your requirement and connected needs…</p>';
    try{
      const response=await fetch('/intent-search',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':intentToken?.value||''},body:JSON.stringify({query}),credentials:'same-origin'});
      const payload=await response.json();
      if(!response.ok||!payload.ok)throw new Error(payload.error||'Search could not be processed.');
      renderIntent(payload.analysis);
      intentPanel.scrollIntoView({behavior:'smooth',block:'nearest'});
    }catch(error){
      intentContent.innerHTML='<div class="intent-question"><b>Search unavailable</b><p>'+escapeHtml(error.message||'Please try again.')+'</p></div>';
      intentPanel.hidden=false;
    }finally{
      if(button){button.disabled=false;button.textContent=original;}
    }
  });
  document.querySelectorAll('[data-intent-example]').forEach(button=>button.addEventListener('click',()=>{
    if(intentInput){intentInput.value=button.dataset.intentExample||'';search?.requestSubmit();}
  }));
  $('#intent-close')?.addEventListener('click',()=>{if(intentPanel)intentPanel.hidden=true;});
  intentContent?.addEventListener('click',event=>{
    const button=event.target.closest('[data-open-tool]');
    if(button){
      const tab=document.querySelector('.tool-tab[data-tool="'+button.dataset.openTool+'"]');
      if(tab){tab.click();document.querySelector('#tools')?.scrollIntoView({behavior:'smooth'});}
      else document.querySelector('#tools')?.scrollIntoView({behavior:'smooth'});
    }
  });
  document.querySelectorAll('form.confirm-delete').forEach(form=>form.addEventListener('submit',e=>{if(!window.confirm('Permanently delete this enquiry and its personal data?'))e.preventDefault();}));
  document.querySelectorAll('form').forEach(form=>form.addEventListener('submit',e=>{const submit=form.querySelector('button[type="submit"]');if(submit){submit.disabled=true;submit.dataset.label=submit.textContent;submit.textContent='Submitting…';}}));
  document.querySelectorAll('form[onsubmit]').forEach(form=>form.removeAttribute('onsubmit'));
})();