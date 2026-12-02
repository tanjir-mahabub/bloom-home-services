<?php

/**
 * Plugin Name: Bloom Intake Form
 * Description: New client intake form for Bloom Home Services. Saves enquiries and sends them to HubSpot.
 * Version: 1.1.0
 * Requires PHP: 8.1+
 * Author: Md. Tanjir Mahabub
 *
 * NOTE FOR CANDIDATES: This plugin was written by a previous developer and is live on the
 * Bloom website. The client says "it mostly works" but they have had complaints.
 * Your job: review it, fix it and improve it. See TASK-BRIEF in the brief document.
 */

defined('ABSPATH') || exit;

define('BLOOM_INTAKE_VERSION', '1.1.0');
define('BLOOM_DB_VERSION', '1.1.0');

// External integration configuration.
if (!defined('BLOOM_HUBSPOT_TOKEN')) {
    define(
        'BLOOM_HUBSPOT_TOKEN',
        getenv('BLOOM_HUBSPOT_TOKEN') ?: ''
    );
}

if (!defined('BLOOM_NOTIFY_EMAIL')) {
    define(
        'BLOOM_NOTIFY_EMAIL',
        get_option('admin_email')
    );
}

/* -------------------------------------------------------------------------
 * Database table
 * ---------------------------------------------------------------------- */

function create_table()
{
	global $wpdb;
	$table = $wpdb->prefix . 'bloom_enquiries';

	$sql = "CREATE TABLE $table (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		name varchar(100) NOT NULL,
		email varchar(100) NOT NULL,
		phone int(11) NOT NULL,
		postcode varchar(10),
		funding_status varchar(50),
		funding_type varchar(50),
		call_time varchar(50),
		created_at datetime DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id)
	);";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta($sql);
}



/* -------------------------------------------------------------------------
 * Database schema and migrations
 * ---------------------------------------------------------------------- */

/**
 * Create or upgrade the enquiry database table.
 *
 * Existing enquiry records are preserved.
 *
 * @return bool Whether the expected schema was installed.
 */
function bloom_install_schema(): bool
{
    global $wpdb;

    $table = $wpdb->prefix . 'bloom_enquiries';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table} (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(32) NOT NULL,
        postcode varchar(10),
        funding_status varchar(50),
        funding_type varchar(50),
        call_time varchar(50),
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta($sql);

    if ($wpdb->last_error) {
        return false;
    }

    // Verify that the phone column was migrated successfully.
    $phone_column = $wpdb->get_row(
        "SHOW COLUMNS FROM {$table} LIKE 'phone'"
    );

    if (
        $wpdb->last_error ||
        !$phone_column ||
        'varchar(32)' !== strtolower($phone_column->Type)
    ) {
        return false;
    }

    // Record the version only after successful schema verification.
    update_option(
        'bloom_db_version',
        BLOOM_DB_VERSION
    );

    return true;
}

/**
 * Install the database schema when the plugin is activated.
 */
function bloom_activate(): void
{
    if (!bloom_install_schema()) {
        wp_die(
            'Bloom Intake could not initialize its database.',
            '',
            array('response' => 500)
        );
    }
}

register_activation_hook(
    __FILE__,
    'bloom_activate'
);

/**
 * Upgrade existing installations when the schema version changes.
 */
function bloom_maybe_upgrade_schema(): void
{
    $installed_version = get_option(
        'bloom_db_version',
        '0.0.0'
    );

    if (
        version_compare(
            (string) $installed_version,
            BLOOM_DB_VERSION,
            '<'
        )
    ) {
        bloom_install_schema();
    }
}

add_action(
    'init',
    'bloom_maybe_upgrade_schema',
    5
);



/* -------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */

/**
 * Register form assets without loading them globally.
 */
function bloom_register_assets(): void
{
    wp_register_style(
        'bloom-intake',
        plugin_dir_url(__FILE__) . 'bloom-intake.css',
        array(),
        BLOOM_INTAKE_VERSION
    );

    wp_register_script(
        'bloom-intake',
        plugin_dir_url(__FILE__) . 'bloom-intake.js',
        array(),
        BLOOM_INTAKE_VERSION,
        true
    );

    // Load assets early on pages containing the intake shortcode.
    if (is_singular()) {
        $post = get_queried_object();

        if (
            $post instanceof WP_Post &&
            has_shortcode($post->post_content, 'bloom_intake')
        ) {
            bloom_enqueue_assets();
        }
    }
}

