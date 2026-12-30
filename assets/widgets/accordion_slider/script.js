/**
 * Astroid Pro - Accordion Slider widget
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function pad(number) {
        return number < 10 ? '0' + number : String(number);
    }

    function init(root) {
        if (root.asAcsReady) {
            return;
        }
        root.asAcsReady = true;

        var viewport = root.querySelector('.as-acs-viewport');
        var track = root.querySelector('.as-acs-track');
        var panels = Array.prototype.slice.call(track.children);
        var total = panels.length;
        if (!viewport || !total) {
            return;
        }

        var visible = Math.max(1, Math.min(total, parseInt(root.getAttribute('data-as-acs-visible'), 10) || 3));
        var trigger = root.getAttribute('data-as-acs-trigger') === 'hover' ? 'hover' : 'click';
        var delay = reduceMotion ? 0 : parseInt(root.getAttribute('data-as-acs-autoplay'), 10) || 0;
        var prev = root.querySelector('.as-acs-prev');
        var next = root.querySelector('.as-acs-next');
        var current = root.querySelector('.as-acs-current');
        var rtl = getComputedStyle(root).direction === 'rtl';
        var first = parseInt(track.style.getPropertyValue('--as-acs-first'), 10) || 0;
        var active = -1;
        var last = 0;
        var timer = null;
        var hoverTimer = null;
        var paused = false;

        panels.forEach(function (panel, index) {
            if (panel.classList.contains('is-active') && active < 0) {
                active = index;
            }
        });
        last = Math.max(0, active);

        function isStacked() {
            return getComputedStyle(track).flexDirection === 'column';
        }

        function toggleOf(panel) {
            return panel.querySelector('.as-acs-toggle');
        }

        // index = -1 closes every panel (stacked layout only).
        function setActive(index) {
            if (index >= total) {
                index = total - 1;
            }
            active = index;
            if (index >= 0) {
                last = index;
                if (index < first) {
                    first = index;
                } else if (index > first + visible - 1) {
                    first = index - visible + 1;
                }
                first = Math.max(0, Math.min(first, total - visible));
                track.style.setProperty('--as-acs-first', first);
            }
            panels.forEach(function (panel, i) {
                var open = i === index;
                var toggle = toggleOf(panel);
                var body = panel.querySelector('.as-acs-body');
                panel.classList.toggle('is-active', open);
                if (toggle) {
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
                if (body) {
                    body.inert = !open;
                }
            });
            if (current) {
                current.textContent = pad(last + 1);
            }
            if (prev) {
                prev.disabled = last <= 0;
            }
            if (next) {
                next.disabled = last >= total - 1;
            }
        }

        function step(direction, wrap) {
            var index = last + direction;
            if (index < 0 || index >= total) {
                if (!wrap) {
                    return;
                }
                index = index < 0 ? total - 1 : 0;
            }
            setActive(index);
        }

        function stop() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function play() {
            stop();
            if (delay > 0 && total > 1 && !paused && !document.hidden) {
                timer = setInterval(function () {
                    step(1, true);
                }, delay);
            }
        }

        panels.forEach(function (panel, index) {
            var toggle = toggleOf(panel);

            panel.addEventListener('click', function (event) {
                if (index !== active) {
                    setActive(index);
                    play();
                } else if (toggle && toggle.contains(event.target) && isStacked()) {
                    setActive(-1);
                    stop();
                }
            });

            if (trigger === 'hover') {
                panel.addEventListener('pointerenter', function (event) {
                    if (event.pointerType !== 'mouse' || isStacked()) {
                        return;
                    }
                    clearTimeout(hoverTimer);
                    hoverTimer = setTimeout(function () {
                        if (index !== active) {
                            setActive(index);
                        }
                    }, 90);
                });
                panel.addEventListener('pointerleave', function () {
                    clearTimeout(hoverTimer);
                });
            }

            if (!toggle) {
                return;
            }

            // Keyboard focus opens the panel, so a focused panel is never off screen.
            toggle.addEventListener('focus', function () {
                var visibleFocus = true;
                try {
                    visibleFocus = toggle.matches(':focus-visible');
                } catch (e) {}
                if (visibleFocus && index !== active && !isStacked()) {
                    setActive(index);
                }
            });

            toggle.addEventListener('keydown', function (event) {
                var target = -1;
                var forward = isStacked() ? 'ArrowDown' : (rtl ? 'ArrowLeft' : 'ArrowRight');
                var backward = isStacked() ? 'ArrowUp' : (rtl ? 'ArrowRight' : 'ArrowLeft');
                if (event.key === forward) {
                    target = Math.min(total - 1, index + 1);
                } else if (event.key === backward) {
                    target = Math.max(0, index - 1);
                } else if (event.key === 'Home') {
                    target = 0;
                } else if (event.key === 'End') {
                    target = total - 1;
                }
                if (target < 0) {
                    return;
                }
                event.preventDefault();
                if (target !== index) {
                    setActive(target);
                    var other = toggleOf(panels[target]);
                    if (other) {
                        other.focus({preventScroll: !isStacked()});
                    }
                }
            });
        });

        if (prev) {
            prev.addEventListener('click', function () {
                step(-1, false);
                play();
            });
        }
        if (next) {
            next.addEventListener('click', function () {
                step(1, false);
                play();
            });
        }

        // The viewport clips the track: never let the browser scroll it (focus, find in page).
        viewport.addEventListener('scroll', function () {
            if (viewport.scrollLeft !== 0) {
                viewport.scrollLeft = 0;
            }
        });

        // Swipe left / right on touch screens.
        var startX = null;
        var startY = 0;
        viewport.addEventListener('pointerdown', function (event) {
            startX = event.pointerType === 'mouse' ? null : event.clientX;
            startY = event.clientY;
        });
        viewport.addEventListener('pointerup', function (event) {
            if (startX === null) {
                return;
            }
            var dx = event.clientX - startX;
            var dy = event.clientY - startY;
            startX = null;
            if (Math.abs(dx) < 48 || Math.abs(dx) < Math.abs(dy) * 1.5 || isStacked()) {
                return;
            }
            step((dx < 0) === !rtl ? 1 : -1, false);
            play();
        });
        viewport.addEventListener('pointercancel', function () {
            startX = null;
        });

        if (delay > 0) {
            root.addEventListener('pointerenter', function (event) {
                if (event.pointerType === 'mouse') {
                    paused = true;
                    stop();
                }
            });
            root.addEventListener('pointerleave', function () {
                paused = false;
                play();
            });
            root.addEventListener('focusin', function () {
                paused = true;
                stop();
            });
            root.addEventListener('focusout', function (event) {
                if (!root.contains(event.relatedTarget)) {
                    paused = false;
                    play();
                }
            });
            document.addEventListener('visibilitychange', play);
        }

        setActive(active < 0 ? 0 : active);
        play();
    }

    function boot() {
        Array.prototype.forEach.call(document.querySelectorAll('.as-accordion-slider'), init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
