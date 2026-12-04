<?php
/**
 * Page: PMP Training Schedule (/pmp-training-schedule/)
 */
$batches = get_batches();
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-calendar-alt"></i> Global &amp; USA Batches</div>
      <h1>Training Schedule — USA (ET–PT), India (IST) &amp; Global</h1>
      <p>Choose your preferred time zone and weekday or weekend format.</p>
    </div>
    <a href="/contact-us/" class="btn-white"><i class="fas fa-phone-alt"></i> Need a Custom Slot?</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="schedule-layout">
      <div>
        <div class="tz-filter">
          <button class="tz-btn active" type="button" data-tz-filter="all">All Time Zones</button>
          <button class="tz-btn" type="button" data-tz-filter="ET">ET — Eastern</button>
          <button class="tz-btn" type="button" data-tz-filter="CT">CT — Central</button>
          <button class="tz-btn" type="button" data-tz-filter="MT">MT — Mountain</button>
          <button class="tz-btn" type="button" data-tz-filter="PT">PT — Pacific</button>
          <button class="tz-btn" type="button" data-tz-filter="IST">IST — India</button>
        </div>

        <div class="format-filter">
          <button class="format-btn active" type="button" data-fmt-filter="all">All Formats</button>
          <button class="format-btn" type="button" data-fmt-filter="Weekday">Weekday Evenings</button>
          <button class="format-btn" type="button" data-fmt-filter="Weekend">Weekend Batches</button>
        </div>

        <div class="schedule-card-list">
          <?php foreach ($batches as $batch): ?>
            <div class="sched-card" data-tz="<?= e($batch['tz']) ?>" data-fmt="<?= e($batch['format']) ?>">
              <div class="sched-date-block">
                <div class="sched-day"><?= e($batch['day']) ?></div>
                <div class="sched-mon"><?= e($batch['month']) ?></div>
              </div>
              <div class="sched-info">
                <h4><?= e($batch['course']) ?></h4>
                <div class="sched-tags">
                  <span class="sched-tag"><?= e($batch['timeLabel']) ?></span>
                  <span class="sched-tag"><?= e($batch['format']) ?></span>
                  <span class="sched-tag"><?= e($batch['duration']) ?></span>
                </div>
              </div>
              <div class="sched-actions">
                <div class="sched-price"><?= e($batch['price']) ?></div>
                <a href="/contact-us/?course=<?= urlencode($batch['course']) ?>&batch=<?= urlencode($batch['fullDate']) ?>" class="btn-register">Register</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <aside class="enq-sidebar">
        <h3 style="margin-bottom:8px">Not Sure Which Batch?</h3>
        <p style="font-size:13.5px;color:var(--text-mid);margin-bottom:18px">Tell us your US time zone and preferred schedule — an advisor will recommend the best batch.</p>
        <form class="js-enquiry-form" action="/forms/enquiry.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
          <input type="hidden" name="lead_source" value="schedule_sidebar"/>
          <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
            <label>Company Website</label>
            <input type="text" name="company_website" tabindex="-1" autocomplete="off"/>
          </div>
          <div class="form-group-light"><label>Full Name *</label><input class="form-control-light" type="text" name="name" required placeholder="Your full name"/></div>
          <div class="form-group-light"><label>Email *</label><input class="form-control-light" type="email" name="email" required placeholder="you@email.com"/></div>
          <div class="form-group-light"><label>Phone</label><input class="form-control-light" type="tel" name="phone" placeholder="+1 (555) 000-0000"/></div>
          <div class="form-group-light">
            <label>Country / Region</label>
            <select class="form-select-light" name="country">
              <option value="USA">United States (USA)</option>
              <option value="India">India</option>
              <option value="Canada">Canada</option>
              <option value="Other">Other / Global</option>
            </select>
          </div>
          <div class="form-group-light">
            <label>Course / Enquiry Type</label>
            <select class="form-select-light" name="course">
              <?= render_course_enquiry_options() ?>
            </select>
          </div>
          <div class="form-group-light">
            <label>Time Zone</label>
            <select class="form-select-light" name="notes">
              <option value="ET">Eastern (ET)</option>
              <option value="CT">Central (CT)</option>
              <option value="MT">Mountain (MT)</option>
              <option value="PT">Pacific (PT)</option>
              <option value="IST">India (IST)</option>
            </select>
          </div>
          <button class="btn-enq-submit" type="submit">Send Batch Enquiry →</button>
          <p class="form-consent-note">✓ By providing your contact details you agreed to our <a href="/privacy-policy/">Privacy Policy</a> &amp; <a href="/terms/">Terms and Conditions</a></p>
        </form>
      </aside>
    </div>
  </div>
</section>
