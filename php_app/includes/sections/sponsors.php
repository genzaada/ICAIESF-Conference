<?php
/**
 * Supporting Professional Societies & Sponsors Component (Homepage)
 */
$conferenceData = $conferenceData ?? require __DIR__ . '/../../config/conference_data.php';
$sponsors = $conferenceData['sponsors'] ?? [];

if (empty($sponsors)) {
    return;
}
?>
<section id="sponsors" class="section-white sankalp-home-sponsors" style="padding-top: 4.5rem; padding-bottom: 4.5rem; overflow: hidden; border-top: 1px solid var(--color-border); scroll-margin-top: 5rem;">
  <div class="container">

    <!-- Section Header -->
    <div class="reveal-up text-center" style="margin-bottom: 2.5rem; text-align: center;">
      <div style="display: inline-flex; align-items: center; gap: 0.625rem; margin-bottom: 0.75rem;">
        <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700);"></div>
        <span class="font-mono uppercase tracking-widest font-bold" style="font-size: 11px; color: var(--color-primary-700);">
          Partnership &amp; Support
        </span>
      </div>
      <h2 class="font-display font-bold uppercase tracking-tight" style="font-size: clamp(1.5rem, 2.8vw, 2rem); color: var(--color-text-heading); margin: 0 0 0.5rem 0;">
        Supporting Professional Societies
      </h2>
      <p style="font-size: 0.875rem; color: var(--color-text-body); max-width: 38rem; margin: 0 auto; line-height: 1.6;">
        Distinguished engineering societies collaborating with ICAIESF 2027 to advance sustainable engineering research, energy conservation, and mobility technology.
      </p>
    </div>

    <!-- 3-Column Sponsor Cards Grid -->
    <div class="home-sponsors-grid reveal-up">
      <?php foreach ($sponsors as $s): 
        $hasLogo = !empty($s['logo']) && file_exists(__DIR__ . '/../../' . $s['logo']);
        $logoUrl = $hasLogo ? asset_url($s['logo']) : '';
      ?>
        <div class="home-sponsor-card">
          <div class="home-sponsor-logo-box">
            <?php if ($hasLogo): ?>
              <img src="<?= e($logoUrl) ?>" alt="<?= e($s['name']) ?> Logo" class="home-sponsor-logo" loading="lazy">
            <?php else: ?>
              <span class="font-display font-bold uppercase text-xs" style="font-size: 0.875rem; color: var(--color-primary-900);">
                <?= e($s['name']) ?>
              </span>
            <?php endif; ?>
          </div>
          <div class="home-sponsor-body">
            <?php if (!empty($s['chapter'])): ?>
              <span class="home-sponsor-badge"><?= e($s['chapter']) ?></span>
            <?php endif; ?>
            <h3 class="home-sponsor-name"><?= e($s['name']) ?></h3>
            <p class="home-sponsor-desc"><?= e($s['description']) ?></p>
            <div style="display: flex; align-items: center; justify-content: space-between; margin-top: auto; padding-top: 0.75rem; border-top: 1px dashed rgba(0,0,0,0.06);">
              <a href="<?= e($s['website']) ?>" target="_blank" rel="noopener noreferrer" class="home-sponsor-link" aria-label="Visit <?= e($s['name']) ?> official site">
                <span>Visit Website</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
              </a>
              <span class="font-mono text-xs" style="font-size: 10px; color: #9ca3af;">Partner</span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Bottom Action Pill -->
    <div class="reveal-up text-center" style="margin-top: 2.5rem; text-align: center;">
      <a href="index.php?page=sponsor" class="btn-outline-primary" style="padding: 0.65rem 1.35rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; border-radius: 9999px; display: inline-flex; align-items: center; gap: 0.5rem; border: 1.5px solid var(--color-primary-700); color: var(--color-primary-700); transition: all 0.2s ease;">
        View Partnership Details <?= render_icon('arrow-right') ?>
      </a>
    </div>

  </div>
</section>
