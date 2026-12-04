<?php
/**
 * Page: PMP Certification Training (/pmp-certification-training/)
 * Includes all 13 required sections from the client PDF plan.
 */
?>
<section class="pmp-hero">
  <div class="pmp-hero-inner">
    <div class="pmp-hero-left">
      <div class="hero-pill"><i class="fas fa-graduation-cap"></i> Primary Program · Live Online &amp; Classroom</div>
      <h1 class="pmp-h1">PMP® Certification Training — Global &amp; USA Cohorts</h1>
      <p>Prepare for the PMP® examination with 35+ hours of structured, instructor-led training aligned to the PMBOK® Guide and PMI Examination Content Outline across People, Process, and Business Environment.</p>
      <div class="pmp-quick-facts">
        <span class="qf-item"><i class="fas fa-clock"></i> 35+ Contact Hours</span>
        <span class="qf-item"><i class="fas fa-video"></i> Live Online &amp; Classroom</span>
        <span class="qf-item"><i class="fas fa-globe-americas"></i> USA (ET–PT) · India (IST) · Global</span>
        <span class="qf-item"><i class="fas fa-clipboard-check"></i> Practice Mock Exams</span>
      </div>
      <?php
      $googleRating = '4.7';
      $trustpilotRating = '4.6';
      $ratingsHref = '#reviews';
      require __DIR__ . '/../partials/sections/platform-ratings.php';
      ?>
      <div class="pmi-hero-trust">
        <img src="/assets/images/pmi-atp-badge.webp" alt="PMI Authorized Training Partner" class="pmi-atp-badge" width="54" height="54">
        <div>
          <strong>PMI® Authorized Training Partner</strong>
          <span>Official PMI-aligned curriculum &amp; 35+ Contact Hours</span>
        </div>
      </div>
      <p class="credential-note" style="color:rgba(255,255,255,.72)">
        <?= e($settings['pmiDisclaimer']) ?>
      </p>
    </div>

    <div class="pmp-enroll-card">
      <div><span class="pec-price">$499</span><span class="pec-price-orig">$899</span></div>
      <p style="font-size:13px;color:var(--text-mid);margin-top:6px">Professional Exam Prep Package</p>
      <ul class="pec-features">
        <li><i class="fas fa-check-circle"></i> 35 Hours Live Online Training</li>
        <li><i class="fas fa-check-circle"></i> Training Completion Certificate</li>
        <li><i class="fas fa-check-circle"></i> Full-Length Practice Mock Exams</li>
        <li><i class="fas fa-check-circle"></i> PMI Application Guidance</li>
        <li><i class="fas fa-check-circle"></i> USA Weekday &amp; Weekend Batches</li>
      </ul>
      <a href="#pmp-enquiry" class="btn-enroll-full"><i class="fas fa-graduation-cap"></i> Request Enrollment / Callback</a>
      <a href="/pmp-training-schedule/" class="btn-plan">View Upcoming USA Batches</a>
    </div>
  </div>
</section>

<!-- STICKY SECTION SUB-NAVBAR -->
<nav class="course-subnav" aria-label="PMP Course Sections">
  <div class="course-subnav-inner">
    <a href="#overview">Overview</a>
    <a href="#curriculum">Curriculum</a>
    <a href="#schedules">Schedules</a>
    <a href="#faqs">FAQ's</a>
    <a href="#reviews">Reviews</a>
    <a href="#corporate">Corporate Trainings</a>
  </div>
</nav>

<!-- WHO SHOULD ATTEND & ELIGIBILITY -->
<section class="section course-anchor" id="overview">
  <div class="container">
    <div class="learn-grid">
      <div class="learn-item">
        <div class="learn-icon"><i class="fas fa-users"></i></div>
        <div>
          <h4>Who Should Attend</h4>
          <p>Project Managers, Program Managers, Team Leads, Scrum Masters, and Project Coordinators in the USA seeking formal PMP® exam preparation.</p>
        </div>
      </div>
      <div class="learn-item">
        <div class="learn-icon"><i class="fas fa-id-card"></i></div>
        <div>
          <h4>PMP® Eligibility &amp; Exam Overview</h4>
          <p>Requires a 4-year degree + 36 months of project leadership experience (or high school diploma + 60 months) and 35 hours of project management education. Verify official rules on <a href="https://www.pmi.org/" target="_blank" rel="noopener noreferrer" style="color:var(--royal);font-weight:600">PMI.org</a>.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
echo '<div id="curriculum" class="course-anchor"></div>';
require __DIR__ . '/../partials/sections/curriculum-preview.php';
require __DIR__ . '/../partials/sections/trainers-grid.php';
echo '<div id="schedules" class="course-anchor"></div>';
require __DIR__ . '/../partials/sections/batches-table.php';
?>

