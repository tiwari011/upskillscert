<?php
/**
 * Layout Partial: Global Footer + JS Scripts
 */
$settings = $settings ?? get_site_settings();
?>
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <span class="logo-wordmark">Upskills<span style="color:var(--teal)">Cert</span></span>
        <p>Empowering professionals through industry-recognized certification training across the USA, India, Canada, and 30+ countries worldwide.</p>
        <div class="footer-socials">
          <a href="https://x.com/upskillscert" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="X (Twitter)"><i class="fab fa-x-twitter"></i></a>
          <a href="https://www.instagram.com/upskillscertifications/" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://www.youtube.com/@upskillscertifications" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="https://www.facebook.com/upskillscertifications" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        </div>
        <div class="footer-atp">
          <img src="/assets/images/pmi-atp-badge.webp" alt="PMI Authorized Training Partner" class="pmi-atp-badge" width="58" height="58" loading="lazy">
          <div>
            <strong>PMI® Authorized Training Partner</strong>
            <span>Official PMI-aligned training &amp; PDUs</span>
          </div>
        </div>
      </div>

      <div class="footer-col">
        <h5>PMP &amp; Courses</h5>
        <ul class="footer-links">
          <li><a href="/pmp-certification-training/">PMP® Certification Training</a></li>
          <li><a href="/online-pmp-training/">Online PMP Training</a></li>
          <li><a href="/pmp-course-curriculum/">PMP Course Curriculum</a></li>
          <li><a href="/pmp-training-schedule/">USA Training Schedule</a></li>
          <li><a href="/courses/">All Certification Courses</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Company</h5>
        <ul class="footer-links">
          <li><a href="/about-us/">About UpskillsCert</a></li>
          <li><a href="/our-trainers/">Our Trainers</a></li>
          <li><a href="/student-reviews/">Student Reviews</a></li>
          <li><a href="/corporate-training/">Corporate Training</a></li>
          <li><a href="/blog/">PMP Prep Blog</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Quick Links</h5>
        <ul class="footer-links">
          <li><a href="/privacy-policy/">Privacy Policy</a></li>
          <li><a href="/terms/">Terms and Conditions</a></li>
          <li><a href="/contact-us/">Contact Us</a></li>
          <li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) ($settings['phone'] ?? ''))) ?>">USA: <?= e($settings['phone'] ?? '') ?></a></li>
          <li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) ($settings['phoneCanada'] ?? '+13023199684'))) ?>">Canada: <?= e($settings['phoneCanada'] ?? '+1-3023199684') ?></a></li>
          <li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) ($settings['phoneIndia'] ?? '+918792667363'))) ?>">India: <?= e($settings['phoneIndia'] ?? '+91-8792667363') ?></a></li>
          <li><a href="mailto:<?= e($settings['email'] ?? '') ?>"><?= e($settings['email'] ?? '') ?></a></li>
          <li><a href="mailto:<?= e($settings['supportEmail'] ?? 'support@upskillscert.com') ?>"><?= e($settings['supportEmail'] ?? 'support@upskillscert.com') ?></a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© <?= date('Y') ?> Upskills Certifications LLC. All rights reserved. <?= e($settings['pmiDisclaimer'] ?? '') ?></p>
      <div class="footer-bottom-links">
        <a href="/privacy-policy/">Privacy Policy</a>
        <a href="/terms/">Terms &amp; Conditions</a>
        <a href="/sitemap/">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<?php require __DIR__ . '/../sections/welcome-popup.php'; ?>

<div class="site-toast" id="siteToast" role="status" aria-live="polite">
  <i class="fas fa-check-circle"></i>
  <span id="siteToastMsg">Done!</span>
</div>

<script src="/assets/js/navigation.js"></script>
<script src="/assets/js/filters.js"></script>
<script src="/assets/js/accordion.js"></script>
<script src="/assets/js/forms.js"></script>
</body>
</html>
