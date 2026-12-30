/**
 * Astroid Pro - Events widget
 *
 * The server leaves past events out. This does it again for a page that comes from a cache.
 */
(function () {
    'use strict';

    document.querySelectorAll('[data-as-events]').forEach(function (root) {
        var month = null;
        var shown = 0;
        var used = false;

        function closeMonth() {
            if (month) {
                month.hidden = !used;
            }
        }

        Array.prototype.forEach.call(root.children, function (child) {
            if (child.classList.contains('as-ev-month')) {
                closeMonth();
                month = child;
                used = false;
            } else if (child.classList.contains('as-ev-item')) {
                child.hidden = Number(child.dataset.end) * 1000 < Date.now();
                if (!child.hidden) {
                    used = true;
                    shown++;
                }
            }
        });
        closeMonth();
        root.querySelector('.as-ev-empty').hidden = shown > 0;
    });
})();
