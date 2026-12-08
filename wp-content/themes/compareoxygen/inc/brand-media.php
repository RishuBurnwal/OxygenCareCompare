<?php
/**
 * Official manufacturer logos.
 *
 * Each file is the brand mark published in the header of that brand's own
 * website, saved into assets/img/brands and shipped with the theme. Brands
 * without a verified official mark keep the initials monogram from
 * compareoxygen_brand_mark() rather than a borrowed marketplace logo.
 *
 * @package compareoxygen
 */
if (!defined('ABSPATH')) { exit; }

/**
 * Logo files that ship with the theme, keyed by brand name.
 *
 * @return array<string,string> Brand name => file under assets/img/brands.
 */
function coc_brand_logos(): array {
    return [
        'Inogen' => 'inogen.svg',
        'OxyGo' => 'oxygo.png',
        'CAIRE' => 'caire.png',
        'ARYA' => 'arya.png',
        'Philips' => 'philips.svg',
        'Drive DeVilbiss' => 'drive-devilbiss.png',
        'GCE' => 'gce.svg',
        'Invacare' => 'invacare.png',
    ];
}

/**
 * Absolute URL of a manufacturer logo, or '' when the brand has none.
 *
 * @param string $name Brand name as stored on the term.
 * @return string
 */
function coc_brand_logo_url(string $name): string {
    $file = '';
    foreach (coc_brand_logos() as $brand => $candidate) {
        if (strcasecmp(preg_replace('/\s+/', ' ', trim($brand)), preg_replace('/\s+/', ' ', trim($name))) === 0) {
            $file = $candidate;
            break;
        }
    }
    if ($file === '') { return ''; }
    if (!file_exists(get_template_directory() . '/assets/img/brands/' . $file)) { return ''; }
    return get_template_directory_uri() . '/assets/img/brands/' . $file;
}
