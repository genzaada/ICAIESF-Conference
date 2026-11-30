<?php
/**
 * Keynote Speakers Component
 */
$conferenceData = $conferenceData ?? require __DIR__ . '/../../config/conference_data.php';
$speakers = $conferenceData['speakers'] ?? [];
?>
<section id="speakers" class="section-white sankalp-speakers" style="padding-top: 5rem; padding-bottom: 5rem; scroll-margin-top: 5rem; overflow: hidden;">
  <div class="container">

    <!-- Section Header -->
    <div class="reveal-up" style="margin-bottom: 2rem;">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.75rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
          <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700);"></div>
          <span class="font-mono uppercase tracking-widest font-bold" style="font-size: 11px; color: var(--color-primary-700);">
            Keynote Speakers
          </span>
        </div>
        <span class="font-mono uppercase font-bold" style="font-size: 10px; color: var(--color-primary-700); background: rgba(18,124,111,0.08); padding: 0.25rem 0.75rem; border-radius: 9999px; border: 1px solid rgba(18,124,111,0.2);">
          <?= count($speakers) ?> Distinguished Speakers
        </span>
      </div>
    </div>

    <!-- Keynote Speakers Grid -->
    <div class="reveal-up">
      <div class="speakers-desktop-grid">
        <?php foreach ($speakers as $speaker): ?>
          <?php
            $hasPhoto = !empty($speaker['image']) && file_exists(__DIR__ . '/../../' . $speaker['image']);
            $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $speaker['image'])))) : '';
          ?>
          <div class="speaker-card">
            <?php if (!empty($speaker['linkedin'])): ?>
              <a href="<?= e($speaker['linkedin']) ?>"
                 target="_blank"
                 rel="noopener noreferrer"
                 class="card-top-linkedin-btn"
                 aria-label="<?= e($speaker['name']) ?> on LinkedIn"
                 title="View <?= e($speaker['name']) ?> on LinkedIn">
                <?= render_icon('linkedin') ?>
              </a>
            <?php endif; ?>

            <!-- Portrait Stage -->
            <div class="speaker-photo-frame <?= !$hasPhoto ? 'speaker-placeholder-frame' : '' ?>">
              <?php if ($hasPhoto): ?>
                <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($speaker['name']) ?>" class="speaker-photo" loading="lazy">
              <?php else: ?>
                <div class="speaker-academic-monogram" aria-hidden="true">
                  <span><?= e(get_member_initials($speaker['name'])) ?></span>
                </div>
              <?php endif; ?>
            </div>

            <div class="speaker-info" style="display: flex; flex-direction: column; align-items: center; width: 100%; flex-grow: 1; text-align: center;">
              <h3 class="speaker-name"><?= e($speaker['name']) ?></h3>
              <p class="speaker-role"><?= e($speaker['designation']) ?></p>
              <p class="speaker-org"><?= e($speaker['organization']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>
