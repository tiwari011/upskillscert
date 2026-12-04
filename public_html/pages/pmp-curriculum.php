<?php
/**
 * Page: PMP Course Curriculum (/pmp-course-curriculum/)
 */
$modules = get_curriculum_modules();
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-book"></i> PMP Course Curriculum</div>
      <h1>PMP® Certification — Full Course Curriculum</h1>
      <p>A structured breakdown of all modules covered in our 35-hour live online PMP exam preparation program.</p>
    </div>
    <a href="/contact-us/?course=PMP+Brochure" class="btn-white"><i class="fas fa-download"></i> Request Syllabus PDF</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="overview-bar">
      <div class="ov-item"><div class="ov-label">Total Duration</div><div class="ov-value">35 Hours</div></div>
      <div class="ov-item"><div class="ov-label">Core Domains</div><div class="ov-value">People · Process · Business</div></div>
      <div class="ov-item"><div class="ov-label">Practice Tests</div><div class="ov-value">5 Mock Exams</div></div>
      <div class="ov-item"><div class="ov-label">Delivery</div><div class="ov-value">Live Online (USA)</div></div>
    </div>

    <div class="sec-header">
      <div class="sec-eyebrow"><i class="fas fa-list"></i> Syllabus</div>
      <h2 class="sec-title">Course <span class="hl">Module Breakdown</span></h2>
    </div>

    <?php
      $explorerModules = $modules;
      $explorerCourseTitle = 'PMP Certification Training';
      require __DIR__ . '/../partials/sections/curriculum-explorer.php';
    ?>
  </div>
</section>
<?php require __DIR__ . '/../partials/sections/final-cta.php'; ?>
