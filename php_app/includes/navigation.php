<?php
/**
 * Navigation Bar Component
 */
$config = $config ?? require __DIR__ . '/../config/app.php';
$conferenceData = $conferenceData ?? require __DIR__ . '/../config/conference_data.php';
$navLinks = array_values(array_filter(
  $conferenceData['nav_links'],
  static fn(array $link): bool => !in_array($link['label'] ?? '', ['Speakers', 'Venue', 'Terms & Conditions', 'Terms and Condition'], true)
));
$navSponsors = $conferenceData['sponsors'] ?? [];
?>
<nav class="site-nav">
  <!-- Row 1: Top Logos Bar (Scrolling Carousel on Desktop) -->
  <div class="container nav-inner">

    <div class="nav-logos-viewport">
      <div class="nav-logos-track">
        <?php for ($pass = 0; $pass < 2; $pass++):
          $isClone = ($pass === 1);
        ?>
          <div class="nav-logos-group <?= $isClone ? 'nav-logos-clone' : '' ?>" <?= $isClone ? 'aria-hidden="true"' : '' ?>>
            <!-- MGM University Logo -->
            <a href="https://mgmu.ac.in" target="_blank" rel="noopener noreferrer" aria-label="MGM University" class="nav-mgm-logo-link" <?= $isClone ? 'tabindex="-1"' : '' ?>>
              <img
                src="<?= asset_url('assets/images/LogoMGM.svg') ?>"
                alt="<?= $isClone ? '' : 'MGM University' ?>"
                class="nav-mgm-logo"
                style="height: clamp(50px, 5.4vw, 72px); width: auto; aspect-ratio: 1913 / 1093; object-fit: contain;">
            </a>

            <!-- School of Engineering and Technology Logo -->
            <a href="https://soet.mgmu.ac.in/" target="_blank" rel="noopener noreferrer" aria-label="School of Engineering and Technology, MGM University" style="display: inline-flex; align-items: center; flex-shrink: 0;" <?= $isClone ? 'tabindex="-1"' : '' ?>>
              <img
                src="<?= asset_url('assets/images/SOET%20Engineering%20Technology%20Logo.png') ?>"
                alt="<?= $isClone ? '' : 'School of Engineering and Technology' ?>"
                style="height: clamp(48px, 5.2vw, 72px); width: auto; display: block; flex-shrink: 0; object-fit: contain;">
            </a>

            <!-- Brand Logo -->
            <div class="nav-brand" onclick="navigateTo('home')" <?= $isClone ? '' : 'role="button" tabindex="0"' ?> aria-label="<?= e($config['app_name']) ?> Homepage">
              <img src="<?= asset_url('assets/images/logo%202%20.png') ?>" alt="<?= $isClone ? '' : e($config['app_name']) ?>" class="brand-logo-img">
            </div>

            <?php if (!empty($navSponsors)): ?>
              <?php foreach ($navSponsors as $sp):
                if (empty($sp['logo'])) continue;
                $spLogoUrl = asset_url(implode('/', array_map('rawurlencode', explode('/', $sp['logo']))));
                $spName = $sp['name'] ?? 'Partner';
                $spUrl = $sp['website'] ?? '';
              ?>
                <?php if (!empty($spUrl)): ?>
                  <a href="<?= e($spUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($spName) ?>" class="nav-sponsor-logo-link" <?= $isClone ? 'tabindex="-1"' : '' ?>>
                    <img src="<?= e($spLogoUrl) ?>" alt="<?= $isClone ? '' : e($spName) ?>" class="nav-sponsor-logo">
                  </a>
                <?php else: ?>
                  <span class="nav-sponsor-logo-link">
                    <img src="<?= e($spLogoUrl) ?>" alt="<?= $isClone ? '' : e($spName) ?>" class="nav-sponsor-logo">
                  </span>
                <?php endif; ?>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <!-- Mobile Hamburger Toggle -->
    <button type="button" id="mobile-menu-btn"
      aria-label="Toggle Navigation Menu"
      aria-expanded="false"
      aria-controls="mobile-drawer"
      style="padding: 0.5rem; border: 1px solid var(--color-border); border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; color: var(--color-text-heading);"
      class="lg:hidden">
      <span class="icon-menu"><?= render_icon('menu') ?></span>
      <span class="icon-x" style="display: none;"><?= render_icon('x') ?></span>
    </button>

  </div>

  <!-- Row 2: Desktop Navigation Links Bar (Below Logos) -->
  <div class="nav-links-row">
    <div class="container">
      <div class="nav-desktop-links">
        <?php foreach ($navLinks as $link): ?>
          <?php $isActive = (($currentPage ?? 'home') === 'sponsor' && $link['label'] === 'Sponsor') || (($currentPage ?? 'home') === 'terms-and-conditions' && ($link['label'] === 'Terms & Conditions' || $link['label'] === 'Terms and Condition')) || (($currentPage ?? 'home') === 'abstract-submission' && $link['label'] === 'Abstract Submission') || (($currentPage ?? 'home') === 'about' && $link['label'] === 'About') || (($currentPage ?? 'home') === 'home' && $link['label'] === 'Home'); ?>
          <button type="button" class="nav-link <?= $isActive ? 'active' : '' ?>"
            data-nav="<?= e($link['label']) ?>"
            onclick="goToSection('<?= e($link['target']) ?>', '<?= e($link['page']) ?>', '<?= e($link['label']) ?>')">
            <?= e($link['label']) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Mobile Drawer -->
  <div id="mobile-drawer" class="mobile-drawer" aria-hidden="true" aria-label="Mobile Navigation">
    <div class="mobile-nav-grid">
      <?php foreach ($navLinks as $link): ?>
        <?php $isActive = (($currentPage ?? 'home') === 'sponsor' && $link['label'] === 'Sponsor') || (($currentPage ?? 'home') === 'terms-and-conditions' && ($link['label'] === 'Terms & Conditions' || $link['label'] === 'Terms and Condition')) || (($currentPage ?? 'home') === 'abstract-submission' && $link['label'] === 'Abstract Submission') || (($currentPage ?? 'home') === 'about' && $link['label'] === 'About') || (($currentPage ?? 'home') === 'home' && $link['label'] === 'Home'); ?>
        <button type="button" class="mobile-nav-link <?= $isActive ? 'active' : '' ?>"
          data-nav="<?= e($link['label']) ?>"
          onclick="goToSection('<?= e($link['target']) ?>', '<?= e($link['page']) ?>', '<?= e($link['label']) ?>')">
          <?= e($link['label']) ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</nav>

<!-- Mobile Drawer Backdrop Overlay (Closes drawer on tap/click) -->
<div id="mobile-drawer-backdrop" class="mobile-drawer-backdrop" onclick="closeMobileMenu()" aria-hidden="true"></div>