add_action('wp_enqueue_scripts', 'bloom_register_assets');

/**
 * Load assets only when the intake form is needed.
 */
function bloom_enqueue_assets(): void
{
    wp_enqueue_style('bloom-intake');
    wp_enqueue_script('bloom-intake');
}


/* -------------------------------------------------------------------------
 * Form options
 * ---------------------------------------------------------------------- */

function bloom_funding_statuses(): array
{
    return array(
        'Not yet assessed',
        'Assessment booked',
        'Approved',
    );
}

function bloom_funding_types(): array
{
    return array(
        'Support at Home',
        'Private',
        'Other',
    );
}

function bloom_call_times(): array
{
    return array(
        'Morning',
        'Afternoon',
    );
}


/* -------------------------------------------------------------------------
 * Shortcode: [bloom_intake]
 * ---------------------------------------------------------------------- */

/**
 * Render and return the intake form at the shortcode position.
 */
function bloom_form(): string
{
    bloom_enqueue_assets();

    // Prevent duplicate HTML IDs if multiple forms are present.
    $id = wp_unique_id('bloom-');

    $status = isset($_GET['bloom_status']) &&
              is_string($_GET['bloom_status'])
        ? sanitize_key(wp_unslash($_GET['bloom_status']))
        : '';

    $messages = array(
        'success' => 'Thank you! We will call you soon.',
        'invalid' => 'Please check the form and complete all required fields.',
        'error'   => 'We could not save your enquiry. Please try again.',
    );

    ob_start();
    ?>

    <?php if (isset($messages[$status])) : ?>

        <div
            class="<?php echo 'success' === $status
                ? 'bloom-success'
                : 'bloom-error'; ?>"
            role="<?php echo 'success' === $status
                ? 'status'
                : 'alert'; ?>"
        >
            <?php echo esc_html($messages[$status]); ?>
        </div>

    <?php endif; ?>

    <form
        method="post"
        action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
        class="bloom-form"
    >
        <input
            type="hidden"
            name="action"
            value="bloom_submit"
        >

        <?php wp_nonce_field(
            'bloom_submit_enquiry',
            'bloom_nonce'
        ); ?>

        <label for="<?php echo esc_attr($id . 'name'); ?>">
            Full name
        </label>

        <input
            type="text"
            id="<?php echo esc_attr($id . 'name'); ?>"
            name="name"
            autocomplete="name"
            maxlength="100"
            required
        >

        <label for="<?php echo esc_attr($id . 'email'); ?>">
            Email
        </label>

        <input
            type="email"
            id="<?php echo esc_attr($id . 'email'); ?>"
            name="email"
            autocomplete="email"
            maxlength="100"
            required
        >

        <label for="<?php echo esc_attr($id . 'phone'); ?>">
            Phone
        </label>

        <input
            type="tel"
            id="<?php echo esc_attr($id . 'phone'); ?>"
            name="phone"
            autocomplete="tel"
            maxlength="32"
            required
        >

        <label for="<?php echo esc_attr($id . 'postcode'); ?>">
            Postcode
        </label>

        <input
            type="text"
            id="<?php echo esc_attr($id . 'postcode'); ?>"
            name="postcode"
            autocomplete="postal-code"
            inputmode="numeric"
            pattern="[0-9]{4}"
            maxlength="4"
            required
        >

        <label for="<?php echo esc_attr($id . 'funding-status'); ?>">
            Funding status
        </label>

        <select
            id="<?php echo esc_attr($id . 'funding-status'); ?>"
            name="funding_status"
            required
        >
            <?php foreach (bloom_funding_statuses() as $option) : ?>
                <option value="<?php echo esc_attr($option); ?>">
                    <?php echo esc_html($option); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="bloom-funding-type">

            <label for="<?php echo esc_attr($id . 'funding-type'); ?>">
                Funding type (if approved)
            </label>

            <select
                id="<?php echo esc_attr($id . 'funding-type'); ?>"
                name="funding_type"
            >
                <option value="">Select funding type</option>

                <?php foreach (bloom_funding_types() as $option) : ?>
                    <option value="<?php echo esc_attr($option); ?>">
                        <?php echo esc_html($option); ?>
                    </option>
                <?php endforeach; ?>
            </select>

        </div>

        <label for="<?php echo esc_attr($id . 'call-time'); ?>">
            Best time to call
        </label>

        <select
            id="<?php echo esc_attr($id . 'call-time'); ?>"
            name="call_time"
            required
        >
            <?php foreach (bloom_call_times() as $option) : ?>
                <option value="<?php echo esc_attr($option); ?>">
                    <?php echo esc_html($option); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="bloom-consent">
            <input
                type="checkbox"
                name="consent"
                value="1"
                required
            >
            I agree to be contacted
        </label>

        <button type="submit">Send</button>

    </form>

    <?php

    return (string) ob_get_clean();
}

