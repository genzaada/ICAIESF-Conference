<?php
/**
 * Sponsor Page View Template
 * ICAIESF 2027 — Conference Organizers, Supporting Institutions & Sponsors
 */
$config = $config ?? require __DIR__ . '/../../config/app.php';
$conferenceData = $conferenceData ?? require __DIR__ . '/../../config/conference_data.php';
$sponsors = $conferenceData['sponsors'] ?? [];
$collaborationAreas = $conferenceData['sponsorship_collaboration_areas'] ?? [];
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
      <h1 class="font-display font-bold uppercase reveal-up" style="font-size: clamp(1.85rem, 4vw, 2.75rem); letter-spacing: 0.03em; color: #ffffff; margin: 0 0 1rem 0;">
        PARTNERSHIP &amp; COLLABORATION
      </h1>
      <p class="reveal-up delay-2" style="font-size: 0.9375rem; max-width: 42rem; margin: 0; color: rgba(255, 255, 255, 0.85); line-height: 1.6;">
        ICAIESF 2027 is organized by the School of Engineering and Technology, MGM University, in proud collaboration with premier national and international engineering societies.
      </p>
    </div>
  </section>

  <!-- Host Institution & Supporting Societies Section -->
  <section class="section-white" style="padding-top: 3.5rem; padding-bottom: 3.5rem;">
    <div class="container">
      
      <!-- Host Institution Banner -->
      <div class="reveal-up" style="background: linear-gradient(145deg, rgba(18, 124, 111, 0.05) 0%, rgba(10, 74, 71, 0.02) 100%); border: 1px solid rgba(18, 124, 111, 0.16); border-radius: 1rem; padding: 1.5rem 1.75rem; margin-bottom: 3rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1.25rem;">
        <div style="display: flex; align-items: center; gap: 1.25rem;">
          <div style="width: 3.25rem; height: 3.25rem; border-radius: 50%; background: rgba(18, 124, 111, 0.12); display: flex; align-items: center; justify-content: center; color: var(--color-primary-700); flex-shrink: 0;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 21h18M3 7v14M21 7v14M6 10h2M6 14h2M6 18h2M16 10h2M16 14h2M16 18h2M10 21V3h4v18M10 7h4M10 11h4M10 15h4"/>
            </svg>
          </div>
          <div>
            <span class="font-mono text-xs uppercase font-bold" style="font-size: 10px; color: var(--color-primary-700); letter-spacing: 0.05em; display: block; margin-bottom: 0.25rem;">
              Host &amp; Organizing Institution
            </span>
            <h2 class="font-display font-bold" style="font-size: 1.125rem; color: var(--color-text-heading); margin: 0 0 0.25rem 0;">
              School of Engineering and Technology, MGM University
            </h2>
            <p style="font-size: 0.8125rem; color: var(--color-text-body); margin: 0; line-height: 1.4;">
              Chhatrapati Sambhajinagar, Maharashtra, India
            </p>
          </div>
        </div>
        <span class="font-mono text-xs font-bold uppercase" style="font-size: 10px; color: var(--color-primary-800); background: rgba(18, 124, 111, 0.1); border: 1px solid rgba(18, 124, 111, 0.2); padding: 0.35rem 0.75rem; border-radius: 9999px;">
          Organizing Host
        </span>
      </div>

      <!-- Section Title for Supporting Societies -->
      <div class="reveal-up" style="margin-bottom: 2rem;">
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
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- Sponsorship Opportunities & Collaboration Areas -->
  <section class="section-light" style="padding-top: 3.5rem; padding-bottom: 5rem; border-top: 1px solid var(--color-border);">
    <div class="container">
      
      <div class="reveal-up text-center" style="margin-bottom: 2.5rem; text-align: center;">
        <p class="eyebrow" style="margin-bottom: 0.5rem;">Collaboration Framework</p>
        <h2 class="font-display font-bold uppercase" style="font-size: clamp(1.5rem, 2.8vw, 2rem); color: var(--color-text-heading); margin: 0 0 0.5rem 0;">
          Sponsorship &amp; Partnership Opportunities
        </h2>
        <p style="font-size: 0.875rem; color: var(--color-text-body); max-width: 38rem; margin: 0 auto; line-height: 1.6;">
          Organizations, research institutes, and technology leaders interested in supporting sustainable engineering dialogues are invited to explore collaborative engagement with ICAIESF 2027.
        </p>
      </div>

      <!-- 2x2 Collaboration Areas Grid -->
      <div class="reveal-up" style="display: grid; grid-template-columns: 1fr; gap: 1.25rem; max-width: 58rem; margin: 0 auto 3rem auto;">
        <style>
          @media (min-width: 640px) {
            .collab-grid { grid-template-columns: repeat(2, 1fr) !important; }
          }
        </style>
        <div class="collab-grid" style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
          <?php foreach ($collaborationAreas as $area): ?>
            <div style="background: #ffffff; border: 1px solid var(--color-border); border-radius: 0.875rem; padding: 1.5rem; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 2px 8px rgba(10, 74, 71, 0.03);">
              <div>
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                  <span style="font-size: 1.5rem; line-height: 1;"><?= $area['icon'] ?></span>
                  <h3 class="font-display font-bold" style="font-size: 1rem; color: var(--color-text-heading); margin: 0;">
                    <?= e($area['title']) ?>
                  </h3>
                </div>
                <p style="font-size: 0.8125rem; color: #4b5563; line-height: 1.55; margin: 0 0 0.75rem 0;">
                  <?= e($area['description']) ?>
                </p>
              </div>
              <div style="border-top: 1px dashed rgba(0,0,0,0.08); padding-top: 0.65rem;">
                <p style="font-size: 0.75rem; color: var(--color-primary-800); font-weight: 500; line-height: 1.45; margin: 0;">
                  <?= e($area['engagement']) ?>
                </p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Contact Secretariat CTA Card -->
      <div class="card reveal-up" style="max-width: 44rem; margin: 0 auto; padding: 2.25rem; text-align: center; border-radius: 1rem; border: 1px solid var(--color-border); background: #ffffff; box-shadow: 0 4px 16px rgba(10, 74, 71, 0.05);">
        <p class="font-mono text-xs uppercase font-bold" style="font-size: 10px; color: var(--color-primary-700); letter-spacing: 0.05em; margin-bottom: 0.5rem;">
          Connect With Us
        </p>
        <h3 class="font-display font-bold" style="font-size: 1.35rem; color: var(--color-text-heading); margin: 0 0 0.75rem 0;">
          Explore Conference Partnership
        </h3>
        <p style="font-size: 0.875rem; line-height: 1.6; color: var(--color-text-body); max-width: 32rem; margin: 0 auto 1.5rem auto;">
          For partnership proposals, institutional collaboration inquiries, or technical track co-sponsorship, please contact the Conference Secretariat.
        </p>
        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center;">
          <a href="mailto:<?= e($contactEmail) ?>?subject=<?= rawurlencode($config['app_name'] . ' Partnership Enquiry') ?>" class="btn-amber" style="padding: 0.75rem 1.5rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 9999px;">
            <?= render_icon('mail') ?> Contact Secretariat
          </a>
          <a href="index.php?page=home" class="btn-outline-primary" style="padding: 0.75rem 1.5rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; border-radius: 9999px; display: inline-flex; align-items: center; gap: 0.4rem; border: 1px solid var(--color-primary-700); color: var(--color-primary-700);">
            Back to Home <?= render_icon('arrow-right') ?>
          </a>
        </div>
      </div>

    </div>
  </section>

</main>
