
<?php
/**
 * Template Name: Bloom Get Started
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) : the_post();

    $page_id = get_the_ID();

    $faqs = bloom_theme_faqs($page_id);

    $eyebrow = bloom_theme_field(
        $page_id,
        'eyebrow'
    );

    $hero_subtitle = bloom_theme_field(
        $page_id,
        'hero_subtitle'
    );

    $cta_label = bloom_theme_field(
        $page_id,
        'cta_label'
    );

    $faq_heading = bloom_theme_field(
        $page_id,
        'faq_heading'
    );

    $fallback_image = get_template_directory()
        . '/assets/images/home-care.webp';
?>

<main id="main-content" tabindex="-1">

    <!-- Hero section -->
    <section class="hero" aria-labelledby="hero-title">

        <div class="container hero-inner">

            <div class="hero-copy">

                <?php if ($eyebrow !== '') : ?>

                    <p class="eyebrow">
                        <?php echo esc_html($eyebrow); ?>
                    </p>

                <?php endif; ?>

                <h1 id="hero-title">
                    <?php echo esc_html(get_the_title()); ?>
                </h1>

                <?php if ($hero_subtitle !== '') : ?>

                    <p class="hero-subtitle">
                        <?php echo esc_html(
                            $hero_subtitle
                        ); ?>
                    </p>

                <?php endif; ?>

                <a
                    class="button"
                    href="#request-callback"
                >
                    <?php echo esc_html(
                        $cta_label ?: 'Request a callback'
                    ); ?>
                </a>

                <p class="hero-call">

                    Or call

                    <a href="<?php echo esc_url(
                        bloom_theme_phone_link()
                    ); ?>">

                        <?php echo esc_html(
                            bloom_theme_business('phone')
                        ); ?>

                    </a>

                </p>

            </div>

            <div class="hero-media">

                <?php if (has_post_thumbnail()) : ?>

                    <?php the_post_thumbnail(
                        'bloom-hero',
                        [
                            'class' => 'hero-image',
                            'loading' => 'eager',
                            'fetchpriority' => 'high',
                            'decoding' => 'async',
                            'sizes' =>
                                '(max-width: 767px) '
                                . 'calc(100vw - 32px), '
                                . '(max-width: 1240px) '
                                . '48vw, 570px',
                        ]
                    ); ?>

                <?php elseif (
                    is_readable($fallback_image)
                ) : ?>

                    <?php
                    $size = getimagesize(
                        $fallback_image
                    );
                    ?>

                    <img
                        class="hero-image"

                        src="<?php echo esc_url(
                            get_template_directory_uri()
                            . '/assets/images/home-care.webp'
                        ); ?>"

                        width="<?php echo esc_attr(
                            (string) ($size[0] ?? 1200)
                        ); ?>"

                        height="<?php echo esc_attr(
                            (string) ($size[1] ?? 800)
                        ); ?>"

                        alt=""
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >

                <?php else : ?>

                    <img
                        class="hero-image"

                        src="<?php echo esc_url(
                            get_template_directory_uri()
                            . '/assets/images/home-care.svg'
                        ); ?>"

                        width="1200"
                        height="800"
                        alt=""
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!--
        Editable Gutenberg content.

        The introduction, section headings
        and intake shortcode are managed
        through the WordPress Page Editor.

        No hardcoded form rendering is required.
    -->

    <div class="container get-started-content section-space">

        <?php the_content(); ?>

    </div>


    <!-- Dynamic frequently asked questions -->

    <?php if ($faqs) : ?>

        <section
            class="container faq section-space"
            aria-labelledby="faq-title"
        >

            <h2 id="faq-title">

                <?php echo esc_html(
                    $faq_heading
                    ?: 'Frequently asked questions'
                ); ?>

            </h2>

            <?php foreach ($faqs as $faq) : ?>

                <article class="faq-item">

                    <h3>
                        <?php echo esc_html(
                            $faq['question']
                        ); ?>
                    </h3>

                    <p>
                        <?php echo nl2br(
                            esc_html($faq['answer'])
                        ); ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </section>

    <?php endif; ?>

</main>

<?php endwhile; ?>

<?php get_footer(); ?>
