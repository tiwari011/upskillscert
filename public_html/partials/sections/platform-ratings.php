<?php
/**
 * Section Partial: Google & Trustpilot Rating Strip
 * Expects optional $googleRating (string), $trustpilotRating (string), $ratingsHref (string).
 */
$gScore = trim((string) ($googleRating ?? '4.5'));
$tpScore = trim((string) ($trustpilotRating ?? '4.5'));
if ($gScore === '') {
    $gScore = '4.5';
}
if ($tpScore === '') {
    $tpScore = '4.5';
}
$ratingsHref = (string) ($ratingsHref ?? '#reviews');

if (!function_exists('render_platform_stars')) {
    function render_platform_stars(float $score, string $uid): string
    {
        $out = '<span class="pr-stars" aria-label="' . htmlspecialchars((string) $score, ENT_QUOTES, 'UTF-8') . ' out of 5 stars">';
        for ($i = 1; $i <= 5; $i++) {
            if ($score >= $i - 0.15) {
                $out .= '<svg viewBox="0 0 20 20" width="15" height="15" aria-hidden="true"><path fill="#fbbc05" d="M10 1.5l2.55 5.17 5.7.83-4.12 4.02.97 5.68L10 14.52 4.9 17.2l.97-5.68L1.75 7.5l5.7-.83L10 1.5z"/></svg>';
            } elseif ($score >= $i - 0.75) {
                $gradId = 'prHalf_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $uid) . '_' . $i;
                $out .= '<svg viewBox="0 0 20 20" width="15" height="15" aria-hidden="true"><defs><linearGradient id="' . $gradId . '"><stop offset="50%" stop-color="#fbbc05"/><stop offset="50%" stop-color="transparent"/></linearGradient></defs><path fill="url(#' . $gradId . ')" stroke="#fbbc05" stroke-width="1.3" d="M10 1.5l2.55 5.17 5.7.83-4.12 4.02.97 5.68L10 14.52 4.9 17.2l.97-5.68L1.75 7.5l5.7-.83L10 1.5z"/></svg>';
            } else {
                $out .= '<svg viewBox="0 0 20 20" width="15" height="15" aria-hidden="true"><path fill="none" stroke="#fbbc05" stroke-width="1.4" d="M10 1.5l2.55 5.17 5.7.83-4.12 4.02.97 5.68L10 14.52 4.9 17.2l.97-5.68L1.75 7.5l5.7-.83L10 1.5z"/></svg>';
            }
        }
        $out .= '</span>';
        return $out;
    }
}
?>
<a href="<?= e($ratingsHref) ?>" class="platform-ratings-strip" aria-label="Google rating <?= e($gScore) ?> out of 5 and Trustpilot rating <?= e($tpScore) ?> out of 5">
  <span class="pr-item">
    <svg class="pr-google-icon" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
      <path fill="#EA4335" d="M12 5c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 1.09 14.97 0 12 0 7.31 0 3.25 2.69 1.28 6.61l3.67 2.85C5.83 6.86 8.66 5 12 5z"/>
      <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58l3.7 2.87c2.16-1.99 3.72-4.93 3.72-8.69z"/>
      <path fill="#FBBC05" d="M4.95 14.54A7.12 7.12 0 0 1 4.56 12c0-.88.15-1.74.39-2.54L1.28 6.61A11.96 11.96 0 0 0 0 12c0 1.93.46 3.76 1.28 5.39l3.67-2.85z"/>
      <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.7-2.87c-1.08.72-2.45 1.16-4.23 1.16-3.34 0-6.17-1.86-7.05-4.46l-3.67 2.85C3.25 21.31 7.31 24 12 24z"/>
    </svg>
    <span class="pr-meta">
      <span class="pr-brand-google">
        <span style="color:#4285F4">G</span><span style="color:#EA4335">o</span><span style="color:#FBBC05">o</span><span style="color:#4285F4">g</span><span style="color:#34A853">l</span><span style="color:#EA4335">e</span>
      </span>
      <?= render_platform_stars((float) $gScore, 'g') ?>
    </span>
    <span class="pr-score"><?= e($gScore) ?>/5</span>
  </span>

  <span class="pr-divider" aria-hidden="true"></span>

  <span class="pr-item">
    <svg class="pr-tp-icon" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
      <path fill="#00B67A" d="M12 1.5l2.84 8.74h9.19l-7.43 5.4 2.84 8.74L12 18.98l-7.44 5.4 2.84-8.74-7.43-5.4h9.19L12 1.5z"/>
      <path fill="#005128" d="M17.25 14.37l-.65-2-4.6 3.34 5.25-1.34z"/>
    </svg>
    <span class="pr-meta">
      <span class="pr-brand-tp">Trustpilot</span>
      <?= render_platform_stars((float) $tpScore, 'tp') ?>
    </span>
    <span class="pr-score"><?= e($tpScore) ?>/5</span>
  </span>
</a>
