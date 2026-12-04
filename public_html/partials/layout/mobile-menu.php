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
      <a href="/" class="nav-logo">
        <div class="logo-mark" style="width:34px;height:34px">
          <svg viewBox="0 0 24 24" style="width:18px;height:18px" aria-hidden="true">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <span class="logo-wordmark" style="font-size:18px">Upskills<span>Cert</span></span>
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
      <div class="mobile-sub" id="mSubCourses">
        <a href="/courses/">All Courses</a>
        <a href="/csa-certification-training/">CSA Certification</a>
        <a href="/lean-six-sigma-green-belt/">Lean Six Sigma Green Belt</a>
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
      <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['phone'])) ?>" class="mobile-phone-link">
        <i class="fas fa-phone-alt"></i> <?= e($settings['phone']) ?>
      </a>
    </div>
  </div>
</div>
