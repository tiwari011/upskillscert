<?php
/**
 * Section Partial: Split Curriculum Module Explorer (Desktop) + Accordion (Mobile)
 * Expects $explorerModules = [['title' => ..., 'topics' => [...], 'lessons' => ...], ...]
 */
$explorerModules = $explorerModules ?? [];
$explorerCourseTitle = $explorerCourseTitle ?? 'Course';
if (empty($explorerModules)) {
    return;
}
?>
<!-- DESKTOP: SPLIT MODULE EXPLORER -->
<div class="curriculum-explorer" data-curriculum-explorer>
  <div class="ce-sidebar">
    <?php foreach ($explorerModules as $idx => $mod): ?>
      <?php
        $topics = is_array($mod['topics'] ?? null) ? $mod['topics'] : [];
        $meta = !empty($mod['lessons']) ? $mod['lessons'] : (count($topics) . ' Topics');
      ?>
      <button type="button" class="ce-tab <?= $idx === 0 ? 'active' : '' ?>" data-ce-tab="<?= $idx ?>">
        <span class="ce-num"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="ce-tab-text">
          <strong><?= e($mod['title'] ?? '') ?></strong>
          <small><?= e($meta) ?></small>
        </span>
        <i class="fas fa-chevron-right ce-arrow"></i>
      </button>
    <?php endforeach; ?>
  </div>

  <div class="ce-panel">
    <?php foreach ($explorerModules as $idx => $mod): ?>
      <?php
        $topics = is_array($mod['topics'] ?? null) ? $mod['topics'] : [];
        $meta = !empty($mod['lessons']) ? $mod['lessons'] : (count($topics) . ' Topics');
      ?>
      <div class="ce-pane <?= $idx === 0 ? 'active' : '' ?>" data-ce-pane="<?= $idx ?>">
        <div class="ce-pane-head">
          <span class="ce-pane-badge">Module <?= $idx + 1 ?> · <?= e($meta) ?></span>
          <h3><?= e($mod['title'] ?? '') ?></h3>
        </div>
        <?php if (!empty($topics)): ?>
          <ul class="ce-topics-grid">
            <?php foreach ($topics as $topic): ?>
              <li><i class="fas fa-check-circle"></i> <span><?= e($topic) ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p style="color:var(--text-mid);font-size:14.5px">Detailed module topics covered during live instructor-led sessions.</p>
        <?php endif; ?>
        <div class="ce-pane-foot">
          <span>Want the complete syllabus &amp; batch schedule?</span>
          <a href="/contact-us/?course=<?= urlencode($explorerCourseTitle) ?>" class="btn-enroll-pro" style="padding:9px 16px">Request Syllabus →</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- MOBILE: ACCORDION FALLBACK -->
<div class="curriculum-mobile-accordion module-list">
  <?php foreach ($explorerModules as $idx => $mod): ?>
    <?php $topics = is_array($mod['topics'] ?? null) ? $mod['topics'] : []; ?>
    <div class="module-item <?= $idx === 0 ? 'open' : '' ?>">
      <div class="module-header" data-accordion-trigger>
        <div class="module-num"><?= $idx + 1 ?></div>
        <div class="module-title"><?= e($mod['title'] ?? '') ?></div>
        <i class="fas fa-chevron-down"></i>
      </div>
      <?php if (!empty($topics)): ?>
        <div class="module-body">
          <ul>
            <?php foreach ($topics as $t): ?><li><?= e($t) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
