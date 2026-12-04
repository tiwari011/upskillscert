<?php
/**
 * Page: Homepage (/)
 * Follows the exact 14-section order from the client requirements.
 */
require __DIR__ . '/../partials/sections/hero.php';
require __DIR__ . '/../partials/sections/trust-logos.php';
require __DIR__ . '/../partials/sections/stats-strip.php';
require __DIR__ . '/../partials/sections/courses-grid.php';
require __DIR__ . '/../partials/sections/why-upskillscert.php';
require __DIR__ . '/../partials/sections/learning-journey.php';
require __DIR__ . '/../partials/sections/curriculum-preview.php';
require __DIR__ . '/../partials/sections/trainers-grid.php';
require __DIR__ . '/../partials/sections/batches-table.php';
require __DIR__ . '/../partials/sections/testimonials.php';
require __DIR__ . '/../partials/sections/corporate-training.php';
require __DIR__ . '/../partials/sections/faq-accordion.php';
require __DIR__ . '/../partials/sections/final-cta.php';

$orgSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'EducationalOrganization',
            'name' => SITE_NAME,
            'url' => SITE_URL . '/',
            'logo' => SITE_URL . '/assets/images/upskillscert-logo.webp',
            'email' => $settings['email'] ?? 'info@upskillscert.com',
            'telephone' => $settings['phone'] ?? '+1-3022311055',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $settings['addressUsa'] ?? '2055 Limestone road, STE 200-C, Wilmington, DE',
                'addressCountry' => 'US',
            ],
        ],
        [
            '@type' => 'WebSite',
            'name' => SITE_NAME,
            'url' => SITE_URL . '/',
        ],
    ],
];
?>
<script type="application/ld+json"><?= json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
