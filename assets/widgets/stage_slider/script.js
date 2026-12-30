/**
 * Astroid Pro - Stage Slider widget
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function init(root) {
        if (root.asStsReady) {
            return;
        }
        root.asStsReady = true;

        var stage = root.querySelector('.as-sts-stage');
        var panels = stage ? Array.prototype.filter.call(stage.children, function (child) {
            return child.classList.contains('as-sts-panel');
        }) : [];
        var total = panels.length;
        if (!total) {
            return;
        }

        var trigger = root.getAttribute('data-as-sts-trigger') === 'hover' ? 'hover' : 'click';
        var delay = reduceMotion || total < 2 ? 0 : parseInt(root.getAttribute('data-as-sts-autoplay'), 10) || 0;
        var pauseButton = root.querySelector('.as-sts-pause');
        var rtl = getComputedStyle(root).direction === 'rtl';
        var active = -1;
        var timer = null;
        var startedAt = 0;
        var remaining = delay;
        var hoverTimer = null;
        var hold = {pointer: false, focus: false, user: false};

        function isStacked() {
            return getComputedStyle(stage).display === 'grid';
        }

        function tabOf(panel) {
            return panel.querySelector('.as-sts-tab');
        }

        function setActive(index, silent) {
            index = ((index % total) + total) % total;
            if (index === active) {
                return;
            }
            active = index;
            panels.forEach(function (panel, i) {
                var open = i === index;
                var tab = tabOf(panel);
                var body = panel.querySelector('.as-sts-body');
                panel.classList.toggle('is-active', open);
                if (tab) {
                    tab.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
                if (body) {
                    body.inert = !open;
                }
            });
            if (!silent && typeof window.CustomEvent === 'function') {
                // Lets a template follow the open panel, for example to change a color theme.
                root.dispatchEvent(new CustomEvent('moon:stage-slider:change', {
                    bubbles: true,
                    detail: {index: index, panel: panels[index]}
                }));
            }
        }

        // Autoplay keeps the time that is left when it is held, so it stays in step with the progress line.
        function clear() {
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
        }

        function update() {
            if (!delay) {
                return;
            }
            if (hold.pointer || hold.focus || hold.user || document.hidden) {
                if (timer) {
                    remaining = Math.max(0, remaining - (Date.now() - startedAt));
                    clear();
                }
                root.classList.add('is-paused');
            } else {
                root.classList.remove('is-paused');
                if (!timer) {
                    startedAt = Date.now();
                    timer = setTimeout(function () {
                        timer = null;
                        setActive(active + 1);
                        restart();
                    }, remaining);
                }
            }
        }

        function restart() {
            clear();
            remaining = delay;
            update();
        }

        function open(index) {
            if (index !== active) {
                setActive(index);
                restart();
            }
        }

        panels.forEach(function (panel, index) {
            var tab = tabOf(panel);
            if (!tab) {
                return;
            }

            tab.addEventListener('click', function () {
                open(index);
            });

            if (trigger === 'hover') {
                panel.addEventListener('pointerenter', function (event) {
                    if (event.pointerType !== 'mouse' || isStacked()) {
                        return;
                    }
                    clearTimeout(hoverTimer);
                    hoverTimer = setTimeout(function () {
                        open(index);
                    }, 120);
                });
                panel.addEventListener('pointerleave', function () {
                    clearTimeout(hoverTimer);
                });
            }

            tab.addEventListener('keydown', function (event) {
                var target = -1;
                if (event.key === (rtl ? 'ArrowLeft' : 'ArrowRight')) {
                    target = Math.min(total - 1, index + 1);
                } else if (event.key === (rtl ? 'ArrowRight' : 'ArrowLeft')) {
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
                    open(target);
                    var other = tabOf(panels[target]);
                    if (other) {
                        other.focus({preventScroll: true});
                    }
                }
            });
        });

        // Swipe left / right on touch screens, where the panels are stacked.
        var startX = null;
        var startY = 0;
        stage.addEventListener('pointerdown', function (event) {
            startX = event.pointerType === 'mouse' ? null : event.clientX;
            startY = event.clientY;
        });
        stage.addEventListener('pointerup', function (event) {
            if (startX === null) {
                return;
            }
            var dx = event.clientX - startX;
            var dy = event.clientY - startY;
            startX = null;
            if (Math.abs(dx) < 48 || Math.abs(dx) < Math.abs(dy) * 1.5 || !isStacked()) {
                return;
            }
            var target = active + ((dx < 0) === !rtl ? 1 : -1);
            if (target >= 0 && target < total) {
                open(target);
            }
        });
        stage.addEventListener('pointercancel', function () {
            startX = null;
        });

        if (delay > 0) {
            root.classList.add('is-playing');
            root.addEventListener('pointerenter', function (event) {
                if (event.pointerType === 'mouse') {
                    hold.pointer = true;
                    update();
                }
            });
            root.addEventListener('pointerleave', function () {
                hold.pointer = false;
                update();
            });
            root.addEventListener('focusin', function (event) {
                var visibleFocus = true;
                try {
                    visibleFocus = event.target.matches(':focus-visible');
                } catch (e) {}
                hold.focus = visibleFocus;
                update();
            });
            root.addEventListener('focusout', function (event) {
                if (!root.contains(event.relatedTarget)) {
                    hold.focus = false;
                    update();
                }
            });
            document.addEventListener('visibilitychange', update);

            if (pauseButton) {
                pauseButton.addEventListener('click', function () {
                    hold.user = !hold.user;
                    pauseButton.setAttribute('aria-pressed', hold.user ? 'true' : 'false');
                    update();
                });
            }
        }

        panels.forEach(function (panel, index) {
            if (active < 0 && panel.classList.contains('is-active')) {
                setActive(index, true);
            }
        });
        if (active < 0) {
            setActive(0, true);
        }
        update();

        root.asStageSlider = {
            open: open,
            next: function () {
                open((active + 1) % total);
            },
            prev: function () {
                open((active - 1 + total) % total);
            },
            index: function () {
                return active;
            }
        };
    }

    function boot() {
        Array.prototype.forEach.call(document.querySelectorAll('.as-stage-slider'), init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
