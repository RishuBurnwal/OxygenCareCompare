<?php
/**
 * Where-to-buy links and the editorial pick.
 *
 * @package compareoxygen
 */
if (!defined('ABSPATH')) { exit; }

require_once get_template_directory() . '/inc/product-media.php';

/**
 * Models stocked by Oxygen Care Supply, keyed by the review title.
 *
 * @return array<string,string>
 */
function coc_store_catalogue(): array {
    static $map = null;
    if (null !== $map) { return $map; }
    $map = [
        'Inogen Rove 6' => 'https://www.oxygencaresupply.com/product/inogen-rove-6-portable-oxygen-concentrator/',
        'Inogen Rove 4' => 'https://www.oxygencaresupply.com/product/inogen-rove-4-portable-oxygen-concentrator/',
        'ARYA Go' => 'https://www.oxygencaresupply.com/product/arya-go-portable-oxygen-concentrator/',
        'ARYA Mini' => 'https://www.oxygencaresupply.com/product/arya-mini-portable-oxygen-concentrator/',
        'ARYA Q Powered By Drive' => 'https://www.oxygencaresupply.com/product/arya-q-powered-by-drive-portable-oxygen-concentrator/',
        'CAIRE FreeStyle Comfort' => 'https://www.oxygencaresupply.com/product/caire-freestyle-comfort-portable-oxygen-concentrator/',
        'Philips Respironics SimplyGo Mini' => 'https://www.oxygencaresupply.com/product/philips-respironics-simplygo-mini-portable-oxygen-concentrator/',
        'OxyGo FIT Plus' => 'https://www.oxygencaresupply.com/product/oxygo-fit-plus-portable-oxygen-concentrator/',
        'OxyGo NEXT NG' => 'https://www.oxygencaresupply.com/product/oxygo-next-ng-portable-oxygen-concentrator/',
        'OxyHome 5L Stationary Oxygen Concentrator' => 'https://www.oxygencaresupply.com/product/oxygo-oxyhome-5l-stationary-oxygen-concentrator/',
    ];
    return $map;
}

/**
 * Product photography we own, shipped with the theme.
 *
 * Only models stocked by Oxygen Care Supply have a file; everything else
 * keeps the neutral technical illustration, because brand and marketplace
 * photography is not ours to republish.
 *
 * @return array<string,string> Review title => file name under assets/img/products.
 */
function coc_product_photos(): array {
    return [
        'Inogen Rove 6' => 'inogen-rove-6.webp',
        'Inogen Rove 4' => 'inogen-rove-4.webp',
        'ARYA Go' => 'arya-go.webp',
        'ARYA Mini' => 'arya-mini.webp',
        'ARYA Q Powered By Drive' => 'arya-q.webp',
        'CAIRE FreeStyle Comfort' => 'caire-freestyle-comfort.webp',
        'Philips Respironics SimplyGo Mini' => 'philips-simplygo-mini.jpg',
        'OxyGo FIT Plus' => 'oxygo-fit-plus.webp',
        'OxyGo NEXT NG' => 'oxygo-next-ng.webp',
        'OxyHome 5L Stationary Oxygen Concentrator' => 'oxyhome-5l.webp',
    ];
}

/** Absolute URL of a product photo, or an empty string when we have none. */
function coc_product_image_url(int $model_id): string {
    if (!$model_id) { return ''; }
    $manufacturer = coc_manufacturer_photo_url($model_id);
    if ($manufacturer !== '') { return $manufacturer; }
    $file = coc_product_photos()[get_the_title($model_id)] ?? '';
    if ($file === '') { return ''; }
    $path = get_template_directory() . '/assets/img/products/' . $file;
    if (!file_exists($path)) { return ''; }
    return get_template_directory_uri() . '/assets/img/products/' . $file;
}

/** Photo credit for a review: the manufacturer when the image is theirs. */
function coc_photo_credit(int $model_id): string {
    if (coc_manufacturer_photo_url($model_id) !== '') {
        $brand = coc_brand_of($model_id);
        /* translators: %s: manufacturer name shown on the product photo credit. */
        return sprintf(__('%s product photo', 'compareoxygen'), $brand ?: __('Manufacturer', 'compareoxygen'));
    }
    if (coc_product_image_url($model_id) !== '') {
        return __('Product photo · Oxygen Care Supply', 'compareoxygen');
    }
    return '';
}

/** Store product URL for a review, or an empty string when we do not carry it. */
function coc_store_url(int $model_id): string {
    if (!$model_id) { return ''; }
    $map = coc_store_catalogue();
    return $map[get_the_title($model_id)] ?? '';
}

function coc_is_carried(int $model_id): bool {
    return coc_store_url($model_id) !== '';
}

/**
 * Outbound listing for brands we do not stock.
 *
 * Points at a live Amazon search rather than a guessed product ID, so the
 * link never rots. Filter `coc_amazon_url` is the hook for an affiliate tag.
 */
