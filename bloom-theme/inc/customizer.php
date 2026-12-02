<?php
/** Editable global business details. */
defined('ABSPATH') || exit;

function bloom_theme_sanitize_phone($value): string
{
    $value = sanitize_text_field($value);
    $number = preg_replace('/[^0-9+]/', '', $value);
    return preg_match('/^\+?[0-9]{8,15}$/D', $number)
        ? $value : bloom_theme_business_defaults()['phone'];
}

add_action('customize_register', function (WP_Customize_Manager $manager): void {
    $manager->add_section('bloom_business', [
        'title' => __('Bloom Business Settings', 'bloom-theme'),
        'priority' => 35,
    ]);
    $labels = [
        'phone' => 'Business phone',
        'address' => 'Office address (verified address only)',
        'hours' => 'Office hours',
        'areas' => 'Service areas (comma-separated)',
    ];
    foreach (bloom_theme_business_defaults() as $key => $default) {
        $id = 'bloom_' . $key;
        $manager->add_setting($id, [
            'default' => $default,
            'sanitize_callback' => $key === 'phone'
                ? 'bloom_theme_sanitize_phone' : 'sanitize_textarea_field',
        ]);
        $manager->add_control($id, [
            'section' => 'bloom_business',
            'label' => $labels[$key],
            'type' => $key === 'phone' ? 'text' : 'textarea',
        ]);
    }
});