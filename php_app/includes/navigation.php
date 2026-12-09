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
$sponsorOrder = ['ASHRAE', 'ISHRAE', 'SAEINDIA', 'IGBC'];
$navSponsors = $conferenceData['sponsors'] ?? [];
usort($navSponsors, static function (array $a, array $b) use ($sponsorOrder): int {
  $posA = array_search($a['name'] ?? '', $sponsorOrder, true);
  $posB = array_search($b['name'] ?? '', $sponsorOrder, true);
  $posA = $posA === false ? PHP_INT_MAX : $posA;
  $posB = $posB === false ? PHP_INT_MAX : $posB;
  return $posA <=> $posB;
});
?>
<nav class="site-nav">
  <!-- Row 1: Two-Section Institutional (Left 40%) & Conference (Right 60%) Header -->
  <div class="container nav-inner">
    <div class="nav-header-grid">

      <!-- LEFT SECTION (~40%): MGM University Logo (Large) + SOET Logo (Medium) -->
      <div class="nav-section nav-section-left">
        <a href="https://mgmu.ac.in" target="_blank" rel="noopener noreferrer" aria-label="MGM University" class="nav-mgm-logo-link">
          <img
            src="<?= asset_v('assets/images/LogoMGM.svg') ?>"
            alt="MGM University"
            class="nav-mgm-logo nav-mgm-logo-default">
          <img
            src="<?= asset_v('assets/images/mgm text logo.svg') ?>"
            alt="MGM University"
            class="nav-mgm-logo-scrolled">
        </a>

        <a href="https://soet.mgmu.ac.in/" target="_blank" rel="noopener noreferrer" aria-label="School of Engineering and Technology, MGM University" class="nav-soet-logo-link">
          <img
            src="<?= asset_v('assets/images/SOET Engineering Technology Logo (1).png') ?>"
            alt="School of Engineering and Technology"
            class="nav-soet-logo">
        </a>
      </div>

      <!-- RIGHT SECTION (~60%): Conference Identity & Collaborating Organisations -->
      <div class="nav-section nav-section-right">
        <!-- Top Level: ICAIESF 2027 Logo + Full Conference Title Below It -->
        <div class="nav-conf-top">
          <button type="button" class="nav-brand" onclick="navigateTo('home')" aria-label="<?= e($config['app_name']) ?> Homepage">
            <img src="<?= asset_v('assets/images/ICAIESF 2027 Geometric Logo.png') ?>" alt="<?= e($config['app_name']) ?>" class="brand-logo-img">
          </button>
          <span class="nav-conf-title">International Conference on<br>Advancing Intelligent Engineering for a Sustainable Future</span>
        </div>

        <!-- Bottom Level: Collaborating Organisations Row -->
        <?php if (!empty($navSponsors)): ?>
          <div class="nav-partners-block">
            <div class="nav-collab-label">In collaboration with</div>
            <div class="nav-partners-row" aria-label="Collaborating Organisations">
              <?php foreach ($navSponsors as $sp):
                if (empty($sp['logo'])) continue;
                $spLogoUrl = asset_v($sp['logo']);
                $spName = $sp['name'] ?? 'Partner';
                $spUrl = $sp['website'] ?? '';
              ?>
                <?php if (!empty($spUrl)): ?>
                  <a href="<?= e($spUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($spName) ?>" class="nav-sponsor-logo-link">
                    <img src="<?= e($spLogoUrl) ?>" alt="<?= e($spName) ?>" class="nav-sponsor-logo">
                  </a>
                <?php else: ?>
                  <span class="nav-sponsor-logo-link">
                    <img src="<?= e($spLogoUrl) ?>" alt="<?= e($spName) ?>" class="nav-sponsor-logo">
                  </span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

    </div>

    <!-- Mobile Hamburger Toggle -->
    <button type="button" id="mobile-menu-btn"
      aria-label="Toggle Navigation Menu"
      aria-expanded="false"
      aria-controls="mobile-drawer"
      class="lg:hidden">
      <span class="icon-menu"><?= render_icon('menu') ?></span>
      <span class="icon-x" style="display: none;"><?= render_icon('x') ?></span>
    </button>

  </div>

  <!-- Row 2: Desktop Navigation Links Bar (Below Logos) -->
  <div class="nav-links-row">
    <div class="container nav-links-bar-inner">
      <a href="https://mgmu.ac.in" target="_blank" rel="noopener noreferrer" aria-label="MGM University" class="nav-scrolled-mgm-link">
        <img
          src="<?= asset_v('assets/images/mgm text logo.svg') ?>"
          alt="MGM University"
          class="nav-scrolled-mgm-logo">
      </a>
      <div class="nav-desktop-links">
        <?php foreach ($navLinks as $link): ?>
          <?php $isActive = (($currentPage ?? 'home') === 'sponsor' && $link['label'] === 'Sponsor') || (($currentPage ?? 'home') === 'terms-and-conditions' && ($link['label'] === 'Terms & Conditions' || $link['label'] === 'Terms and Condition')) || (in_array(($currentPage ?? 'home'), ['abstract-submission', 'paper-submission'], true) && $link['label'] === 'Paper Submission') || (($currentPage ?? 'home') === 'about' && $link['label'] === 'About') || (($currentPage ?? 'home') === 'home' && $link['label'] === 'Home'); ?>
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
        <?php $isActive = (($currentPage ?? 'home') === 'sponsor' && $link['label'] === 'Sponsor') || (($currentPage ?? 'home') === 'terms-and-conditions' && ($link['label'] === 'Terms & Conditions' || $link['label'] === 'Terms and Condition')) || (in_array(($currentPage ?? 'home'), ['abstract-submission', 'paper-submission'], true) && $link['label'] === 'Paper Submission') || (($currentPage ?? 'home') === 'about' && $link['label'] === 'About') || (($currentPage ?? 'home') === 'home' && $link['label'] === 'Home'); ?>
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
