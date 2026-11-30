<?php
/**
 * About Highlight Section (Homepage)
 */
?>
<section id="about" class="section-white sankalp-about" style="padding-top: 6rem; padding-bottom: 6rem; scroll-margin-top: 5rem; overflow: hidden;">
  <div class="container">
    <div class="about-grid">

      <!-- Left Column -->
      <div class="reveal-up" style="text-align: left;">
        <h2 class="font-display font-bold leading-tight" style="font-size: clamp(1.75rem, 3vw, 2.25rem); color: var(--color-text-heading); margin-bottom: 1.25rem;">
          Shaping the Future Through<br>
          <span style="color: var(--color-primary-500);">Innovation &amp; Collaboration</span>
        </h2>
        <span class="heading-underline" style="margin-bottom: 1.5rem;"></span>

        <p style="font-size: 0.9375rem; line-height: 1.6; color: var(--color-text-body); margin-bottom: 2rem;">
          An International Conference organized by the School of Engineering and Technology, MGM University, providing a collaborative global platform for knowledge exchange, research dissemination, and industry-academia synergy in <strong>Intelligent Engineering, Sustainable Automotive Mobility, Industry 5.0, and Clean Energy</strong>.
        </p>

        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
          <button type="button" onclick="goToSection('committee', 'home', 'Committee')" class="btn-primary" style="padding: 0.875rem 1.75rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
            Organizing Committee <?= render_icon('arrow-right') ?>
          </button>
          <a href="index.php?page=about" class="btn-outline-primary" style="padding: 0.875rem 1.5rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; border: 1px solid var(--color-primary-600); color: var(--color-primary-700); background: transparent;">
            About Institution <?= render_icon('arrow-right') ?>
          </a>
        </div>
      </div>

      <!-- Right Column: Campus Architectural Photo -->
      <div class="reveal-up delay-2" style="position: relative; display: flex; align-items: center; justify-content: center;">
        <div class="about-image-card">
          <img src="<?= asset_url('assets/images/AdminBulding.jpeg') ?>" alt="Admin Building MGM University" loading="lazy">
        </div>
      </div>

    </div>
  </div>
</section>
