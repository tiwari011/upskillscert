<?php
/**
 * Section Partial: Why UpskillsCert (Split Editorial — Sticky Left + Hairline Rows Right)
 */
$pillars = [
    [
        'num' => '01',
        'title' => 'Expert & Learner-Friendly Instructors',
        'desc' => 'Learn from seasoned industry practitioners and subject matter experts who share real-world insights and practical exam guidance.',
    ],
    [
        'num' => '02',
        'title' => 'Cost-Effective Trainings',
        'desc' => 'High-quality training standards at competitive pricing across Live Online, Classroom, and Self-Paced formats.',
    ],
    [
        'num' => '03',
        'title' => 'Practical Learning Approach',
        'desc' => 'Hands-on exercises, real-world case studies, and simulation mock exams so you can apply skills immediately on the job.',
    ],
    [
        'num' => '04',
        'title' => 'Global Recognition & Flexible Timings',
        'desc' => 'Weekday and weekend cohorts scheduled across US (ET, CT, MT, PT), India (IST), and global time zones.',
    ],
];
?>
<section class="section section-alt">
  <div class="container">
    <div class="why-editorial">
      <div class="why-editorial-left">
        <div class="sec-eyebrow"><i class="fas fa-shield-alt"></i> Why UpskillsCert</div>
        <h2 class="sec-title">Built for <span class="hl-teal">Global Professionals</span></h2>
        <p class="why-editorial-lead">At Upskills Certifications, we bridge the gap between current skills and future career goals — combining expert instruction, flexible time zones, and practical hands-on learning.</p>
        <a href="/contact-us/" class="btn-enroll-pro why-editorial-cta">
          Talk to a Training Advisor <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="why-editorial-list">
        <?php foreach ($pillars as $p): ?>
          <div class="why-row">
            <div class="why-row-num"><?= e($p['num']) ?></div>
            <div class="why-row-body">
              <h3><?= e($p['title']) ?></h3>
              <p><?= e($p['desc']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
