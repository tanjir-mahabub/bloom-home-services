## Updated Plugin Setup

### Requirements

- WordPress
- PHP 8.1 or later

### Installation

1. Copy the `bloom-intake` directory into `wp-content/plugins/`.
2. Activate Bloom Intake Form in WordPress.
3. Add `[bloom_intake]` to a page.
4. View submitted enquiries under Enquiries in the WordPress administration menu.

Existing installations upgrade the database schema automatically.

### Configuration

The following optional constants can be configured in `wp-config.php`:

```php
define('BLOOM_HUBSPOT_TOKEN', 'your-token');
define('BLOOM_NOTIFY_EMAIL', 'your-notification-email');
```

The notification email defaults to the WordPress administration email. The HubSpot token can also be supplied through the `BLOOM_HUBSPOT_TOKEN` environment variable.

### Failure Handling

Enquiries are saved locally before external integrations are attempted. A HubSpot or email failure does not invalidate a successfully stored enquiry. Integration failures are logged without including personal information or credentials.

### Assumptions and Limitations

- Postcodes are treated as four-digit Australian postcodes.
- All displayed contact fields and contact consent are required.
- Funding type is required only when funding status is Approved.
- Previously lost phone digits cannot be reconstructed without a reliable source.
- HubSpot synchronization is attempted once per submission. Failed or duplicate-contact requests require manual attention; automatic retries and contact upserts are outside this plugin fix scope.
- Without JavaScript, the funding type field remains available as a fallback, while server-side validation continues to enforce the business rule.
- Phone validation checks basic format and length rather than verifying that a telephone number is active.

### Local Test Fixtures

From the WordPress installation directory:

```bash
wp eval-file wp-content/plugins/bloom-intake/tests/seed-enquiries.php
```

The fixture creates fictional enquiries for local security and rendering tests.
