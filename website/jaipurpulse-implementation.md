# JaipurPulse implementation

The original static product concept lives at `website/public/jaipurpulse/` as a visual prototype. The standalone PHP application is now the primary implementation.

## Production application

See [jaipurpulse-production/README.md](../jaipurpulse-production/README.md) for architecture and Hostinger deployment. The application is intentionally separate from REA's own reverse-engineering product and website.

### Included product workflows
- Consumer discovery, free planning calculators and CityPulse polling with aggregate public results.
- Consumer enquiries stored privately with consent, rate limiting and campaign attribution.
- Founder-only lead pipeline with status, notes, CSV export and demand signals by category, neighbourhood and acquisition source.
- Manual provider assignment; no automatic lead broadcast.
- Business profile intake, founder review, draft conversion, editing and microsite publication.
- Named-provider introduction consent and explicit business-owner permission before public phone or website display.

### Deployment boundary
The application code and setup instructions are in the repository. It has not been deployed to a live domain. Hostinger account access, DNS, HTTPS, private storage setup, admin creation, backup/restore validation and the completed privacy notice are still required before accepting real customer data.

### Repository structure
- `jaipurpulse-production/public/`: public web root to deploy into Hostinger `public_html`.
- `jaipurpulse-production/private/`: private PHP code, configuration template and JSON storage location; deploy outside `public_html`.
- `jaipurpulse-production/tools/`: CLI-only admin setup, retention cleanup and self-test scripts; keep outside `public_html`.
- `jaipurpulse-production/ACCEPTANCE-CHECKLIST.md`: launch verification checklist.
