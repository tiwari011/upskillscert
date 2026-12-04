<?php
/**
 * Global Partial: Welcome Enquiry Popup Modal (Shown once per browser session/visit)
 */
?>
<div class="welcome-popup" id="welcomePopupModal" aria-hidden="true">
  <div class="welcome-popup-overlay" id="welcomePopupOverlay"></div>
  <div class="welcome-popup-dialog" role="dialog" aria-modal="true" aria-labelledby="wpHeading">
    <div class="wp-accent"></div>
    <button type="button" class="wp-close" id="welcomePopupClose" aria-label="Close popup">
      <i class="fas fa-times"></i>
    </button>

    <div class="wp-body">
      <div class="wp-eyebrow"><i class="fas fa-headset"></i> Free Career Consultation</div>
      <h3 class="wp-title" id="wpHeading">Need Help Choosing the Right Certification?</h3>
      <p class="wp-sub">Speak with a training advisor for upcoming schedules, syllabus details, and group or individual pricing.</p>

      <form class="js-enquiry-form" action="/forms/enquiry.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
        <input type="hidden" name="lead_source" value="welcome_popup"/>
        <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
          <label>Company Website</label>
          <input type="text" name="company_website" tabindex="-1" autocomplete="off"/>
        </div>

        <div class="wp-grid-2">
          <div class="form-group">
            <label for="wpName">Full Name *</label>
            <input id="wpName" class="form-control-light" type="text" name="name" required placeholder="Your full name"/>
          </div>
          <div class="form-group">
            <label for="wpPhone">Phone / WhatsApp</label>
            <input id="wpPhone" class="form-control-light" type="tel" name="phone" placeholder="+1 (302) 000-0000"/>
          </div>
        </div>

        <div class="form-group">
          <label for="wpEmail">Email Address *</label>
          <input id="wpEmail" class="form-control-light" type="email" name="email" required placeholder="you@company.com"/>
        </div>

        <div class="form-group">
          <label for="wpCourse">Certification Program</label>
          <select id="wpCourse" class="form-select-light" name="course">
            <?= render_course_enquiry_options('Project Management Professional (PMP)® Certification Training') ?>
          </select>
        </div>

        <button class="btn-submit" type="submit">Request Free Callback →</button>
        <p class="form-consent-note" style="color:var(--text-light);text-align:center;margin-top:10px">
          ✓ By submitting you agree to our <a href="/privacy-policy/" style="color:var(--teal)">Privacy Policy</a> &amp; <a href="/terms/" style="color:var(--teal)">Terms</a>.
        </p>
      </form>
    </div>
  </div>
</div>
