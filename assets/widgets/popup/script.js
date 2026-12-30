/**
 * Astroid Pro - Popup widget
 */
(function () {
    'use strict';

    if (window.__asPopup) {
        return;
    }
    window.__asPopup = true;

    var DAY = 86400000;

    function store(config) {
        return config.repeat === 'session' ? window.sessionStorage : window.localStorage;
    }

    // Storage can be blocked by the browser: the popup is then shown on every page.
    function seen(popup, config) {
        if (config.repeat === 'always') {
            return false;
        }
        try {
            var time = parseInt(store(config).getItem('as-popup-' + popup.id), 10);
            return time > 0 && (config.repeat === 'session' || Date.now() - time < config.days * DAY);
        } catch (error) {
            return false;
        }
    }

    function remember(popup, config) {
        try {
            store(config).setItem('as-popup-' + popup.id, String(Date.now()));
        } catch (error) {
            // As above.
        }
    }

    function show(popup) {
        var config = JSON.parse(popup.dataset.asPopupConfig);
        if (popup.open) {
            return;
        }
        if (config.modal) {
            popup.showModal();
        } else {
            popup.show();
        }
        // Sliders and maps in the popup had no size until now.
        window.dispatchEvent(new Event('resize'));
    }

    function find(name) {
        var popup = name ? document.getElementById(name) : null;
        return popup && popup.matches('dialog.as-popup') ? popup : null;
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-as-popup], a[href*="#"]');
        if (trigger) {
            var name = trigger.dataset.asPopup;
            // Any link to "#name" on this page opens the popup.
            if (!name && trigger.hash && trigger.pathname === window.location.pathname && trigger.host === window.location.host) {
                name = trigger.hash.slice(1);
            }
            var popup = find(name);
            if (popup) {
                event.preventDefault();
                show(popup);
                return;
            }
        }
        if (event.target.closest('.as-popup-close')) {
            var parent = event.target.closest('dialog');
            if (parent) {
                parent.close();
            }
            return;
        }
        // A click on the backdrop has the dialog itself as its target, outside of its box.
        if (event.target.matches('dialog.as-popup')) {
            var box = event.target.getBoundingClientRect();
            if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) {
                event.target.close();
            }
        }
    });

    document.addEventListener('keydown', function (event) {
        // The browser closes a modal dialog with Escape, but not the others.
        if (event.key === 'Escape' && !document.querySelector('dialog:modal')) {
            document.querySelectorAll('dialog.as-popup[open]').forEach(function (popup) {
                popup.close();
            });
        }
    });

    function watch(popup) {
        var config = JSON.parse(popup.dataset.asPopupConfig);
        var now = Date.now() / 1000;
        if (config.open === 'click' || (config.from && now < config.from) || (config.until && now > config.until) || seen(popup, config)) {
            return;
        }
        var done = false;
        function fire() {
            // One popup at a time, and none over another dialog.
            if (done || document.querySelector('dialog[open], .modal.show')) {
                return;
            }
            done = true;
            window.removeEventListener('scroll', scrolled);
            document.removeEventListener('mouseout', left);
            remember(popup, config);
            show(popup);
        }
        function scrolled() {
            var room = document.documentElement.scrollHeight - window.innerHeight;
            if (room > 0 && window.scrollY / room * 100 >= config.scroll) {
                fire();
            }
        }
        function left(event) {
            if (!event.relatedTarget && event.clientY <= 0) {
                fire();
            }
        }
        if (config.open === 'time') {
            window.setTimeout(fire, config.delay * 1000);
        } else if (config.open === 'scroll') {
            window.addEventListener('scroll', scrolled, { passive: true });
        } else if (config.open === 'exit') {
            document.addEventListener('mouseout', left);
        }
    }

    document.querySelectorAll('dialog.as-popup').forEach(watch);

    // A link from another page, such as /contact#offer.
    var linked = null;
    try {
        linked = find(decodeURIComponent(window.location.hash.slice(1)));
    } catch (error) {
        // Not a name.
    }
    if (linked) {
        show(linked);
    }
})();
