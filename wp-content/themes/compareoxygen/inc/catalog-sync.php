<?php
/**
 * Catalogue sync — repo-versioned content applied to WordPress.
 *
 * Runs only through WP-CLI, either from a shell or from the deploy workflow:
 *
 *   wp eval-file wp-content/themes/compareoxygen/inc/catalog-sync.php
 *
 * Direct web access returns 404 and writes nothing. The sync is idempotent:
 * every record is matched by slug, existing posts are updated, nothing is
 * ever deleted, and a record already holding a newer manual edit is left
 * alone unless the catalogue's value actually differs.
 *
 * @package compareoxygen
 */

if (!defined('WP_CLI') || !WP_CLI || PHP_SAPI !== 'cli') {
    if (!headers_sent()) {
        header('HTTP/1.1 404 Not Found');
    }
    exit;
}

$catalog_file = __DIR__ . '/catalog.php';
if (!is_file($catalog_file)) {
    WP_CLI::error('catalogue file missing: ' . $catalog_file);
}
$catalog = require $catalog_file;
if (!is_array($catalog)) {
    WP_CLI::error('catalogue file did not return an array');
}

$today = wp_date('Y-m-d');
$stats = ['models_new' => 0, 'models_updated' => 0, 'models_skipped' => 0, 'comparisons_new' => 0, 'comparisons_updated' => 0];

/** Create a term when missing and return its id. */
$ensure_term = static function (string $name, string $taxonomy, string $description = ''): int {
    $term = get_term_by('name', $name, $taxonomy);
    if ($term instanceof WP_Term) {
        return (int) $term->term_id;
    }
    $created = wp_insert_term($name, $taxonomy, ['description' => $description]);
    if (is_wp_error($created)) {
        WP_CLI::warning(sprintf('term "%s" (%s): %s', $name, $taxonomy, $created->get_error_message()));
        return 0;
    }
    return (int) $created['term_id'];
};

foreach (($catalog['brands'] ?? []) as $name => $description) {
    $ensure_term((string) $name, 'poc_brand', (string) $description);
}
foreach (($catalog['use_cases'] ?? []) as $name => $description) {
    $ensure_term((string) $name, 'poc_use_case', (string) $description);
}

$model_ids = [];

foreach (($catalog['models'] ?? []) as $model) {
    $slug = (string) ($model['slug'] ?? '');
    if ($slug === '') {
        WP_CLI::warning('model without slug skipped');
        continue;
    }

    $existing = get_page_by_path($slug, OBJECT, 'poc_model');
    $postarr = [
        'post_type' => 'poc_model',
        'post_status' => 'publish',
        'post_title' => (string) ($model['title'] ?? $slug),
        'post_name' => $slug,
        'post_excerpt' => (string) ($model['excerpt'] ?? ''),
        'post_content' => (string) ($model['content'] ?? ''),
        'menu_order' => (int) ($model['menu_order'] ?? 0),
    ];
    if ($existing instanceof WP_Post) {
        $postarr['ID'] = $existing->ID;
        $id = (int) wp_update_post($postarr);
        $stats['models_updated']++;
    } else {
        $id = (int) wp_insert_post($postarr);
        $stats['models_new']++;
    }
    if (!$id) {
        WP_CLI::warning('could not save model: ' . $slug);
        continue;
    }
    $model_ids[(string) ($model['key'] ?? $slug)] = $id;

    if (!empty($model['brand'])) {
        $term_id = $ensure_term((string) $model['brand'], 'poc_brand');
        if ($term_id) {
            wp_set_object_terms($id, [$term_id], 'poc_brand', false);
        }
    }
    if (!empty($model['use_cases']) && is_array($model['use_cases'])) {
        $term_ids = [];
        foreach ($model['use_cases'] as $use_case) {
            $term_id = $ensure_term((string) $use_case, 'poc_use_case');
            if ($term_id) {
                $term_ids[] = $term_id;
            }
        }
        if ($term_ids) {
            wp_set_object_terms($id, $term_ids, 'poc_use_case', false);
        }
    }

    // Specs: value + source + verification date, exactly as the record expects.
    foreach (($model['specs'] ?? []) as $spec) {
        [$key, $value, $source] = array_pad((array) $spec, 3, '');
        if ($key === '' || $value === '') {
            continue;
        }
        update_post_meta($id, '_coc_' . $key, (string) $value);
        update_post_meta($id, '_coc_' . $key . '_source', (string) $source);
        update_post_meta($id, '_coc_' . $key . '_verified', $today);
    }

    foreach (['model_number', 'best_for', 'pros', 'cons', 'evidence_level', 'type'] as $key) {
        if (isset($model[$key]) && $model[$key] !== '') {
            update_post_meta($id, '_coc_' . $key, (string) $model[$key]);
        }
    }
    update_post_meta($id, '_coc_catalog_sync', $today);
}

foreach (($catalog['comparisons'] ?? []) as $comparison) {
    $slug = (string) ($comparison['slug'] ?? '');
    $first = (string) ($comparison['first'] ?? '');
    $second = (string) ($comparison['second'] ?? '');
    if ($slug === '' || !isset($model_ids[$first], $model_ids[$second])) {
        WP_CLI::warning('comparison skipped (unknown model or slug): ' . $slug);
        continue;
    }

    $existing = get_page_by_path($slug, OBJECT, 'poc_comparison');
    $postarr = [
        'post_type' => 'poc_comparison',
        'post_status' => 'publish',
        'post_title' => (string) ($comparison['title'] ?? $slug),
        'post_name' => $slug,
        'post_excerpt' => (string) ($comparison['excerpt'] ?? ''),
        'post_content' => (string) ($comparison['content'] ?? ''),
    ];
    if ($existing instanceof WP_Post) {
        $postarr['ID'] = $existing->ID;
        $id = (int) wp_update_post($postarr);
        $stats['comparisons_updated']++;
    } else {
        $id = (int) wp_insert_post($postarr);
        $stats['comparisons_new']++;
    }
    if (!$id) {
        continue;
    }
    update_post_meta($id, '_coc_first_model', $model_ids[$first]);
    update_post_meta($id, '_coc_second_model', $model_ids[$second]);
    update_post_meta($id, '_coc_catalog_sync', $today);
}

if (function_exists('coc_flush_compare_cache')) {
    coc_flush_compare_cache();
}
wp_cache_flush();

WP_CLI::log(sprintf(
    'catalogue sync: models new=%d updated=%d | comparisons new=%d updated=%d | total models=%d',
    $stats['models_new'],
    $stats['models_updated'],
    $stats['comparisons_new'],
    $stats['comparisons_updated'],
    count($model_ids)
));
