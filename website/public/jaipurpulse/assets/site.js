const $ = (selector) => document.querySelector(selector);
const money = (value) => new Intl.NumberFormat("en-IN", {style:"currency",currency:"INR",maximumFractionDigits:0}).format(value);
$("#year").textContent = new Date().getFullYear();
$("#calculator-panel").addEventListener("input", (event) => { if (activeTool === "interior" && ["home-area", "finish-level"].includes(event.target.id)) calculateInterior(); });
$("#calculator-panel").addEventListener("change", (event) => { if (activeTool === "interior" && ["home-area", "finish-level"].includes(event.target.id)) calculateInterior(); });

const toolContent = {
  interior:{title:"Plan your interior budget",description:"Start with your home size and the finish level you have in mind.",label:"FREE TOOL / 01",status:"Instant estimate"},
  solar:{title:"Explore rooftop solar savings",description:"A simple indicative estimate using your monthly electricity bill.",label:"FREE TOOL / 02",status:"Illustrative savings"},
  emi:{title:"Understand your home loan EMI",description:"Estimate a monthly repayment using loan amount, rate and tenure.",label:"FREE TOOL / 03",status:"Repayment estimate"},
  marketing:{title:"Check your marketing costs",description:"See cost per enquiry and cost per customer from your current spend.",label:"FREE TOOL / 04",status:"Acquisition check"}
};
let activeTool="interior";
function renderTool(){
 const tool=toolContent[activeTool];
 $("#calc-title").textContent=tool.title;$("#calc-description").textContent=tool.description;
 $(".calc-label").textContent=tool.label;$(".calc-status").textContent=tool.status;
 const panel=$("#calculator-panel");
 panel.querySelectorAll(".tool-specific").forEach(el=>el.remove());
 if(activeTool==="interior"){
  panel.innerHTML=panel.innerHTML;
  $("#home-config").closest("label").style.display="block";
  $("#home-area").closest("label").style.display="block";
  $("#finish-level").closest("label").style.display="block";
  $(".field-row").style.display="grid";$(".estimate-result").style.display="flex";
  calculateInterior();
 }else{
  $(".field-row").style.display="none";$(".estimate-result").style.display="flex";
  const old=panel.querySelector(".dynamic-fields");if(old)old.remove();
  const fields=document.createElement("div");fields.className="dynamic-fields";
  if(activeTool==="solar"){
   fields.innerHTML='<label>Monthly electricity bill (₹)<input id="solar-bill" type="number" min="0" value="3500"></label><label>Available roof area<select id="roof"><option value="small">Up to 500 sq. ft.</option><option value="medium" selected>500–1,000 sq. ft.</option><option value="large">Above 1,000 sq. ft.</option></select></label>';
  }else if(activeTool==="emi"){
   fields.innerHTML='<label>Loan amount (₹)<input id="loan" type="number" min="100000" value="5000000"></label><div class="field-row"><label>Annual interest (%)<input id="rate" type="number" min="0" max="30" step=".1" value="8.5"></label><label>Tenure (years)<input id="tenure" type="number" min="1" max="40" value="20"></label></div>';
  }else{
   fields.innerHTML='<div class="field-row"><label>Monthly marketing spend (₹)<input id="spend" type="number" min="0" value="60000"></label><label>Monthly enquiries<input id="enquiries" type="number" min="0" value="40"></label></div><label>Customers acquired<input id="customers" type="number" min="0" value="2"></label>';
  }
  $("#calc-description").after(fields);
  $(".estimate-result").querySelector("small").textContent=activeTool==="solar"?"Potential annual bill offset (illustrative)":activeTool==="emi"?"Estimated monthly EMI":"Cost per acquired customer";
  calculateDynamic();
  fields.addEventListener("input",calculateDynamic);fields.addEventListener("change",calculateDynamic);
 }
}
function calculateInterior(){
 const area=Math.max(0,Number($("#home-area").value)||0);
 const factor={basic:900,standard:1300,premium:1900}[$("#finish-level").value]||1300;
 const low=area*factor*.8,high=area*factor*1.25;
 $("#estimate-value").textContent=money(low)+" – "+money(high);
}
function calculateDynamic(){
 let result=0,caption="";
 if(activeTool==="solar"){
  const bill=Math.max(0,Number($("#solar-bill").value)||0);
  const annual=bill*12*.55;result=annual;caption="Potential annual bill offset";
 }else if(activeTool==="emi"){
  const principal=Math.max(0,Number($("#loan").value)||0),rate=(Number($("#rate").value)||0)/1200,n=(Number($("#tenure").value)||0)*12;
  result=rate===0?(n?principal/n:0):(n?principal*rate*Math.pow(1+rate,n)/(Math.pow(1+rate,n)-1):0);caption="Estimated monthly EMI";
 }else{
  const spend=Math.max(0,Number($("#spend").value)||0),customers=Math.max(0,Number($("#customers").value)||0);
  result=customers?spend/customers:0;caption=customers?"Cost per acquired customer":"Add a customer count to calculate CAC";
 }
 $(".estimate-result small").textContent=caption;
 $("#estimate-value").textContent=activeTool==="emi"?money(result)+"/mo":money(result)+(activeTool==="solar"?"/yr":"");
 const note=activeTool==="solar"?"Illustrative 55% annual bill offset assumption; actual output depends on roof, system size, tariff and usage.":activeTool==="emi"?"Estimate excludes fees, insurance and lender-specific terms.": "Marketing spend divided by customers acquired. Include agency fees and production costs for a fuller view.";
 $(".fine-print").textContent=note;
}
document.querySelectorAll(".tool-tab").forEach(button=>button.addEventListener("click",()=>{
 document.querySelectorAll(".tool-tab").forEach(item=>item.classList.toggle("active",item===button));
 activeTool=button.dataset.tool;
 const panel=$("#calculator-panel");
 panel.innerHTML='<div class="calc-top"><span class="calc-label"></span><span class="calc-status"></span></div><h3 id="calc-title"></h3><p id="calc-description"></p><div class="field-row"><label>Home configuration<select id="home-config"><option>2 BHK</option><option selected>3 BHK</option><option>4 BHK</option><option>Villa</option></select></label><label>Approx. area (sq. ft.)<input id="home-area" type="number" min="300" max="10000" value="1500"></label></div><label>Finish level<select id="finish-level"><option value="basic">Essential</option><option value="standard" selected>Comfort</option><option value="premium">Premium</option></select></label><div class="estimate-result"><div><small>Indicative planning range</small><strong id="estimate-value"></strong></div><span tabindex="0">ⓘ<span class="tooltip">Indicative estimate only. Check all assumptions and obtain actual quotes.</span></span></div><p class="fine-print"></p>';
 renderTool();
}));
["home-area","finish-level"].forEach(id=>$("#"+id).addEventListener("input",calculateInterior));
$("#site-search").addEventListener("submit",event=>{
 event.preventDefault();
 const query=$("#search-query").value.trim();
 if(!query)return;
 const terms=query.toLowerCase();
 const target=/(business|marketing|agency|website|seo|it service)/.test(terms)?"#business":/(calculator|budget|solar|emi|interior|cost)/.test(terms)?"#tools":"#explore";
 location.hash=target;
});
$("#city-poll").addEventListener("submit",event=>{
 event.preventDefault();const answer=new FormData(event.currentTarget).get("poll");
 $("#poll-message").textContent=answer?"Thanks — your selection is visible in this prototype only. A live poll needs a backend and published privacy notice.":"Choose an option before submitting.";
});
$("#business-interest").addEventListener("submit",event=>{
 event.preventDefault();
 $("#business-message").textContent="Thanks. This prototype has validated your entries locally but has not sent them anywhere. Connect a backend before publishing this as a live registration form.";
});
renderTool();
