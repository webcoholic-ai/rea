# JaipurPulse — Intelligence System Product Blueprint

## Product position
JaipurPulse is a local decision-intelligence and demand-conversion system, not a directory, classifieds portal or lead marketplace.

- Consumer promise: understand a problem, make a better decision, plan the work and take the next step.
- Vendor promise: understand local demand, reduce wasted marketing spend, respond to better-qualified opportunities and improve conversion.
- Platform promise: turn useful interactions into permissioned, explainable demand intelligence and measurable commercial outcomes.

The operating loop is: **Understand intent → Help the user → Capture useful signals → Qualify the requirement → Match the right provider → Measure the outcome.**

## 1. Consumer experience: task completion, not browsing
1. Ask: natural-language search and category journeys.
2. Clarify: ask only questions that change the answer, estimate or provider fit.
3. Help: show calculations, options, trade-offs, checklists, risks and assumptions.
4. Prepare: generate a structured project brief and questions to ask providers.
5. Act: offer guidance, save/share a plan, callback, quote or shortlist.
6. Learn: optionally record outcomes; use aggregated, de-identified signals to improve tools.

No phone number or login for ordinary tools. Show a useful result before any conversion CTA. Never make a calculator a disguised phone-number gate. Distinguish user-confirmed facts from assumptions and inferred signals. Do not present estimates as local quotes. Cite and date local data. Do not request exact locality unless it changes the result or matching.

## 2. Revenue-led category and utility roadmap

JaipurPulse has nine commercial verticals. Property is the primary revenue engine; Home Construction, Interiors and Improvement is the second. Core consumer calculators and utilities remain free.

| Vertical | Core subcategories | Intentful free consumer tools |
|---|---|---|
| Property, Plots, Villas & Investment | Plots, villas, houses, apartments, builder floors, new projects, resale, rentals, commercial property, farmhouses, industrial property, builders, brokers, property management, home-loan support | Plot affordability, home EMI, rent-vs-buy, investment yield, locality comparison, plot-size/construction potential, buyer readiness, site-visit and due-diligence checklists |
| Home Construction, Interiors & Improvement | Architects, turnkey construction, civil contractors, interiors, modular kitchens, wardrobes, tiles, marble, sanitaryware, flooring, paint, doors/windows, glass, lighting, solar, lifts, HVAC, automation, waterproofing, materials and maintenance | Construction budget, BOQ checklist, room-wise interiors, kitchen estimator, tile/paint quantities, solar sizing/payback, lift feasibility, quote and contractor comparison |
| Health, Fitness & Wellness (non-clinical) | Gyms, yoga, personal trainers, sports academies, physiotherapy, mobility, Pilates, wellness classes | Gym cost comparison, trainer package planner, class finder, fitness budget, schedule comparison; no diagnosis or medical treatment |
| Food, Home Bakers & Cloud Kitchens | Home bakers, custom cakes, home chefs, tiffin, cloud kitchens, restaurants, caterers, specialty foods | Cake serving estimator, party food quantity, catering per-guest budget, tiffin cost, menu/package comparison |
| Events, Weddings & Celebrations | Planners, venues, decorators, photographers, videographers, caterers, DJs, entertainers, makeup, mehendi, rentals, invitations, gifting, logistics | Wedding budget, guest/food estimator, venue capacity, decor budget, photography packages, event checklist and vendor brief |
| Beauty, Grooming & Personal Care | Salons, barbers, bridal/party makeup, hair, nails, mehendi, spas, home beauty, styling | Bridal beauty budget, package comparison, at-home vs salon cost, portfolio/style brief, appointment request |
| Kids, Education & Learning | Tuition, coaching, preschool, daycare, coding, robotics, dance, music, art, sports, camps and activities | Class finder, tuition budget, schedule planner, activity cost, coaching comparison and trial-class request |
| Digital, IT & Business Services | Website/ecommerce, apps, software, AI automation, cloud, IT support, SEO, digital marketing, social media, branding, design, printing | Website project estimator, marketing budget/CAC, ad-spend leakage, SEO readiness, CRM readiness, agency scope comparison |
| Creators, Influencers & Content Partners | Micro-influencers, UGC, local pages, reel makers, photographers, videographers, editors, campaign promoters | Creator rate estimator, media-kit builder, campaign brief, deliverable/usage-rights calculator, referral tracker and earnings ledger |

