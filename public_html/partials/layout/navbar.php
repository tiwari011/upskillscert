<?php
/**
 * Layout Partial: Sticky Navbar + Mega Menu
 */
$settings = $settings ?? get_site_settings();
?>
<nav class="navbar">
  <div class="nav-inner">
    <a href="/" class="nav-logo" aria-label="Upskills Certifications Home">
      <img src="/assets/images/upskillscert-logo.webp" alt="Upskills Certifications" class="nav-logo-img" height="55"/>
    </a>

    <ul class="nav-links">
      <li class="nav-item <?= is_active_route('pmp-certification-training') ?>">
        <a href="/pmp-certification-training/">PMP Training <i class="fas fa-chevron-down caret"></i></a>
        <div class="nav-dropdown">
          <div class="dropdown-label">PMP Programs</div>
          <ul class="dropdown-links">
            <li><a href="/pmp-certification-training/"><div class="dd-icon"><i class="fas fa-graduation-cap"></i></div><div><div class="dd-title">PMP® Certification Training</div><div class="dd-desc">35 Hrs · Live Online · USA</div></div></a></li>
            <li><a href="/online-pmp-training/"><div class="dd-icon"><i class="fas fa-laptop"></i></div><div><div class="dd-title">Online PMP Training</div><div class="dd-desc">Interactive Live Sessions</div></div></a></li>
            <li><a href="/pmp-course-curriculum/"><div class="dd-icon"><i class="fas fa-book-open"></i></div><div><div class="dd-title">PMP Curriculum</div><div class="dd-desc">People · Process · Business</div></div></a></li>
            <li><a href="/pmp-training-schedule/"><div class="dd-icon"><i class="fas fa-calendar-alt"></i></div><div><div class="dd-title">USA Training Schedule</div><div class="dd-desc">ET · CT · MT · PT Batches</div></div></a></li>
          </ul>
          <div class="dropdown-footer">
            <a href="/pmp-certification-training/">Explore PMP Training <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </li>

      <?php
      $navCourses = get_courses();
      $navCats = [];
      foreach ($navCourses as $nc) {
          $cName = trim((string) ($nc['category'] ?? 'General'));
          $cSlug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $cName), '-'));
          if (!isset($navCats[$cSlug])) {
              $navCats[$cSlug] = ['name' => $cName, 'items' => []];
          }
          $navCats[$cSlug]['items'][] = $nc;
      }
      $firstNavCat = array_key_first($navCats);
      ?>
      <li class="nav-item <?= is_active_route('courses') ?>">
        <a href="/courses/">Courses <i class="fas fa-chevron-down caret"></i></a>
        <div class="nav-mega nav-mega-split">
          <div class="mega-cats-col">
            <div class="mega-col-title" style="padding:4px 10px 8px">Categories (<?= count($navCats) ?>)</div>
            <div class="mega-cat-list">
              <?php foreach ($navCats as $cSlug => $cData): ?>
                <button type="button" class="mega-cat-btn <?= $cSlug === $firstNavCat ? 'active' : '' ?>" data-mega-cat="<?= e($cSlug) ?>">
                  <span><?= e($cData['name']) ?></span>
                  <i class="fas fa-chevron-right"></i>
                </button>
              <?php endforeach; ?>
            </div>
            <a href="/courses/" class="mega-all-btn">View All <?= count($navCourses) ?> Courses <i class="fas fa-arrow-right"></i></a>
          </div>

          <div class="mega-courses-col">
            <?php foreach ($navCats as $cSlug => $cData): ?>
              <div class="mega-course-pane <?= $cSlug === $firstNavCat ? 'active' : '' ?>" data-mega-pane="<?= e($cSlug) ?>">
                <div class="mega-pane-head">
                  <span><?= e($cData['name']) ?></span>
                  <small><?= count($cData['items']) ?> Courses</small>
                </div>
                <div class="mega-course-list">
                  <?php foreach ($cData['items'] as $nc): ?>
                    <?php
                      $ncUrl = !empty($nc['url']) ? $nc['url'] : ('/courses/' . ($nc['slug'] ?? '') . '/');
                      $ncSub = trim((string) ($nc['subCategory'] ?? ''));
                    ?>
                    <a href="<?= e($ncUrl) ?>" class="mega-link">
                      <div class="mega-icon"><i class="fas fa-graduation-cap"></i></div>
                      <div style="min-width:0;flex:1">
                        <div class="mega-title"><?= e($nc['title'] ?? '') ?></div>
                        <div class="mega-sub">
                          <?= $ncSub !== '' ? e($ncSub) . ' · ' : '' ?><?= e($nc['format'] ?? 'Live Online') ?><?= !empty($nc['price']) ? ' · ' . e($nc['price']) : '' ?>
                        </div>
                      </div>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </li>

      <li class="nav-item <?= is_active_route('corporate-training') ?>">
        <a href="/corporate-training/">Corporate training</a>
      </li>

      <div class="nav-divider"></div>

      <li class="nav-item <?= is_active_route('about-us') ?>">
        <a href="/about-us/">About <i class="fas fa-chevron-down caret"></i></a>
        <div class="nav-dropdown">
          <ul class="dropdown-links">
            <li><a href="/about-us/"><div class="dd-icon"><i class="fas fa-info-circle"></i></div><div><div class="dd-title">About UpskillsCert</div><div class="dd-desc">Who We Are</div></div></a></li>
            <li><a href="/our-trainers/"><div class="dd-icon"><i class="fas fa-chalkboard-teacher"></i></div><div><div class="dd-title">Our Trainers</div><div class="dd-desc">Instructor Profiles</div></div></a></li>
            <li><a href="/student-reviews/"><div class="dd-icon"><i class="fas fa-star"></i></div><div><div class="dd-title">Student Reviews</div><div class="dd-desc">Verified Testimonials</div></div></a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item <?= is_active_route('blog') ?>"><a href="/blog/">Blog</a></li>
    </ul>

    <div class="nav-actions">
      <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) ($settings['phone'] ?? ''))) ?>" class="nav-phone">
        <i class="fas fa-phone-alt"></i>
        <div>
          <span class="nav-phone-label">Talk to an Advisor</span>
          <span class="nav-phone-val"><?= e($settings['phone'] ?? '') ?></span>
        </div>
      </a>
      <a href="/contact-us/" class="nav-cta"><i class="fas fa-phone-alt"></i> Get a Callback</a>
      <button class="hamburger" type="button" id="openMobileMenuBtn" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>
