## Updated Plugin Setup

### Requirements

- WordPress
- PHP 8.1 or later
- JavaScript enabled for conditional funding selection

### Installation

1. Copy the `bloom-intake` directory into `wp-content/plugins/`.
2. Activate **Bloom Intake Form** in WordPress.
3. Add `[bloom_intake]` to a WordPress page.
4. View submitted enquiries under **Enquiries** in the WordPress administration menu.

Existing installations automatically upgrade the database schema when the installed schema version is outdated.

### Configuration

Configure the following constants in `wp-config.php` before WordPress is loaded:

```php
define('BLOOM_HUBSPOT_TOKEN', 'your-test-account-token');
define('BLOOM_NOTIFY_EMAIL', 'your-notification-email');
```

The HubSpot token can alternatively be supplied through the `BLOOM_HUBSPOT_TOKEN` environment variable.

The notification recipient defaults to the original address, `intake@bloomhomeservices.example`. Configure a real notification address before deployment.

Credentials must not be committed to the repository.

### Usage

Complete the intake form and provide consent to be contacted.

The funding type selector is displayed and required only when the funding status is Approved. For all other funding statuses, the funding type is cleared and excluded from the submitted form data.

Administrators can search enquiries by name and download a nonce-protected CSV export.

### Failure Handling

Enquiries are saved locally before external integrations are attempted.

A missing HubSpot configuration, failed CRM request or email notification failure does not invalidate a successfully stored enquiry.

Integration failures are logged using enquiry IDs without including credentials or personal information in the plugin's failure messages.

Administrators can recover locally saved enquiries through the Enquiries page or authenticated CSV export.

### Theme Integration

For normal WordPress pages, the plugin automatically loads its assets when the `[bloom_intake]` shortcode is present.

When rendering the shortcode directly from a custom theme template, enqueue the plugin assets before calling `get_header()`:

```php
if (function_exists('bloom_enqueue_assets')) {
    bloom_enqueue_assets();
}

get_header();
```

Render the form at the required position:

```php
echo do_shortcode('[bloom_intake]');
```

### Assumptions and Limitations

- Postcodes are treated as four-digit Australian postcodes.
- Contact fields and contact consent are required.
- Funding type is required only when funding status is Approved.
- Non-approved submissions always store an empty funding type.
- JavaScript is required to display the conditional funding selector. Server-side validation applies independently of JavaScript.
- Previously lost phone digits cannot be reconstructed without an authoritative source.
- Phone validation checks basic format and length rather than whether a telephone number is active.
- HubSpot synchronization is attempted once per submission. Failed or duplicate-contact requests require manual attention; automatic retries and contact upserts are outside this plugin fix scope.
- Submission feedback uses predefined URL status values rather than persistent confirmation sessions.

### Local Test Fixtures

From the WordPress installation directory:

```bash
wp eval-file wp-content/plugins/bloom-intake/tests/seed-enquiries.php
```

The fixture creates fictional enquiries for local testing of admin rendering, search and CSV formula injection mitigation.

The fixture runs only through WP-CLI in a local WordPress environment.
