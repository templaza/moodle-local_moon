'use strict';

(function () {
    function init(root) {
        var tabs = Array.prototype.slice.call(root.querySelectorAll('.as-htimeline-tab'));
        var track = root.querySelector('.as-htimeline-track');
        var panels = Array.prototype.slice.call(root.querySelectorAll('.as-htimeline-panel'));
        if (!tabs.length || !track || root.dataset.htlReady) {
            return;
        }
        root.dataset.htlReady = '1';
        var nav = root.querySelector('.as-htimeline-nav');
        var prev = root.querySelector('.as-htimeline-prev');
        var next = root.querySelector('.as-htimeline-next');
        var current = Math.min(Math.max(parseInt(root.dataset.default, 10) || 0, 0), tabs.length - 1);

        function reveal(index, behavior) {
            var item = tabs[index].parentNode;
            if (nav && item) {
                var itemRect = item.getBoundingClientRect();
                var navRect = nav.getBoundingClientRect();
                // Rect-based delta works for both LTR and RTL scroll origins
                nav.scrollTo({left: nav.scrollLeft + itemRect.left + itemRect.width / 2 - navRect.left - navRect.width / 2, behavior: behavior});
            }
        }

        function go(index, focus) {
            index = Math.min(Math.max(index, 0), tabs.length - 1);
            current = index;
            if (prev) {
                prev.disabled = index === 0;
            }
            if (next) {
                next.disabled = index === tabs.length - 1;
            }
            track.style.setProperty('--as-htimeline-index', index);
            tabs.forEach(function (tab, i) {
                var active = i === index;
                tab.classList.toggle('active', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
                tab.tabIndex = active ? 0 : -1;
                if (active && focus) {
                    tab.focus();
                }
            });
            reveal(index, 'smooth');
            panels.forEach(function (panel, i) {
                if (i === index) {
                    panel.removeAttribute('aria-hidden');
                    panel.removeAttribute('inert');
                } else {
                    panel.setAttribute('aria-hidden', 'true');
                    panel.setAttribute('inert', '');
                }
            });
        }

        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () { go(i); });
            tab.addEventListener('keydown', function (e) {
                var step = e.key === 'ArrowRight' ? 1 : (e.key === 'ArrowLeft' ? -1 : 0);
                if (step) {
                    e.preventDefault();
                    go(i + (getComputedStyle(root).direction === 'rtl' ? -step : step), true);
                }
            });
        });
        if (prev) {
            prev.addEventListener('click', function () { go(current - 1); });
        }
        if (next) {
            next.addEventListener('click', function () { go(current + 1); });
        }
        reveal(current, 'auto');
    }

    function initAll() {
        document.querySelectorAll('.as-htimeline').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
