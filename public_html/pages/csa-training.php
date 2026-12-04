<?php
/**
 * Page: CSA Certification Training (/csa-certification-training/)
 */
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-users"></i> Agile &amp; Scrum</div>
      <h1>Certified ScrumMaster® (CSA) Training</h1>
      <p>16 hours of live, practical Scrum and Agile training for product owners, Scrum Masters, and project teams in the USA.</p>
      <?php
      $googleRating = '4';
      $trustpilotRating = '4.5';
      $ratingsHref = '/student-reviews/';
      require __DIR__ . '/../partials/sections/platform-ratings.php';
      ?>
    </div>
    <a href="/contact-us/?course=CSA+Certification+Training" class="btn-white">Request Schedule &amp; Pricing →</a>
  </div>
</section>
<?php
require __DIR__ . '/../partials/sections/why-upskillscert.php';
require __DIR__ . '/../partials/sections/faq-accordion.php';
require __DIR__ . '/../partials/sections/final-cta.php';
