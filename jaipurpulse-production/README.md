# JaipurPulse production application

PHP 8.1+, vanilla HTML/CSS/JavaScript and JSON file storage. Designed for a single-founder operation on Hostinger shared hosting. No framework, SQL server, paid API or third-party tracking is required.

## What is included

- Consumer-first JaipurPulse home page, service discovery and free calculators.
- Consumer enquiry capture with explicit consent, honeypot and IP-fingerprint rate limiting.
- Anonymous CityPulse poll capture with public aggregate results.
- Business profile intake and published business microsites at /business/{slug}.
- Private admin login, dashboard, lead pipeline, manual lead assignment, business management and CSV export.
- CSRF protection, password hashing, session expiry, security headers, locked atomic JSON writes and audit trail.
- JSON data files are stored outside the public document root.

## Intelligence-system product direction
The commercial direction is Jaipur-first vendor supply with a worldwide audience researching Jaipur services, purchases and projects. The blueprint also defines a validation layer that distinguishes vendor claims from checked evidence, plus an illustrative six-month ₹10–20 lakh monthly revenue operating target. These are strategic targets and proposed capabilities, not proven traction or current app functionality.


See [INTELLIGENCE-SYSTEM-BLUEPRINT.md](INTELLIGENCE-SYSTEM-BLUEPRINT.md) for the consumer decision-support model, category-specific tools, progressive smart forms, requirement-quality rubric, vendor marketing-efficiency product, demand intelligence architecture, consent model, founder workflows, KPIs and phased delivery roadmap. This is the product blueprint; the listed capabilities are not all implemented yet. The current application remains a pilot baseline with a limited calculator set and generic lead form.

## Search intelligence and content factory blueprint

See [CONTENT-INTELLIGENCE-FACTORY.md](CONTENT-INTELLIGENCE-FACTORY.md) for the product and implementation specification. It defines a founder-operated workflow to collect first-party search behaviour, import Search Console/Trends CSV exports, normalize and cluster query intent at locality/category level, score opportunities transparently, create editorial briefs, review and publish useful content, and attribute enquiries to content pages.

This is deliberately not an auto-blogger. V1 does not call paid LLM or keyword APIs, scrape search-engine result pages, invent demand metrics, or auto-publish AI copy. Search-provider metrics are imported with provenance; first-party behaviour is measured separately. Each locality page requires verified facts and unique consumer utility.

## Contextual intent search (implemented v1)

The homepage search now posts natural-language queries to `POST /intent-search`. The PHP intent engine extracts primary and secondary categories across the nine launch verticals plus an Everyday Local catch-all, classifies the request (informational, planning, comparative, problem-solving, transactional or exploratory), detects supported Jaipur localities, budget bands, timelines and common project entities, and returns relevant utilities or connected project journeys. Short follow-up searches can inherit category and constraint context from the current PHP session.

The consumer UI renders the interpreted intent, context, suggested next steps and one clarification where needed. It does not return fictional providers or imply that provider availability has been checked. The existing lead form remains a legacy route; the homepage's primary journey is now search and free decision support.

Intent analytics are visible to the founder at `/admin/intents`. The event store records structured intent labels, coarse locality, budget band, readiness and journey signals for up to 90 days. It does not store raw search text, contact details, exact addresses or IP addresses. Search requests are protected by same-origin session CSRF validation and rate limiting.

**V1 limitation:** this is a deterministic taxonomy-and-rules parser, not an LLM-backed semantic model. It is a measurable baseline with multi-category detection, session context and clarification. It will not understand every phrasing or every possible local need. Unknown queries are retained as unmapped demand signals rather than being forced into a supported category. An LLM adapter, voice input, richer synonym/phrase coverage, evaluation dataset and more calculators remain future work. No paid AI API is called.


## AEO, local GEO and LLM discoverability

The application now emits baseline title/description/canonical and Open Graph metadata, a WebSite JSON-LD block, keeps admin routes out of indexing, and serves a generated /llms.txt orientation file. The full page-by-page requirements, schema mapping, verified-locality rules, editorial trust controls and measurement plan are documented in [AEO-GEO-LLM-STANDARD.md](AEO-GEO-LLM-STANDARD.md).

No implementation can guarantee citations by every LLM. Citation readiness depends on crawl access, original and verifiable information, accurate entity data, editorial quality and each platform's independent retrieval/citation policies. Per-page schema, verified local entity data, content publishing, expanded sitemap and AI citation audits remain to be implemented.

## Requirements

PHP 8.1 or newer with JSON, fileinfo (optional), sessions and standard filesystem functions. Apache with mod_rewrite and AllowOverride enabled. HTTPS is required in production.

