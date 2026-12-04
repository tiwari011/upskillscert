<?php
/**
 * Page: Dynamic Course Detail (/courses/<slug>/)
 * Full professional course page with sticky section sub-navbar, overview, curriculum,
 * training schedules & options, FAQs, course-specific reviews, and corporate training.
 */
$c = $matchedCourse;
$catName = (string) ($c['category'] ?? 'Certification');
$price = (string) ($c['price'] ?? '');
$origPrice = (string) ($c['origPrice'] ?? '');
$courseReviews = !empty($c['reviews']) && is_array($c['reviews']) ? $c['reviews'] : get_reviews();
$courseFaqs = !empty($c['faqs']) && is_array($c['faqs']) ? $c['faqs'] : get_faqs();
$batches = get_batches();
$isPmiCourse = (bool) preg_match('/\b(pmi|pmp|capm|pgmp|pfmp)\b|pmi-/i', $catName . ' ' . ($c['title'] ?? '') . ' ' . ($c['slug'] ?? ''));
?>
<section class="pmp-hero">
  <div class="pmp-hero-inner">
    <div class="pmp-hero-left">
      <nav class="course-breadcrumb" aria-label="Breadcrumb">
        <a href="/">Home</a>
        <span aria-hidden="true">›</span>
        <a href="/courses/">Courses</a>
        <span aria-hidden="true">›</span>
        <span><?= e($c['title']) ?></span>
      </nav>
      <div class="hero-pill"><i class="fas fa-certificate"></i> <?= e($catName) ?></div>
      <h1 class="pmp-h1"><?= e($c['title']) ?></h1>
      <p><?= e($c['description'] ?? '') ?></p>
      <div class="pmp-quick-facts">
        <?php if (!empty($c['format'])): ?><span class="qf-item"><i class="fas fa-video"></i> <?= e($c['format']) ?> &amp; Classroom</span><?php endif; ?>
        <?php if (!empty($c['enrollCount'])): ?><span class="qf-item"><i class="fas fa-users"></i> <?= e($c['enrollCount']) ?>+ Enrolled</span><?php endif; ?>
        <?php if (!empty($c['rating'])): ?><span class="qf-item"><i class="fas fa-star"></i> <?= e($c['rating']) ?> Rating</span><?php endif; ?>
        <span class="qf-item"><i class="fas fa-globe-americas"></i> USA · India · Global</span>
      </div>
      <?php
      $googleRating = (string) ($c['googleRating'] ?? '');
      $trustpilotRating = (string) ($c['trustpilotRating'] ?? '');
      $ratingsHref = '#reviews';
      require __DIR__ . '/../partials/sections/platform-ratings.php';
      ?>
      <?php if ($isPmiCourse): ?>
        <div class="pmi-hero-trust">
          <img src="/assets/images/pmi-atp-badge.webp" alt="PMI Authorized Training Partner" class="pmi-atp-badge" width="54" height="54">
          <div>
            <strong>PMI® Authorized Training Partner</strong>
            <span>Official PMI-aligned curriculum &amp; exam prep</span>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div class="pmp-enroll-card">
      <?php if ($price !== ''): ?>
        <div><span class="pec-price"><?= e($price) ?></span><?php if ($origPrice !== ''): ?><span class="pec-price-orig"><?= e($origPrice) ?></span><?php endif; ?></div>
      <?php endif; ?>
      <p style="font-size:13px;color:var(--text-mid);margin-top:6px">Live Online Training</p>
      <ul class="pec-features">
        <?php if (!empty($c['inPersonPrice'])): ?><li><i class="fas fa-check-circle"></i> In-Person Classroom: <?= e($c['inPersonPrice']) ?></li><?php endif; ?>
        <?php if (!empty($c['selfPacedPrice'])): ?><li><i class="fas fa-check-circle"></i> Self-Paced Access: <?= e($c['selfPacedPrice']) ?></li><?php endif; ?>
        <li><i class="fas fa-check-circle"></i> Instructor-Led Live Sessions</li>
        <li><i class="fas fa-check-circle"></i> Weekday &amp; Weekend Batches</li>
        <li><i class="fas fa-check-circle"></i> Course Completion Certificate</li>
      </ul>
      <a href="/contact-us/?course=<?= urlencode($c['title']) ?>" class="btn-enroll-full"><i class="fas fa-graduation-cap"></i> Enroll / Request Callback</a>
      <a href="#schedules" class="btn-plan">View Training Options</a>
    </div>
  </div>
</section>

<!-- STICKY SECTION SUB-NAVBAR -->
<nav class="course-subnav" aria-label="Course Sections">
  <div class="course-subnav-inner">
    <a href="#overview">Overview</a>
    <a href="#curriculum">Curriculum</a>
    <a href="#schedules">Schedules</a>
    <a href="#faqs">FAQ's</a>
    <a href="#reviews">Reviews</a>
    <a href="#corporate">Corporate Trainings</a>
  </div>
