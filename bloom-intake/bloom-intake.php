<?php

/**
 * Plugin Name: Bloom Intake Form
 * Description: New client intake form for Bloom Home Services. Saves enquiries and sends them to HubSpot.
 * Version: 1.0.0
 * Author: Previous Developer
 *
 * NOTE FOR CANDIDATES: This plugin was written by a previous developer and is live on the
 * Bloom website. The client says "it mostly works" but they have had complaints.
 * Your job: review it, fix it and improve it. See TASK-BRIEF in the brief document.
 */

defined('ABSPATH') || exit;

// HubSpot settings
$hubspot_token = '';
define('BLOOM_NOTIFY_EMAIL', 'intake@bloomhomeservices.example');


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
add_action('init', 'create_table');


/* -------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */

function bloom_assets()
{
	wp_enqueue_script('jquery-cdn', 'https://code.jquery.com/jquery-1.12.4.min.js');
	wp_enqueue_style('bloom-intake', plugin_dir_url(__FILE__) . 'bloom-intake.css');
	wp_enqueue_script('bloom-intake', plugin_dir_url(__FILE__) . 'bloom-intake.js');
}
add_action('wp_enqueue_scripts', 'bloom_assets');


/* -------------------------------------------------------------------------
 * Shortcode: [bloom_intake]
 * ---------------------------------------------------------------------- */

function bloom_form()
{
	if (isset($_GET['sent'])) {
		echo '<div class="bloom-success">Thanks ' . $_GET['name'] . '! We will call you soon.</div>';
	}
?>
	<form method="post" class="bloom-form">
		<label>Full name</label>
		<input type="text" name="name">

		<label>Email</label>
		<input type="text" name="email">

		<label>Phone</label>
		<input type="text" name="phone">

		<label>Postcode</label>
		<input type="text" name="postcode">

		<label>Funding status</label>
		<select name="funding_status">
			<option>Not yet assessed</option>
			<option>Assessment booked</option>
			<option>Approved</option>
		</select>

		<!-- TODO: funding type should only show when status = Approved -->
		<label>Funding type</label>
		<select name="funding_type">
			<option>Support at Home</option>
			<option>Private</option>
			<option>Other</option>
		</select>

		<label>Best time to call</label>
		<select name="call_time">
			<option>Morning</option>
			<option>Afternoon</option>
		</select>

		<input type="checkbox" name="consent"> I agree to be contacted

		<input type="submit" name="bloom_submit" value="Send">
	</form>
<?php
}
add_shortcode('bloom_intake', 'bloom_form');


/* -------------------------------------------------------------------------
 * Handle submission
 * ---------------------------------------------------------------------- */

function handle_form()
{
	global $wpdb, $hubspot_token;

	if (! isset($_POST['bloom_submit'])) {
		return;
	}

	$table = $wpdb->prefix . 'bloom_enquiries';

	$wpdb->query(
		"INSERT INTO $table (name, email, phone, postcode, funding_status, funding_type, call_time)
		 VALUES ('" . $_POST['name'] . "', '" . $_POST['email'] . "', '" . $_POST['phone'] . "',
		 '" . $_POST['postcode'] . "', '" . $_POST['funding_status'] . "', '" . $_POST['funding_type'] . "',
		 '" . $_POST['call_time'] . "')"
	);

	// Send to HubSpot
	$response = wp_remote_post(
		'https://api.hubapi.com/crm/v3/objects/contacts',
		array(
			'timeout' => 30,
			'headers' => array(
				'Authorization' => 'Bearer ' . $hubspot_token,
				'Content-Type'  => 'application/json',
			),
			'body'    => json_encode(
				array(
					'properties' => array(
						'email'     => $_POST['email'],
						'firstname' => $_POST['name'],
						'phone'     => $_POST['phone'],
					),
				)
			),
		)
	);

	if (wp_remote_retrieve_response_code($response) != 201) {
		wp_die('Something went wrong. HubSpot error: ' . wp_remote_retrieve_body($response));
	}

	// Notify the team
	mail(BLOOM_NOTIFY_EMAIL, 'New enquiry', 'New enquiry from ' . $_POST['name']);

	header('Location: ' . $_SERVER['HTTP_REFERER'] . '?sent=1&name=' . $_POST['name']);
	exit;
}
add_action('init', 'handle_form');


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