Every category and subcategory should have a tool or utility only where it materially helps a consumer make a decision. Do not create meaningless calculators for every taxonomy leaf. Each tool must produce a useful result before asking for contact details.

### Build order
1. Property: plot affordability, home affordability/EMI, locality comparison, investment yield sensitivity, buyer brief.
2. Home construction: construction budget, interior budget, modular kitchen estimator, BOQ checklist, solar savings, lift feasibility.
3. Events and food: wedding/event budget, guest/catering estimator, cake and home-baker order brief.
4. Fitness and beauty: gym/trainer comparison, class finder, bridal/beauty package comparison.
5. Kids/learning: class finder, fee/schedule comparison and activity planner.
6. Digital/IT and creators: marketing leakage/CAC, website budget, creator campaign and rate tools.

Core calculations must be deterministic, tested, bounded and versioned. Every estimate needs assumptions and a not-a-quotation disclaimer. Local rates require a source, review date and owner before being called Jaipur market data.

## 3. Smart forms: progressive qualification
A single generic form is not enough. Build versioned category schemas and progressive steps.

Common fields:
- Category, subcategory, task/problem and locality.
- Intent stage: exploring, estimating, comparing, ready to shortlist, ready to book, urgent.
- Decision window: now, 0–30 days, 1–3 months, 3–6 months, flexible.
- Budget band with not-decided and prefer-not-to-say options.
- Category-specific scope, preferences, constraints and site readiness.
- Decision role: decision-maker, joint decision, researching for someone else.
- Preferred next step: guidance, callback, quote, site visit or shortlist.
- Contact details only if follow-up is requested.
- Separate contact-consent and named-provider sharing-consent records.
- Source tool/page, attribution, schema version and timestamps.

Progression:
1. Understand the task without PII.
2. Ask category questions that materially improve the result.
3. Show a useful result and requirement summary.
4. Ask what help the user wants; if they only need the result, stop.
5. If follow-up is requested, collect minimum contact data and explicit contact consent.
6. Before provider introduction, identify the provider and obtain separate permission to share specified details.

Every field must carry provenance: user-provided, system-derived or founder-verified. Never silently infer budget, urgency, readiness or decision authority. Early-stage researchers are not bad leads; route them to useful education instead of sales contact.

### Requirement completeness rubric
Use an explainable operational checklist, not a hidden judgement about a person:
- Scope clarity: 0–3
- Service-location clarity: 0–2
- Timing clarity: 0–2
- Budget clarity: 0–2
- User-selected next-step commitment: 0–3
- Provider-fit completeness: 0–3

Expose dimensions and missing information. Do not use the score alone to determine access, pricing or eligibility.

## 4. Vendor intelligence product
Vendor experience must be a paid operating product, not merely a profile upsell.

Onboarding baseline: category, services, serviceable localities, capacity, minimum project fit, response hours, exclusions, seasonality, marketing channels, monthly spend bands, enquiry counts, qualified enquiries, visits, quotes, wins and average project-value bands. Permit ranges instead of demanding exact financial disclosure.

Vendor utilities:
1. Marketing spend leakage calculator including agency and creative costs.
2. Funnel diagnostic: enquiry-to-contact, contact-to-visit, visit-to-quote, quote-to-win.
3. Cost per qualified opportunity and customer acquisition calculator; distinguish raw CPL from qualified-opportunity cost and CAC.
4. Response-time and follow-up tracker.
5. Anonymous local demand pulse by category, locality, intent and time window, subject to cohort thresholds.
6. Service-area fit report.
7. Quote follow-up planner.
8. Campaign decision worksheet based on observed outcomes.
9. Monthly ROI report: qualified opportunities, response, consultations, quotes, vendor-reported wins/revenue and fees.

Do not promise guaranteed sales or guaranteed lower ad spend. Demonstrate better context, less out-of-area/out-of-scope waste, permissioned introductions, demand visibility and measurable funnel outcomes.

### Commercial model to validate
- Consumers use all core calculators, utilities, discovery and comparison journeys free.
- Primary vendor subscription hypothesis: ₹2,000–₹3,000/month for high-intent categories when JaipurPulse demonstrates relevant enquiries and measurable value.
- Subscription value includes vendor storefront, structured lead inbox, requirement context, response tracking, monthly funnel/ROI report and category-relevant intelligence.
- Optional add-ons: creator campaigns, content production, premium microsite/catalogue, managed marketing and additional service coverage.
- Low-ticket neighbourhood retailers may use free profiles, offers, catalogues and tracked campaigns; do not force a lead subscription where one converted customer cannot justify it.
- Qualified-opportunity or success fees may be tested separately with transparent written terms; avoid double charging the same transaction without explicit agreement.
- Never promise a fixed lead count, guaranteed sales, ROI or Meta-ad savings. Compare acquisition economics using vendor-provided baseline data. Never sell raw personal data.

