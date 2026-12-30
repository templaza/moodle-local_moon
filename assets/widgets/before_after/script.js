/**
 * Astroid Pro - Before / After widget
 */
(function () {
    'use strict';

    if (window.__asBeforeAfter) {
        return;
    }
    window.__asBeforeAfter = true;

    document.addEventListener('input', function (event) {
        if (event.target.classList.contains('as-ba-range')) {
            event.target.parentNode.style.setProperty('--as-ba-pos', event.target.value + '%');
        }
    });
})();