</nav>

<!-- 1. OVERVIEW -->
<section class="section course-anchor" id="overview">
  <div class="container">
    <?php if (!empty($c['overviewText'])): ?>
      <div style="max-width:920px;margin-bottom:40px">
        <div class="sec-header" style="margin-bottom:20px">
          <div class="sec-eyebrow"><i class="fas fa-book-open"></i> Overview</div>
          <h2 class="sec-title">Course <span class="hl">Overview</span></h2>
        </div>
        <p style="font-size:15.5px;color:var(--text-mid);line-height:1.78"><?= nl2br(e($c['overviewText'])) ?></p>
      </div>
    <?php endif; ?>

    <?php if (!empty($c['keyFeatures']) || !empty($c['whoShouldAttend'])): ?>
      <div class="learn-grid">
        <?php if (!empty($c['keyFeatures'])): ?>
          <div class="learn-item" style="flex-direction:column">
            <h4><i class="fas fa-check-circle" style="color:var(--teal)"></i> Key Features</h4>
            <ul style="padding-left:20px;color:var(--text-mid);font-size:14px;line-height:1.7">
              <?php foreach ($c['keyFeatures'] as $kf): ?><li><?= e($kf) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <?php if (!empty($c['whoShouldAttend'])): ?>
          <div class="learn-item" style="flex-direction:column">
            <h4><i class="fas fa-users" style="color:var(--royal)"></i> Who Should Attend</h4>
            <ul style="padding-left:20px;color:var(--text-mid);font-size:14px;line-height:1.7">
              <?php foreach ($c['whoShouldAttend'] as $wa): ?><li><?= e($wa) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- 2. CURRICULUM -->
<?php if (!empty($c['modules'])): ?>
<section class="section section-alt course-anchor" id="curriculum">
  <div class="container">
    <div class="sec-header">
      <div class="sec-eyebrow"><i class="fas fa-list"></i> Curriculum</div>
      <h2 class="sec-title">Course <span class="hl">Modules &amp; Syllabus</span></h2>
    </div>
    <?php
      $explorerModules = $c['modules'];
      $explorerCourseTitle = $c['title'];
      require __DIR__ . '/../partials/sections/curriculum-explorer.php';
    ?>
  </div>
</section>
<?php endif; ?>

<!-- 3. SCHEDULES & TRAINING OPTIONS -->
<section class="section course-anchor" id="schedules">
  <div class="container">
    <div class="sec-header center">
      <div class="sec-eyebrow"><i class="fas fa-calendar-alt"></i> Schedules &amp; Delivery</div>
      <h2 class="sec-title">Training Options &amp; <span class="hl">Upcoming Schedules</span></h2>
      <p class="sec-sub">Choose Live Online, In-Person Classroom, or Self-Paced learning across USA (ET–PT), India (IST), and Global cohorts.</p>
    </div>

    <div class="pricing-grid" style="margin-bottom:44px">
      <div class="pricing-card featured">
        <div class="pricing-pop">Most Popular</div>
        <h3>Live Online Training</h3>
        <div class="pricing-price"><?= e($price ?: 'Enquire') ?></div>
        <p style="font-size:13.5px;color:var(--text-mid)">Interactive instructor-led virtual classes with session recordings &amp; live Q&amp;A.</p>
        <ul class="pricing-features">
          <li><i class="fas fa-check" style="color:var(--success)"></i> Live Instructor-Led Classes</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Weekday &amp; Weekend Batches</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Study Materials &amp; Mock Exams</li>
        </ul>
        <a href="/contact-us/?course=<?= urlencode($c['title'] . ' (Live Online)') ?>" class="btn-plan primary">Register Live Online</a>
      </div>

      <div class="pricing-card">
        <h3>In-Person Classroom</h3>
        <div class="pricing-price"><?= e(!empty($c['inPersonPrice']) ? $c['inPersonPrice'] : 'Custom') ?></div>
        <p style="font-size:13.5px;color:var(--text-mid)">Face-to-face classroom workshops with hands-on exercises and peer networking.</p>
        <ul class="pricing-features">
          <li><i class="fas fa-check" style="color:var(--success)"></i> In-Person Expert Trainer</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Group Activities &amp; Case Studies</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Completion Certificate</li>
        </ul>
        <a href="/contact-us/?course=<?= urlencode($c['title'] . ' (In-Person)') ?>" class="btn-plan">Enquire Classroom</a>
      </div>

      <div class="pricing-card">
        <h3>Self-Paced Learning</h3>
        <div class="pricing-price"><?= e(!empty($c['selfPacedPrice']) ? $c['selfPacedPrice'] : 'Custom') ?></div>
        <p style="font-size:13.5px;color:var(--text-mid)">24/7 access to recorded modules, practice tests, and digital study guides.</p>
        <ul class="pricing-features">
          <li><i class="fas fa-check" style="color:var(--success)"></i> Study Anytime, Anywhere</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Practice Quizzes &amp; Guides</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Advisor Email Support</li>
        </ul>
        <a href="/contact-us/?course=<?= urlencode($c['title'] . ' (Self-Paced)') ?>" class="btn-plan">Enquire Self-Paced</a>
      </div>
    </div>

    <div style="text-align:center">
      <a href="/pmp-training-schedule/" class="view-all-link">View Full Batch Calendar (USA &amp; IST) <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- 4. FAQS -->
