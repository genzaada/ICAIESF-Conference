<?php
/**
 * Global Footer Component
 */
$config = $config ?? require __DIR__ . '/../config/app.php';
$conferenceData = $conferenceData ?? require __DIR__ . '/../config/conference_data.php';
$navLinks = $conferenceData['nav_links'];
?>
<footer id="contact-section" class="site-footer">
  <!-- Ambient footer glow -->
  <div style="position: absolute; right: 0; bottom: 0; width: 20rem; height: 20rem; border-radius: 50%; pointer-events: none; background: rgba(18, 124, 111, 0.15); filter: blur(80px);"></div>

  <div class="container" style="position: relative; z-index: 10;">
    <div class="footer-grid">

      <!-- Col 1: Brand & Social -->
      <div style="display: flex; flex-direction: column; gap: 1rem; text-align: left; background: #ffffff; padding: 1.5rem; border-radius: 14px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.14); height: fit-content;">
        <div class="footer-brand-badge" style="background: transparent; padding: 0; box-shadow: none; border-radius: 0; width: 100%; display: flex; align-items: center; gap: 0.75rem; flex-wrap: nowrap;">
          <a href="https://mgmu.ac.in" target="_blank" rel="noopener noreferrer" aria-label="MGM University" style="display: inline-flex; align-items: center; flex-shrink: 0;">
            <img
              src="<?= asset_url('assets/images/LogoMGM.svg') ?>"
              alt="MGM University"
              style="height: 44px; width: auto; aspect-ratio: 1913 / 1093; object-fit: contain; display: block;">
          </a>
          <img src="<?= asset_url('assets/images/logo%202%20.png') ?>" alt="<?= e($config['app_name']) ?>" class="brand-logo-img" style="height: 38px; width: auto; max-width: 58%; object-fit: contain;">
        </div>
        <p style="font-size: 0.75rem; line-height: 1.6; color: #1f2937; margin: 0;">
          <?= e($config['app_full_title']) ?>. Organized by School of Engineering and Technology (SOET), MGM University.
        </p>

        <!-- Social Icons (Rendered only when valid URLs are configured) -->
        <?php
        $socialLinks = array_filter($config['social_links'] ?? [], function($url) {
            return !empty($url) && $url !== '#';
        });
        ?>
        <?php if (!empty($socialLinks)): ?>
          <div style="display: flex; gap: 0.625rem; padding-top: 0.25rem; flex-wrap: wrap;">
            <?php foreach ($socialLinks as $soc => $socUrl): ?>
              <a href="<?= e($socUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= ucfirst($soc) ?>" class="footer-social-btn-light">
                <?= render_icon($soc) ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Col 2: Quick Links (2 sub-columns) -->
      <div>
        <h4 class="font-mono uppercase tracking-widest font-bold" style="font-size: 0.75rem; margin-bottom: 1rem; color: var(--color-accent-amber);">
          Quick Links
        </h4>
        <div class="footer-quick-links">
          <?php foreach ($navLinks as $nl): ?>
            <button type="button" onclick="goToSection('<?= e($nl['target']) ?>', '<?= e($nl['page']) ?>', '<?= e($nl['label']) ?>')" class="footer-quick-link-item">
              <span style="color: var(--color-accent-amber); font-weight: bold;">&rsaquo;</span>
              <?= e($nl['label']) ?>
            </button>
          <?php endforeach; ?>
          <a href="index.php?page=conference-acknowledgement" class="footer-quick-link-item">
            <span style="color: var(--color-accent-amber); font-weight: bold;">&rsaquo;</span>
            Conference Acknowledgement
          </a>
          <a href="index.php?page=terms-and-conditions" class="footer-quick-link-item">
            <span style="color: var(--color-accent-amber); font-weight: bold;">&rsaquo;</span>
            Terms &amp; Conditions
          </a>
        </div>
      </div>

      <!-- Col 3: Contact Info -->
      <div>
        <h4 class="font-mono uppercase tracking-widest font-bold" style="font-size: 0.75rem; margin-bottom: 1rem; color: var(--color-accent-amber);">
          For Conference Enquiries
        </h4>
        <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.75rem;">
          <div style="display: flex; gap: 0.625rem; color: #ffffff; font-weight: 600;">
            <span><?= e($config['enquiry_contact_name'] ?? 'Anuj Domale') ?></span>
          </div>
          <div style="font-size: 0.75rem; color: #ffffff; line-height: 1.5;">
            <?= e($config['enquiry_contact_role'] ?? 'Co-convener, ' . $config['app_name']) ?><br>
            <?= e($config['enquiry_contact_dept'] ?? 'HOD Civil') ?><br>
            School of Engineering and Technology
          </div>
          <div style="display: flex; gap: 0.625rem; color: #ffffff; align-items: center; min-width: 0;">
            <span style="flex-shrink: 0; color: var(--color-accent-amber);"><?= render_icon('phone') ?></span>
            <a href="tel:<?= preg_replace('/[^0-9+]/', '', $config['contact_phone'] ?? '7588091381') ?>" class="footer-quick-link-item" style="min-width: 0;"><?= e($config['contact_phone'] ?? '7588091381') ?></a>
          </div>
          <div style="display: flex; gap: 0.625rem; color: #ffffff; align-items: center; min-width: 0;">
            <span style="flex-shrink: 0; color: var(--color-accent-amber);"><?= render_icon('mail') ?></span>
            <a href="mailto:<?= e($config['contact_email'] ?? 'icaiesf@mgmu.ac.in') ?>" class="footer-quick-link-item" style="min-width: 0;"><?= e($config['contact_email'] ?? 'icaiesf@mgmu.ac.in') ?></a>
          </div>
          <div style="display: flex; gap: 0.625rem; color: #ffffff; min-width: 0;">
            <span style="flex-shrink: 0; margin-top: 0.125rem; color: var(--color-accent-amber);"><?= render_icon('map-pin') ?></span>
            <span>MGM University, Chhatrapati Sambhajinagar &ndash; 431003, Maharashtra, India</span>
          </div>
        </div>
      </div>

      <!-- Col 4: Direct Inquiries -->
      <div>
        <h4 class="font-mono uppercase tracking-widest font-bold" style="font-size: 0.75rem; margin-bottom: 1rem; color: var(--color-accent-amber);">
          Direct Enquiries
        </h4>
        <p style="font-size: 0.75rem; line-height: 1.6; color: #ffffff; margin-bottom: 1.25rem;">
          For submissions, academic sessions, industry partnership, and general information, connect directly with the secretariat:
        </p>

        <a href="mailto:<?= e($config['contact_email']) ?>?subject=ICAIESF%202027%20Inquiry" class="btn-amber"
          style="padding: 0.75rem 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; justify-content: center; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; width: 100%;">
          <?= render_icon('mail') ?> Email Secretariat
        </a>

        <!-- Social & Location Icons -->
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-top: 1.25rem; flex-wrap: wrap;">
          <a href="<?= e(!empty($config['social_links']['instagram']) ? $config['social_links']['instagram'] : '#') ?>" <?= !empty($config['social_links']['instagram']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="Instagram" class="footer-social-btn-dark">
            <?= render_icon('instagram') ?>
          </a>
          <a href="<?= e(!empty($config['social_links']['linkedin']) ? $config['social_links']['linkedin'] : '#') ?>" <?= !empty($config['social_links']['linkedin']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="LinkedIn" class="footer-social-btn-dark">
            <?= render_icon('linkedin') ?>
          </a>
          <a href="https://maps.google.com/?q=<?= urlencode($config['app_venue']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Location on Google Maps" class="footer-social-btn-dark">
            <?= render_icon('map-pin') ?>
          </a>
        </div>
      </div>

    </div>
  </div>
</footer>

<!-- Scroll to Top Button -->
<button type="button" id="scroll-to-top-btn" class="scroll-top-btn" aria-label="Scroll to top" title="Back to top">
  <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
    <polyline points="18 15 12 9 6 15"></polyline>
  </svg>
</button>

<!-- Modals Inclusion -->
<?php require __DIR__ . '/modals/registration-modal.php'; ?>
<?php require __DIR__ . '/modals/submission-modal.php'; ?>
<?php require __DIR__ . '/modals/brochure-modal.php'; ?>

<!-- Client Scripts -->
<script src="<?= asset_v('assets/js/countdown.js') ?>"></script>
<script src="<?= asset_v('assets/js/counters.js') ?>"></script>
<script src="<?= asset_v('assets/js/navigation.js') ?>"></script>
<script src="<?= asset_v('assets/js/modals.js') ?>"></script>
<script src="<?= asset_v('assets/js/main.js') ?>"></script>
<script src="<?= asset_v('assets/js/heritage-carousel.js') ?>"></script>
<script type="module" src="<?= asset_v('assets/js/heritage-map.js') ?>"></script>
<script type="module" src="<?= asset_v('assets/js/hero-cube.js') ?>"></script>
</body>
</html>
