<?php
/**
 * Section Partial: Upcoming USA Training Batches Table
 */
$batches = $batches ?? get_batches();
?>
<section class="section section-alt">
  <div class="container">
    <div class="courses-top-row">
      <div>
        <div class="sec-eyebrow"><i class="fas fa-calendar-alt"></i> Upcoming Batches</div>
        <h2 class="sec-title">PMP® Training <span class="hl">Schedules (Global &amp; USA)</span></h2>
        <p class="sec-sub">Live instructor-led cohorts across USA (ET, CT, MT, PT), India (IST), and global time zones.</p>
      </div>
      <a href="/pmp-training-schedule/" class="view-all-link">Full Schedule <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="batches-table-wrap">
      <table>
        <thead>
          <tr>
            <th>Start Date</th>
            <th>Time Zone</th>
            <th>Format</th>
            <th>Duration</th>
            <th>Course</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($batches as $batch): ?>
            <tr>
              <td><div class="batch-date"><?= e($batch['fullDate']) ?></div></td>
              <td><span class="batch-type <?= $batch['format'] === 'Weekend' ? 'wkend' : 'wkday' ?>"><?= e($batch['timeLabel']) ?></span></td>
              <td><?= e($batch['format']) ?> · Live Online</td>
              <td><?= e($batch['duration']) ?></td>
              <td><?= e($batch['course']) ?></td>
              <td><span class="batch-status open"><?= e($batch['status']) ?></span></td>
              <td><a href="/contact-us/?course=<?= urlencode($batch['course']) ?>&batch=<?= urlencode($batch['fullDate']) ?>" class="btn-register">Register</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
