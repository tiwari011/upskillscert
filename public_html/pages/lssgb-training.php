<?php
/**
 * Page: Lean Six Sigma Green Belt (/lean-six-sigma-green-belt/)
 */
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-chart-bar"></i> Quality Management</div>
      <h1>Lean Six Sigma Green Belt Training</h1>
      <p>40 hours of live online DMAIC, process improvement, and statistical quality management training for USA professionals.</p>
      <?php
      $googleRating = '4.5';
      $trustpilotRating = '4';
      $ratingsHref = '/student-reviews/';
      require __DIR__ . '/../partials/sections/platform-ratings.php';
      ?>
    </div>
    <a href="/contact-us/?course=Lean+Six+Sigma+Green+Belt" class="btn-white">Request Schedule &amp; Pricing →</a>
  </div>
</section>
<?php
require __DIR__ . '/../partials/sections/why-upskillscert.php';
require __DIR__ . '/../partials/sections/faq-accordion.php';
require __DIR__ . '/../partials/sections/final-cta.php';