add_shortcode('bloom_intake', 'bloom_form');


/* -------------------------------------------------------------------------
 * Submission helpers
 * ---------------------------------------------------------------------- */

/**
 * Read a scalar POST field safely.
 */
function bloom_post_value(string $key): string
{
    if (
        !isset($_POST[$key]) ||
        !is_string($_POST[$key])
    ) {
        return '';
    }

    return trim(wp_unslash($_POST[$key]));
}

/**
 * Redirect to the form without exposing personal information.
 */
function bloom_redirect(string $status): void
{
    $url = wp_validate_redirect(
        wp_get_referer() ?: home_url('/'),
        home_url('/')
    );

    $url = remove_query_arg(
        array('sent', 'name', 'bloom_status'),
        $url
    );

    wp_safe_redirect(
        add_query_arg('bloom_status', $status, $url),
        303
    );

    exit;
}


/* -------------------------------------------------------------------------
 * HubSpot integration
 * ---------------------------------------------------------------------- */

/**
 * Sync a saved enquiry to HubSpot.
 *
 * Returns false on failure without interrupting the local submission.
 */
function bloom_sync_hubspot(array $enquiry): bool
{
    if (empty(BLOOM_HUBSPOT_TOKEN)) {
        return false;
    }

    $response = wp_remote_post(
        'https://api.hubapi.com/crm/v3/objects/contacts',
        array(
            'timeout' => 5,
            'headers' => array(
                'Authorization' => 'Bearer ' . BLOOM_HUBSPOT_TOKEN,
                'Content-Type'  => 'application/json',
            ),
            'body' => wp_json_encode(
                array(
                    'properties' => array(
                        'email'     => $enquiry['email'],
                        'firstname' => $enquiry['name'],
                        'phone'     => $enquiry['phone'],
                    ),
                )
            ),
        )
    );

    if (is_wp_error($response)) {
        return false;
    }

    $status = wp_remote_retrieve_response_code($response);

    return $status >= 200 && $status < 300;
}


/* -------------------------------------------------------------------------
 * Handle submission
 * ---------------------------------------------------------------------- */

/**
 * Validate and persist an enquiry before external integrations.
 */
