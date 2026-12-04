<?php
/**
 * Section Partial: Homepage Hero Banner
 */
$settings = $settings ?? get_site_settings();
?>
<section class="hero-home">
  <div class="hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-globe"></i> Live Online · Classroom · Self-Paced Training</div>
      <h1 class="hero-h1"><?= e($settings['heroHeadline'] ?? '') ?></h1>
      <p class="hero-p"><?= e($settings['heroSubtext'] ?? '') ?></p>
      <div class="hero-actions">
        <a href="/pmp-certification-training/" class="btn-orange"><i class="fas fa-graduation-cap"></i> Explore PMP Training</a>
        <a href="/contact-us/" class="btn-ghost"><i class="fas fa-phone-alt"></i> Talk to an Advisor</a>
      </div>
      <div class="hero-trust">
        <?php foreach (($settings['stats'] ?? []) as $stat): ?>
          <div class="htrust-item">
            <div class="htrust-num"><?= e($stat['value'] ?? '') ?></div>
            <div class="htrust-label"><?= e($stat['label'] ?? '') ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div>
      <div class="hero-spotlight-card">
        <div class="hs-accent-bar"></div>
        <div class="hs-inner">
          <div class="hs-head">
            <div>
              <span class="hs-eyebrow">PMP® Exam Prep</span>
              <span class="hs-partner-note">PMI® Authorized Training Partner</span>
            </div>
            <img src="/assets/images/pmi-atp-badge.webp" alt="PMI Authorized Training Partner" class="pmi-atp-badge hs-atp-badge" width="52" height="52"/>
          </div>

          <h2 class="hs-title">PMP® Certification Training</h2>

          <div class="hs-specs">
            <div class="hs-spec"><i class="fas fa-clock"></i><span>35+ Contact Hours</span></div>
            <div class="hs-spec"><i class="fas fa-video"></i><span>Live &amp; Classroom</span></div>
            <div class="hs-spec"><i class="fas fa-clipboard-check"></i><span>Mock Exams Included</span></div>
            <div class="hs-spec"><i class="fas fa-globe-americas"></i><span>USA · India · Global</span></div>
          </div>

          <div class="hs-rating-row">
            <span><i class="fas fa-star"></i> <strong>4.7/5</strong> Google</span>
            <span class="hs-dot" aria-hidden="true">·</span>
            <span><i class="fas fa-star"></i> <strong>4.6/5</strong> Trustpilot</span>
          </div>

          <a href="/pmp-certification-training/" class="hs-cta">Explore PMP® Training →</a>
        </div>

        <div class="hs-footer">
          <span class="hs-footer-label">Explore:</span>
          <a href="/csa-certification-training/">CSA <span class="hs-chev" aria-hidden="true">›</span></a>
          <a href="/lean-six-sigma-green-belt/">Lean Six Sigma <span class="hs-chev" aria-hidden="true">›</span></a>
          <a href="/pmp-training-schedule/">Schedules <span class="hs-chev" aria-hidden="true">›</span></a>
          <a href="/courses/" class="hs-all-link">All 39 Courses <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </div>
  </div>
  <svg class="hero-wave" viewBox="0 0 1440 72" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
    <path d="M0,36 C480,72 960,0 1440,36 L1440,72 L0,72 Z" fill="#ffffff"/>
  </svg>
</section>
