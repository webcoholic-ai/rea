# JaipurPulse prototype

This is a standalone product prototype added under `website/public/jaipurpulse/`.
It is intentionally separate from REA's own product and documentation website.

## Preview

From the repository root, follow the website setup in [website/README.md](README.md), then run:

```sh
python3 scripts/website.py serve
```

Open `http://127.0.0.1:4173/jaipurpulse/`.

## Product scope

- Consumer discovery, tools and local guidance.
- CityPulse community poll concept.
- Business microsite registration interest form.
- Business growth services: marketing cost assessment, funnels, SEO/AI discoverability and agency/IT partner discovery.
- Initial interactive estimates run entirely in the browser.

## Explicit prototype limitations

- The page is marked `noindex,nofollow` while it is hosted under the REA website.
- Forms do not transmit or persist submissions.
- There is no PHP backend, database, authentication, private admin dashboard, vendor verification or live lead distribution yet.
- Calculator figures are illustrative and must be validated before being presented as quotes or financial recommendations.
- External photography uses remote image URLs; replace with licensed, owned or otherwise approved assets before production.

## Production next step

Deploy the JaipurPulse public site on its own domain/hosting target. Add a small PHP backend and SQLite/MySQL database for consented consumer enquiries, business profile requests, source attribution and the founder-operated lead dashboard. Keep lead review and vendor sharing manual. Do not add vendor self-service CRM or automated matching in the first release.
