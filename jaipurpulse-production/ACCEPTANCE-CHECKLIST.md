# JaipurPulse launch acceptance checklist

## Infrastructure and secrets
- [ ] PHP 8.1+ and Apache rewrite support confirmed on the target Hostinger plan.
- [ ] Domain DNS and document root point to the intended production site.
- [ ] HTTPS certificate active; HTTP redirects to HTTPS.
- [ ] Private directory is a sibling of `public_html`, never web-accessible.
- [ ] `config.php` created from example with unique 32-byte random APP_KEY and correct base URL.
- [ ] `private/data` writable by PHP; permissions restricted as hosting permits.
- [ ] No secrets or live customer data committed to Git.
- [ ] Admin created through CLI; generated password stored securely and changed after first login.

## Functional tests
- [ ] `/health` returns status ok without exposing paths or secrets.
- [ ] Submit valid consumer enquiry; confirm exactly one record in admin.
- [ ] Invalid phone, missing consent, honeypot and oversized fields are rejected.
- [ ] Repeat submissions hit rate limits.
- [ ] Submit a CityPulse poll response; verify the aggregate results update without exposing individual responses.
- [ ] Submit business profile request; verify it appears in pending requests.
- [ ] Convert a request to a draft, edit it, verify details and publish.
- [ ] Confirm public phone and website are hidden unless explicit business-owner permission is recorded.
- [ ] Submit a request from a business microsite; verify explicit named-provider sharing consent is recorded.
- [ ] Submit test campaign UTM tags; verify source, medium, campaign, landing path and referrer hostname are recorded without storing the full referrer URL.
- [ ] Confirm no provider receives lead data automatically.
- [ ] Confirm an enquiry cannot be marked introduced unless permission for that specific provider is recorded.
- [ ] Update lead status, add internal note, assign a published business and export CSV.
- [ ] Confirm CSV formula-injection values are escaped.
- [ ] Sign out, expire session and verify admin routes require authentication.
- [ ] Verify CSRF failures are rejected on every state-changing form.
- [ ] Run retention cleanup and confirm old test records are removed.
- [ ] Restore a backup into a test location and confirm JSON data is readable.

## Legal, privacy and operational readiness
- [ ] Replace the privacy template with the real operator identity, address, contact and grievance details.
- [ ] Confirm consent language and retention schedule with qualified counsel for the operating jurisdiction.
- [ ] Publish terms, provider verification standards and complaint/refund policy for paid services.
- [ ] Confirm every vendor introduction has explicit, auditable customer permission.
- [ ] Configure email only after SPF, DKIM, DMARC and delivery tests.
- [ ] Set off-site backups and test restoration.
- [ ] Set monthly cron for `php tools/retention_cleanup.php`.
- [ ] Document support response times and lead follow-up ownership.
- [ ] Run mobile, accessibility and browser acceptance tests on the live domain.

A successful code build does not mark these operational, legal or hosting checks complete.
