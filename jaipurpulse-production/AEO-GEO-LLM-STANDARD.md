# AEO, Local GEO and LLM Discoverability Standard

## Objective and honest promise

Make every public JaipurPulse page crawlable, understandable, attributable and useful to search engines and AI-assisted answer systems. This improves eligibility for discovery and citation; it cannot guarantee indexing, rankings, inclusion in a generated answer or citations by ChatGPT, Gemini, Claude, Perplexity, Copilot or any other system. Those systems control their own crawlers, retrieval, ranking and citation policies.

Do not market JaipurPulse as guaranteed to be cited by every LLM. The measurable objective is technical accessibility, accurate entity/page structure, original local evidence, strong editorial quality, crawl discovery and observable referral/citation traffic where providers expose it.

## Global requirements for every indexable public page

- Server-render meaningful HTML; the core answer and page content must not depend on client-side JavaScript.
- One unique descriptive title, meta description, H1 and canonical URL.
- Correct HTTP status, UTF-8, mobile layout, fast response, accessible headings and descriptive link text.
- Open Graph title/description/URL and a valid social preview image when a real image exists. Do not use fabricated images or logos.
- A robots directive that matches publication state. Public approved pages may be indexable; drafts, private admin and thin utility states must not be indexed.
- Breadcrumb navigation and contextual internal links to relevant guides, tools, category hubs and verified profiles.
- Structured data must accurately match visible page content. JSON-LD is a representation of page facts, not a ranking guarantee.
- A clear last-reviewed date, responsible publisher/editor attribution and source notes for material claims.
- Do not block legitimate search crawlers accidentally, but do not whitelist a crawler by user-agent as a substitute for access policy. Monitor server logs and provider documentation.
- Keep the canonical URL stable; redirect changed slugs with a permanent 301.
- Include only canonical, published, indexable URLs in XML sitemap. Return accurate lastmod values only when content materially changes.

## Page-level AEO writing standard

Each useful editorial page should:
1. State the question and a concise direct answer near the top.
2. Explain scope, assumptions, city/locality relevance and who the answer is for.
3. Provide actionable detail: steps, decision criteria, examples, limitations and next action.
4. Separate verified Jaipur-specific facts from general guidance and editorial opinion.
5. Cite primary sources for statistics, regulations, subsidy rules, public services and time-sensitive facts. Include source name, link and checked date.
6. Use tables/checklists only when they clarify real decisions; avoid padded FAQs and repetitive keyword variants.
7. Include a short "What we know / what to verify" note where local service availability or prices change.
8. Answer likely follow-up questions only when they add distinct value.
9. Link to the relevant calculator, service guide or consumer enquiry route without making the page a thin lead form.
10. Be written for a person making a decision, not for an LLM prompt.

## Local GEO requirements

- Maintain a verified locality dictionary: canonical locality name, spelling aliases, city, state, country, optional geo coordinates and source/date of verification.
- Use the full locality context naturally in the page: Jaipur, Rajasthan, India where appropriate.
- Never create a locality page solely by replacing a colony name in a template.
- Record evidence for locality-specific claims. Do not invent travel times, catchment areas, population, price levels, neighbourhood characteristics or vendor coverage.
- For each category/locality landing page, show genuine local utility: verified service coverage, locality-specific constraints or questions, local public references, relevant tools and distinct content.
- Use GeoCoordinates only when coordinates have been checked against a reliable source. Do not geocode from guessed text.
- Use PostalAddress and LocalBusiness only when the relevant business address and identity have been verified and the owner has approved the public representation.
- Never mark JaipurPulse itself as a local service provider for categories it does not perform.

## Structured data mapping

