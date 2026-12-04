<?php
/**
 * Page: Single Blog Article (/blog/<slug>/)
 * Features: Clean header with author/date/read-time + illustration,
 * expandable Table of Contents card, rich Portable Text body, and sticky PMP CTA sidebar.
 */
$post = $matchedPost ?? ['title' => 'PMP Guide', 'category' => 'PMP Guide', 'excerpt' => '', 'body' => []];
$authorName = !empty($post['authorName']) ? $post['authorName'] : 'UpskillsCert Editorial';
$authorInitials = strtoupper(substr($authorName, 0, 2));
$pubDate = !empty($post['publishedAt']) ? date('jS M, Y', strtotime((string) $post['publishedAt'])) : date('jS M, Y');
$readTime = !empty($post['readTime']) ? $post['readTime'] : '6 mins read';
$views = !empty($post['views']) ? $post['views'] : '';
$category = !empty($post['category']) ? $post['category'] : 'PMP Guide';

$tocItems = extract_toc_from_portable_text($post['body'] ?? []);
$allPosts = get_blog_posts();
$relatedPosts = array_slice(array_filter($allPosts, static fn($p) => ($p['slug'] ?? '') !== ($post['slug'] ?? '')), 0, 3);
?>

<section class="blog-post-hero">
  <div class="container">
    <nav class="blog-breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a> <span>/</span> <a href="/blog/">Blog</a> <span>/</span> <span><?= e($category) ?></span>
    </nav>

    <div class="blog-header-grid">
      <div>
        <h1 class="blog-post-title"><?= e($post['title']) ?></h1>
        <div class="blog-meta-bar">
          <div class="blog-author-chip">
            <?php if (!empty($post['authorPhotoUrl'])): ?>
              <img src="<?= e($post['authorPhotoUrl']) ?>?auto=format&w=100" alt="<?= e($authorName) ?>" class="blog-author-avatar"/>
            <?php else: ?>
              <span class="blog-author-initials"><?= e($authorInitials) ?></span>
            <?php endif; ?>
            <span>By <?= e($authorName) ?></span>
          </div>
          <span class="blog-meta-sep">|</span>
          <span><?= e($pubDate) ?></span>
          <?php if ($views !== ''): ?>
            <span class="blog-meta-sep">|</span>
            <span><?= e($views) ?></span>
          <?php else: ?>
            <span class="blog-meta-sep">|</span>
            <span><?= e($category) ?></span>
          <?php endif; ?>
          <span class="blog-meta-sep">|</span>
          <span><?= e($readTime) ?></span>
        </div>
      </div>

      <div class="blog-header-illus" aria-hidden="true">
        <svg width="88" height="88" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="18" y="14" width="48" height="62" rx="8" fill="#EEF2FF" stroke="#C7D2FE" stroke-width="2"/>
          <rect x="26" y="24" width="22" height="7" rx="3.5" fill="#F97316"/>
          <rect x="26" y="38" width="32" height="4" rx="2" fill="#93C5FD"/>
          <rect x="26" y="47" width="28" height="4" rx="2" fill="#93C5FD"/>
          <rect x="26" y="56" width="24" height="4" rx="2" fill="#93C5FD"/>
          <circle cx="62" cy="54" r="14" fill="#FFFFFF" stroke="#EC4899" stroke-width="4"/>
          <line x1="72" y1="64" x2="82" y2="75" stroke="#F59E0B" stroke-width="5" stroke-linecap="round"/>
        </svg>
      </div>
    </div>

    <?php if (!empty($tocItems)): ?>
      <div class="blog-toc-card" id="blogTocCard">
        <div class="blog-toc-head">
          <span class="blog-toc-icon" aria-hidden="true">
            <span></span><span></span><span></span>
          </span>
          <h2>Table of contents</h2>
        </div>
        <ul class="blog-toc-list">
          <?php foreach ($tocItems as $idx => $item): ?>
            <li class="<?= $idx >= 4 ? 'toc-extra-item' : '' ?> <?= $item['level'] === 'h3' ? 'toc-sub' : '' ?>">
              <a href="#<?= e($item['id']) ?>"><?= e($item['text']) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
        <?php if (count($tocItems) > 4): ?>
          <div class="blog-toc-footer">
            <button type="button" class="toc-view-more" id="tocToggleBtn">View more</button>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section" style="padding-top:32px">
  <div class="container">
    <div class="blog-content-layout">
      <article class="blog-article">
        <?php if (!empty($post['coverImageUrl'])): ?>
          <figure class="blog-figure" style="margin-top:0">
            <img src="<?= e($post['coverImageUrl']) ?>?auto=format&w=1100" alt="<?= e($post['coverImageAlt'] ?? $post['title']) ?>"/>
          </figure>
        <?php endif; ?>

        <?php if (!empty($post['body'])): ?>
          <?= render_portable_text($post['body']) ?>
        <?php else: ?>
          <p><?= e($post['excerpt'] ?? '') ?></p>
          <p>Add rich headings, subheadings, images, tables, and internal page links in <strong>Sanity Studio</strong> under <em>Blog Posts</em>.</p>
        <?php endif; ?>

        <?php if (!empty($post['faqs']) && is_array($post['faqs'])): ?>
          <div style="margin-top:44px">
            <h2 id="sec-faqs" style="margin-bottom:18px">Frequently Asked Questions</h2>
            <div class="faq-list" style="margin:0;max-width:100%">
              <?php
              $faqSchemaEntities = [];
              foreach ($post['faqs'] as $fIdx => $faq):
                $q = (string) ($faq['q'] ?? '');
                $a = (string) ($faq['a'] ?? '');
                if ($q === '' || $a === '') continue;
                $faqSchemaEntities[] = [
                  '@type' => 'Question',
                  'name' => $q,
                  'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a],
                ];
              ?>
                <div class="faq-item <?= $fIdx === 0 ? 'open' : '' ?>">
                  <div class="faq-q" data-accordion-trigger>
                    <span><?= e($q) ?></span>
                    <i class="fas fa-plus"></i>
                  </div>
                  <div class="faq-a"><?= nl2br(e($a)) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
            <?php if (!empty($faqSchemaEntities)): ?>
              <script type="application/ld+json"><?= json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqSchemaEntities,
              ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </article>

      <aside class="blog-sidebar">
        <div class="enq-sidebar" style="padding:22px">
          <h3 style="font-size:17px;margin-bottom:6px"><i class="fas fa-headset" style="color:var(--teal)"></i> Quick Enquiry</h3>
          <p style="font-size:13px;color:var(--text-mid);margin-bottom:16px">Have questions about this topic or PMP® batches? Get a callback.</p>
          <form class="js-enquiry-form" action="/forms/enquiry.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
            <input type="hidden" name="lead_source" value="<?= e('blog_sidebar_' . ($post['slug'] ?? 'article')) ?>"/>
            <input type="hidden" name="notes" value="<?= e('From blog: ' . ($post['title'] ?? '')) ?>"/>
            <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
              <label>Company Website</label>
              <input type="text" name="company_website" tabindex="-1" autocomplete="off"/>
            </div>
            <div class="form-group-light">
              <label>Full Name *</label>
              <input class="form-control-light" type="text" name="name" required placeholder="Your full name"/>
            </div>
            <div class="form-group-light">
              <label>Email Address *</label>
              <input class="form-control-light" type="email" name="email" required placeholder="you@company.com"/>
            </div>
            <div class="form-group-light">
              <label>Phone Number</label>
              <input class="form-control-light" type="tel" name="phone" placeholder="+1 (555) 000-0000"/>
            </div>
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
            <button class="btn-enq-submit" type="submit">Request Callback →</button>
            <p class="form-consent-note">✓ By providing your contact details you agreed to our <a href="/privacy-policy/">Privacy Policy</a> &amp; <a href="/terms/">Terms and Conditions</a></p>
          </form>
        </div>
      </aside>
    </div>

    <?php if (!empty($relatedPosts)): ?>
      <div style="margin-top:64px">
        <h2 class="sec-title" style="font-size:24px;margin-bottom:24px">Related <span class="hl">Guides</span></h2>
        <div class="blog-grid">
          <?php foreach ($relatedPosts as $rel): ?>
            <article class="blog-card">
              <div class="blog-card-top"><span><?= e($rel['category'] ?? 'PMP Guide') ?></span></div>
              <div class="blog-card-body">
                <h3><a href="/blog/<?= e($rel['slug']) ?>/" style="text-decoration:none"><?= e($rel['title']) ?></a></h3>
                <p><?= e($rel['excerpt'] ?? '') ?></p>
                <a href="/blog/<?= e($rel['slug']) ?>/" class="blog-read-more">Read Full Guide <i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../partials/sections/final-cta.php'; ?>
