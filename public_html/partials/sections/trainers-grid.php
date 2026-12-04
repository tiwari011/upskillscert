<?php
/**
 * Section Partial: Instructor Profiles Grid
 * Supports optional Search + Certification Filter (on /our-trainers/) and Read More Modal.
 */
$allTrainers = $trainers ?? get_trainers();
$showTrainerFilters = $showTrainerFilters ?? false;
$trainerLimit = $trainerLimit ?? (current_route() === '' ? 3 : 0);
$displayTrainers = $trainerLimit > 0 ? array_slice($allTrainers, 0, $trainerLimit) : $allTrainers;

$filterGroups = [
    'pmp' => 'PMP®',
    'capm' => 'CAPM®',
    'safe' => 'SAFe®',
    'agile' => 'Agile & Scrum',
    'lss' => 'Lean Six Sigma',
];
?>
<section class="section">
  <div class="container">
    <div class="courses-top-row">
      <div>
        <div class="sec-eyebrow"><i class="fas fa-chalkboard-teacher"></i> Instructor Profiles</div>
        <h2 class="sec-title">Learn from <span class="hl">Experienced Practitioners</span></h2>
        <p class="sec-sub">Real-world project leaders who bring practical industry insight to exam preparation.</p>
      </div>
      <?php if ($trainerLimit > 0 && count($allTrainers) > $trainerLimit): ?>
        <a href="/our-trainers/" class="view-all-link">Meet All <?= count($allTrainers) ?> Trainers <i class="fas fa-arrow-right"></i></a>
      <?php endif; ?>
    </div>

    <?php if ($showTrainerFilters): ?>
      <div class="trainer-toolbar">
        <div class="trainer-search-box">
          <i class="fas fa-search"></i>
          <input type="search" id="trainerSearchInput" placeholder="Search trainers by name or certification..." aria-label="Search trainers"/>
        </div>
        <div class="course-filter-row" style="margin-bottom:0">
          <button type="button" class="c-chip active" data-trainer-filter="all">All Trainers</button>
          <?php foreach ($filterGroups as $fKey => $fLabel): ?>
            <button type="button" class="c-chip" data-trainer-filter="<?= e($fKey) ?>"><?= e($fLabel) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="trainers-grid-3">
      <?php foreach ($displayTrainers as $trainer): ?>
        <?php
          $tName = (string) ($trainer['name'] ?? '');
          $tTitle = (string) ($trainer['title'] ?? '');
          $tBadges = is_array($trainer['badges'] ?? null) ? $trainer['badges'] : [];
          $tBio = (string) ($trainer['bio'] ?? '');
          $tPhoto = (string) ($trainer['photoUrl'] ?? '');
          $tInit = (string) ($trainer['initials'] ?? strtoupper(substr($tName, 0, 2)));

          $haystack = strtolower($tName . ' ' . $tTitle . ' ' . implode(' ', $tBadges));
          $tags = [];
          if (strpos($haystack, 'pmp') !== false) $tags[] = 'pmp';
          if (strpos($haystack, 'capm') !== false) $tags[] = 'capm';
          if (strpos($haystack, 'safe') !== false || strpos($haystack, 'spc') !== false) $tags[] = 'safe';
          if (strpos($haystack, 'agile') !== false || strpos($haystack, 'scrum') !== false || strpos($haystack, 'acp') !== false || strpos($haystack, 'kanban') !== false) $tags[] = 'agile';
          if (strpos($haystack, 'lss') !== false || strpos($haystack, 'six sigma') !== false) $tags[] = 'lss';

          $modalPayload = json_encode([
              'name' => $tName,
              'title' => $tTitle,
              'badges' => $tBadges,
              'bio' => $tBio,
              'photoUrl' => $tPhoto ? $tPhoto . '?auto=format&w=300' : '',
              'initials' => $tInit,
          ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
        ?>
        <article class="trainer-card-pro" data-trainer-name="<?= e(strtolower($tName . ' ' . $tTitle)) ?>" data-trainer-tags="<?= e(implode(',', $tags)) ?>">
          <div class="trainer-card-head">
            <div class="instructor-avatar">
              <?php if ($tPhoto !== ''): ?>
                <img src="<?= e($tPhoto) ?>?auto=format&w=240" alt="<?= e($tName) ?>" loading="lazy"/>
              <?php else: ?>
                <?= e($tInit) ?>
              <?php endif; ?>
            </div>
            <div style="min-width:0">
              <h3><?= e($tName) ?></h3>
              <div class="inst-title" style="margin-bottom:0"><?= e($tTitle) ?></div>
            </div>
          </div>

          <?php if (!empty($tBadges)): ?>
            <div class="inst-badges">
              <?php foreach (array_slice($tBadges, 0, 3) as $badge): ?>
                <span class="inst-badge"><?= e($badge) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <p class="trainer-bio-preview"><?= e($tBio) ?></p>

          <div class="trainer-card-foot">
            <button type="button" class="trainer-read-more" data-open-trainer='<?= e($modalPayload) ?>'>
              Read More <i class="fas fa-arrow-right"></i>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TRAINER FULL BIO MODAL -->
<div class="trainer-modal" id="trainerModal" aria-hidden="true">
  <div class="trainer-modal-overlay" id="trainerModalOverlay"></div>
  <div class="trainer-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="tmName">
    <button type="button" class="trainer-modal-close" id="trainerModalClose" aria-label="Close modal">
      <i class="fas fa-times"></i>
    </button>
    <div class="trainer-modal-head">
      <div class="instructor-avatar" id="tmAvatar"></div>
      <div>
        <h3 id="tmName" style="font-family:var(--font-heading);font-size:21px;margin-bottom:4px"></h3>
        <div id="tmTitle" class="inst-title" style="margin-bottom:0"></div>
      </div>
    </div>
    <div id="tmBadges" class="inst-badges" style="margin:16px 0"></div>
    <div id="tmBio" class="trainer-modal-bio"></div>
  </div>
</div>
