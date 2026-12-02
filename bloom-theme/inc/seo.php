<?php
/** Metadata and JSON-LD for the Get Started page only. */
defined('ABSPATH') || exit;

add_action('wp_head', function (): void {
    if (!bloom_theme_is_get_started()) {
        return;
    }
    $page_id = get_queried_object_id();
    $description = bloom_theme_field($page_id, 'meta_description');
    if ($description !== '') {
        printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($description));
    }
    // WordPress core emits the title and canonical URL. Do not duplicate them.
    $url = wp_get_canonical_url($page_id) ?: get_permalink($page_id);
    $org_id = home_url('/#organization');
    $organization = [
        '@type' => 'Organization',
        '@id' => $org_id,
        'name' => get_bloginfo('name'),
        'url' => home_url('/'),
        'telephone' => bloom_theme_business('phone'),
        'areaServed' => array_values(array_filter(array_map('trim', explode(',', bloom_theme_business('areas'))))),
    ];
    $address = trim(bloom_theme_business('address'));
    if ($address !== '') {
        $organization['address'] = $address;
    }
    $faqs = bloom_theme_faqs($page_id);
    $page = [
        '@type' => $faqs ? 'FAQPage' : 'WebPage',
        '@id' => $url . '#webpage',
        'url' => $url,
        'name' => get_the_title($page_id),
        'description' => $description,
        'publisher' => ['@id' => $org_id],
    ];
    if ($faqs) {
        $page['mainEntity'] = array_map(static function (array $faq): array {
            return [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ];
        }, $faqs);
    }
    $schema = ['@context' => 'https://schema.org', '@graph' => [$organization, $page]];
    // HEX_TAG prevents a stored string from closing the script element.
    $json = wp_json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json !== false) {
        echo '<script type="application/ld+json">' . $json . "</script>\n";
    }
}, 5);
