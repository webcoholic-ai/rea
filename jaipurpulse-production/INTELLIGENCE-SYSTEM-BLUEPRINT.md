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

## 2. Category tool and utility roadmap

| Category | Consumer tools | High-value qualification inputs | Useful outcome |
|---|---|---|---|
| Home interiors | Room-wise budget planner, scope builder, finish comparison, renovation checklist, timeline, quote comparison | Property type, BHK, area, possession, rooms, scope, finish, budget, locality, start window, BOQ/design readiness | Structured interior project brief |
| Modular kitchen | Layout planner, linear-foot estimator, material/hardware comparison, storage and appliance planner | Kitchen shape/dimensions, layout, material, hardware tier, appliances, budget, site readiness | Kitchen design/measurement brief |
| Solar | System-size estimator, bill-offset calculator, roof checklist, payback sensitivity, subsidy/approval checklist | Monthly units/bill, consumer category, roof type/area, shade, ownership permission, phase, sanctioned load if known | Site-survey brief |
| Property | EMI/affordability, rent-vs-buy, locality decision matrix, purchase-readiness and document checklists | Buy/rent/invest, property type, localities, budget, funding readiness, size, possession horizon, must-haves | Buyer/renter brief |
| Construction/renovation | Scope estimator, BOQ checklist, contractor comparison, milestone/payment planner | New build/renovation, plot/built-up area, floors, scope, drawings, approvals, materials, budget, start date | Project scope |
| Lift/elevator | Capacity/use-case guide, shaft feasibility, lifecycle-cost worksheet | Building type, floors/stops, new/retrofit, shaft dimensions, capacity, accessibility, backup, timeline | Technical site assessment |
| Events/weddings | Budget allocator, guest planner, venue capacity, vendor checklist, run-sheet | Event/date, guest count, venue status, locality, budget, services, style, decision stage | Event brief |
| Kids/education | Activity finder, age-stage planner, schedule planner, fee comparison | Age band (not exact DOB), goal, timing, locality/commute, budget, start date | Parent-authorized enquiry |
| Pets | Care schedule, boarding/daycare comparison, adoption preparation | Pet type/size band, service, dates, locality, essential care constraints | Service request |
| Lifestyle/home services | Maintenance calendar, service frequency planner, quote scope builder | Job, property type, issue/scope, frequency, urgency, access constraints, locality, budget | Specific service job |
| Professional services | Consultation readiness, scope/fee comparison, document checklist | Service, desired outcome, stage, complexity, preferred mode, budget, deadline | Scoped consultation |

### Build order
Wave 1: interior project planner; modular kitchen planner; solar system/savings estimator; construction scope builder; property affordability/locality tool; vendor marketing leakage calculator.
Wave 2: lift feasibility; wedding/event planner; home-maintenance planner; kids activity fit finder; pet-care planner.
Wave 3: saved projects, quote comparison, appointment preparation and outcome tracking.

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
- Free verified profile: facts and service coverage; no privileged lead access.
- Insights subscription: local demand and funnel tools.
- Qualified-opportunity fee: only for accepted, consented, category-fit introductions, with clear duplicate/invalid/out-of-scope credit policy.
- Growth partner: monthly operating review, campaign diagnosis and conversion coaching.
- Never sell raw personal data. Charge for intelligence, workflow and permissioned business opportunities. Validate willingness to pay with interviews and paid pilots before setting prices.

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
Phase 1: deterministic consumer tools for interiors, kitchen, solar, property and construction; progressive forms; optional structured brief; anonymous non-PII events.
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