function coc_amazon_url(int $model_id): string {
    $query = trim(get_the_title($model_id) . ' oxygen concentrator');
    $url = 'https://www.amazon.com/s?k=' . rawurlencode($query) . '&i=hpc';
    return (string) apply_filters('coc_amazon_url', $url, $model_id);
}

/** The model we point most readers to, by title. */
function coc_pick_model_id(): int {
    static $cache = null;
    if (null !== $cache) { return $cache; }
    $posts = get_posts([
        'post_type' => 'poc_model',
        'post_status' => 'publish',
        'numberposts' => 1,
        'title' => 'OxyGo NEXT NG',
    ]);
    $cache = $posts ? (int) $posts[0]->ID : 0;
    return $cache;
}

/** Inline buy box shown on every review. */
function compareoxygen_buy_box(int $model_id): void {
    $carried = coc_is_carried($model_id);
    $store_url = coc_store_url($model_id);
    $amazon_url = coc_amazon_url($model_id);
    $is_pick = coc_pick_model_id() === $model_id;
    $brand = coc_brand_of($model_id);
    $title = get_the_title($model_id);
    ?>
    <aside class="buybox<?php echo $is_pick ? ' buybox--pick' : ''; ?>">
        <p class="eyebrow"><?php echo $is_pick ? esc_html__('Our #1 pick', 'compareoxygen') : esc_html__('Where to buy', 'compareoxygen'); ?></p>
        <?php if ($is_pick) : ?>
            <h2><?php esc_html_e('The model we would start with', 'compareoxygen'); ?></h2>
            <p><?php echo esc_html(sprintf(__('%s is the model we point most families to: 4.8 lbs (2.2 kg), six pulse-dose settings, up to 13 hours on the double battery and a five-year warranty — every figure sourced on this page.', 'compareoxygen'), $title)); ?></p>
            <a class="btn btn--primary" href="<?php echo esc_url($store_url); ?>" rel="sponsored noopener"><?php echo compareoxygen_icon('scale'); ?><?php esc_html_e('Check the price at Oxygen Care Supply', 'compareoxygen'); ?></a>
        <?php elseif ($carried) : ?>
            <h2><?php printf(esc_html__('Buy the %s', 'compareoxygen'), esc_html($title)); ?></h2>
            <p><?php esc_html_e('Oxygen Care Supply, which owns this site, stocks this model. Its price and availability live on the store, not on this research page.', 'compareoxygen'); ?></p>
            <a class="btn btn--primary" href="<?php echo esc_url($store_url); ?>" rel="sponsored noopener"><?php echo compareoxygen_icon('scale'); ?><?php esc_html_e('Check the price at Oxygen Care Supply', 'compareoxygen'); ?></a>
        <?php else : ?>
            <h2><?php printf(esc_html__('Where to find the %s', 'compareoxygen'), esc_html($title)); ?></h2>
            <p><?php printf(esc_html__('We do not stock this model ourselves. %s still sells it, so we point you to current listings instead of leaving it out of the picture.', 'compareoxygen'), esc_html($brand ?: __('The manufacturer', 'compareoxygen'))); ?></p>
            <a class="btn btn--secondary" href="<?php echo esc_url($amazon_url); ?>" rel="sponsored nofollow noopener" target="_blank"><?php echo compareoxygen_icon('arrow-right'); ?><?php esc_html_e('See current Amazon listings', 'compareoxygen'); ?></a>
        <?php endif; ?>
        <p class="buybox__note muted small"><?php esc_html_e('Research and stock are independent: whether a model is in our store never changes its specifications, sources, or editorial verdict. Buying through a link may earn us revenue.', 'compareoxygen'); ?></p>
    </aside>
    <?php
}

/** Site-wide band used on the home page, the review library and the compare tool. */
function compareoxygen_pick_band(): void {
    $pick = coc_pick_model_id();
    if (!$pick) { return; }
    $store_url = coc_store_url($pick);
    if (!$store_url) { return; }
    ?>
    <section class="pick-band" aria-label="<?php esc_attr_e('Our number one pick', 'compareoxygen'); ?>">
        <div class="container pick-band__inner">
            <div class="pick-band__copy">
                <p class="eyebrow"><?php esc_html_e('Our #1 pick', 'compareoxygen'); ?></p>
                <h2><?php esc_html_e('OxyGo NEXT NG', 'compareoxygen'); ?></h2>
                <p><?php esc_html_e('4.8 lbs (2.2 kg), six pulse-dose settings, up to 13 hours on the double battery and a five-year warranty — the most complete ownership package in the library, with a source behind every figure.', 'compareoxygen'); ?></p>
            </div>
            <div class="pick-band__actions">
                <a class="btn btn--primary btn--lg" href="<?php echo esc_url($store_url); ?>" rel="sponsored noopener"><?php echo compareoxygen_icon('scale'); ?><?php esc_html_e('Check the price', 'compareoxygen'); ?></a>
                <a class="link-arrow" href="<?php echo esc_url(get_permalink($pick)); ?>"><?php esc_html_e('Read the full record', 'compareoxygen'); ?><?php echo compareoxygen_icon('arrow-right'); ?></a>
            </div>
        </div>
    </section>
    <?php
}
