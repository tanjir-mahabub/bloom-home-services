
<?php
/**
 * Bloom Home Services theme bootstrap.
 */

defined('ABSPATH') || exit;

require_once get_template_directory()
    . '/inc/template-helpers.php';

require_once get_template_directory()
    . '/inc/customizer.php';

require_once get_template_directory()
    . '/inc/page-fields.php';

require_once get_template_directory()
    . '/inc/seo.php';


/**
 * Register theme features.
 */
add_action('after_setup_theme', function (): void {

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', [
        'height' => 64,
        'width' => 240,
        'flex-height' => true,
        'flex-width' => true,
    ]);

    add_theme_support('html5', [
        'search-form',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'primary' => __(
            'Primary navigation',
            'bloom-theme'
        ),
    ]);

    add_image_size(
        'bloom-hero',
        1200,
        800,
        true
    );
});


/**
 * Load theme assets.
 */
add_action('wp_enqueue_scripts', function (): void {

    wp_enqueue_style(
        'bloom-theme',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

}, 20);