Choose the narrowest accurate schema for each page:
- Home: WebSite and Organization (only accurate publisher facts; SearchAction only if a functioning site-search route exists).
- Editorial guide: Article or BlogPosting with headline, description, author/publisher, datePublished, dateModified and image only when those values are real and visible.
- Guide/category hub: CollectionPage or WebPage with BreadcrumbList.
- Calculator/tool: WebApplication or SoftwareApplication only when the visible functionality supports the claims; include offers/pricing only when real.
- Verified business profile: LocalBusiness or a specific subtype only with verified identity, category and address. Use public telephone/URL only with recorded owner permission.
- Event: Event only when event dates, location and organizer are verified and current.
- FAQPage: use only for actual visible questions and answers and only where current search engine eligibility rules support the use. Do not expect FAQ rich results.
- Product/service: Product or Service only when the content genuinely describes an offered product/service and all required properties are accurate.

Do not use aggregateRating, Review, price, openingHours, geo, address, awards, credentials or availability unless independently supported and permitted. Do not add schema to content that is not visible to users.

## Entity and trust graph

- Keep JaipurPulse publisher identity consistent across pages: legal operator name, contact, privacy policy and editorial policy must be completed before launch.
- Every business profile must have a verified owner-submitted identity, service category, service area and publication permission. Record verification date and method.
- Link to authoritative external sources where useful; do not manufacture partnerships, endorsements or citations.
- Maintain an editorial sources register with URL, publisher, publication/update date, checked date, claims supported and next review date.
- Add corrections/contact path and a visible distinction between sponsored placements (if introduced later) and editorial information.
- No fabricated author biographies, expert credentials, customer testimonials or review scores.

## LLM-oriented access and citation readiness

- Publish /llms.txt as a supplementary plain-text orientation file. It is not a recognized universal ranking or citation mechanism and does not replace robots.txt, sitemap.xml, crawlable HTML or structured data.
- Keep llms.txt accurate, concise and updated with canonical high-value public resources only.
- Provide direct, stable URLs to useful original guides and explainers; avoid requiring login, scripts, forms or cookie walls to read public information.
- Make page authorship, publisher, source citations, publication date and revision date visible in HTML.
- Ensure robots.txt does not unintentionally disallow public guides and assets required to render them. Respect access restrictions and provider-specific policies.
- Do not create fake crawler-specific content, cloaking or different factual answers for AI bots.
- Monitor referral logs and available webmaster/crawler tools; AI referral/citation data is incomplete and not uniformly exposed.

## Page acceptance checklist

A page is ready for publication only if all applicable checks pass:
- Human usefulness and distinct search intent reviewed.
- Originality and duplicate-page check passed.
- Verified locality/category mapping.
- Claims and prices sourced or omitted.
- Title, description, H1, canonical and social metadata unique.
- Server-rendered content readable without JavaScript.
- Relevant breadcrumbs and internal links.
- JSON-LD validates and matches visible page facts.
- Index/noindex state correct; sitemap inclusion correct.
- Consent-safe CTA and privacy wording.
- Human reviewer, approval timestamp and next review date recorded.
- No unsupported guarantees of search ranking, AI inclusion or LLM citations.

## Measurement

Track technical and outcome metrics separately:
- Crawl/index: sitemap discovery, crawl errors, index coverage where provider tools expose it.
- Search: impressions, clicks, CTR, average position from imported Search Console data.
- AI discovery: verified AI referrers and citations captured through manual checks or available referral logs; label as partial observations, not total market share.
- Engagement: engaged sessions, internal search, calculator usage and CTA interactions.
- Commercial: enquiries, qualified enquiries, consented introductions and won outcomes attributed to landing page.

Do not present a page as "cited by all LLMs" or infer AI citations from rankings. Run repeatable, dated prompt checks across a selected set of answer engines and log the exact query, date, engine, citation URL and result. These checks are directional snapshots, not exhaustive proof.

## Implementation status

The application currently has baseline title/description/canonical, Open Graph metadata, a basic WebSite JSON-LD block, private-page noindex handling and a generated /llms.txt endpoint. The content factory and its editorial pages are specified separately and are not yet implemented. Per-page schema, verified locality entities, sitemap expansion, source management, redirects, performance monitoring and repeatable AI citation audits remain implementation work.
