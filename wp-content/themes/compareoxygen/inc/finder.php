<?php
/**
 * The three-question starting shortlist.
 *
 * Reads the same verified records as the comparison tool, so the quiz can
 * never recommend a model whose specifications are not already published.
 *
 * @package compareoxygen
 */
if (!defined('ABSPATH')) { exit; }

function coc_spec_display(int $model_id, string $key): string {
    $spec = coc_spec($model_id, $key);
    return trim((string) ($spec['display'] ?? ''));
}

function coc_finder_weight_lb(int $model_id): ?float {
    $value = coc_spec_display($model_id, 'weight');
    if (preg_match('/(\d+(?:\.\d+)?)\s*lbs?\b/i', $value, $match)) {
        return (float) $match[1];
    }
    return null;
}

function coc_finder_settings_max(int $model_id): ?int {
    $value = coc_spec_display($model_id, 'settings');
    if (preg_match_all('/\d+/', $value, $matches) && !empty($matches[0])) {
        return (int) max(array_map('intval', $matches[0]));
    }
    return null;
}

function coc_finder_battery_hours(int $model_id): ?float {
    foreach (['battery_extended', 'battery_standard'] as $key) {
        $value = coc_spec_display($model_id, $key);
        if ($value === '') { continue; }
        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:hours?|hrs?)/i', $value, $match)) {
            $hours = (float) $match[1];
            if (preg_match('/\d+\s*hours?\s*(\d+)\s*min/i', $value, $minutes)) {
                $hours += ((float) $minutes[1]) / 60;
            }
            return round($hours, 2);
        }
    }
    return null;
}

/** Portable models only, with the figures the quiz reasons about. */
function coc_finder_models(): array {
    $models = [];
    foreach (coc_models(['numberposts' => -1]) as $post) {
        $type = (string) get_post_meta($post->ID, '_coc_type', true);
        if (stripos($type, 'portable') === false) { continue; }
        $models[] = [
            'id' => (int) $post->ID,
            'name' => get_the_title($post),
            'brand' => coc_brand_of($post->ID),
            'weight' => coc_spec_display($post->ID, 'weight'),
            'weight_lb' => coc_finder_weight_lb($post->ID),
            'settings' => coc_spec_display($post->ID, 'settings'),
            'settings_max' => coc_finder_settings_max($post->ID),
            'battery' => coc_spec_display($post->ID, 'battery_extended') ?: coc_spec_display($post->ID, 'battery_standard'),
            'battery_hours' => coc_finder_battery_hours($post->ID),
            'faa' => stripos(coc_spec_display($post->ID, 'faa_compliant'), 'yes') === 0,
            'url' => get_permalink($post),
            'compare' => add_query_arg(['first' => $post->ID], coc_compare_tool_url()),
            'carried' => coc_is_carried($post->ID),
            'buy' => coc_store_url($post->ID) ?: coc_amazon_url($post->ID),
        ];
    }
    return $models;
}
