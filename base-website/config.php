<?php
// All client details live here. Empty values hide the matching section or link.
return [
    'name'        => 'Business Name',      // shown in header, footer, policies
    'legal_name'  => '',                   // registered name, used in policies if set
    'tagline'     => '',                   // one line under the name on the home page
    'description' => '',                   // meta description, 150 to 160 characters
    'site_url'    => '',                   // e.g. https://example.com (no trailing slash)
    'indexing'    => false,                // set true at launch to allow search engines

    'phone'       => '',                   // e.g. +91 98765 43210
    'whatsapp'    => '',                   // digits only with country code, e.g. 919876543210
    'email'       => '',
    'address'     => '',
    'hours'       => '',
    'jurisdiction'=> '',                   // city for courts in the Terms page, e.g. Raipur

    'logo'        => 'assets/logo.svg',    // used only if the file exists
    'hero_image'  => '',                   // e.g. assets/yard.jpg, used only if the file exists
    'accent'      => '#B4531C',            // main button and link colour
    'ink'         => '#1F2A33',            // header, footer, headings

    // Paragraphs for the About page. Leave empty to hide the page.
    'about'       => [],

    // Registration details shown on the home page, e.g. ['label' => 'GSTIN', 'value' => '...']
    'credentials' => [],

    // Products. Leave empty to hide the Products page.
    // ['name' => 'Category', 'description' => '...', 'items' => ['Item one', 'Item two']]
    'categories'  => [],

    // ['label' => 'Instagram', 'url' => 'https://...']
    'social'      => [],

    // Enquiry form. Messages are saved to MySQL if db_name is set, and emailed if enquiry_email is set.
    'enquiry_email' => '',
    'db_host' => 'localhost',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => '',
];
