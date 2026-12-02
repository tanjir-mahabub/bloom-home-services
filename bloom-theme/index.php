<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="main-content" tabindex="-1" class="container page-content">
    <?php if (is_singular() && have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><?php echo esc_html(get_the_title()); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php elseif (have_posts()) : ?>
        <h1><?php echo esc_html(get_bloginfo('name')); ?></h1>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a></h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <h1>Page not found</h1>
        <p>Visit <a href="<?php echo esc_url(home_url('/')); ?>">our homepage</a> for assistance.</p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>