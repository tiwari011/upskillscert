<?php
/**
 * Section Partial: FAQ Accordion
 */
$faqs = $faqs ?? get_faqs();
?>
<section class="section section-alt">
  <div class="container">
    <div class="sec-header center">
      <div class="sec-eyebrow"><i class="fas fa-question-circle"></i> FAQs</div>
      <h2 class="sec-title">Frequently Asked <span class="hl">Questions</span></h2>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <div class="faq-item <?= $idx === 0 ? 'open' : '' ?>">
          <div class="faq-q" data-accordion-trigger>
            <span><?= e($faq['q']) ?></span>
            <i class="fas fa-plus"></i>
          </div>
          <div class="faq-a"><?= e($faq['a']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
