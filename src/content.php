<?php

declare(strict_types=1);

/**
 * Page content for the QuickPOS landing page.
 * Sections loop over these arrays, so copy changes don't touch markup.
 */

return [
    'nav' => [
        ['label' => 'Features', 'href' => '#features'],
        ['label' => 'Pricing', 'href' => '#pricing'],
        ['label' => 'Contact', 'href' => '#contact'],
    ],

    'features' => [
        [
            'icon' => 'inventory',
            'title' => 'Inventory that counts itself',
            'text' => 'Stock drops as you sell. Get a low-stock alert before the shelf is empty, not after.',
        ],
        [
            'icon' => 'analytics',
            'title' => 'Sales analytics',
            'text' => 'See today\'s takings, best sellers and busiest hours on one screen, updated with every sale.',
        ],
        [
            'icon' => 'customers',
            'title' => 'Customer profiles',
            'text' => 'Save regulars, track their purchases and reward them with loyalty points at the till.',
        ],
        [
            'icon' => 'integration',
            'title' => 'Plays well with others',
            'text' => 'Connect card readers, receipt printers, barcode scanners and your accounting software.',
        ],
    ],

    'plans' => [
        [
            'name' => 'Basic',
            'price' => '2,499',
            'period' => '/month',
            'tagline' => 'One shop, one till.',
            'features' => ['1 register', 'Up to 500 products', 'Daily sales report', 'Email support'],
            'cta' => 'Start with Basic',
            'featured' => false,
        ],
        [
            'name' => 'Pro',
            'price' => '5,999',
            'period' => '/month',
            'tagline' => 'For busy, growing stores.',
            'features' => ['Up to 5 registers', 'Unlimited products', 'Full analytics dashboard', 'Customer loyalty points', 'Priority support'],
            'cta' => 'Choose Pro',
            'featured' => true,
        ],
        [
            'name' => 'Enterprise',
            'price' => 'Custom',
            'period' => '',
            'tagline' => 'Chains and multi-branch retail.',
            'features' => ['Unlimited registers', 'Multi-branch stock sync', 'API and integrations', 'Dedicated account manager'],
            'cta' => 'Talk to sales',
            'featured' => false,
        ],
    ],

    'footer_links' => [
        'Product' => [
            ['label' => 'Features', 'href' => '#features'],
            ['label' => 'Pricing', 'href' => '#pricing'],
            ['label' => 'Get started', 'href' => '#pricing'],
        ],
        'Company' => [
            ['label' => 'Contact', 'href' => '#contact'],
            ['label' => 'Support', 'href' => '#contact'],
            ['label' => 'Back to top', 'href' => '#top'],
        ],
    ],

    'socials' => [
        ['label' => 'Facebook', 'icon' => 'facebook', 'href' => '#'],
        ['label' => 'X (Twitter)', 'icon' => 'x', 'href' => '#'],
        ['label' => 'LinkedIn', 'icon' => 'linkedin', 'href' => '#'],
        ['label' => 'Instagram', 'icon' => 'instagram', 'href' => '#'],
    ],
];
