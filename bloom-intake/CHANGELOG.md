# Bloom Intake — Changelog

## 1.1.0

### Critical

- Fixed SQL injection in public form submissions by replacing interpolated SQL with `$wpdb->insert()` and validated field values.
- Fixed SQL injection in admin search by using parameterized queries and escaping LIKE wildcards.
- Removed unauthenticated CSV exports that exposed personal enquiry information; restricted exports to authorized administrators.
- Fixed stored and reflected XSS in admin and public form output using context-aware escaping and predefined feedback messages.

### High

- Restricted enquiry administration to users with `manage_options` to prevent unauthorized access to personal information.
- Added nonce verification to form submissions and CSV exports to mitigate cross-site request forgery.
- Removed the hardcoded HubSpot credential and introduced external configuration to avoid exposing secrets in source code.
- Replaced integer phone storage with `VARCHAR(32)` to preserve leading zeros and international phone formats.
- Validated required fields, consent and permitted option values on the server to prevent invalid enquiry records.
- Replaced untrusted referrer redirects with validated WordPress redirects and removed personal information from query strings.
- Persisted enquiries locally before calling HubSpot and handled CRM failures without interrupting successful submissions.
- Mitigated CSV formula injection by escaping formula-like values before serialization.

### Medium

- Replaced per-request database schema operations with activation and version-controlled upgrades to reduce unnecessary database work.
- Corrected shortcode rendering by returning buffered HTML instead of echoing it directly.
- Removed outdated external jQuery and loaded form assets only when required to reduce unnecessary page requests.
- Implemented conditional funding type visibility and validation, clearing funding type whenever funding status is not Approved.
- Replaced native `mail()` with `wp_mail()` to support WordPress SMTP integrations.
- Added database failure checks and controlled feedback to prevent unsuccessful submissions from appearing successful.
- Bounded HubSpot request duration and removed raw CRM error responses to improve reliability and prevent internal error disclosure.
- Added explicit CSV columns, headers and cache-control headers to improve export consistency and protect sensitive data.

### Low

- Added an ABSPATH guard to prevent direct execution outside WordPress.
- Prefixed database and submission functions to reduce plugin naming collisions.
- Applied WordPress database charset and collation settings for consistent character encoding.
- Improved form labels, input types, required fields and feedback accessibility without redesigning the form.
- Declared PHP 8.1 as the minimum supported PHP version.
