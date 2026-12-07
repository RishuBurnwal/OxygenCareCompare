<?php
/**
 * "Find a starting shortlist" quiz.
 *
 * @package compareoxygen
 */

$finder_models = coc_finder_models();
if (count($finder_models) < 3) { return; }

$questions = [
    [
        'name' => 'activity',
        'legend' => __('How do you expect to use a portable concentrator on a typical day?', 'compareoxygen'),
        'options' => [
            ['home', __('Mostly around the house, short errands', 'compareoxygen')],
            ['somewhere', __('Out for several hours at a time', 'compareoxygen')],
            ['long', __('Long days away from a wall outlet', 'compareoxygen')],
        ],
    ],
    [
        'name' => 'travel',
        'legend' => __('Do you plan to fly with it?', 'compareoxygen'),
        'options' => [
            ['no', __('Rarely or never', 'compareoxygen')],
            ['sometimes', __('Sometimes, including occasional flights', 'compareoxygen')],
            ['yes', __('Yes — I need to plan for air travel', 'compareoxygen')],
        ],
    ],
    [
        'name' => 'flow',
        'legend' => __('What pulse settings does your prescription call for?', 'compareoxygen'),
        'options' => [
            ['low', __('Settings 1–4, as I understand it', 'compareoxygen')],
            ['high', __('I may need settings 5 or 6', 'compareoxygen')],
            ['unsure', __('I am not sure — I will confirm with my clinician', 'compareoxygen')],
        ],
    ],
];
?>
<section class="section section--mint" id="finder">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow"><?php esc_html_e('Starting point', 'compareoxygen'); ?></p>
            <h2 class="section-title"><?php esc_html_e('Find a starting shortlist', 'compareoxygen'); ?></h2>
            <p class="section-intro"><?php esc_html_e('Answer three questions. We will point you to models in our sourced shortlist. This is not a diagnosis and it does not replace your prescription.', 'compareoxygen'); ?></p>
        </div>

        <form class="finder" id="finder-quiz" novalidate>
            <div class="finder__grid">
                <?php foreach ($questions as $question) : $legend_id = 'finder-' . $question['name']; ?>
                    <div class="finder__question" role="group" aria-labelledby="<?php echo esc_attr($legend_id); ?>">
                        <p class="finder__legend" id="<?php echo esc_attr($legend_id); ?>"><?php echo esc_html($question['legend']); ?></p>
                        <?php foreach ($question['options'] as $option) : ?>
                            <label class="finder__option">
                                <input type="radio" name="<?php echo esc_attr($question['name']); ?>" value="<?php echo esc_attr($option[0]); ?>">
                                <span><?php echo esc_html($option[1]); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <noscript>
                <p class="finder__noscript"><?php esc_html_e('Turn on JavaScript to see a shortlist, or go directly to the 2026 shortlist.', 'compareoxygen'); ?></p>
            </noscript>
        </form>

        <div class="finder-result" id="quiz-result" hidden aria-live="polite">
            <p class="eyebrow"><?php esc_html_e('Your starting shortlist', 'compareoxygen'); ?></p>
            <h3 id="quiz-title"></h3>
            <p id="quiz-body"></p>
            <ul class="finder-result__list" id="quiz-list"></ul>
            <div class="button-row" id="quiz-actions"></div>
            <p class="finder-result__note"><?php esc_html_e('Oxygen Care Supply owns this site and sells some, not all, of the models in this shortlist. Check the live price on the product page before you buy. Specifications describe published figures, not a clinical recommendation.', 'compareoxygen'); ?></p>
        </div>

        <script type="application/json" id="coc-finder-data"><?php echo wp_json_encode($finder_models, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    </div>
</section>
