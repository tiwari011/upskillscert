<?php
/**
 * Page: Our Trainers (/our-trainers/)
 */
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-chalkboard-teacher"></i> Faculty</div>
      <h1>Meet Our Certified Trainers</h1>
      <p>Experienced project management and Agile practitioners dedicated to helping you master exam concepts and real-world delivery.</p>
    </div>
    <a href="/pmp-training-schedule/" class="btn-white">View Upcoming Batches →</a>
  </div>
</section>
<?php
$showTrainerFilters = true;
$trainerLimit = 0;
require __DIR__ . '/../partials/sections/trainers-grid.php';
require __DIR__ . '/../partials/sections/final-cta.php';
