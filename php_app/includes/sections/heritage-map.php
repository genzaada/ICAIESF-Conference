<?php
/**
 * ICAIESF 2027 — 2D Interactive City & Heritage Explorer
 * Powered by locally bundled MapLibre GL JS + OpenMapTiles offline vector tiles.
 * Preserves #venue anchor and conference venue information.
 */
$config = $config ?? require __DIR__ . '/../../config/app.php';
$mapData = require __DIR__ . '/../../config/map_locations.php';
$locations = $mapData['locations'];
$categories = $mapData['categories'];
$defaultLoc = $locations[0];

// Group locations by category for the expandable sidebar directory
$grouped = [];
foreach ($categories as $cat) {
    $grouped[$cat['id']] = [
        'meta' => $cat,
        'items' => array_values(array_filter($locations, fn($l) => $l['category'] === $cat['id']))
    ];
}
?>
<section id="venue" class="section-white sankalp-hmap">
  <div class="container">

    <!-- Section Heading -->
    <div class="hmap-header reveal-up">
      <p class="hmap-eyebrow">Conference Location &amp; City Explorer</p>
      <h2 class="hmap-title">Chhatrapati Sambhajinagar</h2>
      <div class="hmap-divider"></div>
      <p class="hmap-subtitle">
        Navigate from the city overview down to streets, neighbourhoods, MGM University, heritage monuments, nature parks, and transit hubs across Chhatrapati Sambhajinagar.
      </p>
    </div>

    <!-- Main Explorer Shell -->
    <div class="hmap-shell" id="icaiesf-city-explorer">

      <!-- Left Sidebar: Search, Category Filters, Directory & Selected Details -->
      <aside class="hmap-sidebar" aria-label="City Explorer Directory and Location Details">

        <!-- Host Venue Summary Strip -->
        <div class="hmap-venue-strip">
          <div class="hmap-venue-strip-top">
            <span class="hmap-venue-kicker">Proposed Conference Venue</span>
            <span class="hmap-venue-date"><?= e($config['app_dates']) ?></span>
          </div>
          <p class="hmap-venue-name">School of Engineering &amp; Technology (SOET), MGM University</p>
          <p class="hmap-venue-note">N-6, CIDCO, Chhatrapati Sambhajinagar &ndash; 431003, Maharashtra</p>
        </div>

        <!-- Search & Category Filter Pills -->
        <div class="hmap-sidebar-controls">
          <div class="hmap-search-box">
            <svg class="hmap-search-ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="search" id="hmap-search" class="hmap-search-input" placeholder="Search streets, landmarks, hotels..." aria-label="Search locations">
          </div>

          <div class="hmap-filter-pills" role="tablist" aria-label="Filter by category">
            <button type="button" role="tab" aria-selected="true" class="hmap-pill is-active" data-filter="all">All (<?= count($locations) ?>)</button>
            <?php foreach ($categories as $cat): ?>
              <button type="button" role="tab" aria-selected="false" class="hmap-pill" data-filter="<?= e($cat['id']) ?>">
                <span class="hmap-pill-dot" style="background: <?= e($cat['color']) ?>;"></span>
                <?= e($cat['label']) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Scrollable Content: Selected Detail Card + Expandable Category Directory -->
        <div class="hmap-sidebar-scroll">

          <!-- Selected Location Details & Local Photo Gallery -->
          <div class="hmap-detail-card" id="hmap-detail-card">
            <div class="hmap-detail-media" id="hmap-detail-media" style="display:none;">
              <img id="hmap-detail-img" src="" alt="" loading="lazy">
              <div class="hmap-gallery-thumbs" id="hmap-gallery-thumbs" style="display:none;"></div>
            </div>
            <div class="hmap-detail-body">
              <div class="hmap-detail-top-meta">
                <span class="hmap-detail-cat" id="hmap-detail-cat"><?= e($defaultLoc['category_label']) ?></span>
                <span class="hmap-detail-dist" id="hmap-detail-dist"><?= e($defaultLoc['distance_note']) ?></span>
              </div>
              <h3 class="hmap-detail-title" id="hmap-detail-title"><?= e($defaultLoc['name']) ?></h3>
              <p class="hmap-detail-sub" id="hmap-detail-sub"><?= e($defaultLoc['subtitle']) ?></p>
              <p class="hmap-detail-desc" id="hmap-detail-desc"><?= e($defaultLoc['description']) ?></p>
              <div class="hmap-detail-footer">
                <span class="hmap-detail-coords" id="hmap-detail-coords"><?= number_format($defaultLoc['lat'], 5) ?>° N, <?= number_format($defaultLoc['lon'], 5) ?>° E</span>
                <a id="hmap-detail-directions" class="hmap-directions-link"
                   href="https://maps.google.com/?q=<?= urlencode($defaultLoc['lat'] . ',' . $defaultLoc['lon']) ?>"
                   target="_blank" rel="noopener noreferrer">
                  Directions &rarr;
                </a>
              </div>
            </div>
          </div>

          <!-- Expandable Category Groups -->
          <div class="hmap-groups" id="hmap-groups">
            <?php foreach ($grouped as $catId => $group): ?>
              <details class="hmap-group" data-group-cat="<?= e($catId) ?>" <?= in_array($catId, ['university', 'heritage'], true) ? 'open' : '' ?>>
                <summary class="hmap-group-summary">
                  <span class="hmap-group-title">
                    <span class="hmap-pill-dot" style="background: <?= e($group['meta']['color']) ?>;"></span>
                    <?= e($group['meta']['label']) ?>
                  </span>
                  <span class="hmap-group-count"><?= count($group['items']) ?></span>
                </summary>
                <div class="hmap-group-list">
                  <?php foreach ($group['items'] as $loc): ?>
                    <button type="button"
                            class="hmap-loc-btn <?= $loc['id'] === $defaultLoc['id'] ? 'is-selected' : '' ?>"
                            data-loc-id="<?= e($loc['id']) ?>"
                            data-category="<?= e($loc['category']) ?>">
                      <span class="hmap-loc-name"><?= e($loc['name']) ?></span>
                      <span class="hmap-loc-dist"><?= e($loc['distance_note']) ?></span>
                    </button>
                  <?php endforeach; ?>
                </div>
              </details>
            <?php endforeach; ?>
          </div>

        </div>
      </aside>

      <!-- Right: Main Interactive 2D MapLibre Viewport -->
      <div class="hmap-viewport" id="hmap-viewport">
        <div class="hmap-loading" id="hmap-loading">
          <div class="hmap-spinner" aria-hidden="true"></div>
          <span>Initializing 2D city map&hellip;</span>
        </div>

        <div id="hmap-map" class="hmap-map-canvas" aria-label="Interactive 2D map of Chhatrapati Sambhajinagar"></div>

        <!-- Map Style Selector (Top Left) -->
        <div class="hmap-style-bar" role="group" aria-label="Map style selector">
          <button type="button" class="hmap-style-btn is-active" data-style="street">Street Map</button>
          <button type="button" class="hmap-style-btn" data-style="light">Light Exploration</button>
          <button type="button" class="hmap-style-btn is-disabled" data-style="satellite" disabled aria-disabled="true"
                  title="Disabled: no locally licensed high-resolution satellite imagery is bundled for offline hosting.">
            Satellite <span class="hmap-disabled-tag">Unavailable Offline</span>
          </button>
        </div>

        <!-- Map Controls (Top Right) -->
        <div class="hmap-controls-bar" role="group" aria-label="Map navigation controls">
          <button type="button" class="hmap-ctrl-btn" id="hmap-zoom-in" title="Zoom in" aria-label="Zoom in">+</button>
          <button type="button" class="hmap-ctrl-btn" id="hmap-zoom-out" title="Zoom out" aria-label="Zoom out">&minus;</button>
          <button type="button" class="hmap-ctrl-btn" id="hmap-reset-view" title="Reset city overview" aria-label="Reset city overview">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
          </button>
          <button type="button" class="hmap-ctrl-btn" id="hmap-locate-btn" title="Locate me (requires browser permission)" aria-label="Locate user">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
          </button>
          <button type="button" class="hmap-ctrl-btn" id="hmap-fullscreen-btn" title="Toggle fullscreen" aria-label="Toggle fullscreen">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
          </button>
        </div>

        <!-- Tile / Error Status Notice (Only shown if local tiles fail) -->
        <div class="hmap-error-banner" id="hmap-error-banner" style="display:none;" role="status"></div>

        <!-- Attribution Footer -->
        <div class="hmap-map-attribution">
          <span><?= e($mapData['attribution']) ?> • Offline Vector Tiles (z8–z14)</span>
        </div>
      </div>

    </div>
  </div>

  <script type="application/json" id="hmap-config-json">
    <?= json_encode([
        'center' => $mapData['map_center'],
        'baseUrl' => asset_url(''),
        'categories' => $categories,
        'locations' => $locations
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
</section>
