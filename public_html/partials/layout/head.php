<?php
/**
 * Layout Partial: <head> & CSS/Fonts
 * Expects $seo = ['title' => ..., 'description' => ..., 'canonical' => ...]
 */
$seo = $seo ?? get_page_seo('home');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/png" href="/assets/images/favicon.png"/>
  <link rel="apple-touch-icon" href="/assets/images/favicon.png"/>
  <title><?= e($seo['title']) ?></title>
  <meta name="description" content="<?= e($seo['description']) ?>"/>
  <?php if (!empty($seo['canonical'])): ?>
  <link rel="canonical" href="<?= e($seo['canonical']) ?>"/>
  <?php endif; ?>
  <?php if (ENVIRONMENT === 'staging' || !empty($seo['noindex'])): ?>
  <meta name="robots" content="noindex, nofollow"/>
  <?php endif; ?>

  <?php $ogImage = !empty($seo['image']) ? $seo['image'] : (SITE_URL . '/assets/images/upskillscert-logo.webp'); ?>
  <meta property="og:site_name" content="<?= e(SITE_NAME) ?>"/>
  <meta property="og:title" content="<?= e($seo['title']) ?>"/>
  <meta property="og:description" content="<?= e($seo['description']) ?>"/>
  <meta property="og:type" content="<?= e($seo['ogType'] ?? 'website') ?>"/>
  <?php if (!empty($seo['canonical'])): ?>
  <meta property="og:url" content="<?= e($seo['canonical']) ?>"/>
  <?php endif; ?>
  <meta property="og:image" content="<?= e($ogImage) ?>"/>

  <meta name="twitter:card" content="summary_large_image"/>
  <meta name="twitter:title" content="<?= e($seo['title']) ?>"/>
  <meta name="twitter:description" content="<?= e($seo['description']) ?>"/>
  <meta name="twitter:image" content="<?= e($ogImage) ?>"/>

  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

  <link rel="stylesheet" href="/assets/css/tokens.css"/>
  <link rel="stylesheet" href="/assets/css/base.css"/>
  <link rel="stylesheet" href="/assets/css/navbar.css"/>
  <link rel="stylesheet" href="/assets/css/sections.css"/>
  <link rel="stylesheet" href="/assets/css/responsive.css"/>

  <?php if (!empty(GA4_MEASUREMENT_ID)): ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GA4_MEASUREMENT_ID) ?>"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?= e(GA4_MEASUREMENT_ID) ?>');
  </script>
  <?php endif; ?>
</head>
<body>
