<?php
/**
 * Admin-editable site copy and widget areas.
 *
 * @package compareoxygen
 */
if (!defined('ABSPATH')) { exit; }

/**
 * Default copy for every editable field. Defaults mirror the strings the
 * templates used before this screen existed, so a fresh install renders the
 * same page until an editor changes something.
 */
function coc_default_settings(): array {
    return [
        'utility_text'      => __('Independent research · every specification carries a source and verification date', 'compareoxygen'),
        'header_cta_label'  => __('Compare two models', 'compareoxygen'),

        'footer_mission'    => __('Plain research for people choosing a portable oxygen concentrator. CompareOxygenConcentrators.com is owned by Oxygen Care Supply, a cash-pay durable medical equipment supplier. We sell some — not all — of the models documented here, and we may earn revenue if you buy through our links. Specifications come from manufacturer documents and are not edited in exchange for compensation.', 'compareoxygen'),
        'footer_badge_1'    => __('Specifications from manufacturer documents', 'compareoxygen'),
        'footer_badge_2'    => __('No paid placements', 'compareoxygen'),
        'footer_disclaimer' => __('Medical limitation: this site publishes general educational information and product research. It is not medical advice and does not determine whether a concentrator is clinically appropriate for you. Oxygen prescriptions, pulse settings, and airline rules must be confirmed with a qualified clinician and, when you travel, with the airline. Pulse settings are not the same as continuous-flow liters per minute. Specifications change; confirm details with the manufacturer before you buy.', 'compareoxygen'),
        'footer_copyright'  => __('All rights reserved.', 'compareoxygen'),

        'hero_eyebrow'      => __('Manufacturer specs, side by side', 'compareoxygen'),
        'hero_title'        => __('Compare portable oxygen concentrators with the figures the manufacturers actually publish', 'compareoxygen'),
        'hero_lede'         => __('We put weight, battery claims, flow settings, FAA wording, and warranty terms in one place — with the source and the date we checked it. Where a manufacturer does not publish a figure, the cell says so rather than guessing.', 'compareoxygen'),
        'hero_cta1_label'   => __('See the 2026 shortlist', 'compareoxygen'),
        'hero_cta1_url'     => '/best/',
        'hero_cta2_label'   => __('Compare Rove 6 and FreeStyle Comfort', 'compareoxygen'),
        'hero_cta2_url'     => '/compare/inogen-rove-6-vs-caire-freestyle-comfort/',
        'hero_meta_1'       => __('Source and date on every figure', 'compareoxygen'),
        'hero_meta_2'       => __('No star ratings or composite scores', 'compareoxygen'),

        'trust_1'           => __('Specifications from manufacturer documents', 'compareoxygen'),
        'trust_2'           => __('Check date recorded for every figure', 'compareoxygen'),
        'trust_3'           => __('Editorial labels are not paid placements', 'compareoxygen'),
        'trust_4'           => __('Airline rules are separate from FAA wording', 'compareoxygen'),

        'picks_eyebrow'     => __('2026 shortlist', 'compareoxygen'),
        'picks_title'       => __('Three documented models to start with', 'compareoxygen'),
        'picks_intro'       => __('A starting point, not a prescription. Each card shows published weight, settings, or battery claims among the models we document — not laboratory results.', 'compareoxygen'),

        'cases_eyebrow'     => __('Start with your situation', 'compareoxygen'),
        'cases_title'       => __('Popular comparison categories', 'compareoxygen'),
        'cases_intro'       => __('Different routines stress different parts of a concentrator. Choose the context that sounds most like your week.', 'compareoxygen'),

        'awards_eyebrow'    => __('Editorial awards', 'compareoxygen'),
        'awards_title'      => __('Best overall, best lightweight, best for travel', 'compareoxygen'),
        'awards_intro'      => __('Awards are assigned by our editors after reviewing the verified record. They are never generated automatically from a formula or a commission rate.', 'compareoxygen'),

        'steps_eyebrow'     => __('Method', 'compareoxygen'),
        'steps_title'       => __('How we compare', 'compareoxygen'),
        'steps_intro'       => __('Every figure here comes from a manufacturer product page, specification sheet, or user manual. We record the date we checked it, keep the condition the manufacturer states (for example, “at setting 1”), and leave a cell marked “Not confirmed” rather than filling it in.', 'compareoxygen'),
        'step1_title'       => __('Pick two models', 'compareoxygen'),
        'step1_body'        => __('Search by brand or model. Both columns get the same fields, and the tool will not compare a model with itself.', 'compareoxygen'),
        'step2_title'       => __('Read the differences', 'compareoxygen'),
        'step2_body'        => __('Specifications are grouped the way buyers ask about them: weight, oxygen delivery, battery, sound, air travel, and warranty. A condition such as “at setting 1” stays attached to the number.', 'compareoxygen'),
        'step3_title'       => __('Check the source', 'compareoxygen'),
        'step3_body'        => __('Every confirmed figure links to the manufacturer document and shows the date we checked it. A figure we cannot verify is marked “Not confirmed” rather than filled in.', 'compareoxygen'),

        'features_eyebrow'  => __('Feature glossary', 'compareoxygen'),
        'features_title'    => __('The specifications that change daily life', 'compareoxygen'),
        'features_intro'    => __('Marketing pages use the same words in different ways. Here is how we treat them when comparing.', 'compareoxygen'),

        'reviews_eyebrow'   => __('Featured reviews', 'compareoxygen'),
        'reviews_title'     => __('Full specification records, in plain English', 'compareoxygen'),
        'guides_eyebrow'    => __('Buying guides', 'compareoxygen'),
        'guides_title'      => __('Questions to answer before you compare', 'compareoxygen'),

        'method_eyebrow'    => __('Editorial method', 'compareoxygen'),
        'method_title'      => __('We would rather show a gap than invent a number', 'compareoxygen'),
        'method_body'       => __('Each figure is checked against a manufacturer product page, specification sheet, or user manual, and we record the date. Retailer listings are not used as the source of a specification. When two official pages disagree, we say so.', 'compareoxygen'),

        'faq_eyebrow'       => __('Common questions and FAQ', 'compareoxygen'),
        'faq_title'         => __('What readers ask before comparing', 'compareoxygen'),
        'faq_1_q'           => __('Do I need a prescription?', 'compareoxygen'),
        'faq_1_a'           => __('Yes. Portable oxygen concentrators sold in the United States require a valid prescription. Oxygen Care Supply states that it verifies a prescription before shipping. This site cannot tell you which setting or device your clinician would prescribe.', 'compareoxygen'),
        'faq_2_q'           => __('How do you check the specifications?', 'compareoxygen'),
        'faq_2_a'           => __('Each figure is recorded with the manufacturer document it came from — a product page, specification sheet, or user manual — plus the date we checked it. If two official pages disagree, we say so on the record. A figure without a source and a date is shown as “Not confirmed.”', 'compareoxygen'),
        'faq_3_q'           => __('What does “Not confirmed” mean?', 'compareoxygen'),
        'faq_3_a'           => __('It means the manufacturer does not publish that figure, or we have not yet verified it against an official source. We leave the cell marked instead of estimating, converting a guess, or copying a number from another review site.', 'compareoxygen'),
        'faq_4_q'           => __('Does a “best” label mean I should buy that device?', 'compareoxygen'),
        'faq_4_a'           => __('No. The labels describe published specifications — settings, weight, or battery claims — among the models on the page. The right concentrator depends on your prescription, how you move, and what your clinician recommends.', 'compareoxygen'),
        'faq_5_q'           => __('Is this site independent?', 'compareoxygen'),
        'faq_5_a'           => __('No. It is owned by Oxygen Care Supply, which sells some of the models we document and may earn revenue when you buy through our links. We disclose that at the top of every page. Specifications still come from manufacturer documents, not from what is in the shop.', 'compareoxygen'),
    ];
}

