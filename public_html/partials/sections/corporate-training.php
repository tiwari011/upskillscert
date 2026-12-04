<?php
/**
 * Section Partial: Corporate Training + Inline Enquiry Form
 */
?>
<section class="corp-section" id="corporate">
  <div class="corp-inner">
    <div class="corp-left">
      <div class="sec-eyebrow" style="background:rgba(0,151,167,.22);color:#80deea"><i class="fas fa-building"></i> Corporate Training</div>
      <h2 class="sec-title" style="color:#fff">Empowering Organizations with <span style="color:#4dd0e1">Future-Ready Training</span></h2>
      <p>In today's competitive landscape, technology and delivery practices evolve rapidly. Our tailored corporate training programs equip teams across the USA, India, Canada, and worldwide with up-to-date certification skills.</p>
      <div class="corp-features">
        <div class="corp-feat"><i class="fas fa-check-circle"></i><div><strong>Custom Batch Scheduling:</strong> Private cohorts across US (ET–PT), India (IST), and global time zones.</div></div>
        <div class="corp-feat"><i class="fas fa-check-circle"></i><div><strong>Volume Group Pricing:</strong> Flexible team packages for organizations of 5 to 500+ professionals.</div></div>
        <div class="corp-feat"><i class="fas fa-check-circle"></i><div><strong>Dedicated Coordination:</strong> Single point of contact for onboarding, delivery, and team readiness.</div></div>
      </div>
    </div>

    <div class="corp-right">
      <div class="corp-form-title"><i class="fas fa-paper-plane"></i> Request a Corporate Quote</div>
      <form class="js-enquiry-form" action="/forms/enquiry.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
        <input type="hidden" name="lead_source" value="corporate_section"/>
        <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
          <label>Company Website</label>
          <input type="text" name="company_website" tabindex="-1" autocomplete="off"/>
        </div>
        <div class="form-group">
          <label>Full Name *</label>
          <input class="form-control" type="text" name="name" required placeholder="Your full name"/>
        </div>
        <div class="form-group">
          <label>Work Email *</label>
          <input class="form-control" type="email" name="email" required placeholder="you@company.com"/>
        </div>
        <div class="form-group">
          <label>Country / Region</label>
          <select class="form-select" name="country">
            <option value="USA">United States (USA)</option>
            <option value="India">India</option>
            <option value="Canada">Canada</option>
            <option value="Other">Other / Global</option>
          </select>
        </div>
        <div class="form-group">
          <label>Course / Enquiry Type</label>
          <select class="form-select" name="course">
            <?= render_course_enquiry_options('Corporate / Group Training') ?>
          </select>
        </div>
        <div class="form-group">
          <label>Team Size &amp; Notes</label>
          <input class="form-control" type="text" name="notes" placeholder="e.g. 15 team members, ET or IST timezone"/>
        </div>
        <button class="btn-submit" type="submit">Send Corporate Enquiry →</button>
        <p class="form-consent-note">✓ By providing your contact details you agreed to our <a href="/privacy-policy/">Privacy Policy</a> &amp; <a href="/terms/">Terms and Conditions</a></p>
      </form>
    </div>
  </div>
</section>
