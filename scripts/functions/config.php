<?php

return [
    'base_url' => 'https://grow100.in',
    'output_directory' => 'output',
    'site_name' => 'Grow100',
    'business_name' => 'Grow100 Financial Services',
    'tagline' => 'Financial Services',
    'phone' => '+91 7078240271',
    'whatsapp_number' => '917078240271',
    'email' => 'CEO.sharpedge@gmail.com',
    'address' => [
        'street' => 'Bagdola, Dwarka Sector 8',
        'locality' => 'New Delhi',
        'region' => 'Delhi',
        'country' => 'IN',
    ],
    'service_area' => 'Delhi NCR',
    'navigation' => [
        ['path' => 'index.html#loan-products', 'label' => 'Loan Products'],
        ['path' => 'index.html#emi-calculator', 'label' => 'EMI Calculator'],
        ['path' => 'index.html#why-grow100', 'label' => 'Why {site_name}'],
        ['path' => 'index.html#loan-guide', 'label' => 'Eligibility', 'mobile_label' => 'Eligibility & Documents'],
        ['path' => 'index.html#loan-faq', 'label' => 'FAQs'],
        ['path' => 'index.html#apply-now', 'label' => 'Apply Now'],
        ['path' => 'about.html', 'label' => 'About Us'],
    ],
    'services' => [
        [
            'filename' => 'services/personal-loan.php',
            'name' => 'Personal Loan',
            'slug' => 'personal-loan',
        ],
    ],
    'services_urls' => [
        'service_slug' => '{service_url}.html',
        'service_slug_country' => '{service_url}/{country_url}.html',
        'service_slug_state' => '{service_url}/{state_url}.html',
        'service_slug_city' => '{service_url}/{state_url}/{city_url}.html',
    ]
];