## 5. Intelligence architecture and data model
Core domains:
- Intent: searches, tool starts/completions, category/locality choices, zero-result queries.
- Requirements: structured, user-confirmed briefs and schema versions.
- Decision support: calculators, explainers, checklists and comparisons.
- Qualification: completeness dimensions, missing information and user-selected next step.
- Matching: category, locality, scope, capacity, availability confirmation and verification.
- Consent: purpose-specific contact and named-provider sharing permission.
- Vendor intelligence: funnel events, self-reported spend/outcomes and response SLA.
- Content intelligence: aggregated questions and search gaps inform editorial briefs.
- Measurement: utility, completed briefs, follow-ups, accepted introductions, consultations, quotes and wins.

Suggested JSON stores for the flat-file pilot:
- intent_events: event type, pseudonymous session id, category, locality, tool/page, timestamp, non-PII properties.
- requirements: schema version, confirmed answers, field provenance, stage, source tool and selected next step.
- leads: contact/consent record linked to requirement id; keep PII separate from anonymous events.
- matches: requirement/provider ids, fit reasons, operator decision and status.
- provider_outcomes: response, consultation, quote, won/lost, optional vendor-reported value band and source.
- vendor_metrics: period, channel spend bands, funnel counts and self-reported outcomes.
- vendor_subscriptions: plan, status, entitlement and payment reference.
- tool_definitions: category, version, input schema, formula version, assumptions, sources and review date.
- audit: consent changes, exports, assignments and status transitions.

Use opaque IDs. Never put names, phones, emails, raw IP, free-text sensitive details or account data in intent events. Avoid session replay, keystroke capture and fingerprinting. Define retention, deletion and export workflows. JSON is for a low-volume founder pilot only; set monitoring and migration thresholds before concurrency/reporting demands outgrow it.

## 6. Explainable provider matching
A match should explain category fit, locality/service-radius fit, scope/minimum project fit, recently confirmed capacity, verification and response/outcome history with sample size. Do not disguise paid placement as quality. Label sponsorship. Keep matching decisions separate from commercial relationships. Never share a requirement without the user's specific permission.

## 7. Founder operating console
Work queues: new requirement briefs; clarification requests; consented follow-ups; provider-fit shortlist with reasons; awaiting user permission; introduced/awaiting response; consultation/quote/win/loss follow-up; vendor verification; vendor performance/renewal; demand gaps and content/tool opportunities.

Each record should expose the requirement brief, field provenance, consent state, source tool, category, locality, timing, budget band, missing fields, next action and audit history. Restrict and audit exports.

## 8. KPIs
Consumer utility: tool completion, result usefulness, brief completion, share/save, repeat use and time to useful answer.
Demand operations: follow-up request rate, brief completeness, provider-fit rate, consented introductions, SLA response, consultation/quote rate and user-reported resolution.
Vendor economics: cost per qualified opportunity, consultation and customer; quote-to-win; response time; vendor-reported ROI with provenance; renewal; invalid/duplicate/out-of-scope credits.
Platform economics: revenue per active vendor, category contribution margin, vendor acquisition/service cost, repeat demand and outcome-attribution coverage.

Always show denominator, time window and data source. Separate platform-observed facts, vendor self-reports and estimates.

## 9. Delivery roadmap
Phase 0: taxonomy, locality dictionary, event dictionary, consent/privacy/retention, versioned form schemas.
Phase 1: free deterministic tools for property plots/villas/investment and home construction/interiors/kitchen/solar/lifts; progressive category forms; optional structured brief; anonymous non-PII events.
Phase 2: founder requirement inbox, completeness view, manual provider fit, consent gate, introduction audit, outcome tracking and privacy-safe demand pulse.
Phase 3: vendor marketing/funnel calculators, baseline onboarding, monthly reports and paid pilots.
Phase 4: saved projects, evidence-based locality recommendations, optional AI clarification/summaries, role-based vendor portal, billing and database migration.