<?php if (!empty($courseFaqs)): ?>
<section class="section section-alt course-anchor" id="faqs">
  <div class="container">
    <div class="sec-header center">
      <div class="sec-eyebrow"><i class="fas fa-question-circle"></i> FAQ's</div>
      <h2 class="sec-title">Frequently Asked <span class="hl">Questions</span></h2>
    </div>
    <div class="faq-list">
      <?php foreach ($courseFaqs as $fIdx => $faq): ?>
        <div class="faq-item <?= $fIdx === 0 ? 'open' : '' ?>">
          <div class="faq-q" data-accordion-trigger>
            <span><?= e($faq['q'] ?? '') ?></span>
            <i class="fas fa-plus"></i>
          </div>
          <div class="faq-a"><?= e($faq['a'] ?? '') ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 5. COURSE REVIEWS -->
<?php if (!empty($courseReviews)): ?>
<section class="section course-anchor" id="reviews">
  <div class="container">
    <div class="courses-top-row">
      <div>
        <div class="sec-eyebrow"><i class="fas fa-star"></i> Learner Reviews</div>
        <h2 class="sec-title">What Learners Say About <span class="hl"><?= e($c['shortTitle'] ?? $c['title']) ?></span></h2>
      </div>
      <a href="/student-reviews/" class="view-all-link">All Reviews <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="testi-grid">
      <?php foreach (array_slice($courseReviews, 0, 6) as $rev): ?>
        <?php
          $rName = (string) ($rev['name'] ?? 'Learner');
          $rInit = !empty($rev['initials']) ? $rev['initials'] : strtoupper(substr($rName, 0, 2));
          $rStars = (int) ($rev['rating'] ?? 5);
          $rLoc = (string) ($rev['country'] ?? ($rev['role'] ?? ''));
        ?>
        <div class="testi-card">
          <div class="testi-stars">
            <?php for ($i = 0; $i < $rStars; $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
          </div>
          <p class="testi-text">"<?= e($rev['text'] ?? '') ?>"</p>
          <div class="testi-author">
            <div class="testi-avatar"><?= e($rInit) ?></div>
            <div>
              <div class="testi-name"><?= e($rName) ?></div>
              <?php if ($rLoc !== ''): ?><div class="testi-role"><?= e($rLoc) ?></div><?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 6. CORPORATE TRAININGS -->
<?php require __DIR__ . '/../partials/sections/corporate-training.php'; ?>

<?php
$numericPrice = preg_replace('/[^0-9.]/', '', (string) $price);
$ratingVal = !empty($c['googleRating']) ? (float) $c['googleRating'] : (!empty($c['rating']) ? (float) $c['rating'] : 4.7);
$courseUrl = SITE_URL . '/courses/' . rawurlencode((string) ($c['slug'] ?? '')) . '/';
$courseSchemaGraph = [
    [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Courses', 'item' => SITE_URL . '/courses/'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $c['title'], 'item' => $courseUrl],
        ],
    ],
    [
        '@type' => 'Course',
        'name' => $c['title'],
        'description' => $c['description'] ?? '',
        'url' => $courseUrl,
        'provider' => [
            '@type' => 'EducationalOrganization',
            'name' => SITE_NAME,
            'sameAs' => SITE_URL . '/',
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $ratingVal,
            'bestRating' => '5',
            'ratingCount' => !empty($courseReviews) ? max(count($courseReviews), 15) : 45,
        ],
    ],
];
if ($numericPrice !== '') {
    $courseSchemaGraph[1]['offers'] = [
        '@type' => 'Offer',
        'price' => $numericPrice,
        'priceCurrency' => 'USD',
        'availability' => 'https://schema.org/InStock',
        'url' => $courseUrl,
    ];
}
if (!empty($courseFaqs)) {
    $faqEntities = [];
    foreach (array_slice($courseFaqs, 0, 8) as $fItem) {
        if (empty($fItem['q']) || empty($fItem['a'])) continue;
        $faqEntities[] = [
            '@type' => 'Question',
            'name' => $fItem['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $fItem['a']],
        ];
    }
    if (!empty($faqEntities)) {
        $courseSchemaGraph[] = ['@type' => 'FAQPage', 'mainEntity' => $faqEntities];
    }
}
?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $courseSchemaGraph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