/** Grouped field definitions used by the settings screen. */
function coc_settings_fields(): array {
    return [
        'Header' => [
            'utility_text'     => ['Utility bar text', 'text'],
            'header_cta_label' => ['Header button label', 'text'],
        ],
        'Footer' => [
            'footer_mission'    => ['Mission paragraph', 'textarea'],
            'footer_badge_1'    => ['Badge one', 'text'],
            'footer_badge_2'    => ['Badge two', 'text'],
            'footer_disclaimer' => ['Medical disclaimer', 'textarea'],
            'footer_copyright'  => ['Copyright line', 'text'],
        ],
        'Home: hero' => [
            'hero_eyebrow'    => ['Eyebrow', 'text'],
            'hero_title'      => ['Headline', 'text'],
            'hero_lede'       => ['Intro paragraph', 'textarea'],
            'hero_cta1_label' => ['Primary button label', 'text'],
            'hero_cta1_url'   => ['Primary button URL (blank = comparison tool)', 'text'],
            'hero_cta2_label' => ['Secondary button label', 'text'],
            'hero_cta2_url'   => ['Secondary button URL', 'text'],
            'hero_meta_1'     => ['Trust note one', 'text'],
            'hero_meta_2'     => ['Trust note two', 'text'],
        ],
        'Home: trust strip' => [
            'trust_1' => ['Item one', 'text'],
            'trust_2' => ['Item two', 'text'],
            'trust_3' => ['Item three', 'text'],
            'trust_4' => ['Item four', 'text'],
        ],
        'Home: top picks' => [
            'picks_eyebrow' => ['Eyebrow', 'text'],
            'picks_title'   => ['Heading', 'text'],
            'picks_intro'   => ['Intro', 'textarea'],
        ],
        'Home: categories' => [
            'cases_eyebrow' => ['Eyebrow', 'text'],
            'cases_title'   => ['Heading', 'text'],
            'cases_intro'   => ['Intro', 'textarea'],
        ],
        'Home: awards' => [
            'awards_eyebrow' => ['Eyebrow', 'text'],
            'awards_title'   => ['Heading', 'text'],
            'awards_intro'   => ['Intro', 'textarea'],
        ],
        'Home: how comparison works' => [
            'steps_eyebrow' => ['Eyebrow', 'text'],
            'steps_title'   => ['Heading', 'text'],
            'steps_intro'   => ['Intro', 'textarea'],
            'step1_title'   => ['Step one heading', 'text'],
            'step1_body'    => ['Step one text', 'textarea'],
            'step2_title'   => ['Step two heading', 'text'],
            'step2_body'    => ['Step two text', 'textarea'],
            'step3_title'   => ['Step three heading', 'text'],
            'step3_body'    => ['Step three text', 'textarea'],
        ],
        'Home: glossary' => [
            'features_eyebrow' => ['Eyebrow', 'text'],
            'features_title'   => ['Heading', 'text'],
            'features_intro'   => ['Intro', 'textarea'],
        ],
        'Home: reviews and guides' => [
            'reviews_eyebrow' => ['Reviews eyebrow', 'text'],
            'reviews_title'   => ['Reviews heading', 'text'],
            'guides_eyebrow'  => ['Guides eyebrow', 'text'],
            'guides_title'    => ['Guides heading', 'text'],
        ],
        'Home: methodology panel' => [
            'method_eyebrow' => ['Eyebrow', 'text'],
            'method_title'   => ['Heading', 'text'],
            'method_body'    => ['Paragraph', 'textarea'],
        ],
        'Home: FAQ' => [
            'faq_eyebrow' => ['Eyebrow', 'text'],
            'faq_title'   => ['Heading', 'text'],
            'faq_1_q'     => ['Question one', 'text'],
            'faq_1_a'     => ['Answer one', 'textarea'],
            'faq_2_q'     => ['Question two', 'text'],
            'faq_2_a'     => ['Answer two', 'textarea'],
            'faq_3_q'     => ['Question three', 'text'],
            'faq_3_a'     => ['Answer three', 'textarea'],
            'faq_4_q'     => ['Question four', 'text'],
            'faq_4_a'     => ['Answer four', 'textarea'],
            'faq_5_q'     => ['Question five', 'text'],
            'faq_5_a'     => ['Answer five', 'textarea'],
        ],
    ];
}