## 10. Non-negotiable acceptance criteria
- Useful tools work without phone number or login.
- Results explain assumptions and limitations.
- Category forms produce structured briefs, not just free text.
- Contact data is requested only for a user-selected follow-up.
- Provider sharing requires separate named-provider consent.
- Field provenance is visible; inferred values are not facts.
- Operators can see match reasons and missing information.
- No mass lead broadcast.
- Vendor reporting separates enquiries, qualified opportunities, consultations, quotes and wins.
- No fabricated search volumes, local prices, rankings, reviews, ROI or availability.
- No guaranteed sales or advertising savings.
- Admin, export and consent actions are audited.
- Privacy, retention, backup/restore and load tests pass before production.

## 11. Implementation boundary
This is the product and engineering blueprint, not a claim that these tools, dashboards, analytics stores, matching workflows or subscriptions are already live. The current app has a small calculator set, generic consumer lead capture, manual vendor management and JSON storage. Implement in testable increments and update the README and acceptance checklist as functionality ships.


## 12. Worldwide audience, Jaipur vendor network

The supply side is deliberately Jaipur-first; the demand side is not limited to Jaipur residents. A visitor may be an NRI, someone planning a wedding in Jaipur, a family buying or renovating a Jaipur property, a company sourcing local services, a person relocating, or a local resident. Do not imply every visitor is physically in Jaipur.

Every journey should distinguish:
- User's current country/city (optional and only when useful).
- Where the service or transaction is required (Jaipur locality).
- Whether the user is planning remotely or locally present.
- Whether decision-maker, payer and on-site contact are different people.

Build remote-planning workflows for property, interiors, weddings/events, construction, education and business services. Support time-zone-aware callback preferences later. The initial service promise remains Jaipur provider coverage; expand geography only after supply and verification operations are repeatable.

## 13. Validation layer: why users return instead of relying on social media

Instagram and other social channels are useful discovery surfaces, but a portfolio post is not independent proof of capability. JaipurPulse should become the structured validation layer users consult before shortlisting, paying an advance or signing a contract.

### A vendor trust record should separate claims from evidence
- Business identity: legal/trade name, operating address and contact channel; verification status and date.
- Service capability: categories, subcategories, scope boundaries, serviceable localities and capacity.
- Work evidence: dated project examples, scope, location at an appropriately coarse level, before/after media with owner permission, and whether work was independently checked.
- Credentials: applicable registrations, licences, insurance or certifications, issuer, identifier where safe, expiry and verification method. Request only what is relevant to that trade.
- Customer evidence: permissioned references, completed-work confirmations, structured feedback and complaint resolution. Label self-submitted testimonials versus independently confirmed references.
- Commercial clarity: scope inclusions/exclusions, quote validity, payment milestones, warranty/after-sales terms and cancellation conditions where supplied.
- Responsiveness: measured response time and appointment/quote follow-through, with sample size and time window.
- Platform record: last-reviewed date, what was checked, by whom and what remains unverified.

### Trust labels must be precise
Use distinct statuses such as identity checked, contact confirmed, credential checked, project evidence submitted, reference confirmed and platform reviewed. Each status must state exactly what was checked and when. Never use a vague "100% verified" badge. A checked identity is not a guarantee of workmanship, solvency, safety or future performance.

### Consumer validation journey
1. Enter a provider name, social handle, website, phone or service requirement.
2. Resolve business identity carefully; show possible duplicates rather than merging uncertain records.
3. Review evidence, service fit, limitations, recent activity and unresolved questions.
4. Compare providers against the user's own criteria, not a paid ranking.
5. Generate a due-diligence checklist and questions to ask.
6. Request an introduction only when ready, with named-provider consent.
7. Optionally report the outcome or flag evidence for review.

### Validation product and monetisation
- Free public validation summary for core facts and trust status, to build consumer habit and search visibility.
- Paid vendor evidence-management workspace: collect/update credentials, project evidence, references, service coverage and response metrics.
- Paid conversion tools: quote templates, enquiry pipeline, follow-up and monthly performance.
- Paid qualified introductions and disclosed success fees under written terms.
- Optional independent site/document checks only through clearly described processes and competent third parties; never sell a verification label that has not been earned.

Do not sell favourable reviews, ratings, verification outcomes or ranking position. Vendors may pay for workflow and evidence management, not for a better trust score. Sponsorship must be separately labelled and must not alter validation findings.

