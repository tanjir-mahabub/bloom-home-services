# Bloom Intake Form — Changelog

All notable fixes and improvements are documented below in descending order of severity.

## [Unreleased]

### Critical

- **Unauthenticated data export:** The public CSV export endpoint exposed personal enquiry information to unauthenticated visitors; replaced it with an authenticated WordPress admin-post action protected by administrator authorization.
- **SQL injection in admin search:** User-controlled search values were interpolated directly into SQL queries, risking unauthorized database access; replaced interpolation with parameterized queries and LIKE wildcard escaping.
- **Stored cross-site scripting (XSS):** Database values were rendered directly in the admin enquiry table, allowing stored malicious HTML to be interpreted; applied context-aware HTML output escaping.
- **Reflected cross-site scripting (XSS):** The admin search parameter was rendered directly inside an HTML attribute, allowing attribute injection; applied attribute escaping before rendering.

### High

- **Broken access control:** The enquiry administration page used the `read` capability, allowing ordinary subscribers to access sensitive records; restricted the menu and page callback to users with `manage_options`.
- **Missing export CSRF protection:** CSV exports did not verify that requests originated from an intended administrator interaction; added nonce generation and verification.
- **CSV formula injection:** Untrusted enquiry values could be interpreted as spreadsheet formulas; added formula-like cell encoding before CSV serialization.
- **Hardcoded CRM credential:** The HubSpot credential was embedded in the plugin source, creating a credential exposure risk; removed the embedded value, with external configuration pending.
- **Incorrect phone number storage:** The integer phone column removed leading zeros and could reject international numbers; changed the column to `VARCHAR(32)` using a non-destructive schema update.

### Medium

- **Repeated database schema operations:** The plugin executed `dbDelta()` on every WordPress initialization, causing unnecessary database work; introduced activation-based installation and version-controlled schema upgrades.
- **Unverified schema updates:** The original installation process did not explicitly verify the required phone column schema; added verification before recording the installed schema version.
- **Malformed search parameters:** Unexpected search parameter types could cause runtime errors; added string validation, WordPress unslashing, and text sanitization.
- **Missing database error handling:** Admin listing and export operations did not explicitly handle database failures; added controlled error responses.
- **Unrestricted export columns:** Selecting all database columns could unintentionally expose future fields; defined explicit export columns and consistent field mapping.
- **Sensitive response caching:** CSV exports lacked explicit cache prevention; added no-cache response headers.
- **CSV response interpretation:** Export responses lacked explicit protection against content-type sniffing; added the `X-Content-Type-Options: nosniff` header.

### Low

- **Direct PHP execution:** The plugin lacked a direct-access guard; added an `ABSPATH` check.
- **Generic database function names:** Unprefixed database functions risked naming collisions with other WordPress plugins; introduced Bloom-prefixed schema functions.
- **Database character encoding:** The original table definition did not explicitly use the WordPress database charset and collation; applied the WordPress-provided charset and collation.
- **Missing CSV headers:** Exported records lacked column headings, reducing usability; added descriptive CSV headers.
- **Admin interface accessibility:** The enquiry table and search form lacked clear semantic structure and accessible labels; improved table markup, search labeling, and empty-state handling.
- **PHP compatibility declaration:** The plugin did not explicitly declare its minimum PHP requirement; added the PHP 8.1 requirement to the plugin header.