function bloom_handle_submission(): void
{
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '')) {
        wp_die(
            'Method not allowed.',
            '',
            array('response' => 405)
        );
    }

    if (!wp_verify_nonce(
        bloom_post_value('bloom_nonce'),
        'bloom_submit_enquiry'
    )) {
        wp_die(
            'Invalid or expired form request.',
            '',
            array('response' => 403)
        );
    }

    $name = sanitize_text_field(bloom_post_value('name'));
    $email = sanitize_email(bloom_post_value('email'));
    $phone = sanitize_text_field(bloom_post_value('phone'));
    $postcode = bloom_post_value('postcode');
    $funding_status = bloom_post_value('funding_status');
    $funding_type = bloom_post_value('funding_type');
    $call_time = bloom_post_value('call_time');
    $consent = bloom_post_value('consent');

    $phone_digits = preg_replace('/\D/', '', $phone);

    // Validate required fields, lengths and permitted values.
    if (
        '' === $name ||
        mb_strlen($name) > 100 ||
        !is_email($email) ||
        strlen($email) > 100 ||
        strlen($phone) > 32 ||
        !preg_match('/^\+?[0-9\s().-]+$/D', $phone) ||
        strlen($phone_digits) < 8 ||
        strlen($phone_digits) > 15 ||
        !preg_match('/^[0-9]{4}$/D', $postcode) ||
        !in_array(
            $funding_status,
            bloom_funding_statuses(),
            true
        ) ||
        !in_array(
            $call_time,
            bloom_call_times(),
            true
        ) ||
        '1' !== $consent
    ) {
        bloom_redirect('invalid');
    }

    // Enforce conditional funding rules on the server.
    if ('Approved' === $funding_status) {
        if (!in_array(
            $funding_type,
            bloom_funding_types(),
            true
        )) {
            bloom_redirect('invalid');
        }
    } else {
        $funding_type = '';
    }

    global $wpdb;

    $table = $wpdb->prefix . 'bloom_enquiries';

    $enquiry = array(
        'name'           => $name,
        'email'          => $email,
        'phone'          => $phone,
        'postcode'       => $postcode,
        'funding_status' => $funding_status,
        'funding_type'   => $funding_type,
        'call_time'      => $call_time,
    );

    // Do not accept submissions against an outdated schema.
    if (BLOOM_DB_VERSION !== get_option('bloom_db_version')) {
        bloom_redirect('error');
    }

    // Save locally before calling any external service.
    $inserted = $wpdb->insert(
        $table,
        $enquiry,
        array_fill(0, count($enquiry), '%s')
    );

    if (false === $inserted) {
        bloom_redirect('error');
    }

    $enquiry_id = (int) $wpdb->insert_id;

    // CRM failure must not invalidate a successfully saved enquiry.
    $crm_synced = bloom_sync_hubspot($enquiry);

    if (!$crm_synced) {
        error_log(
            'Bloom Intake: HubSpot sync unsuccessful for enquiry ID '
            . $enquiry_id
        );
    }

    // Use WordPress mail to support SMTP plugins.
    $subject = 'New Bloom Home Services enquiry';

    $message = sprintf(
        "A new enquiry has been saved.\n\n"
        . "Enquiry ID: %d\n"
        . "HubSpot sync: %s\n\n"
        . "View enquiry: %s",
        $enquiry_id,
        $crm_synced ? 'Successful' : 'Needs attention',
        admin_url('admin.php?page=bloom-enquiries')
    );

    if (!wp_mail(
        BLOOM_NOTIFY_EMAIL,
        $subject,
        $message
    )) {
        error_log(
            'Bloom Intake: Email notification unsuccessful for enquiry ID '
            . $enquiry_id
        );
    }

    // Local persistence succeeded.
    bloom_redirect('success');
}

add_action(
    'admin_post_bloom_submit',
    'bloom_handle_submission'
);

add_action(
    'admin_post_nopriv_bloom_submit',
    'bloom_handle_submission'
);


/* -------------------------------------------------------------------------
 * Admin page: list enquiries
 * ---------------------------------------------------------------------- */

/**
 * Register the enquiry administration menu.
 */
function bloom_admin_menu(): void
{
    add_menu_page(
        'Enquiries',
        'Enquiries',
        'manage_options',
        'bloom-enquiries',
        'bloom_admin_page',
        'dashicons-feedback'
    );
}

add_action('admin_menu', 'bloom_admin_menu');

/**
 * Display enquiries to authorized administrators.
 */
