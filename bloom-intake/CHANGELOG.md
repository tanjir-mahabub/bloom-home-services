# Bloom Intake — Changelog

## 1.1.0

### Critical

- Public form SQL injection exposed the database to untrusted input; replaced interpolated INSERT queries with validated data and `$wpdb->insert()`.
- Admin search SQL injection allowed user-controlled values in SQL queries; introduced parameterized queries and LIKE wildcard escaping.
- Unauthenticated CSV exports exposed personal enquiry information; replaced the public endpoint with an administrator-only WordPress action.

### High

- Stored and reflected XSS allowed untrusted HTML in admin and public output; applied context-aware escaping and predefined feedback messages.
- The enquiry administration page allowed ordinary subscribers to access sensitive records; restricted access to users with `manage_options`.
- Missing nonce verification exposed form submissions and CSV exports to forged requests; added WordPress nonce generation and verification.
- A hardcoded HubSpot credential risked secret exposure; moved credentials to external configuration.
- Integer phone storage lost leading zeros and could reject international numbers; introduced a version-controlled migration to `VARCHAR(32)`.
- Missing server-side validation allowed invalid enquiries and submissions without consent; enforced required fields, input formats, lengths and permitted option values.
- Untrusted redirects exposed personal information in URLs and could redirect visitors unexpectedly; introduced validated WordPress redirects with predefined status parameters.
- HubSpot failures interrupted successful local submissions and exposed internal errors; preserved locally saved enquiries and handled CRM failures without interrupting submission success.
- CSV formula injection could cause spreadsheet applications to interpret enquiry values as formulas; added formula-like cell encoding.

### Medium

- Running `dbDelta()` on every request caused unnecessary database work; introduced activation-based installation and version-controlled schema upgrades.
- Shortcode markup appeared outside its intended content position because it was echoed directly; changed the shortcode to return buffered HTML.
- Global asset loading, outdated external jQuery and a missing JavaScript file caused unnecessary requests; removed the dependency and implemented conditional asset loading.
- Funding type was always visible and could be saved for non-approved applicants; implemented conditional visibility, selection clearing and server-side enforcement.
- Native `mail()` bypassed WordPress SMTP integrations; replaced it with `wp_mail()` and configurable notification settings.
- Database insertion failures could expose internal errors or produce misleading feedback; suppressed direct insertion error output and added controlled failure responses.
- Unbounded integration delays and raw CRM error responses reduced reliability; introduced a five-second HTTP timeout, disabled redirects and added non-sensitive failure logging.
- CSV exports lacked descriptive headers and cache controls; introduced explicit column mapping, column headings and no-cache responses.

### Low

- Missing direct-access protection allowed standalone PHP execution; added an `ABSPATH` guard.
- Generic function names risked collisions with other plugins; introduced Bloom-prefixed functions and removed obsolete schema code.
- Missing database charset and collation settings risked inconsistent text encoding; applied the WordPress database configuration.
- Repeated form element identifiers could cause invalid markup when multiple forms appeared on a page; introduced unique field identifiers and removed duplicate nonce element IDs.
- Form controls lacked consistent labels and accessible styling; added associated labels, appropriate input types, visible keyboard focus and consistent control sizing.
- The plugin did not declare its minimum PHP version; added the PHP 8.1 compatibility declaration.
