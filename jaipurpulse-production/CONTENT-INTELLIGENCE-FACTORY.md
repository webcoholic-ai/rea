# Micro-Level Search Intelligence & Content Factory

## Objective
Turn observed consumer demand into useful locality-specific content and measurable enquiries. JaipurPulse owns the demand signals, editorial decisions, publishing and lead pipeline. Vendors do not buy access to search data or run campaigns through this module.

This is an editorial intelligence system, not an auto-blogger. Never invent search volume, keyword difficulty, rankings, prices, locality facts, vendor availability, reviews or demand claims.

## V1 constraints
- PHP 8.1+, vanilla HTML/CSS/JS and JSON stores on Hostinger shared hosting.
- No framework, SQL, paid API, LLM API or third-party tracking dependency.
- Founder-operated: create structured briefs and drafts; require human review before publishing.
- Label every signal with provenance, date range, sample size where known and confidence.
- Use first-party internal searches and anonymized behaviour events. Founder imports Search Console, Trends and keyword-research CSV exports.
- Do not scrape search-engine result pages or violate provider terms.
- Never place customer names, phone numbers, form text or raw IP addresses in content analytics.
- Publish only when locality, service, factual claims, links, CTA and editorial checks pass.
- Avoid mass-generating near-duplicate locality pages. Each page must provide unique local utility.

## Example query patterns
These are illustrative patterns, not claims of observed demand:
- modular kitchen cost in Mansarovar
- solar for a 3BHK in Vaishali Nagar
- false ceiling contractor near Patrakar Colony
- pet boarding near Jagatpura
- birthday decorator in Mansarovar

## Demand signal sources
1. First-party internal search: query, selected category/locality, result clicks, zero-result event and enquiry conversion.
2. First-party intent events: calculator completions, category clicks, locality selection, enquiry submissions and poll responses. Store event type, category, locality, timestamp, landing path and campaign source only.
3. Founder research imports: Google Search Console CSV (query, page, clicks, impressions, CTR, position, date), Google Trends exports, keyword exports and manually researched questions. Record source, date range, import time and provenance.
4. Editorial observations: recurring questions from calls, WhatsApp or field research, without customer personal data and marked qualitative.

Each signal includes source_type, observed_at, date_from, date_to, sample_size where known, evidence_note and confidence. Do not combine unlike metrics into fabricated search volume.

## Micro-level dimensions
Normalize each opportunity by city (Jaipur initially), verified locality/colony, category/subcategory, consumer problem, intent stage (learn, compare, estimate, shortlist, enquire, urgent), query pattern (cost, how-to, near-me, comparison, eligibility, checklist, provider) and audience/context only where evidence supports it.

## Explainable opportunity score
Suggested editorial priority, 0-100:
- Observed demand strength: 0-30, based on first-party frequency and Search Console impressions/clicks, weighted by source reliability.
- Commercial intent: 0-25.
- Local relevance: 0-15.
- Founder-defined lead value: 0-15.
- Content gap: 0-10.
- Evidence quality/recency: 0-5.
Penalties: -20 thin/duplicate page; -15 unverified locality or service coverage; -10 stale or unsupported claims. Show every component. This is editorial priority, not search volume and not automatic publication approval.

## Workflow
1. Collect internal search/events and founder-imported CSVs into staging.
2. Normalize spelling, punctuation and aliases; preserve the original query. Map category/locality only when unambiguous.
3. Cluster variants only when intent, category and locality agree. Never merge distinct localities or consumer jobs to inflate a topic.
4. Prioritize with visible evidence and score components.
5. Generate an editorial brief: primary question, audience, intent, locality, evidence, page type, outline, FAQ candidates, calculator/tool CTA, related pages, claims to verify and schema suggestion.
6. Generate a structured draft from approved facts and templates. V1 deterministic templates require founder editing; no LLM API by default.
7. Founder reviews usefulness, originality, local truth, factual claims, legal/safety sensitivity, CTA and duplication.
8. Publish approved content with canonical, metadata, breadcrumbs, matching JSON-LD and sitemap inclusion.
9. Measure imported Search Console metrics and first-party page-to-enquiry attribution.

Statuses: new_signal, normalized, clustered, brief_ready, draft, in_review, approved, published, refresh_due, rejected.

## Page templates
- Local service guide: scope, decision factors, questions to ask, verified local considerations and enquiry CTA.
- Cost/estimator guide: cost drivers, editable assumptions, calculator link and indicative-estimate disclaimer; no invented local price bands.
- Comparison guide: neutral criteria and trade-offs; no unsupported best claims.
- Problem/solution guide: safe first steps, when a qualified professional is needed and questions to ask.
- Locality guide: verified context, service relevance and unique utility. No page-per-locality/category unless substantial distinct value exists.
- Checklist/how-to: actionable steps, prerequisites, mistakes and related tool.
- FAQ: answers grounded in verified facts and recurring query patterns.

