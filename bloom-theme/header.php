<?php
defined('ABSPATH') || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header">
    <div class="container header-inner">
        <div class="site-brand">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="brand-link" href="<?php echo esc_url(home_url('/')); ?>">
                    <span class="brand-mark" aria-hidden="true">B</span>
                    <span><?php echo esc_html(get_bloginfo('name')); ?></span>
                </a>
            <?php endif; ?>
        </div>
        <?php if (has_nav_menu('primary')) : ?>
            <nav aria-label="Primary navigation">
                <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => false, 'depth' => 1]); ?>
            </nav>
        <?php endif; ?>
        <a class="header-phone" href="<?php echo esc_url(bloom_theme_phone_link()); ?>">
            Call <?php echo esc_html(bloom_theme_business('phone')); ?>
        </a>
    </div>
</header>