<!-- PRICING PACKAGES -->
<section class="section">
  <div class="container">
    <div class="sec-header center">
      <div class="sec-eyebrow"><i class="fas fa-tags"></i> Training Packages</div>
      <h2 class="sec-title">Transparent <span class="hl">Pricing &amp; Inclusions</span></h2>
      <p class="sec-sub">Clear breakdown of live training, exam-prep resources, and corporate team options.</p>
    </div>
    <div class="pricing-grid">
      <div class="pricing-card">
        <h3>Essential</h3>
        <div class="pricing-price">$399</div>
        <p style="font-size:13.5px;color:var(--text-mid)">Live training + core study resources.</p>
        <ul class="pricing-features">
          <li><i class="fas fa-check" style="color:var(--success)"></i> 35 Hours Live Instructor-Led Training</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Digital Study Guide</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> 2 Practice Mock Exams</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Completion Certificate</li>
        </ul>
        <a href="#pmp-enquiry" class="btn-plan">Enquire Essential</a>
      </div>

      <div class="pricing-card featured">
        <div class="pricing-pop">Recommended</div>
        <h3>Professional</h3>
        <div class="pricing-price">$499</div>
        <p style="font-size:13.5px;color:var(--text-mid)">Complete exam preparation with full mock tests &amp; guidance.</p>
        <ul class="pricing-features">
          <li><i class="fas fa-check" style="color:var(--success)"></i> Everything in Essential</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> 5 Full-Length Mock Exams</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> PMI Application Review Support</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> 1:1 Exam Strategy Session</li>
        </ul>
        <a href="#pmp-enquiry" class="btn-plan primary">Enquire Professional</a>
      </div>

      <div class="pricing-card">
        <h3>Corporate Teams</h3>
        <div class="pricing-price">Custom</div>
        <p style="font-size:13.5px;color:var(--text-mid)">Tailored private batches for US organizations (5+ learners).</p>
        <ul class="pricing-features">
          <li><i class="fas fa-check" style="color:var(--success)"></i> Custom USA Time-Zone Schedule</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Volume Team Pricing</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Dedicated Account Coordinator</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Team Progress Reporting</li>
        </ul>
        <a href="/corporate-training/" class="btn-plan">Request Group Quote</a>
      </div>
    </div>
  </div>
</section>

<?php
$pmpCourses = array_values(array_filter(get_courses(), static fn($item) => stripos((string) ($item['slug'] ?? ''), 'pmp-certification') !== false));
if (!empty($pmpCourses[0]['reviews'])) {
    $reviews = $pmpCourses[0]['reviews'];
}
echo '<div id="reviews" class="course-anchor"></div>';
require __DIR__ . '/../partials/sections/testimonials.php';
echo '<div id="faqs" class="course-anchor"></div>';
require __DIR__ . '/../partials/sections/faq-accordion.php';
require __DIR__ . '/../partials/sections/corporate-training.php';
?>

<!-- INLINE PMP ENQUIRY FORM -->
<section class="section" id="pmp-enquiry">
  <div class="container" style="max-width:720px">
    <div class="contact-form-box">
      <h2 style="margin-bottom:8px">Request PMP® Training Details or Callback</h2>
      <p style="font-size:14px;color:var(--text-mid);margin-bottom:22px">Speak with an advisor about upcoming USA batches, eligibility, or enrollment.</p>
      <form class="js-enquiry-form" action="/forms/enquiry.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
        <input type="hidden" name="lead_source" value="pmp_landing_page"/>
        <input type="hidden" name="course" value="Project Management Professional (PMP)® Certification Training"/>
        <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
          <label>Company Website</label>
          <input type="text" name="company_website" tabindex="-1" autocomplete="off"/>
        </div>
        <div class="form-row">
          <div class="form-group-light"><label>Full Name *</label><input class="form-control-light" type="text" name="name" required placeholder="John Smith"/></div>
          <div class="form-group-light"><label>Email Address *</label><input class="form-control-light" type="email" name="email" required placeholder="john@company.com"/></div>
        </div>
        <div class="form-row">
          <div class="form-group-light"><label>Phone Number</label><input class="form-control-light" type="tel" name="phone" placeholder="+1 (555) 000-0000"/></div>
          <div class="form-group-light">
            <label>Country / Region</label>
            <select class="form-select-light" name="country">
              <option value="USA">United States (USA)</option>
              <option value="India">India</option>
              <option value="Canada">Canada</option>
              <option value="Other">Other / Global</option>
            </select>
          </div>
        </div>
        <div class="form-group-light">
          <label>Preferred Time Zone</label>
          <select class="form-select-light" name="notes">
            <option value="ET">Eastern (ET)</option>
            <option value="CT">Central (CT)</option>
            <option value="MT">Mountain (MT)</option>
            <option value="PT">Pacific (PT)</option>
            <option value="IST">India (IST)</option>
          </select>
        </div>
        <button class="btn-enq-submit" type="submit">Request Callback →</button>
        <p class="form-consent-note">✓ By providing your contact details you agreed to our <a href="/privacy-policy/">Privacy Policy</a> &amp; <a href="/terms/">Terms and Conditions</a></p>
      </form>
    </div>
  </div>
</section>

<?php
$pmpUrl = SITE_URL . '/pmp-certification-training/';
$pmpSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'PMP Certification Training', 'item' => $pmpUrl],
            ],
        ],
        [
            '@type' => 'Course',
            'name' => 'PMP Certification Training — Global & USA Cohorts',
            'description' => '35+ hours of structured, instructor-led PMP exam preparation aligned to the PMBOK Guide and PMI Examination Content Outline.',
            'url' => $pmpUrl,
            'provider' => ['@type' => 'EducationalOrganization', 'name' => SITE_NAME, 'sameAs' => SITE_URL . '/'],
            'offers' => ['@type' => 'Offer', 'price' => '499', 'priceCurrency' => 'USD', 'availability' => 'https://schema.org/InStock', 'url' => $pmpUrl],
            'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => '4.7', 'bestRating' => '5', 'ratingCount' => '180'],
        ],
    ],
];
?>
<script type="application/ld+json"><?= json_encode($pmpSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
