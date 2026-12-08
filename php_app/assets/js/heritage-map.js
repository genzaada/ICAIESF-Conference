/**
 * ICAIESF 2027 — 2D Interactive City & Heritage Explorer
 * Powered by locally bundled MapLibre GL JS 6.20.0 + offline OpenMapTiles vector tiles.
 */
import * as maplibregl from './vendor/maplibre/maplibre-gl.mjs';

(function () {
  'use strict';

  const shell = document.getElementById('icaiesf-city-explorer');
  const configEl = document.getElementById('hmap-config-json');
  const mapContainer = document.getElementById('hmap-map');
  const viewportEl = document.getElementById('hmap-viewport');
  const loadingEl = document.getElementById('hmap-loading');
  const errorBanner = document.getElementById('hmap-error-banner');
  if (!shell || !configEl || !mapContainer) return;

  const cfg = JSON.parse(configEl.textContent);
  const locations = cfg.locations || [];
  const categories = cfg.categories || [];
  const centerCfg = cfg.center || { lat: 19.8860, lon: 75.3350, zoom: 12.2 };
  const baseUrl = new URL(cfg.baseUrl || './', window.location.href).href;
  if (typeof maplibregl.setWorkerUrl === 'function') {
    maplibregl.setWorkerUrl(`${baseUrl}assets/js/vendor/maplibre/maplibre-gl-worker.mjs`);
  }

  // Sidebar & Control Elements
  const searchInput = document.getElementById('hmap-search');
  const filterPills = shell.querySelectorAll('.hmap-pill');
  const groups = shell.querySelectorAll('.hmap-group');
  const locButtons = shell.querySelectorAll('.hmap-loc-btn');
  const styleBtns = shell.querySelectorAll('.hmap-style-btn:not(.is-disabled)');

  const zoomInBtn = document.getElementById('hmap-zoom-in');
  const zoomOutBtn = document.getElementById('hmap-zoom-out');
  const resetBtn = document.getElementById('hmap-reset-view');
  const locateBtn = document.getElementById('hmap-locate-btn');
  const fullscreenBtn = document.getElementById('hmap-fullscreen-btn');

  // Detail Card Elements
  const detailMedia = document.getElementById('hmap-detail-media');
  const detailImg = document.getElementById('hmap-detail-img');
  const galleryThumbs = document.getElementById('hmap-gallery-thumbs');
  const detailCat = document.getElementById('hmap-detail-cat');
  const detailDist = document.getElementById('hmap-detail-dist');
  const detailTitle = document.getElementById('hmap-detail-title');
  const detailSub = document.getElementById('hmap-detail-sub');
  const detailDesc = document.getElementById('hmap-detail-desc');
  const detailCoords = document.getElementById('hmap-detail-coords');
  const detailDirections = document.getElementById('hmap-detail-directions');

  // State
  let map = null;
  let initialized = false;
  let selectedId = locations[0] ? locations[0].id : null;
  let activeFilter = 'all';
  let searchQuery = '';
  let currentStyle = 'street';
  let userMarker = null;

  const catColorMap = {};
  categories.forEach(c => { catColorMap[c.id] = c.color; });

  // ── MapLibre Style Definitions (100% Local Sources & Glyphs) ───────────────
  function buildMapStyle(mode) {
    const isLight = mode === 'light';
    const bg = isLight ? '#faf9f6' : '#f4f1ea';
    const landuse = isLight ? '#f3f1eb' : '#ebe6dc';
    const parkFill = isLight ? '#e1edd9' : '#d3e5cb';
    const waterFill = isLight ? '#c5dfe6' : '#abd1db';
    const buildingFill = isLight ? '#ece8df' : '#e2ddd2';
    const roadCasing = isLight ? '#e2ddd3' : '#cfc7b8';
    const majorRoad = isLight ? '#ffffff' : '#fff7e6';
    const highwayRoad = isLight ? '#f3e2b3' : '#fbd47c';
    const streetRoad = isLight ? '#ffffff' : '#ffffff';
    const textMain = '#1f2937';
    const textHalo = '#ffffff';

    return {
      version: 8,
      name: isLight ? 'ICAIESF Light Exploration' : 'ICAIESF Street Map',
      glyphs: `${baseUrl}assets/fonts/glyphs/{fontstack}/{range}.pbf`,
      sources: {
        osm: {
          type: 'vector',
          tiles: [`${baseUrl}assets/tiles/{z}/{x}/{y}.pbf`],
          minzoom: 8,
          maxzoom: 14,
          bounds: [75.10, 19.75, 75.78, 20.60],
          attribution: '© OpenStreetMap contributors (ODbL)'
        }
      },
      layers: [
        { id: 'bg', type: 'background', paint: { 'background-color': bg } },
        {
          id: 'landuse-residential',
          type: 'fill',
          source: 'osm',
          'source-layer': 'landuse',
          filter: ['in', 'class', 'residential', 'commercial', 'industrial', 'school', 'university', 'hospital'],
          paint: { 'fill-color': landuse, 'fill-opacity': 0.75 }
        },
        {
          id: 'landcover-wood',
          type: 'fill',
          source: 'osm',
          'source-layer': 'landcover',
          filter: ['in', 'class', 'wood', 'grass', 'wetland'],
          paint: { 'fill-color': parkFill, 'fill-opacity': 0.55 }
        },
        {
          id: 'park-area',
          type: 'fill',
          source: 'osm',
          'source-layer': 'park',
          paint: { 'fill-color': parkFill, 'fill-opacity': 0.85 }
        },
        {
          id: 'water-area',
          type: 'fill',
          source: 'osm',
          'source-layer': 'water',
          paint: { 'fill-color': waterFill }
        },
        {
          id: 'waterway-line',
          type: 'line',
          source: 'osm',
          'source-layer': 'waterway',
          paint: { 'line-color': waterFill, 'line-width': ['interpolate', ['linear'], ['zoom'], 10, 1, 15, 4] }
        },
        {
          id: 'building-footprint',
          type: 'fill',
          source: 'osm',
          'source-layer': 'building',
          minzoom: 13.5,
          paint: {
            'fill-color': buildingFill,
            'fill-opacity': isLight ? 0.45 : 0.8,
            'fill-outline-color': isLight ? '#ded9ce' : '#d2cbbd'
          }
        },
        {
          id: 'aeroway-runway',
          type: 'line',
          source: 'osm',
          'source-layer': 'aeroway',
          filter: ['==', 'class', 'runway'],
          paint: { 'line-color': '#cbd5e1', 'line-width': ['interpolate', ['linear'], ['zoom'], 11, 3, 15, 16] }
        },
        // Minor & Residential Streets
        {
          id: 'road-minor-casing',
          type: 'line',
          source: 'osm',
          'source-layer': 'transportation',
          minzoom: 12.2,
          filter: ['in', 'class', 'minor', 'service', 'track'],
          layout: { 'line-cap': 'round', 'line-join': 'round' },
          paint: {
            'line-color': roadCasing,
            'line-width': ['interpolate', ['linear'], ['zoom'], 12, 1.2, 16, 7]
          }
        },
        {
          id: 'road-minor',
          type: 'line',
          source: 'osm',
          'source-layer': 'transportation',
          minzoom: 12.2,
          filter: ['in', 'class', 'minor', 'service'],
          layout: { 'line-cap': 'round', 'line-join': 'round' },
          paint: {
            'line-color': streetRoad,
            'line-width': ['interpolate', ['linear'], ['zoom'], 12, 0.7, 16, 5]
          }
        },
        // Secondary & Tertiary Roads
        {
          id: 'road-secondary-casing',
          type: 'line',
          source: 'osm',
          'source-layer': 'transportation',
          filter: ['in', 'class', 'secondary', 'tertiary'],
          layout: { 'line-cap': 'round', 'line-join': 'round' },
          paint: {
            'line-color': roadCasing,
            'line-width': ['interpolate', ['linear'], ['zoom'], 10, 1.5, 16, 10]
          }
        },
        {
          id: 'road-secondary',
          type: 'line',
          source: 'osm',
          'source-layer': 'transportation',
          filter: ['in', 'class', 'secondary', 'tertiary'],
          layout: { 'line-cap': 'round', 'line-join': 'round' },
          paint: {
            'line-color': majorRoad,
            'line-width': ['interpolate', ['linear'], ['zoom'], 10, 0.8, 16, 7.5]
          }
        },
        // Trunk & Primary Highways
        {
          id: 'road-primary-casing',
          type: 'line',
          source: 'osm',
          'source-layer': 'transportation',
          filter: ['in', 'class', 'motorway', 'trunk', 'primary'],
          layout: { 'line-cap': 'round', 'line-join': 'round' },
          paint: {
            'line-color': '#bfa97e',
            'line-width': ['interpolate', ['linear'], ['zoom'], 8, 1.5, 16, 13]
          }
        },
        {
          id: 'road-primary',
          type: 'line',
          source: 'osm',
          'source-layer': 'transportation',
          filter: ['in', 'class', 'motorway', 'trunk', 'primary'],
          layout: { 'line-cap': 'round', 'line-join': 'round' },
          paint: {
            'line-color': highwayRoad,
            'line-width': ['interpolate', ['linear'], ['zoom'], 8, 1.0, 16, 10]
          }
        },
        // Rail
        {
          id: 'railway',
          type: 'line',
          source: 'osm',
          'source-layer': 'transportation',
          filter: ['==', 'class', 'rail'],
          paint: {
            'line-color': '#94a3b8',
            'line-width': 1.5,
            'line-dasharray': [3, 3]
          }
        },
        // Street Name Labels
        {
          id: 'road-labels',
          type: 'symbol',
          source: 'osm',
          'source-layer': 'transportation_name',
          minzoom: 13.0,
          layout: {
            'symbol-placement': 'line',
            'text-field': ['coalesce', ['get', 'name:en'], ['get', 'name']],
            'text-font': ['Noto Sans Regular'],
            'text-size': ['interpolate', ['linear'], ['zoom'], 13, 10, 16, 12],
            'text-max-angle': 30
          },
          paint: {
            'text-color': '#374151',
            'text-halo-color': textHalo,
            'text-halo-width': 1.5
          }
        },
        // Locality & Neighbourhood Labels
        {
          id: 'place-neighbourhoods',
          type: 'symbol',
          source: 'osm',
          'source-layer': 'place',
          minzoom: 11.8,
          filter: ['in', 'class', 'suburb', 'neighbourhood', 'quarter', 'village'],
          layout: {
            'text-field': ['coalesce', ['get', 'name:en'], ['get', 'name']],
            'text-font': ['Noto Sans Regular'],
            'text-size': ['interpolate', ['linear'], ['zoom'], 12, 10.5, 15, 13],
            'text-transform': 'uppercase',
            'text-letter-spacing': 0.06
          },
          paint: {
            'text-color': '#4b5563',
            'text-halo-color': textHalo,
            'text-halo-width': 1.8
          }
        },
        // City / Town Labels
        {
          id: 'place-cities',
          type: 'symbol',
          source: 'osm',
          'source-layer': 'place',
          filter: ['in', 'class', 'city', 'town'],
          layout: {
            'text-field': ['coalesce', ['get', 'name:en'], ['get', 'name']],
            'text-font': ['Noto Sans Bold'],
            'text-size': ['interpolate', ['linear'], ['zoom'], 8, 12, 13, 16]
          },
          paint: {
            'text-color': textMain,
            'text-halo-color': textHalo,
            'text-halo-width': 2
          }
        }
      ]
    };
  }

  // ── GeoJSON FeatureCollection Builder for Locations ────────────────────────
  function buildLocationsGeoJson() {
    const q = searchQuery.trim().toLowerCase();
    const filtered = locations.filter(loc => {
      const matchCat = activeFilter === 'all' || loc.category === activeFilter;
      const matchQ = !q || loc.name.toLowerCase().includes(q) || (loc.subtitle || '').toLowerCase().includes(q);
      return matchCat && matchQ;
    });

    return {
      type: 'FeatureCollection',
      features: filtered.map(loc => ({
        type: 'Feature',
        geometry: { type: 'Point', coordinates: [loc.lon, loc.lat] },
        properties: {
          id: loc.id,
          name: loc.name,
          category: loc.category,
          color: catColorMap[loc.category] || '#0E5A56',
          isSelected: loc.id === selectedId ? 1 : 0
        }
      }))
    };
  }

  function addLocationLayers() {
    if (!map) return;

    if (!map.getSource('locations-src')) {
      map.addSource('locations-src', {
        type: 'geojson',
        data: buildLocationsGeoJson(),
        cluster: true,
        clusterMaxZoom: 11.8,
        clusterRadius: 40
      });
    }

    // Cluster Circles
    if (!map.getLayer('location-clusters')) {
      map.addLayer({
        id: 'location-clusters',
        type: 'circle',
        source: 'locations-src',
        filter: ['has', 'point_count'],
        paint: {
          'circle-color': '#0A4A47',
          'circle-radius': ['step', ['get', 'point_count'], 15, 6, 19, 12, 23],
          'circle-stroke-width': 2,
          'circle-stroke-color': '#ffffff'
        }
      });

      map.addLayer({
        id: 'location-cluster-count',
        type: 'symbol',
        source: 'locations-src',
        filter: ['has', 'point_count'],
        layout: {
          'text-field': ['get', 'point_count_abbreviated'],
          'text-font': ['Noto Sans Bold'],
          'text-size': 12
        },
        paint: { 'text-color': '#ffffff' }
      });
    }

    // Individual Category Markers
    if (!map.getLayer('location-points')) {
      map.addLayer({
        id: 'location-points',
        type: 'circle',
        source: 'locations-src',
        filter: ['!', ['has', 'point_count']],
        paint: {
          'circle-color': ['get', 'color'],
          'circle-radius': ['case', ['==', ['get', 'isSelected'], 1], 9, 6.5],
          'circle-stroke-width': ['case', ['==', ['get', 'isSelected'], 1], 3, 2],
          'circle-stroke-color': ['case', ['==', ['get', 'isSelected'], 1], '#F2B705', '#ffffff']
        }
      });

      map.addLayer({
        id: 'location-labels',
        type: 'symbol',
        source: 'locations-src',
        filter: ['!', ['has', 'point_count']],
        minzoom: 11.6,
        layout: {
          'text-field': ['get', 'name'],
          'text-font': ['Noto Sans Bold'],
          'text-size': 11.5,
          'text-offset': [0, 1.3],
          'text-anchor': 'top',
          'text-max-width': 12
        },
        paint: {
          'text-color': '#111827',
          'text-halo-color': '#ffffff',
          'text-halo-width': 1.8
        }
      });
    }
  }

  function refreshLocationSource() {
    if (!map) return;
    const src = map.getSource('locations-src');
    if (src) src.setData(buildLocationsGeoJson());
  }

  // ── Detail Card & Gallery Updater ──────────────────────────────────────────
  function updateDetailCard(loc) {
    if (!loc) return;
    selectedId = loc.id;

    const imgs = Array.isArray(loc.images) ? loc.images : [];
    if (imgs.length > 0) {
      detailMedia.style.display = 'block';
      detailImg.src = baseUrl + encodeURI(imgs[0]);
      detailImg.alt = loc.name;

      if (imgs.length > 1) {
        galleryThumbs.style.display = 'flex';
        galleryThumbs.innerHTML = '';
        imgs.forEach((imgPath, idx) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'hmap-gallery-thumb' + (idx === 0 ? ' is-active' : '');
          btn.innerHTML = `<img src="${baseUrl + encodeURI(imgPath)}" alt="${loc.name} photo ${idx + 1}" loading="lazy">`;
          btn.addEventListener('click', () => {
            detailImg.src = baseUrl + encodeURI(imgPath);
            galleryThumbs.querySelectorAll('.hmap-gallery-thumb').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
          });
          galleryThumbs.appendChild(btn);
        });
      } else {
        galleryThumbs.style.display = 'none';
      }
    } else {
      detailMedia.style.display = 'none';
    }

    detailCat.textContent = loc.category_label || loc.category;
    detailDist.textContent = loc.distance_note || '';
    detailTitle.textContent = loc.name;
    detailSub.textContent = loc.subtitle || '';
    detailDesc.textContent = loc.description || '';
    detailCoords.textContent = `${Number(loc.lat).toFixed(5)}° N, ${Number(loc.lon).toFixed(5)}° E`;
    detailDirections.href = `https://maps.google.com/?q=${encodeURIComponent(loc.lat + ',' + loc.lon)}`;

    locButtons.forEach(btn => btn.classList.toggle('is-selected', btn.dataset.locId === selectedId));
    refreshLocationSource();
  }

  function selectLocation(locId, fly = true) {
    const loc = locations.find(l => l.id === locId);
    if (!loc) return;
    updateDetailCard(loc);

    // Ensure parent <details> group is open
    const btn = shell.querySelector(`.hmap-loc-btn[data-loc-id="${locId}"]`);
    if (btn) {
      const grp = btn.closest('.hmap-group');
      if (grp) grp.open = true;
    }

    if (fly && map) {
      map.flyTo({
        center: [loc.lon, loc.lat],
        zoom: loc.zoom || 15.0,
        speed: 1.3,
        essential: true
      });
    }
  }

  // ── Filter & Search ────────────────────────────────────────────────────────
  function applySidebarFilter() {
    const q = searchQuery.trim().toLowerCase();
    groups.forEach(grp => {
      const cat = grp.dataset.groupCat;
      const catOk = activeFilter === 'all' || cat === activeFilter;
      let visibleCount = 0;

      grp.querySelectorAll('.hmap-loc-btn').forEach(btn => {
        const loc = locations.find(l => l.id === btn.dataset.locId);
        if (!loc) return;
        const matchQ = !q || loc.name.toLowerCase().includes(q) || (loc.subtitle || '').toLowerCase().includes(q) || (loc.description || '').toLowerCase().includes(q);
        const show = catOk && matchQ;
        btn.classList.toggle('is-hidden', !show);
        if (show) visibleCount++;
      });

      grp.classList.toggle('is-hidden', visibleCount === 0);
      if (q && visibleCount > 0) grp.open = true;
    });

    refreshLocationSource();
  }

  // ── Map Initialization (Lazy-Loaded via IntersectionObserver) ──────────────
  function initMap() {
    if (initialized) return;
    initialized = true;

    try {
      map = new maplibregl.Map({
        container: mapContainer,
        style: buildMapStyle(currentStyle),
        center: [centerCfg.lon, centerCfg.lat],
        zoom: centerCfg.zoom || 12.2,
        minZoom: 8,
        maxZoom: 18,
        maxBounds: [[74.95, 19.65], [75.90, 20.72]],
        cooperativeGestures: true,
        attributionControl: false
      });
    } catch (err) {
      if (loadingEl) loadingEl.classList.add('is-hidden');
      if (errorBanner) {
        errorBanner.textContent = 'WebGL map initialization failed on this device. Use the directory sidebar to browse locations.';
        errorBanner.style.display = 'block';
      }
      return;
    }

    map.on('load', () => {
      addLocationLayers();
      if (loadingEl) loadingEl.classList.add('is-hidden');
    });

    map.on('style.load', () => {
      addLocationLayers();
      refreshLocationSource();
    });

    // Click cluster to zoom in
    map.on('click', 'location-clusters', async (e) => {
      const features = map.queryRenderedFeatures(e.point, { layers: ['location-clusters'] });
      if (!features.length) return;
      const clusterId = features[0].properties.cluster_id;
      const zoom = await map.getSource('locations-src').getClusterExpansionZoom(clusterId);
      map.easeTo({ center: features[0].geometry.coordinates, zoom });
    });

    // Click marker to select & fly
    map.on('click', 'location-points', (e) => {
      if (!e.features || !e.features.length) return;
      selectLocation(e.features[0].properties.id, true);
    });

    ['location-clusters', 'location-points'].forEach(layerId => {
      map.on('mouseenter', layerId, () => { map.getCanvas().style.cursor = 'pointer'; });
      map.on('mouseleave', layerId, () => { map.getCanvas().style.cursor = ''; });
    });

    map.on('error', (e) => {
      if (e && e.error && e.error.status && e.error.status >= 500) {
        if (errorBanner) {
          errorBanner.textContent = 'Map tile loading interrupted. Sidebar directory remains fully functional.';
          errorBanner.style.display = 'block';
        }
      }
    });
  }

  // ── UI Event Bindings ──────────────────────────────────────────────────────
  locButtons.forEach(btn => {
    btn.addEventListener('click', () => selectLocation(btn.dataset.locId, true));
  });

  filterPills.forEach(pill => {
    pill.addEventListener('click', () => {
      filterPills.forEach(p => {
        p.classList.remove('is-active');
        p.setAttribute('aria-selected', 'false');
      });
      pill.classList.add('is-active');
      pill.setAttribute('aria-selected', 'true');
      activeFilter = pill.dataset.filter;
      applySidebarFilter();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      searchQuery = searchInput.value;
      applySidebarFilter();
    });
  }

  styleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const nextStyle = btn.dataset.style;
      if (!nextStyle || nextStyle === currentStyle || !map) return;
      currentStyle = nextStyle;
      styleBtns.forEach(b => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      map.setStyle(buildMapStyle(currentStyle));
    });
  });

  if (zoomInBtn) zoomInBtn.addEventListener('click', () => { if (map) map.zoomIn({ duration: 250 }); });
  if (zoomOutBtn) zoomOutBtn.addEventListener('click', () => { if (map) map.zoomOut({ duration: 250 }); });
  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      if (map) map.flyTo({ center: [centerCfg.lon, centerCfg.lat], zoom: centerCfg.zoom || 12.2, speed: 1.4 });
    });
  }

  if (fullscreenBtn) {
    fullscreenBtn.addEventListener('click', () => {
      if (!document.fullscreenElement) {
        (viewportEl.requestFullscreen ? viewportEl : shell).requestFullscreen().catch(() => {});
      } else {
        document.exitFullscreen().catch(() => {});
      }
    });
  }

  if (locateBtn) {
    locateBtn.addEventListener('click', () => {
      if (!navigator.geolocation || !map) return;
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          const coords = [pos.coords.longitude, pos.coords.latitude];
          if (!userMarker) {
            userMarker = new maplibregl.Marker({ color: '#0E5A56' }).setLngLat(coords).addTo(map);
          } else {
            userMarker.setLngLat(coords);
          }
          map.flyTo({ center: coords, zoom: 14.5 });
        },
        () => {
          if (errorBanner) {
            errorBanner.textContent = 'Location permission was denied or unavailable.';
            errorBanner.style.display = 'block';
            setTimeout(() => { errorBanner.style.display = 'none'; }, 3500);
          }
        },
        { enableHighAccuracy: false, timeout: 6000 }
      );
    });
  }

  // Initialize default detail card immediately
  if (locations[0]) updateDetailCard(locations[0]);

  // Lazy-load MapLibre when #venue approaches viewport
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      if (entries.some(en => en.isIntersecting)) {
        io.disconnect();
        initMap();
      }
    }, { rootMargin: '350px 0px' });
    io.observe(shell);
  } else {
    initMap();
  }
})();
