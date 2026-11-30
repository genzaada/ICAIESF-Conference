<?php
/**
 * Important Dates — Minimal Circular Milestone Journey
 * Uses $conferenceData['dates'] as the single source of truth.
 */
$config = $config ?? require __DIR__ . '/../../config/app.php';
$conferenceData = $conferenceData ?? require __DIR__ . '/../../config/conference_data.php';
$appName = $config['app_name'] ?? 'ICAIESF 2027';
$dates = array_slice($conferenceData['dates'] ?? [], 0, 5);
$slotClasses = ['slot-1', 'slot-2', 'slot-3', 'slot-4', 'slot-5'];

// Determine the next upcoming milestone dynamically
$nextMilestoneIndex = 0;
try {
    $tz = new DateTimeZone('Asia/Kolkata');
    $today = new DateTimeImmutable('today', $tz);
    $foundUpcoming = false;
    foreach ($dates as $idx => $item) {
        $raw = trim((string)($item['date'] ?? ''));
        // Handle date ranges like "9–10 April 2027" by taking the end day
        $normalized = preg_replace('/^\d+\s*[–\-]\s*(\d+)/u', '$1', $raw);
        $parsed = DateTimeImmutable::createFromFormat('!j F Y', $normalized, $tz);
        if ($parsed && $parsed >= $today) {
            $nextMilestoneIndex = $idx;
            $foundUpcoming = true;
            break;
        }
    }
    if (!$foundUpcoming && !empty($dates)) {
        $nextMilestoneIndex = count($dates) - 1;
    }
} catch (Throwable $e) {
    $nextMilestoneIndex = 0;
}
?>
<section id="important-dates-schedule" class="sankalp-dates" style="scroll-margin-top: 5rem;">
  <div class="container roadmap-container">

    <!-- Section Header -->
    <div class="roadmap-header reveal-up">
      <div class="roadmap-header-left">
        <span class="roadmap-eyebrow font-mono">Conference Schedule</span>
        <h2 class="font-display font-bold uppercase roadmap-title">Important Dates</h2>
      </div>
      <span class="roadmap-meta font-mono">Official Milestones &bull; 2027</span>
    </div>

    <!-- Desktop & Tablet Circular Timeline -->
    <div class="roadmap-stage" role="region" aria-label="<?= e($appName) ?> Circular Milestone Journey" style="max-width: 100%; overflow: hidden;">
      <div class="roadmap-ring-wrap" style="max-width: 380px; width: 100%; aspect-ratio: 1 / 1; margin: 0 auto; position: relative;">
        <svg class="roadmap-svg" viewBox="0 0 520 520" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="width: 100%; height: 100%; display: block;">
          <!-- Faint base track -->
          <circle cx="260" cy="260" r="180" stroke="#e5e7eb" stroke-width="1.5" />
          <!-- Solid thin teal circular connecting line (circumference = 2 * pi * 180 ≈ 1130.97) -->
          <circle
            class="roadmap-progress-ring"
            cx="260" cy="260" r="180"
            stroke="#0e5a56"
            stroke-width="1.75"
            stroke-linecap="round"
            transform="rotate(-90 260 260)" />
        </svg>

        <!-- Central Identity -->
        <div class="roadmap-center-hub">
          <h3 class="roadmap-hub-title font-display"><?= e($appName) ?></h3>
          <p class="roadmap-hub-subtitle font-mono">Conference Roadmap</p>
        </div>

        <!-- 5 Chronological Milestone Markers & Borderless Labels -->
        <?php foreach ($dates as $i => $d): ?>
          <?php
          $slotClass = $slotClasses[$i] ?? 'slot-1';
          $isActive = ($i === $nextMilestoneIndex);
          ?>
          <div
            class="roadmap-milestone <?= $slotClass ?> <?= $isActive ? 'is-active' : '' ?>"
            data-milestone-index="<?= (int)$i ?>"
            style="--stagger: <?= (int)$i ?>;">
            <button
              type="button"
              class="roadmap-node"
              aria-label="<?= e($d['label'] . ' — ' . $d['date']) ?>">
              <span class="roadmap-node-dot" aria-hidden="true"></span>
            </button>

            <span class="roadmap-connector" aria-hidden="true"></span>

            <div class="roadmap-label">
              <span class="roadmap-step font-mono">0<?= (int)($i + 1) ?></span>
              <h4 class="roadmap-label-title font-display"><?= e($d['label']) ?></h4>
              <p class="roadmap-label-date font-mono"><?= e($d['date']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Mobile Simple Vertical Timeline (< 768px) -->
    <div class="roadmap-mobile-timeline" role="region" aria-label="<?= e($appName) ?> Milestone Timeline">
      <div class="roadmap-mobile-hub">
        <span class="roadmap-hub-title font-display"><?= e($appName) ?></span>
        <span class="roadmap-hub-subtitle font-mono">Conference Roadmap</span>
      </div>

      <ol class="roadmap-mobile-list">
        <?php foreach ($dates as $i => $d): ?>
          <li class="roadmap-mobile-item <?= $i === $nextMilestoneIndex ? 'is-active' : '' ?>" style="--stagger: <?= (int)$i ?>;">
            <span class="roadmap-mobile-marker" aria-hidden="true"></span>
            <div class="roadmap-mobile-entry">
              <span class="roadmap-step font-mono">0<?= (int)($i + 1) ?></span>
              <h4 class="roadmap-label-title font-display"><?= e($d['label']) ?></h4>
              <p class="roadmap-label-date font-mono"><?= e($d['date']) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>

    <!-- Footnote -->
    <p class="roadmap-footnote font-mono">
      * All deadlines are 23:59 IST (Indian Standard Time, UTC+5:30).
    </p>

  </div>
</section>
