
<?php

/**
 * Bloom Intake — Local development test fixtures.
 *
 * Seeds fictional enquiry records for:
 * - Normal enquiry rendering
 * - Admin search
 * - Stored HTML escaping
 * - CSV formula injection mitigation
 *
 * Usage:
 * wp eval-file wp-content/plugins/bloom-intake/tests/seed-enquiries.php
 */

defined('ABSPATH') || exit;

if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}

if ('local' !== wp_get_environment_type()) {
    WP_CLI::error(
        'This fixture may only run in a local environment.'
    );
}

global $wpdb;

$table = $wpdb->prefix . 'bloom_enquiries';

$fixtures = array(
    array(
        'name'           => 'Bloom Test Client',
        'email'          => 'bloom-test@example.com',
        'phone'          => '491570159',
        'postcode'       => '2000',
        'funding_status' => 'Approved',
        'funding_type'   => 'Support at Home',
        'call_time'      => 'Morning',
    ),
    array(
        'name'           => '<b>Bloom Security Test</b>',
        'email'          => 'bloom-security-test@example.com',
        'phone'          => '491570160',
        'postcode'       => '3000',
        'funding_status' => 'Approved',
        'funding_type'   => 'Private',
        'call_time'      => 'Afternoon',
    ),
    array(
        'name'           => '=1+1',
        'email'          => 'bloom-csv-test@example.com',
        'phone'          => '491570161',
        'postcode'       => '4000',
        'funding_status' => 'Not yet assessed',
        'funding_type'   => '',
        'call_time'      => 'Morning',
    ),
    array(
        'name'           => "James O'Connor",
        'email'          => 'bloom-search-test@example.com',
        'phone'          => '491570162',
        'postcode'       => '5000',
        'funding_status' => 'Assessment booked',
        'funding_type'   => '',
        'call_time'      => 'Afternoon',
    ),
);

foreach ($fixtures as $fixture) {

    // Remove only previous copies of this test record.
    $deleted = $wpdb->delete(
        $table,
        array('email' => $fixture['email']),
        array('%s')
    );

    if (false === $deleted) {
        WP_CLI::error(
            'Unable to remove previous fixture: '
            . $fixture['email']
        );
    }

    // Insert fictional data directly into the database.
    $result = $wpdb->insert(
        $table,
        $fixture,
        array(
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
        )
    );

    if (false === $result) {
        WP_CLI::error(
            'Unable to insert fixture: '
            . $fixture['email']
        );
    }

    WP_CLI::log(
        'Created enquiry ID: ' . $wpdb->insert_id
        . ' | ' . $fixture['email']
    );
}

WP_CLI::success(
    count($fixtures) . ' test enquiries created.'
);
