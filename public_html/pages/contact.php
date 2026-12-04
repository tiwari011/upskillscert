<?php
/**
 * Page: Contact Us (/contact-us/)
 */
$settings = $settings ?? get_site_settings();
$preselectedCourse = clean_input($_GET['course'] ?? 'PMP Certification Training');
$preselectedBatch = clean_input($_GET['batch'] ?? '');
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-headset"></i> Advisor Support</div>
      <h1>Contact UpskillsCert</h1>
      <p>Have questions about PMP® eligibility, USA batch timings, or corporate training? Speak with an advisor today.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-layout">
      <div>
        <h2 style="font-family:var(--font-heading);font-size:28px;margin-bottom:12px">Speak With Our Team</h2>
        <p style="color:var(--text-mid);margin-bottom:28px">We respond promptly during US business hours (<?= e($settings['hours']) ?>).</p>
        <div class="contact-cards">
          <div class="contact-card">
            <div class="contact-card-icon"><i class="fas fa-phone-alt"></i></div>
            <div class="contact-card-body">
              <h4>Phone</h4>
              <p><strong>USA:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['phone'])) ?>"><?= e($settings['phone']) ?></a></p>
              <p><strong>Canada:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['phoneCanada'] ?? '+13023199684')) ?>"><?= e($settings['phoneCanada'] ?? '+1-3023199684') ?></a></p>
              <p><strong>India:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['phoneIndia'] ?? '+918792667363')) ?>"><?= e($settings['phoneIndia'] ?? '+91-8792667363') ?></a></p>
            </div>
          </div>
          <div class="contact-card">
            <div class="contact-card-icon"><i class="fas fa-envelope"></i></div>
            <div class="contact-card-body">
              <h4>Email</h4>
              <p><a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a></p>
              <p><a href="mailto:<?= e($settings['supportEmail'] ?? 'support@upskillscert.com') ?>"><?= e($settings['supportEmail'] ?? 'support@upskillscert.com') ?></a></p>
            </div>
          </div>
          <div class="contact-card">
            <div class="contact-card-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="contact-card-body">
              <h4>USA Office</h4>
              <p><?= e($settings['addressUsa'] ?? '2055, Limestone road, STE 200-C Wilmington, DE United States.') ?></p>
            </div>
          </div>
          <div class="contact-card">
            <div class="contact-card-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="contact-card-body">
              <h4>India Office</h4>
              <p><?= e($settings['addressIndia'] ?? '3rd Floor, #11, Nitin Plaza, 27th Main Rd, 1st Sector, HSR Layout, Bengaluru, Karnataka 560102 INDIA.') ?></p>
            </div>
          </div>
        </div>
      </div>

      <div class="contact-form-box">
        <h3 style="margin-bottom:6px">Send an Enquiry or Request Callback</h3>
        <p style="font-size:13.5px;color:var(--text-mid);margin-bottom:20px">Your information is kept private and used only to respond to your training enquiry.</p>
        <form class="js-enquiry-form" action="/forms/enquiry.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
          <input type="hidden" name="lead_source" value="contact_page"/>
          <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
            <label>Company Website</label>
            <input type="text" name="company_website" tabindex="-1" autocomplete="off"/>
          </div>
          <div class="form-row">
            <div class="form-group-light"><label>Full Name *</label><input class="form-control-light" type="text" name="name" required placeholder="John Smith"/></div>
            <div class="form-group-light"><label>Email Address *</label><input class="form-control-light" type="email" name="email" required placeholder="john@company.com"/></div>
          </div>
          <div class="form-row">
            <div class="form-group-light"><label>Phone Number</label><input class="form-control-light" type="tel" name="phone" placeholder="+1 (555) 000-0000"/></div>
            <div class="form-group-light">
              <label>Country / Region</label>
              <select class="form-select-light" name="country">
                <option value="USA">United States (USA)</option>
                <option value="India">India</option>
                <option value="Canada">Canada</option>
                <option value="Other">Other / Global</option>
              </select>
            </div>
          </div>
          <div class="form-group-light">
            <label>Course / Enquiry Type *</label>
            <select class="form-select-light" name="course">
              <?= render_course_enquiry_options($preselectedCourse) ?>
            </select>
          </div>
          <div class="form-group-light">
            <label>Message / Preferred Batch</label>
            <textarea class="form-control-light" name="notes" rows="4" placeholder="Tell us your preferred US time zone or questions..."><?= $preselectedBatch ? 'Interested in batch: ' . e($preselectedBatch) : '' ?></textarea>
          </div>
          <button class="btn-enq-submit" type="submit"><i class="fas fa-paper-plane"></i> Send Message</button>
          <p class="form-consent-note">✓ By providing your contact details you agreed to our <a href="/privacy-policy/">Privacy Policy</a> &amp; <a href="/terms/">Terms and Conditions</a></p>
          <p class="enq-note">We never share your data with third parties.</p>
        </form>
      </div>
    </div>
  </div>
</section>