/** Read one editable value, falling back to the shipped default. */
function coc_opt(string $key): string {
    static $settings = null;
    if ($settings === null) {
        $stored = get_option('coc_settings', []);
        $settings = is_array($stored) ? $stored : [];
    }
    if (isset($settings[$key]) && $settings[$key] !== '') {
        return (string) $settings[$key];
    }
    $defaults = coc_default_settings();
    return isset($defaults[$key]) ? (string) $defaults[$key] : '';
}

/** Validate and persist the settings form. */
function coc_register_settings(): void {
    register_setting('coc_settings_group', 'coc_settings', [
        'type' => 'array',
        'sanitize_callback' => 'coc_sanitize_settings',
        'default' => [],
    ]);
}
add_action('admin_init', 'coc_register_settings');

function coc_sanitize_settings($input): array {
    $fields = coc_settings_fields();
    $current = get_option('coc_settings', []);
    $current = is_array($current) ? $current : [];
    $clean = $current;
    if (!is_array($input)) {
        return $clean;
    }
    foreach ($fields as $group) {
        foreach ($group as $key => $meta) {
            if (!array_key_exists($key, $input)) {
                continue;
            }
            $raw = wp_unslash((string) $input[$key]);
            $clean[$key] = $meta[1] === 'textarea'
                ? sanitize_textarea_field($raw)
                : sanitize_text_field($raw);
        }
    }
    return $clean;
}

