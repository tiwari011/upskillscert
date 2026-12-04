<?php
/**
 * Page: Corporate Training (/corporate-training/)
 * Content aligned with upskillscert.com/corporate-training
 */
$corpCourses = array_slice(get_courses(), 0, 6);
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-building"></i> Upskill Your Team</div>
      <h1>Corporate Training &amp; Team Upskilling Solutions</h1>
      <p>Prepare your organization for the next step with tailored instructor-led certification programs delivered across USA, India, Canada, and global time zones.</p>
    </div>
    <div class="corp-hero-actions">
      <a href="#corporate" class="btn-white">Book Consultation →</a>
      <a href="/courses/" class="corp-hero-link">View Courses <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="corp-overview-grid">
      <div class="corp-overview-copy">
        <div class="sec-eyebrow"><i class="fas fa-briefcase"></i> Enterprise Learning</div>
        <h2 class="sec-title">Empowering Organizations with <span class="hl">Future-Ready Corporate Training Solutions</span></h2>
        <p>In today’s fiercely competitive landscape, technology evolves at a rapid pace, rendering skills obsolete within a short span of time. Recognizing the critical importance of continuously enhancing the abilities of employees, we are committed to fostering professional growth through our comprehensive corporate training programs.</p>
        <p>Our tailored training schedules are designed to equip individuals with the latest industry knowledge and skills, empowering them to stay ahead in their respective fields. By prioritizing the ongoing development of your workforce, we help your organization thrive in the dynamic business environment of today.</p>
      </div>

      <div class="corp-clients-box">
        <div class="corp-clients-eyebrow">Trusted by Global Enterprises</div>
        <h3 class="corp-clients-title">Our Clients</h3>
        <div class="corp-clients-grid">
          <div class="corp-client-card"><img src="/assets/images/clients/client1.webp" alt="Merck" loading="lazy"/></div>
          <div class="corp-client-card"><img src="/assets/images/clients/client2.webp" alt="Ferguson" loading="lazy"/></div>
          <div class="corp-client-card"><img src="/assets/images/clients/client3.webp" alt="Change Healthcare" loading="lazy"/></div>
          <div class="corp-client-card"><img src="/assets/images/clients/client4.webp" alt="DHEC" loading="lazy"/></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($corpCourses)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="courses-top-row">
      <div>
        <div class="sec-eyebrow"><i class="fas fa-certificate"></i> Corporate Programs</div>
        <h2 class="sec-title">Training and Certification Programs for <span class="hl">Corporate Teams</span></h2>
        <p class="sec-sub">Private cohorts, live online bootcamps, and custom team schedules across all major certification tracks.</p>
      </div>
      <a href="/courses/" class="view-all-link">View All Courses <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="courses-grid-pro">
      <?php foreach ($corpCourses as $course): ?>
        <?php
          $catName = trim((string) ($course['category'] ?? 'Certification'));
          $shortTitle = !empty($course['shortTitle']) ? $course['shortTitle'] : ($course['title'] ?? 'Course');
          $gradient = !empty($course['gradient']) ? $course['gradient'] : 'linear-gradient(135deg, #0a2342 0%, #1565c0 100%)';
          $targetUrl = !empty($course['url']) ? $course['url'] : ('/courses/' . ($course['slug'] ?? '') . '/');
          $headerImgUrl = !empty($course['headerImageUrl']) ? ($course['headerImageUrl'] . '?auto=format&w=700&fm=webp') : '';
        ?>
        <article class="course-card-pro">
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
            <h3 class="card-title-pro"><?= e($course['title'] ?? '') ?></h3>
            <p class="card-desc-pro"><?= e($course['description'] ?? '') ?></p>
            <div class="card-footer-pro">
              <div>
                <div class="price-current"><?= e($course['price'] ?? '') ?></div>
                <?php if (!empty($course['origPrice'])): ?>
                  <span class="price-orig"><?= e($course['origPrice']) ?></span>
                <?php endif; ?>
              </div>
              <a href="<?= e($targetUrl) ?>" class="btn-enroll-pro">Explore Course <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
require __DIR__ . '/../partials/sections/corporate-training.php';
require __DIR__ . '/../partials/sections/why-upskillscert.php';
require __DIR__ . '/../partials/sections/faq-accordion.php';