### Validation safeguards
Obtain permission for customer references, project photos and personal data. Redact sensitive documents and publish only necessary fields. Provide a correction/dispute process, evidence expiry/re-review dates and an appeal path. Clearly distinguish allegations, unresolved complaints and substantiated findings; do not publish unreviewed accusations. Obtain legal review of defamation, consumer-protection, privacy and sector-specific verification obligations before launch.

## 14. Six-month commercial target: ₹10–20 lakh monthly revenue

This is an aggressive operating target, not a forecast or guarantee. Define whether the goal is gross billed revenue, net revenue after credits/refunds, or collected cash. Track all three. Do not call one-time success fees recurring MRR.

### Illustrative monthly revenue mixes (not pricing commitments)

| Revenue stream | Base target mix | Stretch target mix |
|---|---:|---:|
| Vendor intelligence subscriptions | 60 vendors × ₹5,000 = ₹3.0L | 100 vendors × ₹5,000 = ₹5.0L |
| Accepted, consented qualified opportunities | 150 × ₹2,000 = ₹3.0L | 250 × ₹2,000 = ₹5.0L |
| Growth/marketing operations retainers | 6 × ₹50,000 = ₹3.0L | 10 × ₹50,000 = ₹5.0L |
| Contracted success fees on verified vendor-reported collections | 10 × ₹30,000 = ₹3.0L | 10 × ₹50,000 = ₹5.0L |
| **Illustrative monthly total** | **₹12.0L** | **₹20.0L** |

These are arithmetic scenarios only. Actual prices, lead acceptance, vendor capacity, conversion rates, project values, collections and legal/tax treatment must be validated. Do not count a lead fee and success fee on the same transaction unless the vendor agreement explicitly permits it and customer/vendor value is clear. Define credits for duplicate, unreachable, non-consented or out-of-scope opportunities. Count success fees only on collected eligible revenue, not verbal promises or unsigned quotations.

### Six-month execution gates

- **Month 1 — prove pain and willingness to pay:** Interview 30–40 Jaipur vendors across 4–5 high-value verticals. Audit their existing lead funnel and marketing spend. Recruit 10 design partners. Build vendor baseline calculators and the validation-record prototype. Secure at least 5 paid pilots before expanding the feature set.
- **Month 2 — prove consumer utility:** Launch the first 5 category journeys and structured briefs. Publish a small, high-quality set of evidence-backed validation pages. Target 20–30 paying vendors/design partners cumulatively and review every introduction manually.
- **Month 3 — prove lead economics:** Track acceptance, response, consultation, quote and won outcomes by category. Introduce transparent qualified-opportunity pricing only where vendors confirm value. Target 30–40 paying vendors and first repeat purchases.
- **Month 4 — build repeatability:** Add vendor evidence workspace, monthly ROI reports, quote follow-up and category/locality demand pulse. Target 40–60 paying vendors, documented case studies and repeatable onboarding.
- **Month 5 — scale the best verticals:** Expand categories with proven consumer demand, vendor response and contribution margin. Target 60–80 paying vendors; stop or pause verticals with poor fulfilment or weak economics.
- **Month 6 — target ₹10–20L monthly collected/billed revenue:** Aim for the base-case mix first; treat the stretch mix as upside. Require positive contribution margin by vertical, auditable consent, repeat vendor retention and enough operator capacity before increasing lead volume.

### Weekly commercial dashboard
Track vendor pipeline, paid conversion, active paying vendors, average revenue per vendor, subscription retention, accepted opportunity volume, credit/refund rate, response SLA, consultation rate, quote rate, win rate, collected success fees, gross/net/collected revenue, fulfilment cost and founder hours per outcome. A growing top-line with poor fulfilment or negative contribution margin is not success.

### Focus rule
Build all nine commercial verticals as first-class consumer entry points from the start, each with category/subcategory data, at least one useful free tool, a category-specific smart form, structured requirement capture, consent-controlled provider matching and funnel analytics. Depth can vary: Property and Home Construction receive the richest high-value calculators and workflows first, while Fitness, Food, Events, Beauty, Kids/Learning, Digital/IT and Creators each receive a minimum complete useful journey. Do not confuse a visible category page with a launched vertical: each vertical must meet the acceptance criteria in ALL-VERTICALS-TRAFFIC-AND-REVENUE-PLAN.md. Start with Mansarovar supply and creator coverage, and expand micro-markets based on measured demand and fulfilment.
