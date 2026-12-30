/**
 * Moon map widget with OpenStreetMap (Leaflet). Leaflet and the tiles are only loaded when a map comes into view.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
(function () {
  'use strict';

  let loading = null;

  function leaflet(url) {
    if (window.L && window.L.map) { return Promise.resolve(window.L); }
    if (!loading) {
      loading = new Promise(function (resolve, reject) {
        // Leaflet is a UMD file. Next to Moodle's RequireJS it has to be asked for as a module.
        if (typeof window.require === 'function' && typeof window.define === 'function' && window.define.amd) {
          window.require([url], resolve, reject);
          return;
        }
        const script = document.createElement('script');
        script.src = url;
        script.onload = function () { resolve(window.L); };
        script.onerror = reject;
        document.head.appendChild(script);
      });
    }
    return loading;
  }

  function popup(marker) {
    const box = document.createElement('div');
    if (marker.title) {
      const title = document.createElement('div');
      title.style.fontWeight = '600';
      title.textContent = marker.title;
      box.appendChild(title);
    }
    const text = document.createElement('div');
    // Cleaned by Moodle (format_text) before it was put into the page.
    text.innerHTML = marker.text;
    box.appendChild(text);
    return box;
  }

  function draw(node, L) {
    const data = JSON.parse(node.dataset.map);
    const map = L.map(node, {
      center: data.markers[0].point,
      zoom: Math.min(19, data.zoom),
      scrollWheelZoom: data.scroll,
      zoomControl: data.controls
    });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
      // The tile server answers only requests that say which site they come from.
      referrerPolicy: 'strict-origin-when-cross-origin'
    }).addTo(map);
    data.markers.forEach(function (marker) {
      const pin = L.marker(marker.point, { title: marker.title, alt: marker.title || node.getAttribute('aria-label') }).addTo(map);
      if (marker.text) { pin.bindPopup(popup(marker)); }
    });
    // A map inside of a tab or an accordion gets its size later.
    if ('ResizeObserver' in window) {
      new ResizeObserver(function () { map.invalidateSize(); }).observe(node);
    }
  }

  function start(node) {
    leaflet(node.dataset.leaflet).then(function (L) { draw(node, L || window.L); }).catch(function () {
      node.moonOsm = false;
    });
  }

  function init(node) {
    if (node.moonOsm) { return; }
    node.moonOsm = true;
    if (!('IntersectionObserver' in window)) { start(node); return; }
    const observer = new IntersectionObserver(function (entries) {
      if (entries.some(function (entry) { return entry.isIntersecting; })) {
        observer.disconnect();
        start(node);
      }
    }, { rootMargin: '200px' });
    observer.observe(node);
  }

  function initAll(scope) {
    (scope || document).querySelectorAll('.as-osm').forEach(init);
  }

  // For content that is added to the page later: MoonOsm.init(el), MoonOsm.initAll(scope).
  window.MoonOsm = { init: init, initAll: initAll };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { initAll(); });
  } else {
    initAll();
  }
})();
