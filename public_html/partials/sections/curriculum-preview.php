<?php
/**
 * Section Partial: Curriculum Preview (Vertical Roadmap Rail + Exam Outcomes Spotlight)
 */
$modules = array_slice($modules ?? get_curriculum_modules(), 0, 6);
?>
<section class="section section-alt">
  <div class="container">
    <div class="courses-top-row">
      <div>
        <div class="sec-eyebrow"><i class="fas fa-book-open"></i> Curriculum Preview</div>
        <h2 class="sec-title">What You Will <span class="hl">Master in PMP® Training</span></h2>
        <p class="sec-sub">Aligned to the PMI Examination Content Outline — Predictive, Agile, and Hybrid approaches.</p>
      </div>
      <a href="/pmp-course-curriculum/" class="view-all-link">Full Curriculum <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="cp-layout">
      <div class="cp-roadmap">
        <?php foreach ($modules as $mod): ?>
          <?php
            $modNum = str_pad((string) ($mod['number'] ?? ''), 2, '0', STR_PAD_LEFT);
            $topics = is_array($mod['topics'] ?? null) ? array_slice($mod['topics'], 0, 3) : [];
          ?>
          <div class="cp-rail-item">
            <div class="cp-rail-node"><?= e($modNum) ?></div>
            <div class="cp-rail-card">
              <div class="cp-rail-head">
                <h3><?= e($mod['title'] ?? '') ?></h3>
                <?php if (!empty($mod['lessons'])): ?>
                  <span class="cp-lessons-pill"><?= e($mod['lessons']) ?></span>
                <?php endif; ?>
              </div>
              <?php if (!empty($topics)): ?>
                <div class="cp-topic-chips">
                  <?php foreach ($topics as $t): ?>
                    <span class="cp-topic-chip"><i class="fas fa-check"></i> <?= e($t) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <aside class="cp-outcomes-card">
        <div class="cp-oc-eyebrow"><i class="fas fa-award"></i> Exam &amp; Career Outcomes</div>
        <h3 class="cp-oc-title">What You Walk Away With</h3>
        <p class="cp-oc-sub">Structured preparation designed to take you from first class to passing the PMP® exam on your first attempt.</p>

        <ul class="cp-oc-list">
          <li>
            <span class="cp-oc-icon"><i class="fas fa-certificate"></i></span>
            <div>
              <strong>35 Contact Hours Certificate</strong>
              <span>Official PMI®-aligned PDUs required for exam eligibility</span>
            </div>
          </li>
          <li>
            <span class="cp-oc-icon"><i class="fas fa-clipboard-check"></i></span>
            <div>
              <strong>180-Question Mock Simulator</strong>
              <span>Timed full-length practice exams with detailed explanations</span>
            </div>
          </li>
          <li>
            <span class="cp-oc-icon"><i class="fas fa-project-diagram"></i></span>
            <div>
              <strong>Predictive, Agile &amp; Hybrid Mastery</strong>
              <span>Aligned to PMBOK® 7th Edition &amp; PMI ECO domains</span>
            </div>
          </li>
          <li>
            <span class="cp-oc-icon"><i class="fas fa-user-check"></i></span>
            <div>
              <strong>PMI® Application Guidance</strong>
              <span>Dedicated support to review your exam application</span>
            </div>
          </li>
        </ul>

        <a href="/pmp-course-curriculum/" class="cp-oc-cta">Explore Full Curriculum →</a>
        <a href="/pmp-training-schedule/" class="cp-oc-secondary">View Upcoming Batches</a>
      </aside>
    </div>
  </div>
</section>
