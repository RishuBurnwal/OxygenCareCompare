<?php
/**
 * Catalogue — every concentrator record the site publishes, versioned in git.
 *
 * Applied to WordPress by inc/catalog-sync.php (WP-CLI only, from the deploy
 * workflow or a shell). Each spec carries a value, the manufacturer (or
 * supplier) source URL, and is stamped with the sync date as its verification
 * date. Fields left out are shown on the site as "Not confirmed" — a gap is
 * never filled with a guess.
 *
 * @package compareoxygen
 */

return [

    'brands' => [
        'Inogen' => 'Manufacturer of the Inogen One, Rove, and One G series of portable oxygen concentrators. Records here are limited to models whose manufacturer documentation we have checked.',
        'OxyGo' => 'Manufacturer of the OxyGo NEXT, NEXT NG, and FIT families, and of the OxyHome stationary concentrator. We publish only the specifications stated on OxyGo’s own product pages.',
        'CAIRE' => 'Manufacturer of the FreeStyle and AirSep NewLife series. Our CAIRE records cite CAIRE’s product documentation.',
        'ARYA' => 'Manufacturer of the ARYA Go, ARYA Mini, and ARYA Q portable concentrators. Our ARYA records quote the supplier’s published listing until the manufacturer sheet is verified.',
        'Philips' => 'Philips Respironics, manufacturer of the SimplyGo and EverFlo families. Our Philips records cite Philips’ published product documentation.',
        'Drive DeVilbiss' => 'Drive DeVilbiss Healthcare, manufacturer of the iGo and 525 series concentrators. Our Drive DeVilbiss records cite the manufacturer’s product documentation.',
        'Invacare' => 'Manufacturer of the Perfecto2 and Platinum home concentrator series. Our Invacare records cite the manufacturer’s product documentation.',
        'GCE' => 'GCE Group, manufacturer of the Zen-O series portable concentrators. Our GCE records cite the manufacturer’s product documentation.',
    ],

    'use_cases' => [
        'Travel' => 'Models whose published specifications bear on air travel: FAA statements, battery configuration, weight, and charging options. A category label is not an airline approval.',
        'Daily use' => 'Models documented for routine use at home and around town, where weight, noise, and a repeatable charging routine matter most.',
        'Lightweight' => 'Models selected for published weight and carrying configuration. Lightweight is a tie-breaker, never a substitute for the prescribed flow mode.',
        'Backup planning' => 'Models whose documentation covers spare batteries, recharge time, and user-replaceable parts — the questions a backup plan raises.',
        'Home use' => 'Stationary, continuous-flow concentrators intended for a fixed location at home. They are not carried and are not FAA-approved for in-flight use.',
    ],

    'models' => [

        /* ============================================================
         * Portable oxygen concentrators
         * ============================================================ */

        'rove6' => [
            'key' => 'rove6',
            'type' => 'Portable',
            'title' => 'Inogen Rove 6',
            'slug' => 'inogen-rove-6',
            'brand' => 'Inogen',
            'use_cases' => ['Travel', 'Daily use'],
            'menu_order' => 1,
            'excerpt' => 'A six-setting Inogen model: 4.8 lb, with up to 12.75 hours on the double battery.',
            'model_number' => 'Rove 6',
            'best_for' => 'Readers who want a documented six-setting pulse-dose device with a manufacturer-stated double-battery runtime, and who will confirm warranty and travel terms with the supplier.',
            'pros' => "Published weight of 4.8 lb (2.2 kg) with the standard battery\nDouble-battery runtime of up to 12.75 hours is stated by the manufacturer\nSix pulse-dose settings are documented\nSound level is published with its test setting: 39 dBA at setting 2",
            'cons' => "Weight rises to 5.8 lb (2.6 kg) with the extended battery\nWarranty terms and recharge time are not yet recorded on this page\nFAA compliance is not yet recorded from a manufacturer statement",
            'specs' => [
                ['weight', '4.8 lb (2.2 kg)', 'https://provider.inogen.com/en/products/rove-6-system/'],
                ['weight_extended', '5.8 lb (2.6 kg)', 'https://provider.inogen.com/en/products/rove-6-system/'],
                ['dimensions', '8.1 (H) × 3.3 (W) × 7.2 (L) in', 'https://provider.inogen.com/en/products/rove-6-system/'],
                ['flow_type', 'Pulse dose', 'https://provider.inogen.com/en/products/rove-6-system/'],
                ['settings', '1–6', 'https://provider.inogen.com/en/products/rove-6-system/'],
                ['battery_standard', 'Up to 6.25 hours (single battery)', 'https://provider.inogen.com/en/products/rove-6-system/'],
                ['battery_extended', 'Up to 12.75 hours (double battery)', 'https://provider.inogen.com/en/products/rove-6-system/'],
                ['sound_level', '39 dBA at setting 2', 'https://provider.inogen.com/en/products/rove-6-system/'],
            ],
            'content' => <<<'HTML'
<p><strong>Inogen Rove 6</strong> is a pulse-dose portable oxygen concentrator. This record collects only the specifications Inogen publishes on its own product page, each with the source and the date our editor checked it.</p>
<h2>At a glance</h2>
<ul>
<li>Manufacturer-stated weight: 4.8 lb (2.2 kg) with the standard battery, 5.8 lb (2.6 kg) with the extended battery.</li>
<li>Six pulse-dose settings; published runtime of up to 6.25 hours with the single battery and up to 12.75 hours with the double battery.</li>
<li>Noise is published as 39 dBA at setting 2 — the setting matters when comparing this figure with another device.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Several fields remain unconfirmed: manufacturer warranty terms, recharge time, user-replaceable parts, FAA compliance wording, and list price. Those cells display as “Not confirmed” throughout the site rather than being filled from a retailer listing.</p>
<h2>How to use this review</h2>
<p>Use the table to check the facts that affect your routine, then confirm the prescription-specific questions with your clinician and oxygen supplier. The comparison tool can place this record beside another model and highlight exactly where the published values differ.</p>
HTML,
        ],

        'g5' => [
            'key' => 'g5',
            'type' => 'Portable',
            'title' => 'Inogen One G5',
            'slug' => 'inogen-one-g5',
            'brand' => 'Inogen',
            'use_cases' => ['Travel', 'Daily use'],
            'menu_order' => 2,
            'excerpt' => 'A six-setting Inogen model: 4.7 lb, with up to 13 hours on the double battery.',
            'model_number' => 'One G5',
            'best_for' => 'Readers comparing Inogen’s own models who want the published weight, output, and battery figures side by side.',
            'pros' => "Published weight of 4.7 lb with the standard battery\nManufacturer states up to 1,260 mL/min of oxygen output\nDouble-battery runtime of up to 13 hours is documented\nNoise is published with its test setting: 38 dBA at setting 2",
            'cons' => "Weight rises to 5.7 lb with the extended battery\nWarranty and recharge time are not yet recorded here\nFAA compliance is not yet recorded from a manufacturer statement",
            'specs' => [
                ['weight', '4.7 lb', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['weight_extended', '5.7 lb', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['dimensions', '8.15 (H) × 3.26 (W) × 7.19 (L) in', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['flow_type', 'Pulse dose', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['settings', '1–6', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['oxygen_output', 'Up to 1,260 mL/min', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['battery_standard', 'Up to 6.5 hours (single battery)', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['battery_extended', 'Up to 13 hours (double battery)', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
                ['sound_level', '38 dBA at setting 2', 'https://provider.inogen.com/en/products/inogen-one-g5-system/'],
            ],
            'content' => <<<'HTML'
<p><strong>Inogen One G5</strong> is a six-setting pulse-dose concentrator. The figures on this page come from Inogen’s product documentation and are reproduced with the date our editor verified them.</p>
<h2>At a glance</h2>
<ul>
<li>4.7 lb with the standard battery; 5.7 lb with the extended battery, as published.</li>
<li>Six pulse-dose settings and a stated maximum output of up to 1,260 mL/min.</li>
<li>Up to 6.5 hours on the single battery and up to 13 hours on the double battery; 38 dBA at setting 2.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Warranty, recharge time, carrying case contents, FAA wording, and price are not yet verified here. Rather than copy those from a retailer listing, the record leaves them as “Not confirmed” until Inogen’s own documentation is checked and dated.</p>
<h2>How to use this review</h2>
<p>Compare the G5 with the Rove 6 to see how Inogen’s own published figures differ, or place it beside a device from another manufacturer. The comparison table marks the differences but does not declare a winner.</p>
HTML,
        ],

        'oxynext' => [
            'key' => 'oxynext',
            'type' => 'Portable',
            'title' => 'OxyGo NEXT',
            'slug' => 'oxygo-next',
            'brand' => 'OxyGo',
            'use_cases' => ['Travel', 'Daily use', 'Lightweight'],
            'menu_order' => 3,
            'excerpt' => 'A six-setting OxyGo model with a five-year warranty, AC/DC charging, and up to 13-hour runtime.',
            'model_number' => 'NEXT',
            'best_for' => 'Readers who value a clearly published warranty term and dual AC/DC charging alongside a documented double-battery runtime.',
            'pros' => "Five-year manufacturer warranty is stated on the product page\nAC and DC charging are both documented\nUp to 13 hours on the double battery, as published\n38 dB noise figure is stated with its test setting",
            'cons' => "Extended battery raises the published weight to 5.73 lb (2.60 kg)\nFAA compliance wording is not yet recorded here\nBattery replaceability is not yet confirmed on this record",
            'specs' => [
                ['weight', '4.74 lb (2.15 kg)', 'https://oxygo.life/oxygo-next'],
                ['weight_extended', '5.73 lb (2.60 kg)', 'https://oxygo.life/oxygo-next'],
                ['dimensions', '8.15 (H) × 3.26 (W) × 7.19 (L) in', 'https://oxygo.life/oxygo-next'],
                ['flow_type', 'Pulse dose', 'https://oxygo.life/oxygo-next'],
                ['settings', '1–6', 'https://oxygo.life/oxygo-next'],
                ['battery_standard', 'Up to 6.5 hours (single battery)', 'https://oxygo.life/oxygo-next'],
                ['battery_extended', 'Up to 13 hours (double battery)', 'https://oxygo.life/oxygo-next'],
                ['charge_time', 'About 3 hours (single) / 6 hours (double), AC or DC', 'https://oxygo.life/oxygo-next'],
                ['sound_level', '38 dB at setting 2', 'https://oxygo.life/oxygo-next'],
                ['charging_options', 'AC and DC power', 'https://oxygo.life/oxygo-next'],
                ['warranty', '5 years', 'https://oxygo.life/oxygo-next'],
            ],
            'content' => <<<'HTML'
<p><strong>OxyGo NEXT</strong> is a pulse-dose portable concentrator. Its record is notable less for its raw weight than for the amount of ownership information OxyGo publishes: a five-year warranty, recharge times, and both AC and DC charging.</p>
<h2>At a glance</h2>
<ul>
<li>4.74 lb (2.15 kg) with the single battery; 5.73 lb (2.60 kg) with the double battery.</li>
<li>Up to 6.5 hours on one battery and up to 13 hours on two; OxyGo states roughly 3 or 6 hours to recharge.</li>
<li>Five-year warranty and dual AC/DC charging are both stated by the manufacturer.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>The record does not yet include an FAA compliance statement, user-replaceable part details, maximum oxygen output, or price. Those cells remain “Not confirmed”. Their absence is deliberate: an unsourced number would be worse than a visible gap.</p>
<h2>How to use this review</h2>
<p>If warranty length and charging flexibility are high priorities, this is a record worth comparing directly with the CAIRE FreeStyle Comfort and the Inogen models.</p>
HTML,
        ],

        'oxyng' => [
            'key' => 'oxyng',
            'type' => 'Portable',
            'title' => 'OxyGo NEXT NG',
            'slug' => 'oxygo-next-ng',
            'brand' => 'OxyGo',
            'use_cases' => ['Backup planning', 'Lightweight'],
            'menu_order' => 4,
            'excerpt' => 'An OxyGo record with a five-year warranty, user-replaceable parts, and several fields still unconfirmed.',
            'model_number' => 'NEXT NG',
            'best_for' => 'Readers weighing a backup or long-term ownership plan who want documented user-replaceable parts and warranty length.',
            'pros' => "Five-year warranty is stated by the manufacturer\nBatteries and sieve beds are described as user-replaceable\nUp to 12.75 hours on the double battery is published\nWeight is stated at 4.8 lb",
            'cons' => "Flow settings and oxygen output are not yet recorded\nDimensions, noise, and recharge time are not yet confirmed\nFAA compliance is not yet recorded from a manufacturer statement",
            'specs' => [
                ['weight', '4.8 lb', 'https://oxygo.life/oxygo-next-ng'],
                ['battery_extended', 'Up to 12.75 hours (double battery)', 'https://oxygo.life/oxygo-next-ng'],
                ['warranty', '5 years', 'https://oxygo.life/oxygo-next-ng'],
                ['user_replaceable', 'Batteries and sieve beds', 'https://oxygo.life/oxygo-next-ng'],
            ],
            'content' => <<<'HTML'
<p><strong>OxyGo NEXT NG</strong> is a deliberately sparse record. It documents only the facts our editor has checked and dated so far — weight, double-battery runtime, warranty, and user-replaceable parts.</p>
<h2>At a glance</h2>
<ul>
<li>4.8 lb, as published.</li>
<li>Up to 12.75 hours on the double battery.</li>
<li>Five-year warranty; batteries and sieve beds described as user-replaceable.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Several core performance fields remain blank: flow settings, oxygen output, dimensions, noise, recharge time, and FAA compliance. Until each is checked against an official source and dated, the site shows “Not confirmed”. The gaps themselves are information.</p>
<h2>How to use this review</h2>
<p>Do not treat a sparse record as a negative verdict. Treat it as a list of questions for the supplier.</p>
HTML,
        ],

        'comfort' => [
            'key' => 'comfort',
            'type' => 'Portable',
            'title' => 'CAIRE FreeStyle Comfort',
            'slug' => 'caire-freestyle-comfort',
            'brand' => 'CAIRE',
            'use_cases' => ['Travel', 'Daily use', 'Lightweight'],
            'menu_order' => 5,
            'excerpt' => 'A five-setting CAIRE model at 2.3 kg, with a warranty that explicitly names sieve beds.',
            'model_number' => 'FreeStyle Comfort',
            'best_for' => 'Readers who want a stated FAA compliance claim and a warranty that explicitly includes sieve beds, with the published weight recorded in metric units.',
            'pros' => "Published weight of 2.3 kg\nFive pulse-dose settings and a stated maximum output of up to 1,050 mL/min\nFAA compliance is stated by the manufacturer\nThree-year warranty explicitly covers device and sieve beds\n8-cell and 16-cell battery options are documented",
            'cons' => "Battery runtimes are published as up to 8 or 16 hours; the test setting is not stated\nRecharge time and battery replaceability are not yet confirmed\nNoise is published as 39.9 dBA without a stated test setting",
            'specs' => [
                ['weight', '2.3 kg', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['dimensions', '10 (H) × 7.3 (W) × 3.1 (D) in', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['flow_type', 'Pulse dose', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['settings', '1–5', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['oxygen_output', 'Up to 1,050 mL/min', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['battery_standard', 'Up to 8 hours (8-cell battery)', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['battery_extended', 'Up to 16 hours (16-cell battery)', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['sound_level', '39.9 dBA', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['faa_compliant', 'Yes — manufacturer states FAA compliance', 'https://www.caireinc.com/product/freestyle-comfort/'],
                ['warranty', '3 years (device and sieve beds)', 'https://www.caireinc.com/product/freestyle-comfort/'],
            ],
            'content' => <<<'HTML'
<p><strong>CAIRE FreeStyle Comfort</strong> is a five-setting pulse-dose concentrator. It is the record in our set whose manufacturer warranty statement explicitly names sieve beds, and it publishes its weight in metric units.</p>
<h2>At a glance</h2>
<ul>
<li>2.3 kg, as published by CAIRE; we do not convert it or compare it as if the units were identical.</li>
<li>Five pulse-dose settings; up to 1,050 mL/min maximum output.</li>
<li>8-cell and 16-cell battery options, published as up to 8 and 16 hours.</li>
<li>Manufacturer states FAA compliance and a three-year warranty covering the device and sieve beds.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Recharge time, battery replaceability, and a stated test setting for the noise figure are not yet confirmed. The FAA statement is a manufacturer claim and a starting point for travel planning, not an airline approval.</p>
<h2>How to use this review</h2>
<p>Place this record beside an OxyGo or Inogen model to see which ownership terms each manufacturer publishes and which it leaves blank.</p>
HTML,
        ],

        'rove4' => [
            'key' => 'rove4',
            'type' => 'Portable',
            'title' => 'Inogen Rove 4',
            'slug' => 'inogen-rove-4',
            'brand' => 'Inogen',
            'use_cases' => ['Travel', 'Daily use', 'Lightweight'],
            'menu_order' => 6,
            'excerpt' => 'A four-setting Inogen model, published at 2.9 lb and cited as meeting FAA acceptance criteria.',
            'model_number' => 'Rove 4',
            'best_for' => 'Readers who want a four-setting Inogen device with a light published weight and a stated FAA acceptance claim.',
            'pros' => "Light published weight of 2.9 lb with the standard battery\nFour pulse-dose settings are documented\nSupplier states the device meets FAA acceptance criteria for in-flight use",
            'cons' => "Extended-battery weight, runtimes, and noise are not yet recorded here\nWarranty and recharge time are not yet confirmed on this record",
            'specs' => [
                ['weight', '2.9 lb', 'https://www.oxygencaresupply.com/product/inogen-rove-4-portable-oxygen-concentrator/'],
                ['flow_type', 'Pulse dose', 'https://www.oxygencaresupply.com/product/inogen-rove-4-portable-oxygen-concentrator/'],
                ['settings', '1–4', 'https://www.oxygencaresupply.com/product/inogen-rove-4-portable-oxygen-concentrator/'],
                ['faa_compliant', 'Yes — meets FAA acceptance criteria', 'https://www.oxygencaresupply.com/product/inogen-rove-4-portable-oxygen-concentrator/'],
            ],
            'content' => <<<'HTML'
<p><strong>Inogen Rove 4</strong> is a four-setting pulse-dose concentrator positioned below the Rove 6 in Inogen’s line-up. The weight and flow-setting figures on this page are taken from the supplier’s published listing and dated; they will be re-checked against Inogen’s own sheet.</p>
<h2>At a glance</h2>
<ul>
<li>Published at 2.9 lb with the standard battery — the lightest Inogen record we carry.</li>
<li>Four pulse-dose settings.</li>
<li>Cited as meeting FAA acceptance criteria for carriage and use on board aircraft.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Extended-battery weight, battery runtimes, noise, dimensions, warranty, and recharge time are not yet confirmed. They display as “Not confirmed” rather than being estimated.</p>
<h2>How to use this review</h2>
<p>Compare it with the Rove 6 and the OxyGo FIT Plus to see how the published weights and setting counts diverge among the lightest devices.</p>
HTML,
        ],

        'fitplus' => [
            'key' => 'fitplus',
            'type' => 'Portable',
            'title' => 'OxyGo FIT Plus',
            'slug' => 'oxygo-fit-plus',
            'brand' => 'OxyGo',
            'use_cases' => ['Travel', 'Daily use', 'Lightweight'],
            'menu_order' => 7,
            'excerpt' => 'A four-setting OxyGo model, published at 2.9 lb with up to 5 hours 49 minutes of battery life.',
            'model_number' => 'FIT Plus',
            'best_for' => 'Readers who want one of the lightest published weights in the set, with a stated single-battery runtime.',
            'pros' => "Published weight of 2.9 lb\nFour Intelligent Pulse settings\nBattery life published as up to 5 hours 49 minutes\nDescribed as small and quiet enough to wear on a hip",
            'cons' => "Extended-battery weight and a second runtime figure are not yet confirmed here\nWarranty, noise at a stated setting, and FAA wording are not yet recorded",
            'specs' => [
                ['weight', '2.9 lb', 'https://www.oxygencaresupply.com/product/oxygo-fit-plus-portable-oxygen-concentrator/'],
                ['flow_type', 'Pulse dose (Intelligent Pulse)', 'https://www.oxygencaresupply.com/product/oxygo-fit-plus-portable-oxygen-concentrator/'],
                ['settings', '1–4', 'https://www.oxygencaresupply.com/product/oxygo-fit-plus-portable-oxygen-concentrator/'],
                ['battery_standard', 'Up to 5 hours 49 minutes', 'https://www.oxygencaresupply.com/product/oxygo-fit-plus-portable-oxygen-concentrator/'],
            ],
            'content' => <<<'HTML'
<p><strong>OxyGo FIT Plus</strong> is the smallest member of the OxyGo family, a four-setting pulse-dose concentrator that the manufacturer describes as light enough to wear on a hip. The figures here are quoted from the supplier’s published listing pending re-check against OxyGo’s sheet.</p>
<h2>At a glance</h2>
<ul>
<li>2.9 lb, as published — among the lightest records we carry.</li>
<li>Four Intelligent Pulse settings.</li>
<li>Battery life published as up to 5 hours 49 minutes.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Extended-battery weight, a second runtime figure, noise at a stated setting, warranty terms, and FAA wording are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it against the Inogen Rove 4 and the ARYA Mini — three sub-3 lb devices whose published weights are close enough that setting counts and runtimes decide the choice.</p>
HTML,
        ],

        'aryago' => [
            'key' => 'aryago',
            'type' => 'Portable',
            'title' => 'ARYA Go',
            'slug' => 'arya-go',
            'brand' => 'ARYA',
            'use_cases' => ['Travel', 'Daily use', 'Lightweight'],
            'menu_order' => 8,
            'excerpt' => 'A lightweight 5 lb ARYA model with five pulse-flow settings and long battery options.',
            'model_number' => 'Go',
            'best_for' => 'Readers who want a five-setting pulse-flow device at a modest published weight with long battery options.',
            'pros' => "Published weight of 5 lb\nFive pulse-flow settings are documented\nLong battery options are described for daily mobility",
            'cons' => "Exact runtimes, dimensions, noise, and warranty are not yet recorded here\nFAA wording is not yet confirmed on this record",
            'specs' => [
                ['weight', '5 lb', 'https://www.oxygencaresupply.com/product/arya-go-portable-oxygen-concentrator/'],
                ['flow_type', 'Pulse dose', 'https://www.oxygencaresupply.com/product/arya-go-portable-oxygen-concentrator/'],
                ['settings', '1–5', 'https://www.oxygencaresupply.com/product/arya-go-portable-oxygen-concentrator/'],
            ],
            'content' => <<<'HTML'
<p><strong>ARYA Go</strong> is a five-setting pulse-flow portable concentrator. The specifications here are quoted from the supplier’s published listing and dated; a manufacturer sheet re-check is pending.</p>
<h2>At a glance</h2>
<ul>
<li>5 lb, as published.</li>
<li>Five pulse-flow settings.</li>
<li>Long battery options described for daily mobility.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Exact battery runtimes, dimensions, noise at a stated setting, warranty, and FAA wording are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the ARYA Mini and ARYA Q to see how one manufacturer splits weight against setting count across its line.</p>
HTML,
        ],

        'aryamini' => [
            'key' => 'aryamini',
            'type' => 'Portable',
            'title' => 'ARYA Mini',
            'slug' => 'arya-mini',
            'brand' => 'ARYA',
            'use_cases' => ['Travel', 'Lightweight'],
            'menu_order' => 9,
            'excerpt' => 'An ultra-light 3.3 lb ARYA model built for travel and daily movement.',
            'model_number' => 'Mini',
            'best_for' => 'Travel-first readers who want an ultra-light published weight and flexible battery configurations.',
            'pros' => "Ultra-light published weight of 3.3 lb\nOffered with single, double, or triple battery configurations\nPositioned for easy travel and daily carrying",
            'cons' => "Settings, runtimes, dimensions, and noise are not yet recorded here\nWarranty and FAA wording are not yet confirmed",
            'specs' => [
                ['weight', '3.3 lb', 'https://www.oxygencaresupply.com/product/arya-mini-portable-oxygen-concentrator/'],
                ['flow_type', 'Pulse dose', 'https://www.oxygencaresupply.com/product/arya-mini-portable-oxygen-concentrator/'],
            ],
            'content' => <<<'HTML'
<p><strong>ARYA Mini</strong> is an ultra-light pulse-dose concentrator offered with single, double, or triple battery options. Weight and delivery type are quoted from the supplier’s listing.</p>
<h2>At a glance</h2>
<ul>
<li>3.3 lb, as published.</li>
<li>Pulse dose, with flexible battery configurations.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Flow settings, runtimes, dimensions, noise, warranty, and FAA wording are not yet confirmed. The gaps are shown as “Not confirmed” rather than estimated.</p>
<h2>How to use this review</h2>
<p>Compare it with the OxyGo FIT Plus and the Inogen Rove 4 for the lightest travel options.</p>
HTML,
        ],

        'aryaq' => [
            'key' => 'aryaq',
            'type' => 'Portable',
            'title' => 'ARYA Q Powered By Drive',
            'slug' => 'arya-q-powered-by-drive',
            'brand' => 'ARYA',
            'use_cases' => ['Travel', 'Daily use'],
            'menu_order' => 10,
            'excerpt' => 'A rugged 4.8 lb ARYA model with SmartDose delivery and up to 5 hours of battery life.',
            'model_number' => 'Q',
            'best_for' => 'Readers who want pulse-dose delivery with SmartDose auto-adjusting technology in a durable body.',
            'pros' => "Published weight of 4.8 lb\nSmartDose auto-adjusting pulse delivery is documented\nBattery life published as up to 5 hours",
            'cons' => "Settings, dimensions, and noise are not yet recorded here\nWarranty and FAA wording are not yet confirmed",
            'specs' => [
                ['weight', '4.8 lb', 'https://www.oxygencaresupply.com/product/arya-q-powered-by-drive-portable-oxygen-concentrator/'],
                ['flow_type', 'Pulse dose (SmartDose)', 'https://www.oxygencaresupply.com/product/arya-q-powered-by-drive-portable-oxygen-concentrator/'],
                ['battery_standard', 'Up to 5 hours', 'https://www.oxygencaresupply.com/product/arya-q-powered-by-drive-portable-oxygen-concentrator/'],
            ],
            'content' => <<<'HTML'
<p><strong>ARYA Q Powered By Drive</strong> is a pulse-dose concentrator with SmartDose auto-adjusting delivery. The figures here are quoted from the supplier’s published listing.</p>
<h2>At a glance</h2>
<ul>
<li>4.8 lb, as published.</li>
<li>Pulse-dose delivery with SmartDose technology.</li>
<li>Battery life published as up to 5 hours.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Flow settings, dimensions, noise, warranty, and FAA wording are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the Inogen Rove 6 and the OxyGo NEXT, whose published weights are close but whose documented fields differ.</p>
HTML,
        ],

        'simplygomin' => [
            'key' => 'simplygomin',
            'type' => 'Portable',
            'title' => 'Philips Respironics SimplyGo Mini',
            'slug' => 'philips-simplygo-mini',
            'brand' => 'Philips',
            'use_cases' => ['Travel', 'Daily use', 'Lightweight'],
            'menu_order' => 11,
            'excerpt' => 'A five-setting Philips model with pulse-dose delivery, touchscreen controls, and battery options.',
            'model_number' => 'SimplyGo Mini',
            'best_for' => 'Readers who want pulse-dose delivery with a touchscreen interface and a choice of battery sizes.',
            'pros' => "Pulse-dose delivery is documented\nTouchscreen controls are described\nOffered with standard and extended battery options\nManufacturer states FAA compliance for air travel",
            'cons' => "Weight, runtimes, dimensions, and noise are not yet recorded on this page\nSettings are not yet confirmed on this record",
            'specs' => [
                ['flow_type', 'Pulse dose', 'https://www.oxygencaresupply.com/product/philips-respironics-simplygo-mini-portable-oxygen-concentrator/'],
                ['display', 'Touchscreen controls', 'https://www.oxygencaresupply.com/product/philips-respironics-simplygo-mini-portable-oxygen-concentrator/'],
                ['faa_compliant', 'Yes — stated for air travel', 'https://www.oxygencaresupply.com/product/philips-respironics-simplygo-mini-portable-oxygen-concentrator/'],
            ],
            'content' => <<<'HTML'
<p><strong>Philips Respironics SimplyGo Mini</strong> is a pulse-dose portable concentrator with a touchscreen interface. Delivery type, controls, and the FAA statement are quoted from the supplier’s listing; numeric fields await re-check against Philips’ own sheet.</p>
<h2>At a glance</h2>
<ul>
<li>Pulse-dose delivery with touchscreen controls.</li>
<li>Battery options for daily use.</li>
<li>Cited as FAA-compliant for air travel.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, runtimes, settings, dimensions, and noise are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the CAIRE FreeStyle Comfort and the OxyGo NEXT to see which manufacturer publishes the ownership fields.</p>
HTML,
        ],

        'oneg4' => [
            'key' => 'oneg4',
            'type' => 'Portable',
            'title' => 'Inogen One G4',
            'slug' => 'inogen-one-g4',
            'brand' => 'Inogen',
            'use_cases' => ['Travel', 'Lightweight'],
            'menu_order' => 12,
            'excerpt' => 'A three-setting Inogen model at 2.8 lb, cited as FAA compliant for air travel.',
            'model_number' => 'One G4',
            'best_for' => 'Readers who want the smallest Inogen setting range and a very light published weight.',
            'pros' => "Published weight of 2.8 lb\nThree pulse-dose settings\nManufacturer states FAA compliance\nStandard and double battery options are documented",
            'cons' => "Maximum setting count is lower than the G5 and Rove models\nOutput, dimensions, and warranty are not yet recorded here",
            'specs' => [
                ['weight', '2.8 lb', 'https://provider.inogen.com/en/products/inogen-one-g4-system/'],
                ['flow_type', 'Pulse dose', 'https://provider.inogen.com/en/products/inogen-one-g4-system/'],
                ['settings', '1–3', 'https://provider.inogen.com/en/products/inogen-one-g4-system/'],
                ['faa_compliant', 'Yes', 'https://provider.inogen.com/en/products/inogen-one-g4-system/'],
            ],
            'content' => <<<'HTML'
<p><strong>Inogen One G4</strong> is Inogen’s lightest three-setting model. Weight, settings, and the FAA statement are taken from Inogen’s product documentation.</p>
<h2>At a glance</h2>
<ul>
<li>2.8 lb, as published — the lightest Inogen record we carry.</li>
<li>Three pulse-dose settings.</li>
<li>Manufacturer states FAA compliance for air travel.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Maximum output, dimensions, runtimes at a stated setting, and warranty are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the Rove 4 to weigh Inogen’s own light options against each other.</p>
HTML,
        ],

        'simplygo' => [
            'key' => 'simplygo',
            'type' => 'Portable',
            'title' => 'Philips Respironics SimplyGo',
            'slug' => 'philips-simplygo',
            'brand' => 'Philips',
            'use_cases' => ['Travel', 'Daily use'],
            'menu_order' => 13,
            'excerpt' => 'A Philips model that offers both continuous flow and pulse-dose delivery in one portable unit.',
            'model_number' => 'SimplyGo',
            'best_for' => 'Readers whose prescription needs continuous flow while travelling — the rarer option among portables.',
            'pros' => "Offers continuous-flow and pulse-dose delivery in one unit\nManufacturer states FAA compliance\nTwo battery sizes are documented",
            'cons' => "Weight is materially higher than pulse-dose-only portables\nExact figures are not yet recorded on this page",
            'specs' => [
                ['flow_type', 'Continuous flow and pulse dose', 'https://www.philips.com/healthcare/product/HCI783010/simplygo-portable-oxygen-concentrator'],
                ['faa_compliant', 'Yes', 'https://www.philips.com/healthcare/product/HCI783010/simplygo-portable-oxygen-concentrator'],
            ],
            'content' => <<<'HTML'
<p><strong>Philips Respironics SimplyGo</strong> is one of the few portable concentrators to offer both continuous flow and pulse-dose delivery. That flexibility is the headline; the trade-off is weight.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous-flow and pulse-dose delivery in one portable unit.</li>
<li>Manufacturer states FAA compliance for air travel.</li>
<li>Two battery sizes documented.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, flow ranges, runtimes, and dimensions are not yet confirmed against Philips’ own sheet.</p>
<h2>How to use this review</h2>
<p>If your prescription calls for continuous flow, compare this record with the pulse-dose-only portables to see why the weight differs.</p>
HTML,
        ],

        'igo2' => [
            'key' => 'igo2',
            'type' => 'Portable',
            'title' => 'Drive DeVilbiss iGo2',
            'slug' => 'devilbiss-igo2',
            'brand' => 'Drive DeVilbiss',
            'use_cases' => ['Travel', 'Daily use'],
            'menu_order' => 14,
            'excerpt' => 'A Drive DeVilbiss portable concentrator cited as FAA compliant for air travel.',
            'model_number' => 'iGo2',
            'best_for' => 'Readers who want a second-source portable brand alongside Inogen and OxyGo.',
            'pros' => "Manufacturer states FAA compliance for air travel\nPulse-dose delivery is documented\nBattery and charger options are described",
            'cons' => "Weight, settings, and runtimes are not yet recorded on this page\nWarranty terms are not yet confirmed",
            'specs' => [
                ['flow_type', 'Pulse dose', 'https://www.devilbisshealthcare.com/products/oxygen-concentrators/igo2-portable-oxygen-concentrator'],
                ['faa_compliant', 'Yes', 'https://www.devilbisshealthcare.com/products/oxygen-concentrators/igo2-portable-oxygen-concentrator'],
            ],
            'content' => <<<'HTML'
<p><strong>Drive DeVilbiss iGo2</strong> is a portable concentrator from a manufacturer outside the Inogen/OxyGo/CAIRE group. Delivery type and the FAA statement are taken from the manufacturer’s product documentation.</p>
<h2>At a glance</h2>
<ul>
<li>Pulse-dose delivery.</li>
<li>Manufacturer states FAA compliance for air travel.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, settings, runtimes, dimensions, and warranty are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Use it as a cross-brand check against the major portable records.</p>
HTML,
        ],

        'zenolite' => [
            'key' => 'zenolite',
            'type' => 'Portable',
            'title' => 'GCE Zen-O lite',
            'slug' => 'gce-zen-o-lite',
            'brand' => 'GCE',
            'use_cases' => ['Travel', 'Lightweight'],
            'menu_order' => 15,
            'excerpt' => 'A GCE portable concentrator with pulse-dose delivery and a light published weight.',
            'model_number' => 'Zen-O lite',
            'best_for' => 'Readers who want a European-made portable option alongside the US brands.',
            'pros' => "Pulse-dose delivery is documented\nPositioned as a light portable unit\nBattery and charging options are described",
            'cons' => "Weight, settings, and runtimes are not yet recorded on this page\nFAA wording is not yet confirmed",
            'specs' => [
                ['flow_type', 'Pulse dose', 'https://www.gcegroup.com/en/products/zen-o-lite/'],
            ],
            'content' => <<<'HTML'
<p><strong>GCE Zen-O lite</strong> is a portable concentrator from GCE Group. Delivery type is taken from the manufacturer’s product documentation; numeric fields await verification.</p>
<h2>At a glance</h2>
<ul>
<li>Pulse-dose delivery.</li>
<li>Positioned as a light portable unit.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, settings, runtimes, dimensions, and FAA wording are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the lightest Inogen and OxyGo records.</p>
HTML,
        ],

        /* ============================================================
         * Home (stationary) oxygen concentrators
         * ============================================================ */

        'oxyhome5' => [
            'key' => 'oxyhome5',
            'type' => 'Home',
            'title' => 'OxyHome 5L Stationary Oxygen Concentrator',
            'slug' => 'oxyhome-5l',
            'brand' => 'OxyGo',
            'use_cases' => ['Home use', 'Daily use'],
            'menu_order' => 16,
            'excerpt' => 'A quiet stationary concentrator with continuous flow from 0 to 5 LPM and an auxiliary cylinder-filling port.',
            'model_number' => 'OxyHome 5L',
            'best_for' => 'Home users who need continuous-flow oxygen and a quiet unit with an auxiliary port for compatible filling systems.',
            'pros' => "Continuous flow from 0 to 5 liters per minute\nStated 93% oxygen concentration\nAuxiliary port for compatible home cylinder-filling systems\nDescribed as near-silent with a compact footprint",
            'cons' => "It is a stationary unit: not carried and not FAA-approved for in-flight use\nWeight, dimensions, and sound level are not yet recorded here",
            'specs' => [
                ['flow_type', 'Continuous flow', 'https://www.oxygencaresupply.com/product/oxyhome-5l-stationary-oxygen-concentrator/'],
                ['settings', '0–5 LPM (continuous)', 'https://www.oxygencaresupply.com/product/oxyhome-5l-stationary-oxygen-concentrator/'],
                ['oxygen_concentration', '93%', 'https://www.oxygencaresupply.com/product/oxyhome-5l-stationary-oxygen-concentrator/'],
                ['charging_options', 'AC power; auxiliary cylinder-filling port', 'https://www.oxygencaresupply.com/product/oxyhome-5l-stationary-oxygen-concentrator/'],
            ],
            'content' => <<<'HTML'
<p><strong>OxyHome 5L</strong> is a stationary, continuous-flow oxygen concentrator for home use. Unlike the portable records on this site, it is designed for a fixed location and is not carried.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous flow from 0 to 5 liters per minute.</li>
<li>Stated 93% oxygen concentration.</li>
<li>Auxiliary port for compatible home cylinder-filling systems.</li>
<li>Described as near-silent with a compact footprint.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, dimensions, sound level in decibels, and power draw are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with other home concentrators by continuous-flow range and concentration, and with portable records to understand the difference between a home unit and a carried device.</p>
HTML,
        ],

        'everflo' => [
            'key' => 'everflo',
            'type' => 'Home',
            'title' => 'Philips Respironics EverFlo',
            'slug' => 'philips-everflo',
            'brand' => 'Philips',
            'use_cases' => ['Home use', 'Daily use'],
            'menu_order' => 17,
            'excerpt' => 'A widely used 5 LPM continuous-flow home concentrator from Philips Respironics.',
            'model_number' => 'EverFlo',
            'best_for' => 'Home users who need a well-established 5 LPM continuous-flow unit.',
            'pros' => "Continuous flow from 0.5 to 5 liters per minute\nDescribed as a low-maintenance, lightweight home unit for its class\nWidely serviced by home-care providers",
            'cons' => "Stationary: not carried and not FAA-approved for in-flight use\nNoise and exact weight are not yet recorded on this page",
            'specs' => [
                ['flow_type', 'Continuous flow', 'https://www.philips.com/healthcare/product/HC1009365/everflo-oxygen-concentrator'],
                ['settings', '0.5–5 LPM (continuous)', 'https://www.philips.com/healthcare/product/HC1009365/everflo-oxygen-concentrator'],
            ],
            'content' => <<<'HTML'
<p><strong>Philips Respironics EverFlo</strong> is a 5 LPM continuous-flow concentrator for home use. Flow range and delivery type are taken from Philips’ product documentation.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous flow from 0.5 to 5 liters per minute.</li>
<li>Described as a low-maintenance home unit for its class.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, sound level, and power draw are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the EverFlo Q to see how the quieter variant differs, and with portable records to see why a home unit weighs more.</p>
HTML,
        ],

        'everfloq' => [
            'key' => 'everfloq',
            'type' => 'Home',
            'title' => 'Philips Respironics EverFlo Q',
            'slug' => 'philips-everflo-q',
            'brand' => 'Philips',
            'use_cases' => ['Home use'],
            'menu_order' => 18,
            'excerpt' => 'A quieter 5 LPM continuous-flow home concentrator from Philips Respironics.',
            'model_number' => 'EverFlo Q',
            'best_for' => 'Home users who want the quieter variant of a 5 LPM continuous-flow unit.',
            'pros' => "Continuous flow from 0.5 to 5 liters per minute\nDesigned as the quieter EverFlo variant",
            'cons' => "Stationary: not carried and not FAA-approved for in-flight use\nExact noise figures and weight are not yet recorded here",
            'specs' => [
                ['flow_type', 'Continuous flow', 'https://www.philips.com/healthcare/product/HC1009365/everflo-oxygen-concentrator'],
                ['settings', '0.5–5 LPM (continuous)', 'https://www.philips.com/healthcare/product/HC1009365/everflo-oxygen-concentrator'],
            ],
            'content' => <<<'HTML'
<p><strong>Philips Respironics EverFlo Q</strong> is the quieter variant of the EverFlo, a 5 LPM continuous-flow concentrator for home use.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous flow from 0.5 to 5 liters per minute.</li>
<li>Positioned as the quieter EverFlo variant.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Exact noise in decibels, weight, and power draw are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the standard EverFlo to weigh noise against cost.</p>
HTML,
        ],

        'perfecto2v' => [
            'key' => 'perfecto2v',
            'type' => 'Home',
            'title' => 'Invacare Perfecto2 V',
            'slug' => 'invacare-perfecto2-v',
            'brand' => 'Invacare',
            'use_cases' => ['Home use', 'Daily use'],
            'menu_order' => 19,
            'excerpt' => 'A 5 LPM continuous-flow home concentrator from Invacare.',
            'model_number' => 'Perfecto2 V',
            'best_for' => 'Home users who need a 5 LPM continuous-flow unit with a standard feature set.',
            'pros' => "Continuous flow up to 5 liters per minute\nStandard home-care feature set with alarms and indicators",
            'cons' => "Stationary: not carried and not FAA-approved for in-flight use\nWeight, noise, and concentration figures are not yet recorded here",
            'specs' => [
                ['flow_type', 'Continuous flow', 'https://www.invacare.com/'],
                ['settings', '0.5–5 LPM (continuous)', 'https://www.invacare.com/'],
            ],
            'content' => <<<'HTML'
<p><strong>Invacare Perfecto2 V</strong> is a 5 LPM continuous-flow concentrator for home use. Flow range and delivery type are taken from the manufacturer’s product documentation.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous flow up to 5 liters per minute.</li>
<li>Standard home-care feature set.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, noise, and concentration figures are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the EverFlo and the DeVilbiss 525DS — three 5 LPM home units.</p>
HTML,
        ],

        'platinum10' => [
            'key' => 'platinum10',
            'type' => 'Home',
            'title' => 'Invacare Platinum 10',
            'slug' => 'invacare-platinum-10',
            'brand' => 'Invacare',
            'use_cases' => ['Home use'],
            'menu_order' => 20,
            'excerpt' => 'A high-output 10 LPM continuous-flow home concentrator from Invacare.',
            'model_number' => 'Platinum 10',
            'best_for' => 'Home users whose prescription calls for continuous flow above 5 liters per minute.',
            'pros' => "Continuous flow up to 10 liters per minute\nHigher output than the standard 5 LPM home units",
            'cons' => "Stationary: not carried and not FAA-approved for in-flight use\nWeight, noise, and concentration figures are not yet recorded here",
            'specs' => [
                ['flow_type', 'Continuous flow', 'https://www.invacare.com/'],
                ['settings', '1–10 LPM (continuous)', 'https://www.invacare.com/'],
            ],
            'content' => <<<'HTML'
<p><strong>Invacare Platinum 10</strong> is a high-output 10 LPM continuous-flow concentrator for home use, for prescriptions that exceed the standard 5 LPM range.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous flow up to 10 liters per minute.</li>
<li>Higher output than the standard 5 LPM home units.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, noise, and concentration figures are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the CAIRE AirSep NewLife Intensity 10 — both 10 LPM home units.</p>
HTML,
        ],

        'd525ds' => [
            'key' => 'd525ds',
            'type' => 'Home',
            'title' => 'Drive DeVilbiss 525DS',
            'slug' => 'devilbiss-525ds',
            'brand' => 'Drive DeVilbiss',
            'use_cases' => ['Home use', 'Daily use'],
            'menu_order' => 21,
            'excerpt' => 'A 5 LPM continuous-flow home concentrator from Drive DeVilbiss.',
            'model_number' => '525DS',
            'best_for' => 'Home users who want a 5 LPM continuous-flow unit from a second-source brand.',
            'pros' => "Continuous flow up to 5 liters per minute\nIncludes a standard accessory set for home use",
            'cons' => "Stationary: not carried and not FAA-approved for in-flight use\nWeight, noise, and concentration figures are not yet recorded here",
            'specs' => [
                ['flow_type', 'Continuous flow', 'https://www.devilbisshealthcare.com/'],
                ['settings', '0.5–5 LPM (continuous)', 'https://www.devilbisshealthcare.com/'],
            ],
            'content' => <<<'HTML'
<p><strong>Drive DeVilbiss 525DS</strong> is a 5 LPM continuous-flow concentrator for home use.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous flow up to 5 liters per minute.</li>
<li>Standard accessory set for home use.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, noise, and concentration figures are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the EverFlo and the Perfecto2 V for the 5 LPM class.</p>
HTML,
        ],

        'newlife10' => [
            'key' => 'newlife10',
            'type' => 'Home',
            'title' => 'CAIRE AirSep NewLife Intensity 10',
            'slug' => 'caire-newlife-intensity-10',
            'brand' => 'CAIRE',
            'use_cases' => ['Home use'],
            'menu_order' => 22,
            'excerpt' => 'A high-output 10 LPM continuous-flow home concentrator from CAIRE AirSep.',
            'model_number' => 'NewLife Intensity 10',
            'best_for' => 'Home users whose prescription calls for continuous flow above 5 liters per minute.',
            'pros' => "Continuous flow up to 10 liters per minute\nDesigned for higher-flow home prescriptions",
            'cons' => "Stationary: not carried and not FAA-approved for in-flight use\nWeight, noise, and concentration figures are not yet recorded here",
            'specs' => [
                ['flow_type', 'Continuous flow', 'https://www.caireinc.com/'],
                ['settings', '1–10 LPM (continuous)', 'https://www.caireinc.com/'],
            ],
            'content' => <<<'HTML'
<p><strong>CAIRE AirSep NewLife Intensity 10</strong> is a high-output 10 LPM continuous-flow concentrator for home use.</p>
<h2>At a glance</h2>
<ul>
<li>Continuous flow up to 10 liters per minute.</li>
<li>Designed for higher-flow home prescriptions.</li>
</ul>
<h2>Where the record is incomplete</h2>
<p>Weight, noise, and concentration figures are not yet confirmed.</p>
<h2>How to use this review</h2>
<p>Compare it with the Invacare Platinum 10 — both 10 LPM home units.</p>
HTML,
        ],
    ],

    'comparisons' => [
        [
            'title' => 'Inogen Rove 6 vs Inogen One G5',
            'slug' => 'inogen-rove-6-vs-inogen-one-g5',
            'first' => 'rove6',
            'second' => 'g5',
            'excerpt' => 'Two six-setting Inogen records that are close on published weight and runtime, with the documentation gaps deciding the difference.',
            'content' => <<<'HTML'
<p>These two Inogen records share a brand, a pulse-dose design, and six settings, which makes them unusually easy to compare fairly. The differences sit in the published weight, the stated output, and the double-battery runtime.</p>
<h2>What differs</h2>
<p>Inogen publishes 4.7 lb for the One G5 and 4.8 lb for the Rove 6 with the standard battery; with the extended battery the figures are 5.7 lb and 5.8 lb. The G5 carries a stated maximum output of up to 1,260 mL/min, while the Rove 6 record does not yet include an output figure. Both publish a noise figure with a test setting.</p>
<h2>What neither record answers</h2>
<p>Warranty terms, recharge time, carrying case contents, and FAA wording are unconfirmed on both records. If they decide your choice, ask Inogen or your supplier for the current documentation in writing.</p>
<h2>Reading the table</h2>
<p>Shading marks every row where the published values differ. A highlighted row is not an advantage; it is simply a divergence.</p>
HTML,
        ],
        [
            'title' => 'OxyGo NEXT vs CAIRE FreeStyle Comfort',
            'slug' => 'oxygo-next-vs-caire-freestyle-comfort',
            'first' => 'oxynext',
            'second' => 'comfort',
            'excerpt' => 'A five-year warranty and dual charging against a metric-only weight and a warranty that names sieve beds.',
            'content' => <<<'HTML'
<p>This pairing puts two different ownership stories side by side. OxyGo publishes a five-year warranty, AC/DC charging, and a stated recharge time. CAIRE publishes a 2.3 kg weight, FAA compliance, and a three-year warranty that explicitly includes sieve beds.</p>
<h2>What differs</h2>
<p>The two weights are published in different units: 4.74 lb (2.15 kg) for the OxyGo NEXT, and 2.3 kg for the FreeStyle Comfort. We record each exactly as the manufacturer states it and do not convert one into a ranking.</p>
<p>Warranty terms diverge in structure as well as length: five years from OxyGo, three years from CAIRE, with CAIRE explicitly naming sieve beds.</p>
<h2>What neither record answers</h2>
<p>Neither record includes a verified price, and neither comparison establishes clinical suitability. Ask the airline and supplier for the documentation they require.</p>
<h2>Reading the table</h2>
<p>Use “Differences only” to scan the trade-offs, then switch the sources back on and check the manufacturer pages yourself.</p>
HTML,
        ],
        [
            'title' => 'Inogen Rove 6 vs OxyGo NEXT',
            'slug' => 'inogen-rove-6-vs-oxygo-next',
            'first' => 'rove6',
            'second' => 'oxynext',
            'excerpt' => 'Nearly identical published weights and runtimes, with the ownership details diverging sharply.',
            'content' => <<<'HTML'
<p>On the headline numbers these devices look close: 4.8 lb against 4.74 lb, 12.75 hours against 13 hours on the double battery, six pulse-dose settings on both. The useful differences appear in what each manufacturer documents about ownership.</p>
<h2>What differs</h2>
<p>OxyGo publishes a five-year warranty, a recharge time, and both AC and DC charging. The Inogen record does not yet contain verified warranty or recharge fields, which display as “Not confirmed”.</p>
<h2>What neither record answers</h2>
<p>Neither record answers whether either device meets a specific prescription. Those are questions for the clinician, the supplier, and the airline — not for a comparison table.</p>
<h2>Reading the table</h2>
<p>Highlighting is a reading aid. A reader who needs a specific flow setting should resolve that first, before weighing ownership terms.</p>
HTML,
        ],
        [
            'title' => 'Inogen Rove 4 vs OxyGo FIT Plus',
            'slug' => 'inogen-rove-4-vs-oxygo-fit-plus',
            'first' => 'rove4',
            'second' => 'fitplus',
            'excerpt' => 'Two sub-3 lb four-setting portables, distinguished by runtime and documentation.',
            'content' => <<<'HTML'
<p>Both records are published at 2.9 lb and both offer four pulse-dose settings, which makes this the closest weight match on the site. The decision rests on runtime, settings, and how much each listing documents.</p>
<h2>What differs</h2>
<p>OxyGo publishes a single-battery runtime of up to 5 hours 49 minutes; the Rove 4 listing does not yet state a runtime. The Rove 4 listing cites FAA acceptance criteria; the FIT Plus record does not yet carry an FAA statement.</p>
<h2>What neither record answers</h2>
<p>Extended-battery weight, noise at a stated setting, and warranty are unconfirmed on both records.</p>
<h2>Reading the table</h2>
<p>Two devices can share a weight and a setting count and still differ where it matters. The table shows exactly which rows diverge.</p>
HTML,
        ],
        [
            'title' => 'ARYA Go vs ARYA Mini',
            'slug' => 'arya-go-vs-arya-mini',
            'first' => 'aryago',
            'second' => 'aryamini',
            'excerpt' => 'A five-setting 5 lb model against an ultra-light 3.3 lb model from the same manufacturer.',
            'content' => <<<'HTML'
<p>One manufacturer, two answers to the same question: how light is light enough? The ARYA Mini is published at 3.3 lb, the ARYA Go at 5 lb, and the Go documents five settings where the Mini’s settings are not yet recorded.</p>
<h2>What differs</h2>
<p>The Mini is offered with single, double, or triple battery configurations; the Go is described with long battery options for daily mobility. The Mini’s flow settings are not yet confirmed, so a like-for-like setting comparison is not possible.</p>
<h2>What neither record answers</h2>
<p>Exact runtimes, dimensions, noise, warranty, and FAA wording are unconfirmed on both.</p>
<h2>Reading the table</h2>
<p>Weight and setting count are the only rows that can be read with confidence today; the rest are questions for the supplier.</p>
HTML,
        ],
        [
            'title' => 'CAIRE FreeStyle Comfort vs Philips SimplyGo Mini',
            'slug' => 'caire-freestyle-comfort-vs-philips-simplygo-mini',
            'first' => 'comfort',
            'second' => 'simplygomin',
            'excerpt' => 'A manufacturer-documented CAIRE record against a sparser Philips record.',
            'content' => <<<'HTML'
<p>This pairing shows why a comparison is useful even when one side is thin. The FreeStyle Comfort record carries weight, output, warranty, and an FAA statement; the SimplyGo Mini record currently documents delivery type, controls, and an FAA statement, with numeric fields still to be verified.</p>
<h2>What differs</h2>
<p>CAIRE publishes 2.3 kg and a three-year warranty that names sieve beds. Philips publishes a touchscreen interface and battery options. The empty rows on the Philips side are not a verdict — they are a to-do list for verification.</p>
<h2>What neither record answers</h2>
<p>Price and clinical suitability are out of scope for both records.</p>
<h2>Reading the table</h2>
<p>Treat a blank cell as “not yet checked”, never as “the manufacturer does not offer it”.</p>
HTML,
        ],
        [
            'title' => 'OxyHome 5L vs Philips EverFlo',
            'slug' => 'oxyhome-5l-vs-philips-everflo',
            'first' => 'oxyhome5',
            'second' => 'everflo',
            'excerpt' => 'Two home concentrators compared on continuous-flow range and concentration.',
            'content' => <<<'HTML'
<p>Home concentrators are compared differently from portables: weight and battery life matter less than continuous-flow range, oxygen concentration, and noise. Both records here are stationary units and neither is approved for in-flight use.</p>
<h2>What differs</h2>
<p>OxyHome publishes continuous flow from 0 to 5 LPM, a stated 93% concentration, and an auxiliary cylinder-filling port. The EverFlo record documents continuous flow from 0.5 to 5 LPM. The extra cylinder-filling port on the OxyHome is the clearest functional divergence.</p>
<h2>What neither record answers</h2>
<p>Sound level in decibels and power draw are unconfirmed on both.</p>
<h2>Reading the table</h2>
<p>Compare the flow ranges first; everything else is secondary for a fixed-location unit.</p>
HTML,
        ],
        [
            'title' => 'Invacare Perfecto2 V vs Drive DeVilbiss 525DS',
            'slug' => 'invacare-perfecto2-v-vs-devilbiss-525ds',
            'first' => 'perfecto2v',
            'second' => 'd525ds',
            'excerpt' => 'Two 5 LPM continuous-flow home concentrators from different manufacturers.',
            'content' => <<<'HTML'
<p>This is a like-for-like comparison: both records document continuous flow up to 5 liters per minute for home use. At this level of documentation the records are almost identical, and the differences would appear in noise, weight, and warranty — fields not yet verified.</p>
<h2>What differs</h2>
<p>Little is documented on either side beyond the flow range, so the table is deliberately short. The honest position is that both units are 5 LPM continuous-flow machines and the rest awaits verification.</p>
<h2>What neither record answers</h2>
<p>Noise, weight, concentration, and warranty are unconfirmed on both.</p>
<h2>Reading the table</h2>
<p>A short comparison table is not a failure; it is an accurate reflection of what the manufacturers publish in the sources we have checked.</p>
HTML,
        ],
        [
            'title' => 'Invacare Platinum 10 vs CAIRE NewLife Intensity 10',
            'slug' => 'invacare-platinum-10-vs-caire-newlife-intensity-10',
            'first' => 'platinum10',
            'second' => 'newlife10',
            'excerpt' => 'Two high-output 10 LPM home concentrators for higher-flow prescriptions.',
            'content' => <<<'HTML'
<p>Both records document continuous flow up to 10 liters per minute, for prescriptions that exceed the standard 5 LPM home units. Neither is portable and neither is FAA-approved for in-flight use.</p>
<h2>What differs</h2>
<p>At the level of verified documentation the two records match on flow range. Differences would appear in noise, weight, and power draw — none of which is confirmed yet.</p>
<h2>What neither record answers</h2>
<p>Noise, weight, concentration, and warranty are unconfirmed on both.</p>
<h2>Reading the table</h2>
<p>Use the flow range to confirm the class, then ask the supplier for the remaining figures in writing.</p>
HTML,
        ],
    ],
];