function bloom_admin_page(): void
{
    if (!current_user_can('manage_options')) {
        wp_die(
            'You do not have permission to view enquiries.',
            '',
            array('response' => 403)
        );
    }

    global $wpdb;

    $table = $wpdb->prefix . 'bloom_enquiries';

    // Validate and sanitize search input.
    $search = '';

    if (isset($_GET['s']) && is_string($_GET['s'])) {
        $search = sanitize_text_field(
            wp_unslash($_GET['s'])
        );
    }

    // Escape LIKE wildcards and parameterize the query.
    $like = '%' . $wpdb->esc_like($search) . '%';

    $sql = $wpdb->prepare(
        "SELECT id, name, email, phone,
                funding_status, funding_type, created_at
         FROM {$table}
         WHERE name LIKE %s
         ORDER BY id DESC",
        $like
    );

    $rows = $wpdb->get_results($sql);

    // Handle database errors without exposing internal details.
    if ($wpdb->last_error) {
        wp_die(
            'Unable to load enquiries.',
            '',
            array('response' => 500)
        );
    }

    // Generate an authenticated, nonce-protected export URL.
    $export_url = wp_nonce_url(
        admin_url('admin-post.php?action=bloom_export'),
        'bloom_export'
    );

    ?>

    <div class="wrap">

        <h1>Enquiries</h1>

        <form
            method="get"
            action="<?php echo esc_url(admin_url('admin.php')); ?>"
        >
            <input
                type="hidden"
                name="page"
                value="bloom-enquiries"
            >

            <label
                for="bloom-search"
                class="screen-reader-text"
            >
                Search enquiries by name
            </label>

            <input
                type="search"
                id="bloom-search"
                name="s"
                value="<?php echo esc_attr($search); ?>"
                placeholder="Search by name"
            >

            <button type="submit" class="button">
                Search
            </button>
        </form>

        <p>
            <a
                class="button"
                href="<?php echo esc_url($export_url); ?>"
            >
                Export CSV
            </a>
        </p>

        <table class="widefat striped">

            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Funding</th>
                    <th scope="col">Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($rows)) : ?>

                    <tr>
                        <td colspan="5">
                            No enquiries found.
                        </td>
                    </tr>

                <?php else : ?>

                    <?php foreach ($rows as $row) : ?>

                        <tr>
                            <td>
                                <?php echo esc_html((string) $row->name); ?>
                            </td>

                            <td>
                                <?php echo esc_html((string) $row->email); ?>
                            </td>

                            <td>
                                <?php echo esc_html((string) $row->phone); ?>
                            </td>

                            <td>
                                <?php
                                echo esc_html(
                                    (string) $row->funding_status
                                );

                                if (!empty($row->funding_type)) {
                                    echo ' / ';

                                    echo esc_html(
                                        (string) $row->funding_type
                                    );
                                }
                                ?>
                            </td>

                            <td>
                                <?php echo esc_html((string) $row->created_at); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <?php
}


/* -------------------------------------------------------------------------
 * CSV export
 * ---------------------------------------------------------------------- */

/**
 * Mitigate spreadsheet formula injection.
 *
 * @param mixed $value CSV cell value.
 * @return string Spreadsheet-safe value.
 */
function bloom_csv_safe_cell($value): string
{
    $value = (string) $value;

    if (
        preg_match(
            '/^(?:[\s\x00-\x1F]*[=+\-@]|\t|\r|\n)/u',
            $value
        )
    ) {
        return "'" . $value;
    }

    return $value;
}

/**
 * Export enquiries for authorized administrators.
 */
function bloom_export(): void
{
    // Authorization.
    if (!current_user_can('manage_options')) {
        wp_die(
            'You do not have permission to export enquiries.',
            '',
            array('response' => 403)
        );
    }

    // CSRF protection.
    check_admin_referer('bloom_export');

    global $wpdb;

    $table = $wpdb->prefix . 'bloom_enquiries';

    $columns = array(
        'id',
        'name',
        'email',
        'phone',
        'postcode',
        'funding_status',
        'funding_type',
        'call_time',
        'created_at',
    );

    $rows = $wpdb->get_results(
        "SELECT id, name, email, phone, postcode,
                funding_status, funding_type,
                call_time, created_at
         FROM {$table}
         ORDER BY id DESC",
        ARRAY_A
    );

    if ($wpdb->last_error) {
        wp_die(
            'Unable to export enquiries.',
            '',
            array('response' => 500)
        );
    }

    $output = fopen('php://output', 'w');

    if (false === $output) {
        wp_die(
            'Unable to generate the CSV export.',
            '',
            array('response' => 500)
        );
    }

    // Prevent caching of sensitive enquiry information.
    nocache_headers();

    header('Content-Type: text/csv; charset=UTF-8');

    header(
        'Content-Disposition: attachment; filename="enquiries.csv"'
    );

    header('X-Content-Type-Options: nosniff');

    // Write column headers.
    fputcsv($output, $columns, ',', '"', '');

    // Write rows in the same order as the column headers.
    foreach ($rows as $row) {
        $values = array();

        foreach ($columns as $column) {
            $values[] = bloom_csv_safe_cell(
                $row[$column] ?? ''
            );
        }

        fputcsv($output, $values, ',', '"', '');
    }

    fclose($output);

    exit;
}

add_action('admin_post_bloom_export', 'bloom_export');
