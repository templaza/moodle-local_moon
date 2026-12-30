/**
 * Astroid Pro - Hotspot widget
 */
(function () {
    'use strict';

    if (window.__asHotspot) {
        return;
    }
    window.__asHotspot = true;

    function toggle(marker, open) {
        var card = document.getElementById(marker.getAttribute('aria-controls'));
        marker.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (card) {
            card.hidden = !open;
        }
    }

    function closeAll(except) {
        document.querySelectorAll('.as-hs-marker[aria-expanded="true"]').forEach(function (marker) {
            if (marker !== except) {
                toggle(marker, false);
            }
        });
    }

    document.addEventListener('click', function (event) {
        var marker = event.target.closest('.as-hs-marker');
        if (marker) {
            closeAll(marker);
            toggle(marker, marker.getAttribute('aria-expanded') !== 'true');
            return;
        }
        var close = event.target.closest('.as-hs-close');
        if (close) {
            marker = close.closest('.as-hotspot').querySelector('.as-hs-marker[aria-expanded="true"]');
            closeAll();
            if (marker) {
                marker.focus();
            }
            return;
        }
        if (!event.target.closest('.as-hs-card')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        var marker = document.querySelector('.as-hs-marker[aria-expanded="true"]');
        if (marker) {
            closeAll();
            marker.focus();
        }
    });
})();
