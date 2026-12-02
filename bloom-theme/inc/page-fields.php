
<?php
/**
 * Native editable page fields.
 *
 * Includes nonce verification, capability checks,
 * sanitization and escaped admin output.
 */

defined('ABSPATH') || exit;


/**
 * Define editable page fields.
 *
 * The second array value indicates
 * whether a textarea should be used.
 */
function bloom_theme_page_fields(): array
{
    $fields = [
        'eyebrow' => [
            'Hero eyebrow',
            false,
        ],

        'hero_subtitle' => [
            'Hero description',
            true,
        ],

        'cta_label' => [
            'Hero button label',
            false,
        ],

        'faq_heading' => [
            'FAQ section heading',
            false,
        ],

        'meta_description' => [
            'SEO meta description',
            true,
        ],
    ];

    for ($i = 1; $i <= 5; $i++) {

        $fields["faq_{$i}_q"] = [
            "FAQ {$i} question",
            false,
        ];

        $fields["faq_{$i}_a"] = [
            "FAQ {$i} answer",
            true,
        ];
    }

    return $fields;
}


/**
 * Register the native page meta box.
 */
add_action('add_meta_boxes_page', function (): void {

    add_meta_box(
        'bloom_get_started_fields',
        'Bloom — Get Started content',
        'bloom_theme_render_fields',
        'page',
        'normal',
        'high'
    );

});


/**
 * Render editable page fields.
 */
function bloom_theme_render_fields(
    WP_Post $post
): void {
    wp_nonce_field(
        'bloom_save_page_fields',
        'bloom_page_nonce'
    );

    echo '<p>';

    echo esc_html(
        'Used by the Bloom Get Started template. '
        . 'Edit the page title, introduction, intake '
        . 'Shortcode block and Featured Image '
        . 'in the standard page editor. '
        . 'Use H2 headings and keep the request-callback '
        . 'anchor on the form group. '
        . 'Clear both FAQ fields to hide a question.'
    );

    echo '</p>';

    foreach (
        bloom_theme_page_fields()
        as $key => [$label, $multiline]
    ) {
        $id = 'bloom_field_' . $key;

        $name = 'bloom_fields[' . $key . ']';

        $value = bloom_theme_field(
            $post->ID,
            $key
        );

        printf(
            '<p><label for="%s"><strong>%s</strong>'
            . '</label><br>',
            esc_attr($id),
            esc_html($label)
        );

        if ($multiline) {

            printf(
                '<textarea class="large-text" rows="3" '
                . 'id="%s" name="%s">%s</textarea>',
                esc_attr($id),
                esc_attr($name),
                esc_textarea($value)
            );

        } else {

            printf(
                '<input type="text" class="large-text" '
                . 'id="%s" name="%s" value="%s">',
                esc_attr($id),
                esc_attr($name),
                esc_attr($value)
            );
        }

        echo '</p>';
    }
}


/**
 * Save page fields securely.
 */
add_action(
    'save_post_page',
    function (int $post_id): void {

        // Ignore automatic saves and revisions.
        if (
            wp_is_post_autosave($post_id)
            || wp_is_post_revision($post_id)
        ) {
            return;
        }

        // Verify that the current user can edit the page.
        if (!current_user_can(
            'edit_post',
            $post_id
        )) {
            return;
        }

        // Verify the submitted nonce.
        $nonce = $_POST['bloom_page_nonce'] ?? null;

        if (
            !is_string($nonce)
            || !wp_verify_nonce(
                sanitize_text_field(
                    wp_unslash($nonce)
                ),
                'bloom_save_page_fields'
            )
        ) {
            return;
        }

        $submitted = $_POST['bloom_fields'] ?? null;

        if (!is_array($submitted)) {
            return;
        }

        // Only process known, explicitly allowed fields.
        foreach (
            bloom_theme_page_fields()
            as $key => [$label, $multiline]
        ) {
            if (
                !isset($submitted[$key])
                || !is_string($submitted[$key])
            ) {
                continue;
            }

            $value = wp_unslash(
                $submitted[$key]
            );

            $value = $multiline
                ? sanitize_textarea_field($value)
                : sanitize_text_field($value);

            update_post_meta(
                $post_id,
                '_bloom_' . $key,
                wp_slash($value)
            );
        }
    }
);
