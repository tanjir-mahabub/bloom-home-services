
<?php
/**
 * Shared data and presentation helpers.
 */

defined('ABSPATH') || exit;


/**
 * Determine whether the current page uses
 * the Bloom Get Started template.
 */
function bloom_theme_is_get_started(): bool
{
    return is_page() && (
        is_page_template('page-get-started.php')
        || (
            is_page('get-started')
            && !get_page_template_slug(
                get_queried_object_id()
            )
        )
    );
}


/**
 * Default business information from
 * the supplied knowledge base.
 */
function bloom_theme_business_defaults(): array
{
    return [
        'phone' => '1800 160 401',

        'address' => '',

        'hours' =>
            'Monday to Friday, 8:30 am – 5:00 pm. '
            . 'Closed weekends and public holidays.',

        'areas' =>
            'Bloomfield North, Bloomfield South, Riverside',
    ];
}


/**
 * Retrieve editable business information.
 */
function bloom_theme_business(string $key): string
{
    $defaults = bloom_theme_business_defaults();

    return (string) get_theme_mod(
        'bloom_' . $key,
        $defaults[$key] ?? ''
    );
}


/**
 * Generate a click-to-call telephone URL.
 */
function bloom_theme_phone_link(): string
{
    $phone = preg_replace(
        '/[^0-9+]/',
        '',
        bloom_theme_business('phone')
    );

    return 'tel:' . $phone;
}


/**
 * Default page field values.
 *
 * These are fallback values for a fresh installation.
 * Administrators can override them in the page editor.
 */
function bloom_theme_field_defaults(): array
{
    return [
        'eyebrow' =>
            'Support at home',

        'hero_subtitle' =>
            'Personalised home care to help you live '
            . 'safely and independently at home.',

        'cta_label' =>
            'Request a free intro call',

        'faq_heading' =>
            'Frequently asked questions',

        'meta_description' =>
            'Get started with Bloom Home Services. '
            . 'Book a free 20-minute intro call, '
            . 'explore home care services and funding options, '
            . 'or request a callback.',

        'faq_1_q' =>
            'What services does Bloom provide?',

        'faq_1_a' =>
            'We offer domestic help, personal care, '
            . 'meal preparation and delivered meals, '
            . 'transport to appointments, and light garden '
            . 'and home maintenance. We do not provide '
            . 'nursing procedures, medication changes '
            . 'or 24-hour live-in care.',

        'faq_2_q' =>
            'Which areas do you cover?',

        'faq_2_a' =>
            'We cover Bloomfield North, Bloomfield South '
            . 'and Riverside. We do not currently service '
            . 'any other areas.',

        'faq_3_q' =>
            'How much does home care cost?',

        'faq_3_a' =>
            'Costs depend on your care plan. '
            . 'A Care Adviser explains costs during '
            . 'a free introductory call.',

        'faq_4_q' =>
            'What funding do you accept?',

        'faq_4_a' =>
            'We work with government-funded Support at Home '
            . 'clients and private-pay clients.',

        'faq_5_q' =>
            'When can services start?',

        'faq_5_a' =>
            'After discussing your needs and funding '
            . 'and agreeing a care plan, services usually '
            . 'start within 1–2 weeks.',
    ];
}


/**
 * Retrieve an editable page field.
 *
 * Explicitly saved empty values are respected.
 */
function bloom_theme_field(
    int $post_id,
    string $key
): string {
    $meta_key = '_bloom_' . $key;

    if (metadata_exists(
        'post',
        $post_id,
        $meta_key
    )) {
        return (string) get_post_meta(
            $post_id,
            $meta_key,
            true
        );
    }

    $defaults = bloom_theme_field_defaults();

    return $defaults[$key] ?? '';
}


/**
 * Retrieve complete FAQ question and answer pairs.
 *
 * Both visible HTML and JSON-LD use this function.
 */
function bloom_theme_faqs(int $post_id): array
{
    $faqs = [];

    for ($i = 1; $i <= 5; $i++) {

        $question = trim(
            bloom_theme_field(
                $post_id,
                "faq_{$i}_q"
            )
        );

        $answer = trim(
            bloom_theme_field(
                $post_id,
                "faq_{$i}_a"
            )
        );

        if ($question === '' || $answer === '') {
            continue;
        }

        $faqs[] = [
            'question' => $question,
            'answer' => $answer,
        ];
    }

    return $faqs;
}