function coc_settings_menu(): void {
    add_theme_page(
        __('Site Settings', 'compareoxygen'),
        __('Site Settings', 'compareoxygen'),
        'manage_options',
        'coc-settings',
        'coc_render_settings'
    );
}
add_action('admin_menu', 'coc_settings_menu');

function coc_render_settings(): void {
    if (!current_user_can('manage_options')) {
        return;
    }
    $defaults = coc_default_settings();
    $stored = get_option('coc_settings', []);
    $stored = is_array($stored) ? $stored : [];
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Site Settings', 'compareoxygen'); ?></h1>
        <p><?php esc_html_e('Editable copy for the header, footer and home page. Leave a field as it is to keep the shipped wording. Clear a field to fall back to the shipped wording.', 'compareoxygen'); ?></p>
        <form method="post" action="options.php">
            <?php settings_fields('coc_settings_group'); ?>
            <?php foreach (coc_settings_fields() as $group_label => $fields) : ?>
                <h2><?php echo esc_html($group_label); ?></h2>
                <table class="form-table" role="presentation">
                    <tbody>
                    <?php foreach ($fields as $key => $meta) :
                        $value = $stored[$key] ?? '';
                        $default = $defaults[$key] ?? '';
                        $id = 'coc-' . $key;
                        ?>
                        <tr>
                            <th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($meta[0]); ?></label></th>
                            <td>
                                <?php if ($meta[1] === 'textarea') : ?>
                                    <textarea id="<?php echo esc_attr($id); ?>" name="coc_settings[<?php echo esc_attr($key); ?>]" rows="4" class="large-text" placeholder="<?php echo esc_attr($default); ?>"><?php echo esc_textarea($value); ?></textarea>
                                <?php else : ?>
                                    <input type="text" id="<?php echo esc_attr($id); ?>" name="coc_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" class="large-text" placeholder="<?php echo esc_attr($default); ?>">
                                <?php endif; ?>
                                <p class="description"><?php printf(esc_html__('Default: %s', 'compareoxygen'), esc_html(wp_trim_words($default, 18))); ?></p>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/** Sidebar and footer widget areas. */
function coc_register_sidebars(): void {
    register_sidebar([
        'name'          => __('Sidebar (reviews and pages)', 'compareoxygen'),
        'id'            => 'coc-sidebar',
        'description'   => __('Shown beside review and page content when at least one widget is added.', 'compareoxygen'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget__title">',
        'after_title'   => '</h2>',
    ]);
    register_sidebar([
        'name'          => __('Footer widgets', 'compareoxygen'),
        'id'            => 'coc-footer-widgets',
        'description'   => __('Extra row of widgets above the footer legal text.', 'compareoxygen'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'coc_register_sidebars');

/** True when the sidebar area has content to show. */
function coc_has_sidebar(): bool {
    return is_active_sidebar('coc-sidebar');
}
