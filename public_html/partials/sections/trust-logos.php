<?php
/**
 * Section Partial: Industry / Trust Bar (Borderless Monochrome Wordmark Marquee)
 */
$settings = $settings ?? get_site_settings();
$logos = !empty($settings['trustLogos']) && is_array($settings['trustLogos'])
    ? $settings['trustLogos']
    : ['Enterprise Tech', 'Healthcare Systems', 'Financial Services', 'Logistics & Supply Chain'];

$groupLogos = count($logos) < 6 ? array_merge($logos, $logos) : $logos;
?>
<div class="trust-bar">
  <div class="trust-bar-inner">
    <div class="trust-label">Designed for professionals across</div>
    <div class="trust-marquee-viewport" aria-label="Industries served">
      <div class="trust-marquee-track">
        <?php for ($pass = 0; $pass < 2; $pass++): ?>
          <div class="trust-marquee-group"<?= $pass === 1 ? ' aria-hidden="true"' : '' ?>>
            <?php foreach ($groupLogos as $logo): ?>
              <div class="trust-wordmark"><?= e($logo) ?></div>
              <span class="trust-sep" aria-hidden="true"></span>
            <?php endforeach; ?>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</div>
