<?php
defined('ABSPATH') || exit;
$address = trim(bloom_theme_business('address'));
?>
<footer class="site-footer">
    <div class="container footer-inner">
        <section>
            <h2><?php echo esc_html(get_bloginfo('name')); ?></h2>
            <?php if (get_bloginfo('description')) : ?>
                <p><?php echo esc_html(get_bloginfo('description')); ?></p>
            <?php endif; ?>
        </section>
        <section>
            <h2>Contact us</h2>
            <p><a href="<?php echo esc_url(bloom_theme_phone_link()); ?>"><?php echo esc_html(bloom_theme_business('phone')); ?></a></p>
            <p><?php echo nl2br(esc_html(bloom_theme_business('hours'))); ?></p>
            <?php if ($address !== '') : ?>
                <address><?php echo nl2br(esc_html($address)); ?></address>
            <?php else : ?>
                <p>Office address not supplied. Please call us for location details.</p>
            <?php endif; ?>
        </section>
        <section>
            <h2>Service areas</h2>
            <p><?php echo nl2br(esc_html(bloom_theme_business('areas'))); ?></p>
        </section>
    </div>
    <div class="container footer-bottom">
        <p>For emergencies, call <a href="tel:000">000</a>. Bloom is not an emergency service.</p>
        <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?>. Fictional assessment website.</p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>