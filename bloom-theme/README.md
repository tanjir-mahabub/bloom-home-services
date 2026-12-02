# Bloom Home Services — Get Started theme

A lightweight classic WordPress theme for the fictional Bloom assessment. PHP 8.1+; WordPress 6.4+; no page builder, paid plugin or frontend build step. The intake form uses the existing `bloom-intake` plugin, not duplicated form logic.

## Installation

1. Copy `bloom-theme/` into `wp-content/themes/` (or use a local directory junction for development). Activate the theme and the fixed `bloom-intake` plugin.
2. Under Settings → General, set Site Title to `Bloom Home Services` and Tagline to `Helping older people live safely and independently at home.`
3. Under Pages, create or edit the published page `Get started with Bloom` with slug `get-started`. Select the **Bloom Get Started** page template. Set it as the static homepage if desired. Use native Gutenberg blocks for the introduction and intake form. In the editor, add the content below using the Code editor, then switch back to the Visual editor and update the page.
4. Use this introduction: “Book a free 20-minute intro call or ask us to call you back. A Care Adviser checks your needs and funding, then we agree a care plan together. Services usually start within 1–2 weeks.” Add an H2 before the introduction. Below it, add a Group block with HTML anchor `request-callback` and additional CSS class `form-card`, containing an H2, a short paragraph and one Shortcode block with `[bloom_intake]`. The hero CTA targets this anchor. Keep one H1 (the template title), one shortcode and four or five complete FAQs.
5. The original, compact SVG hero illustration is bundled in `assets/images/home-care.svg`. Optionally add a licensed WebP photo as `assets/images/home-care.webp` or upload one to the Media Library and set it as the page's Featured Image. WordPress then provides responsive image candidates and editable alt text. The priority is Featured Image, bundled WebP, bundled SVG.
6. In Appearance → Customize → Bloom Business Settings, manage phone, office hours, address and comma-separated service areas. Configure the logo in Site Identity and optionally assign a menu to Primary navigation.
7. Edit the `Bloom — Get Started content` panel in the page editor to manage hero copy, CTA label, FAQ section heading, meta description and five FAQ pairs. Keep four or five complete FAQs. The CTA always points to the intake form. Update dependent FAQ or page copy when changing business details.

## Reproducible page content

Paste the following into the page Code editor (replace existing content, not append). Switch back to the Visual editor and save the page.

`setup/get-started-content.html`.

```html
<!-- wp:heading -->
<h2 class="wp-block-heading">How do I get started with Bloom?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>
  Book a free 20-minute intro call or ask us to call you back. A Care Adviser
  checks your needs and funding, then we agree a care plan together. Services
  usually start within 1–2 weeks.
</p>
<!-- /wp:paragraph -->

<!-- wp:group {"anchor":"request-callback","className":"form-card","layout":{"type":"default"}} -->
<div id="request-callback" class="wp-block-group form-card">
  <!-- wp:heading -->
  <h2 class="wp-block-heading">Request a callback</h2>
  <!-- /wp:heading -->

  <!-- wp:paragraph -->
  <p>Tell us a little about yourself and a Care Adviser can contact you.</p>
  <!-- /wp:paragraph -->

  <!-- wp:shortcode -->
  [bloom_intake]
  <!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
```

## Optional hero photo source

Representative stock photograph: Jsme MILA, [Caregiver Assisting Elderly Woman in Home Setting](https://www.pexels.com/photo/caregiver-assisting-elderly-woman-in-home-setting-29372536/) on Pexels, subject to the [Pexels License](https://www.pexels.com/license/). This depicts illustrative care, not actual Bloom staff or clients. Download the image, resize to approximately 1200 × 800 pixels, export as WebP (quality about 75–80), and check the actual visual quality and file size. If using a different licensed image, update the credit and alternative text. The bundled illustration and fallback photo are decorative; a Featured Image may have descriptive alt text. No remote image requests are used by the theme.

## Design decisions and limitations

- Defaults come from the supplied knowledge base, while WordPress settings, page metadata and the editor allow content changes without modifying PHP. The editor controls the introduction and form placement through native blocks rendered with `the_content()`. The plugin detects the shortcode in post content and enqueues its own assets; the theme does not call plugin internals. Keep the plugin active: otherwise the shortcode may appear as text.
- Native theme settings and meta boxes avoid third-party dependencies. The FAQ HTML and JSON-LD use the same helper. WordPress manages the title and canonical link; the theme provides description and schema only for the Get Started page. Avoid duplicate metadata if installing an SEO plugin.
- The supplied knowledge base does not contain an office street address. The footer discloses this omission and the schema does not invent an address. Add only a verified address in the Customizer. The address requirement remains incomplete until one is supplied.
- The page is a local assessment demo, not an actual care provider. Do not publish it as a real business. Public deployment, consent, analytics and operational settings are outside the assessment scope.
- Featured images, page edits, menus and theme settings are stored in the WordPress database; the setup instructions, block markup and bundled fallback image allow reproduction without a DB dump.

## Verification

- PHP syntax: all theme PHP files were linted successfully in the preparation environment. Run PHP lint again on the local WordPress PHP version.
- Verify the page in a logged-out browser on desktop and mobile. Confirm one H1, five FAQs, a single intake form, no layout overflow, visible phone link and conditional funding field.
- Verify the meta description and JSON-LD in rendered page source, and change one FAQ in the dashboard to confirm the visible answer and schema both update. Restore the original grounded answer after the test.
- Test form submission with fictional details against the Part 1 plugin and confirm its actual result. Use the existing test integration settings, not real customer data.
- See [verification evidence](evidence/README.md) for measured results, verification details and limitations.
- View the [mobile page screenshot](evidence/mobile.jpg).
- Review the [mobile Lighthouse report](evidence/lighthouse-mobile.html) and [desktop Lighthouse report](evidence/lighthouse-desktop.html).