## Quality and publication gates
A page cannot publish unless:
- Locality is in the verified locality dictionary, or the page is city-wide.
- Category/service is active.
- Factual statements have sources or are clearly general guidance.
- Cost claims state assumptions, date and source, or are omitted.
- No invented search volume, rankings, reviews, vendors, availability or testimonials.
- Page has distinct intent, passes duplication checks and provides utility beyond keyword repetition.
- Title, meta description, canonical, H1, breadcrumbs and contextual internal links are present.
- Structured data matches visible content. Use Article, BreadcrumbList, FAQPage only where eligible visible content exists, and LocalBusiness only for verified profiles.
- CTA and consent wording are appropriate.
- Human reviewer and approval timestamp are recorded.

Prohibit doorway pages, keyword stuffing, fabricated FAQs, fake review schema, hidden text, city-name swapping and mass-generated pages without unique information.

## JSON data model
Use existing locked atomic JSON store helpers; keep private data outside public_html.
- search_events: event_id, event_type, query_normalized, query_original, category_id, locality_id, page_path, source, campaign, occurred_at. No PII, IP or lead form text.
- search_imports: import_id, source_type, file_name, date_from, date_to, imported_at, row_count, checksum, status, notes.
- demand_signals: signal_id, query, category_id, locality_id, intent, source_type, source_ref, observed_at, sample_size, confidence, evidence_note.
- topic_clusters: cluster_id, primary_query, variants, category_id, locality_id, intent, signal_ids, score_components, score_total, status, created_at, updated_at.
- localities: locality_id, name, city, aliases, verified, verification_source, verified_at, notes.
- content_briefs: brief_id, cluster_id, page_type, audience, question, evidence_summary, outline, faq_candidates, required_verifications, suggested_cta, internal_links, status, created_at.
- content_pages: content_id, brief_id, slug, title, meta_description, h1, body_markdown, locality_id, category_id, schema_type, canonical, status, reviewed_by, approved_at, published_at, updated_at, refresh_due_at.
- content_metrics: content_id, period_start, period_end, impressions, clicks, ctr, average_position, sessions, enquiries, source_import_id.
- content_audit: actor, action, record_type, record_id, timestamp, before_hash, after_hash.

Validate upload size, MIME/extension, CSV headers and row limits. Show preview and rejected rows before import. Keep uploaded files outside public_html and delete after parsing unless retention is explicitly required. Protect exports from CSV formula injection.

## Admin screens
1. Demand Inbox: query signals, source, date, locality, category, intent, sample and confidence.
2. Search Behaviour: query trends, zero-result queries, locality/category filters and query-to-enquiry paths.
3. Imports: upload CSV, preview, map columns, validate, import, show rejected rows and provenance.
4. Opportunity Clusters: grouped queries, score breakdown, evidence and duplicate warnings.
5. Brief Builder: outline, FAQ candidates, evidence, verification checklist, related calculators and CTA.
6. Content Editor: edit, preview, internal links, schema preview, version/audit trail.
7. Editorial Calendar: status, planned review/publish dates, locality/category coverage.
8. Performance: imported provider metrics and first-party enquiries, clearly distinguished.

## Public routes and SEO/AEO
Stable routes: /guides/{slug}, /jaipur/{locality-slug}/{category-slug} only for approved useful locality pages, and /tools/{tool-slug} for calculators.

Every public page must server-render unique metadata, canonical, one H1, semantic headings, breadcrumbs, contextual links, matching structured data and last-reviewed date. Include only published pages in sitemap. Draft/review pages must be noindex and excluded. Slug changes require 301 redirects. Keep author/editor attribution transparent.

## Measurement
Primary outcome is qualified enquiries attributable to a content page, not page count.
Report separately:
- Search-provider metrics: impressions, clicks, CTR, average position (imported).
- First-party behaviour: internal search, content visits, calculator completion, CTA clicks.
- Commercial outcome: enquiries, qualified enquiries, consented provider introductions and won outcomes.
Break down by locality, category, cluster, page and source. Show sample sizes/date ranges. Do not claim causality from correlation.

## Rollout
Phase 1 founder MVP: locality dictionary; first-party internal search events; manual Search Console/Trends CSV import; demand inbox; normalization/clustering/scoring; brief and deterministic draft templates; founder edit/review/approve/publish; sitemap/canonical/schema; content-to-lead attribution.
Phase 2: spelling/alias dictionaries, seasonal comparisons, zero-result insights and refresh recommendations based on evidence.
Phase 3: optional LLM adapter only after explicit model, privacy, cost and approval decisions. Ground drafts in stored evidence and verified facts; retain prompt/model/version metadata. Generated output always remains draft/in_review, never auto-publishes.

## Acceptance criteria
- Founder can import Search Console CSV and inspect provenance, row counts and rejected rows.
- Internal search creates aggregate events without personal data.
- Clustering requires matching intent/category/locality.
- Every score exposes components and evidence.
- Briefs include verification tasks.
- Founder can preview, edit, reject, approve and publish content.
- Draft pages are noindex and absent from sitemap.
- Published pages have canonical, metadata, breadcrumbs and schema matching visible content.
- Slug changes preserve old-path redirects.
- Page/CTA events connect to lead attribution without leaking PII.
- No unsupported volume, ranking, local price, vendor availability or review claims.
- Retention and backup/restore include new stores.
- Security covers upload validation, CSRF, authorization, path traversal, output escaping and CSV injection.
