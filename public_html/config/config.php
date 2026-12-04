<?php
/**
 * UpskillsCert — Server Configuration
 * Protected from public web access via .htaccess.
 * Replace placeholder values before deploying to Hostinger production.
 */

define('SITE_URL', rtrim(getenv('SITE_URL') ?: 'https://upskillscert.com', '/'));
define('SITE_NAME', 'UpskillsCert');
$host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$isLocalHost = str_starts_with($host, '127.0.0.1')
    || str_starts_with($host, 'localhost')
    || (PHP_SAPI === 'cli-server' && $host === '');
define('ENVIRONMENT', $isLocalHost ? 'staging' : 'production'); // 'staging' | 'production'

// Sanity CMS Configuration (Free Tier Content Lake)
define('SANITY_PROJECT_ID', getenv('SANITY_PROJECT_ID') ?: 'tw7glgqa');
define('SANITY_DATASET', getenv('SANITY_DATASET') ?: 'production');
define('SANITY_API_VERSION', '2024-06-01');
define('SANITY_CACHE_TTL', 600); // 10 minutes cache

// Load untracked server secrets when present
if (file_exists(__DIR__ . '/config.secrets.php')) {
    require_once __DIR__ . '/config.secrets.php';
}

// Google Sheets Lead Webhook (Apps Script Web App URL or Server Service Account)
// Never expose this URL or any API secret in client-side JS.
if (!defined('GOOGLE_SHEETS_WEBHOOK_URL')) {
    define('GOOGLE_SHEETS_WEBHOOK_URL', getenv('GOOGLE_SHEETS_WEBHOOK_URL') ?: '');
}
if (!defined('GOOGLE_SHEETS_SECRET')) {
    define('GOOGLE_SHEETS_SECRET', getenv('GOOGLE_SHEETS_SECRET') ?: '');
}

// Sales Email Notification
define('LEAD_NOTIFY_EMAIL', 'support@upskillscert.com');
define('LEAD_FROM_EMAIL', 'noreply@upskillscert.com');

// Google Analytics 4 (add Measurement ID when live)
define('GA4_MEASUREMENT_ID', getenv('GA4_MEASUREMENT_ID') ?: '');
