<?php
/**
 * Section Partial: Final CTA Banner
 */
$ctaTitle = $ctaTitle ?? 'Ready to Advance Your <em>Project Management</em> Career?';
$ctaSub = $ctaSub ?? 'Speak with a training advisor to choose the right PMP® batch, review eligibility, or request corporate training.';
?>
<section class="final-cta">
  <div class="container">
    <h2><?= $ctaTitle ?></h2>
    <p><?= e($ctaSub) ?></p>
    <div class="cta-btn-row">
      <a href="/pmp-certification-training/" class="btn-white"><i class="fas fa-graduation-cap"></i> Explore PMP Training</a>
      <a href="/contact-us/" class="btn-outline-white"><i class="fas fa-phone-alt"></i> Speak With an Advisor</a>
    </div>
  </div>
</section>
