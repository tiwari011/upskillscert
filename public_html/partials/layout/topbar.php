<?php
/**
 * Layout Partial: Top Contact & US Hours Bar
 */
$settings = $settings ?? get_site_settings();
?>
<div class="nav-topbar">
  <div class="nav-topbar-inner">
    <div class="nav-topbar-left">
      <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) ($settings['phone'] ?? ''))) ?>">
        <i class="fas fa-phone-alt"></i> <?= e($settings['phone'] ?? '') ?>
      </a>
      <div class="nav-topbar-divider"></div>
      <a href="mailto:<?= e($settings['email'] ?? '') ?>">
        <i class="fas fa-envelope"></i> <?= e($settings['email'] ?? '') ?>
      </a>
      <div class="nav-topbar-divider"></div>
      <span class="nav-topbar-hours"><i class="fas fa-clock"></i> <?= e($settings['hours'] ?? '') ?></span>
    </div>
    <div class="nav-topbar-right">
      <span class="topbar-badge">Global · USA · India · Canada</span>
      <a href="/contact-us/"><i class="fas fa-headset"></i> Advisor Support</a>
    </div>
  </div>
</div>
