<?php
/**
 * Section Partial: Featured Certification Courses Grid (Dynamic Category & Sub-Category)
 */
$courses = $courses ?? get_courses();

$slugify = static function (string $val): string {
    return strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $val), '-'));
};

$categoryMap = [];
foreach ($courses as $c) {
    $catName = trim((string) ($c['category'] ?? 'General'));
    $catSlug = $slugify($catName);
    if (!isset($categoryMap[$catSlug])) {
        $categoryMap[$catSlug] = ['name' => $catName, 'subs' => []];
    }
    $subName = trim((string) ($c['subCategory'] ?? ''));
    if ($subName !== '') {
        $subSlug = $slugify($subName);
        $categoryMap[$catSlug]['subs'][$subSlug] = $subName;
    }
}
?>
<section class="courses-section-wrap" id="courses">
  <div class="container">
    <div class="courses-top-row">
      <div>
        <div class="sec-eyebrow"><i class="fas fa-certificate"></i> Certification Programs</div>
        <h2 class="sec-title">Industry-Recognized <span class="hl">Certification Training</span></h2>
        <p class="sec-sub">Structured, instructor-led live training designed to help working professionals prepare with confidence.</p>
      </div>
      <a href="/courses/" class="view-all-link">View All Courses <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="course-filter-row" id="mainCategoryRow">
      <button class="c-chip active" type="button" data-course-filter="all">All Courses</button>
      <?php foreach ($categoryMap as $catSlug => $catInfo): ?>
        <button class="c-chip" type="button" data-course-filter="<?= e($catSlug) ?>"><?= e($catInfo['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="sub-filter-row" id="subCategoryRow" style="display:none">
      <button class="c-subchip active" type="button" data-sub-filter="all" data-parent-cat="all">All</button>
      <?php foreach ($categoryMap as $catSlug => $catInfo): ?>
        <?php foreach ($catInfo['subs'] as $subSlug => $subName): ?>
          <button class="c-subchip" type="button" data-sub-filter="<?= e($subSlug) ?>" data-parent-cat="<?= e($catSlug) ?>"><?= e($subName) ?></button>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>

    <div class="courses-grid-pro">
      <?php foreach ($courses as $course): ?>
        <?php
          $catName = trim((string) ($course['category'] ?? 'General'));
          $subName = trim((string) ($course['subCategory'] ?? ''));
          $catSlug = $slugify($catName);
          $subSlug = $subName !== '' ? $slugify($subName) : '';
          $gradient = !empty($course['gradient']) ? $course['gradient'] : 'linear-gradient(135deg, #0a2342 0%, #1565c0 100%)';
          $shortTitle = !empty($course['shortTitle']) ? $course['shortTitle'] : ($course['title'] ?? 'Course');
          $targetUrl = !empty($course['url']) ? $course['url'] : ('/courses/' . ($course['slug'] ?? '') . '/');
          $headerImgUrl = !empty($course['headerImageUrl']) ? ($course['headerImageUrl'] . '?auto=format&w=700&fm=webp') : '';
        ?>
        <article class="course-card-pro <?= !empty($course['featured']) ? 'featured-card' : '' ?>" data-cat="<?= e($catSlug) ?>" data-subcat="<?= e($subSlug) ?>">
          <?php if (!empty($course['featured'])): ?>
            <div class="card-ribbon"><i class="fas fa-star"></i> Primary Program — PMP First</div>
          <?php endif; ?>
          <div class="card-header-band" style="background:<?= e($gradient) ?>">
            <?php if ($headerImgUrl !== ''): ?>
              <img src="<?= e($headerImgUrl) ?>" alt="" class="card-header-bg" loading="lazy" aria-hidden="true"/>
            <?php endif; ?>
            <div class="card-icon-wrap"><i class="fas fa-graduation-cap"></i></div>
            <div class="card-header-text">
              <div class="card-header-label"><?= e($catName) ?></div>
              <div class="card-header-cert"><?= e($shortTitle) ?></div>
            </div>
            <?php if (!empty($course['badge'])): ?>
              <span class="card-top-badge badge-pop"><?= e($course['badge']) ?></span>
            <?php endif; ?>
          </div>
          <div class="card-body-pro">
            <div class="card-domain">
              <?= e($catName) ?><?= $subName !== '' ? ' › ' . e($subName) : '' ?>
            </div>
            <h3 class="card-title-pro"><?= e($course['title'] ?? '') ?></h3>
            <div class="card-meta-pills">
              <?php if (!empty($course['duration'])): ?>
                <span class="meta-pill"><i class="fas fa-clock"></i> <?= e($course['duration']) ?></span>
              <?php endif; ?>
              <?php if (!empty($course['format'])): ?>
                <span class="meta-pill"><i class="fas fa-video"></i> <?= e($course['format']) ?></span>
              <?php endif; ?>
              <span class="meta-pill"><i class="fas fa-globe-americas"></i> US Time Zones</span>
            </div>
            <p class="card-desc-pro"><?= e($course['description'] ?? '') ?></p>
            <div class="card-footer-pro">
              <div>
                <div class="price-current"><?= e($course['price'] ?? '') ?></div>
                <?php if (!empty($course['origPrice'])): ?>
                  <span class="price-orig"><?= e($course['origPrice']) ?></span>
                <?php endif; ?>
              </div>
              <a href="<?= e($targetUrl) ?>" class="btn-enroll-pro <?= !empty($course['featured']) ? 'featured-btn' : '' ?>">
                Explore Course <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="courses-show-more-wrap" id="coursesShowMoreWrap" style="display:none">
      <button type="button" class="view-all-link" id="coursesShowMoreBtn" style="background:var(--white);cursor:pointer">
        Show All Courses <i class="fas fa-chevron-down"></i>
      </button>
    </div>
  </div>
</section>
