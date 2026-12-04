<?php
/**
 * Layout Partial: Global Mobile Drawer Menu
 */
$settings = $settings ?? get_site_settings();
?>
<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
  <div class="mobile-overlay" id="mobileOverlay"></div>
  <div class="mobile-panel">
    <div class="mobile-menu-header">
      <a href="/" class="nav-logo" aria-label="Upskills Certifications Home">
        <img src="/assets/images/upskillscert-logo.webp" alt="Upskills Certifications" class="nav-logo-img" height="38"/>
      </a>
      <button class="mobile-close" type="button" id="closeMobileMenuBtn" aria-label="Close menu">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <div class="mobile-nav">
      <button class="mobile-nav-link" type="button" data-sub-toggle="mSubPmp">
        <span><i class="fas fa-graduation-cap" style="color:var(--royal);margin-right:8px"></i> PMP Training</span>
        <i class="fas fa-chevron-down"></i>
      </button>
      <div class="mobile-sub" id="mSubPmp">
        <a href="/pmp-certification-training/">PMP® Certification Training</a>
        <a href="/online-pmp-training/">Online PMP Training</a>
        <a href="/pmp-course-curriculum/">PMP Course Curriculum</a>
        <a href="/pmp-training-schedule/">USA Training Schedule</a>
      </div>

      <button class="mobile-nav-link" type="button" data-sub-toggle="mSubCourses">
        <span><i class="fas fa-certificate" style="color:var(--teal);margin-right:8px"></i> Courses</span>
        <i class="fas fa-chevron-down"></i>
      </button>
      <?php
      $mCourses = get_courses();
      $mCats = [];
      foreach ($mCourses as $mc) {
          $mcName = trim((string) ($mc['category'] ?? 'General'));
          $mcSlug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $mcName), '-'));
          if (!isset($mCats[$mcSlug])) {
              $mCats[$mcSlug] = ['name' => $mcName, 'count' => 0];
          }
          $mCats[$mcSlug]['count']++;
      }
      ?>
      <div class="mobile-sub" id="mSubCourses">
        <a href="/courses/" style="font-weight:700;color:var(--teal)">All <?= count($mCourses) ?> Courses →</a>
        <?php foreach ($mCats as $mcSlug => $mcInfo): ?>
          <a href="/courses/?category=<?= e($mcSlug) ?>"><?= e($mcInfo['name']) ?> <span style="opacity:.65">(<?= $mcInfo['count'] ?>)</span></a>
        <?php endforeach; ?>
      </div>

      <a href="/corporate-training/" class="mobile-nav-link"><span><i class="fas fa-building" style="color:var(--navy);margin-right:8px"></i> Corporate Training</span></a>
      <a href="/our-trainers/" class="mobile-nav-link"><span><i class="fas fa-chalkboard-teacher" style="color:var(--teal);margin-right:8px"></i> Our Trainers</span></a>
      <a href="/student-reviews/" class="mobile-nav-link"><span><i class="fas fa-star" style="color:#f59e0b;margin-right:8px"></i> Student Reviews</span></a>
      <a href="/blog/" class="mobile-nav-link"><span><i class="fas fa-newspaper" style="color:var(--royal);margin-right:8px"></i> Blog &amp; Guides</span></a>

      <div class="mobile-nav-divider"></div>
      <a href="/about-us/" class="mobile-nav-link"><span>About UpskillsCert</span></a>
      <a href="/contact-us/" class="mobile-nav-link"><span>Contact Us</span></a>
    </div>

    <div class="mobile-menu-footer">
      <a href="/contact-us/" class="mobile-cta-btn"><i class="fas fa-phone-alt"></i> Get a Free Callback</a>
      <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) ($settings['phone'] ?? ''))) ?>" class="mobile-phone-link">
        <i class="fas fa-phone-alt"></i> <?= e($settings['phone'] ?? '') ?>
      </a>
    </div>
  </div>
</div>
