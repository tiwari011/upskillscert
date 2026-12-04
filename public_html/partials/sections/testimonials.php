<?php
/**
 * Section Partial: Student Reviews & Testimonials (with source links)
 */
$reviews = $reviews ?? get_all_reviews_combined();
if (current_route() === '' && count($reviews) > 6) {
    $reviews = array_slice($reviews, 0, 6);
}
?>
<section class="section">
  <div class="container">
    <div class="courses-top-row">
      <div>
        <div class="sec-eyebrow"><i class="fas fa-quote-left"></i> Student Reviews</div>
        <h2 class="sec-title">What Our <span class="hl">Learners Say</span></h2>
        <p class="sec-sub">Verified feedback from professionals who trained with UpskillsCert.</p>
      </div>
      <a href="/student-reviews/" class="view-all-link">All Reviews <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="testi-grid">
      <?php foreach ($reviews as $review): ?>
        <?php
          $rating = (int) ($review['rating'] ?? 5);
          $name = $review['name'] ?? 'Student';
          $initials = !empty($review['initials']) ? $review['initials'] : strtoupper(substr($name, 0, 2));
        ?>
        <div class="testi-card">
          <div class="testi-stars" aria-label="<?= e((string) $rating) ?> out of 5 stars">
            <?php for ($i = 0; $i < $rating; $i++): ?>
              <i class="fas fa-star"></i>
            <?php endfor; ?>
          </div>
          <p class="testi-text">"<?= e($review['text'] ?? '') ?>"</p>
          <div class="testi-author">
            <div class="testi-avatar"><?= e($initials) ?></div>
            <div>
              <div class="testi-name"><?= e($name) ?></div>
              <div class="testi-role"><?= e($review['role'] ?? ($review['country'] ?? '')) ?></div>
            </div>
          </div>
          <?php if (!empty($review['sourceUrl']) && $review['sourceUrl'] !== '#'): ?>
            <a href="<?= e($review['sourceUrl']) ?>" target="_blank" rel="noopener noreferrer" class="testi-source">
              <i class="fas fa-external-link-alt"></i> <?= e($review['sourceLabel'] ?? 'View Verified Review') ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
