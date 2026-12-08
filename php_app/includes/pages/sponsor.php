<?php
/**
 * Sponsor Page View Template
 * ICAIESF 2027 — Supporting Professional Societies & Sponsors
 */
$config = $config ?? require __DIR__ . '/../../config/app.php';
$conferenceData = $conferenceData ?? require __DIR__ . '/../../config/conference_data.php';
$sponsors = $conferenceData['sponsors'] ?? [];
$contactEmail = $config['contact_email'] ?? 'directorsoet@mgmu.ac.in';
?>
<main id="main-content" tabindex="-1" class="page-view sankalp-sponsor-page" style="<?= ($currentPage ?? 'home') === 'sponsor' ? 'display:block;' : 'display:none;' ?> padding-top: 5rem; min-height: 80vh; outline:none; scroll-margin-top: 5.5rem;">

  <!-- Sponsor Page Header -->
  <section style="background: linear-gradient(135deg, var(--color-primary-900) 0%, var(--color-primary-700) 100%); color: #fff; padding-top: 4.5rem; padding-bottom: 4.5rem; text-align: left; position: relative; overflow: hidden;">
    <div style="position: absolute; right: -5rem; top: -5rem; width: 18rem; height: 18rem; border-radius: 50%; background: rgba(255,255,255,0.05); filter: blur(50px); pointer-events: none;"></div>
    <div class="container" style="position: relative; z-index: 10;">
      <div style="display: inline-flex; align-items: center; gap: 0.625rem; margin-bottom: 0.75rem;">
        <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-accent-amber);"></div>
        <span class="font-mono uppercase tracking-widest font-bold" style="font-size: 11px; color: var(--color-accent-amber);">
          Institutional Support &amp; Sponsorship
        </span>
      </div>
      <h1 class="font-display font-bold uppercase reveal-up" style="font-size: clamp(1.45rem, 4vw, 2.75rem); letter-spacing: 0.02em; color: #ffffff; margin: 0 0 1rem 0; overflow-wrap: break-word;">
        PARTNERSHIP &amp; COLLABORATION
      </h1>
      <p class="reveal-up delay-2" style="font-size: 0.9375rem; max-width: 42rem; margin: 0; color: rgba(255, 255, 255, 0.85); line-height: 1.6;">
        ICAIESF 2027 is organized by the School of Engineering and Technology, MGM University, in proud collaboration with premier national and international engineering societies.
      </p>
    </div>
  </section>

  <!-- Supporting Professional Societies Section -->
  <section class="section-white" style="padding-top: 4rem; padding-bottom: 5.5rem;">
    <div class="container">

      <!-- Section Title for Supporting Societies -->
      <div class="reveal-up" style="margin-bottom: 2.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.75rem;">
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700);"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.25rem; color: #111827; margin: 0;">
              Supporting Professional Societies &amp; Sponsors
            </h2>
          </div>
          <span class="font-mono uppercase font-bold" style="font-size: 10px; color: var(--color-primary-700); background: rgba(18,124,111,0.08); padding: 0.25rem 0.75rem; border-radius: 9999px; border: 1px solid rgba(18,124,111,0.2);">
            <?= count($sponsors) ?> Partner Societies
          </span>
        </div>
        <p style="font-size: 0.875rem; color: var(--color-text-body); max-width: 42rem; margin: 0; line-height: 1.6;">
          ICAIESF 2027 is privileged to have the technical patronage and institutional support of leading national and international engineering societies.
        </p>
      </div>

      <!-- 3-Column Sponsor Cards Grid -->
      <div class="sponsor-cards-grid reveal-up">
        <?php foreach ($sponsors as $s): 
          $hasLogo = !empty($s['logo']) && file_exists(__DIR__ . '/../../' . $s['logo']);
          $logoUrl = $hasLogo ? asset_url($s['logo']) : '';
        ?>
          <div class="sponsor-society-card">
            <div>
              <!-- Logo Stage -->
              <div class="sponsor-logo-stage">
                <?php if ($hasLogo): ?>
                  <img src="<?= e($logoUrl) ?>" alt="<?= e($s['name']) ?> Logo" class="sponsor-logo-img" loading="lazy">
                <?php else: ?>
                  <span class="font-display font-bold" style="font-size: 1.25rem; color: var(--color-primary-800);"><?= e($s['name']) ?></span>
                <?php endif; ?>
              </div>

              <!-- Chapter Pill -->
              <?php if (!empty($s['chapter'])): ?>
                <span class="sponsor-chapter-pill"><?= e($s['chapter']) ?></span>
              <?php endif; ?>

              <!-- Name & Full Name -->
              <h3 class="sponsor-card-name"><?= e($s['name']) ?></h3>
              <p class="sponsor-card-full-name"><?= e($s['full_name']) ?></p>

              <!-- Description -->
              <p class="sponsor-card-desc"><?= e($s['description']) ?></p>

              <!-- Highlights Tags -->
              <?php if (!empty($s['highlights'])): ?>
                <div class="sponsor-tags">
                  <?php foreach ($s['highlights'] as $tag): ?>
                    <span class="sponsor-tag"><?= e($tag) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>

            <!-- Website Link Button -->
            <div>
              <a href="<?= e($s['website']) ?>" target="_blank" rel="noopener noreferrer" class="btn-sponsor-website" aria-label="Visit <?= e($s['name']) ?> official website">
                <span>Visit Official Website</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

</main>
