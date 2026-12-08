<?php
/**
 * Manufacturer product photography.
 *
 * Photos published by each brand on its own product page, normalised to
 * 1200px-wide WebP and shipped with the theme. Keyed by review title.
 * Models whose manufacturer no longer publishes a photo fall back to the
 * store photo we already ship, and then to the technical illustration.
 *
 * @package compareoxygen
 */
if (!defined('ABSPATH')) { exit; }

/**
 * Manufacturer photos that ship with the theme.
 *
 * Paths are relative to assets/img/products.
 *
 * @return array<string,string> Review title => file under assets/img/products.
 */
function coc_manufacturer_photos(): array {
    return [
        'Inogen Rove 6' => 'manufacturer/inogen-rove-6.webp',
        'Inogen One G5' => 'manufacturer/inogen-one-g5.webp',
        'OxyGo NEXT' => 'manufacturer/oxygo-next.webp',
        'OxyGo NEXT NG' => 'manufacturer/oxygo-next-ng.webp',
        'CAIRE FreeStyle Comfort' => 'manufacturer/caire-freestyle-comfort.webp',
        'Inogen Rove 4' => 'manufacturer/inogen-rove-4.webp',
        'OxyGo FIT Plus' => 'manufacturer/oxygo-fit-plus.webp',
        'ARYA Go' => 'manufacturer/arya-go.webp',
        'ARYA Mini' => 'manufacturer/arya-mini.webp',
        'Philips Respironics EverFlo' => 'manufacturer/philips-everflo.webp',
        'Inogen One G4' => 'manufacturer/inogen-one-g4.webp',
        'Drive DeVilbiss iGo2' => 'manufacturer/devilbiss-igo2.webp',
        'GCE Zen-O lite' => 'manufacturer/gce-zen-o-lite.webp',
        'OxyHome 5L Stationary Oxygen Concentrator' => 'manufacturer/oxyhome-5l.webp',
        'Invacare Perfecto2 V' => 'manufacturer/invacare-perfecto2-v.webp',
        'CAIRE AirSep NewLife Intensity 10' => 'manufacturer/caire-newlife-intensity-10.webp',
        'Drive DeVilbiss 525DS' => 'manufacturer/devilbiss-525ds.webp',
    ];
}

/**
 * Absolute URL of a manufacturer photo for a review, or '' when we have none.
 *
 * @param int $model_id Review post ID.
 * @return string
 */
function coc_manufacturer_photo_url(int $model_id): string {
    if (!$model_id) { return ''; }
    $file = coc_manufacturer_photos()[get_the_title($model_id)] ?? '';
    if ($file === '') { return ''; }
    if (!file_exists(get_template_directory() . '/assets/img/products/' . $file)) { return ''; }
    return get_template_directory_uri() . '/assets/img/products/' . $file;
}