## Hostinger deployment

Recommended layout:

```
/home/ACCOUNT/domains/DOMAIN/
  private/                 # Upload jaipurpulse-production/private here
    config.php
    core.php
    data/
  tools/                   # Upload jaipurpulse-production/tools here (CLI only)
  public_html/             # Upload contents of jaipurpulse-production/public here
    index.php
    .htaccess
    assets/
```

1. Point the domain's document root to public_html.
2. Upload the contents of public/ into public_html/.
3. Upload the private/ directory as a sibling of public_html, not inside it. Keep .htaccess in that directory.
4. Copy private/config.example.php to private/config.php. Set base_url, generate a unique 64-character hex app_key, set secure_cookies=true, and configure the notification addresses. Never commit config.php.
5. Ensure PHP can write to private/data/. Set directory permissions to 700 and files to 600 where the hosting plan permits.
6. Confirm the private directory cannot be opened over HTTP. Because it is outside public_html, it should not be routable.
7. Upload the tools/ directory as a sibling of public_html and private/. It contains CLI-only setup and retention scripts; do not place it under the public document root. From the domain root, run php tools/create_admin.php your-email@example.com using Hostinger Terminal/SSH. Store the generated password in a password manager. Add a monthly Hostinger cron to run php /home/ACCOUNT/domains/DOMAIN/tools/retention_cleanup.php.
8. Visit https://DOMAIN/health to check runtime readiness, then sign in at /admin/login.
9. Enable automatic off-site backups in Hostinger. Test a restore before importing real customer data.

If Hostinger places the private directory elsewhere, set environment variable JP_PRIVATE_PATH to its absolute path in the hosting PHP environment. Do not put private JSON files under public_html.

## Operations

- Review new leads daily in Admin → Leads.
- Change lead status and record the next action. Use the assignment field for manual vendor distribution; do not forward a lead until the customer has agreed to be contacted by the selected provider.
- Add and verify businesses before publishing their microsites.
- Export CSV only when required; protect exported files as personal data and delete local copies when no longer needed.
- Run php tools/retention_cleanup.php monthly (or from a monthly cron) to delete leads and business requests older than the configured retention period, polls older than 90 days and expired rate-limit buckets.
- Review audit entries and backups periodically.
- Configure email notifications only after validating the host's mail delivery and SPF/DKIM/DMARC.

## Important production gates

This code is a deployable application baseline, not proof of a completed live production deployment. Before collecting real leads: configure the domain and HTTPS, set secrets, create an admin, test permissions and restore, review the privacy notice/consent wording with counsel for your operating jurisdiction, verify email delivery if enabled, and run the acceptance checklist. Do not send lead data to a vendor without purpose-specific customer consent.

The content factory document is a blueprint; its admin screens, import pipeline, clustering engine and publishing workflow are not yet implemented in the PHP application. They must be built and validated before claiming the content factory is live.

## Storage model

JSON stores: leads.json, businesses.json, admins.json, polls.json, audit.json, and rate_limits.json. Mutations use an exclusive lock and atomic rename. This is suitable for a low-volume founder-operated launch; it is not a horizontally scalable database. If concurrent traffic or record volume grows, migrate to a managed database with backups and migrations before performance or integrity becomes a problem.

## Privacy and security

The app stores only the details needed to respond to an enquiry. IP addresses are not stored; a keyed HMAC fingerprint is used for basic rate limiting. No analytics or advertising pixels are installed. The privacy notice is a launch template and must be completed with the actual controller identity, contact, retention and grievance details before public launch.


## Founder Intelligence Console (manual AI workflow)

The founder-only console is available at /admin/intelligence. It exports a JSON AI handoff pack and CSV demand summary from aggregated first-party signals: intent events cover 30 days and community polls cover 90 days. Raw search text and consumer lead/contact records are excluded. Breakdown groups with fewer than three observations are suppressed.

Use the handoff pack with consumer Gemini or ChatGPT. Paste schema-version-1 JSON proposals into the console. The importer limits payload size and proposal count, validates against an allowlist and stores each item as pending. It never evaluates code, accepts arbitrary paths or changes PHP source.

Supported proposal types are taxonomy_synonyms, research_note and product_opportunity. Approving taxonomy synonyms appends validated terms to the private intelligence_taxonomy.json library and records a version snapshot in intelligence_versions.json. This library is not silently injected into the live deterministic parser; use it as reviewed input for a later parser release. Research notes and opportunities remain as approved proposals. Imports and review decisions are written to the admin audit log.

Never upload identifiable consumer or vendor data to consumer AI tools.
