<?php
/**
 * Page: Blog Index (/blog/)
 * Displays Sanity blog posts with cover images, category filters, and reading time.
 */
$posts = get_blog_posts();
$categories = [];
foreach ($posts as $p) {
    $cat = trim((string) ($p['category'] ?? ''));
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div>
      <div class="hero-pill"><i class="fas fa-newspaper"></i> PMP Resources</div>
      <h1>PMP® Certification Preparation Blog</h1>
      <p>Guides on PMP eligibility, exam strategies, study plans, and career growth for USA project professionals.</p>
    </div>
    <a href="/pmp-certification-training/" class="btn-white">Explore PMP Training →</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!empty($categories)): ?>
      <div class="course-filter-row" style="margin-bottom:28px">
        <button class="c-chip active" type="button" data-blog-filter="all">All Articles</button>
        <?php foreach ($categories as $cat): ?>
          <button class="c-chip" type="button" data-blog-filter="<?= e(strtolower($cat)) ?>"><?= e($cat) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="blog-grid">
      <?php foreach ($posts as $post): ?>
        <?php
          $cat = (string) ($post['category'] ?? 'PMP Guide');
          $readTime = (string) ($post['readTime'] ?? '6 mins read');
          $dateStr = !empty($post['publishedAt']) ? date('jS M, Y', strtotime((string) $post['publishedAt'])) : '';
        ?>
        <article class="blog-card" data-blog-cat="<?= e(strtolower($cat)) ?>">
          <?php if (!empty($post['coverImageUrl'])): ?>
            <a href="/blog/<?= e($post['slug']) ?>/" class="blog-card-img-wrap">
              <img src="<?= e($post['coverImageUrl']) ?>?auto=format&w=700" alt="<?= e($post['coverImageAlt'] ?? $post['title']) ?>" loading="lazy"/>
              <span class="blog-card-cat-badge"><?= e($cat) ?></span>
            </a>
          <?php else: ?>
            <div class="blog-card-top">
              <span><?= e($cat) ?></span>
            </div>
          <?php endif; ?>
          <div class="blog-card-body">
            <div class="blog-card-meta">
              <?php if ($dateStr): ?><span><i class="far fa-calendar"></i> <?= e($dateStr) ?></span><?php endif; ?>
              <span><i class="far fa-clock"></i> <?= e($readTime) ?></span>
            </div>
            <h3><a href="/blog/<?= e($post['slug']) ?>/" style="text-decoration:none"><?= e($post['title']) ?></a></h3>
            <p><?= e($post['excerpt'] ?? '') ?></p>
            <a href="/blog/<?= e($post['slug']) ?>/" class="blog-read-more">Read Full Guide <i class="fas fa-arrow-right"></i></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../partials/sections/final-cta.php'; ?>
