<?php
/**
 * Section Partial: Trust Statistics Strip
 */
$settings = $settings ?? get_site_settings();
?>
<div class="stats-strip">
  <div class="stats-grid">
    <?php foreach (($settings['stats'] ?? []) as $stat): ?>
      <div class="stat-box">
        <div class="stat-num"><?= e($stat['value'] ?? '') ?></div>
        <div class="stat-lbl"><?= e($stat['label'] ?? '') ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
