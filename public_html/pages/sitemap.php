<?php
/**
 * Page: Human-Friendly HTML Sitemap (/sitemap/)
 */
$allCourses = get_courses();
$allPosts = get_blog_posts();

$coursesByCat = [];
foreach ($allCourses as $c) {
    $cat = trim((string) ($c['category'] ?? 'General'));
    $coursesByCat[$cat][] = $c;
}

$corePages = [
    ['/', 'Home'],
    ['/pmp-certification-training/', 'PMP® Certification Training'],
    ['/online-pmp-training/', 'Online PMP® Training'],
    ['/pmp-course-curriculum/', 'PMP® Course Curriculum'],
    ['/pmp-training-schedule/', 'Training Schedule (USA · India · Global)'],
    ['/courses/', 'All Certification Courses'],
    ['/csa-certification-training/', 'CSA Certification Training'],
    ['/lean-six-sigma-green-belt/', 'Lean Six Sigma Green Belt'],
    ['/corporate-training/', 'Corporate Training Solutions'],
    ['/about-us/', 'About UpskillsCert'],
    ['/our-trainers/', 'Our Certified Trainers'],
    ['/student-reviews/', 'Student Reviews'],
    ['/blog/', 'PMP® & Career Blog'],
    ['/contact-us/', 'Contact Us'],
    ['/privacy-policy/', 'Privacy Policy'],
    ['/terms/', 'Terms & Conditions'],
];
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-sitemap"></i> Directory</div>
      <h1>Website Sitemap</h1>
      <p>Quickly navigate all UpskillsCert certification programs, training schedules, company pages, and study guides.</p>
    </div>
    <a href="/courses/" class="btn-white">Explore All <?= count($allCourses) ?> Courses →</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sitemap-top-grid">
      <div class="sitemap-card">
        <h2><i class="fas fa-compass"></i> Core Pages</h2>
        <ul class="sitemap-list">
          <?php foreach ($corePages as [$url, $label]): ?>
            <li><a href="<?= e($url) ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="sitemap-card">
        <h2><i class="fas fa-newspaper"></i> Blog &amp; Study Guides (<?= count($allPosts) ?>)</h2>
        <ul class="sitemap-list">
          <?php foreach ($allPosts as $post): ?>
            <?php if (empty($post['slug'])) continue; ?>
            <li><a href="/blog/<?= e($post['slug']) ?>/"><?= e($post['title'] ?? $post['slug']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="sitemap-courses-section">
      <h2 class="sitemap-section-title"><i class="fas fa-graduation-cap"></i> Certification Courses by Category (<?= count($allCourses) ?>)</h2>
      <div class="sitemap-cat-grid">
        <?php foreach ($coursesByCat as $catName => $items): ?>
          <div class="sitemap-card">
            <h3><?= e($catName) ?> <span>(<?= count($items) ?>)</span></h3>
            <ul class="sitemap-list">
              <?php foreach ($items as $c): ?>
                <?php $cUrl = !empty($c['url']) ? $c['url'] : ('/courses/' . ($c['slug'] ?? '') . '/'); ?>
                <li><a href="<?= e($cUrl) ?>"><?= e($c['title'] ?? '') ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
