<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_moon\library;

use moodle_page;

/**
 * Moon FX: the small script behind the effect widgets (hero_aurora, section_heading, feature_cards, process_steps,
 * testimonial_wall, faq, cta_glow). Styles are in scss/kit/_fx.scss.
 *
 * The script is added once per page by the first effect widget that is rendered. It reads data attributes only:
 *
 * - data-fx-reveal: fades the element up when it comes into view (style --fx-delay sets a delay);
 * - data-fx-words: JSON list of words typed one after another in the element;
 * - data-fx-spot: the pointer position over the element is written to --fx-x / --fx-y (spotlight);
 * - data-fx-tilt: the element tilts a little towards the pointer;
 * - data-fx-count: the number in the text counts up from 0 when it comes into view;
 * - data-fx-progress: --fx-progress goes from 0 to 1 while the element scrolls through the viewport.
 *
 * When the Moon Kit motion engine is not on the page, the statistics band counters and the course cards of the
 * Moon Kit are animated too.
 *
 * Without JavaScript, or when the visitor prefers reduced motion, every element is shown as it is.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class effects {
    /** @var bool Whether the script was already added to the page. */
    protected static $added = false;

    /**
     * Add the script to the page (once).
     *
     * @param moodle_page|null $page Defaults to the current page.
     */
    public static function require(?moodle_page $page = null): void {
        global $PAGE;
        if (self::$added) {
            return;
        }
        self::$added = true;
        $page = $page ?? $PAGE;
        $page->requires->js_init_code('(' . self::engine() . ')();', true);
    }

    /**
     * The script (a JS function without arguments).
     *
     * @return string
     */
    public static function engine(): string {
        return <<<'JS'
function() {
    var root = document.documentElement;
    if (root.classList.contains('moon-fx')) {
        return;
    }
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hasIO = 'IntersectionObserver' in window;
    var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (reduce || !hasIO) {
        return;
    }
    root.classList.add('moon-fx');

    // Counters.
    var countUp = function(el) {
        var raw = el.getAttribute('data-fx-count') || el.textContent;
        var m = raw.match(/^(\D*)([\d.,]+)(.*)$/);
        if (!m) {
            return;
        }
        var target = parseFloat(m[2].replace(/,/g, ''));
        var decimals = (m[2].split('.')[1] || '').length;
        var start = null;
        var frame = function(t) {
            if (start === null) {
                start = t;
            }
            var p = Math.min((t - start) / 1600, 1);
            var v = target * (1 - Math.pow(1 - p, 3));
            el.textContent = m[1] + (decimals ? v.toFixed(decimals) : Math.round(v).toLocaleString('en-US')) + m[3];
            if (p < 1) {
                requestAnimationFrame(frame);
            } else {
                el.textContent = raw;
            }
        };
        requestAnimationFrame(frame);
    };
    // Moon Kit blocks on pages without the Moon Kit motion engine: counters of the statistics band count up and
    // course cards fade up one after another.
    if (!root.classList.contains('moon-motion')) {
        document.querySelectorAll('[data-moon-count]').forEach(function(el) {
            el.setAttribute('data-fx-count', el.getAttribute('data-moon-count'));
        });
        document.querySelectorAll('.moon-course-grid__item').forEach(function(el, i) {
            el.setAttribute('data-fx-reveal', '');
            el.style.setProperty('--fx-delay', ((i % 3) * 100) + 'ms');
        });
    }
    document.querySelectorAll('[data-fx-count]').forEach(function(el) {
        var raw = el.getAttribute('data-fx-count');
        var m = raw.match(/^(\D*)([\d.,]+)(.*)$/);
        if (m) {
            el.textContent = m[1] + '0' + m[3];
        }
    });

    // Reveal on scroll, and counters when they come into view.
    var io = new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
            if (!e.isIntersecting) {
                return;
            }
            var el = e.target;
            io.unobserve(el);
            if (el.hasAttribute('data-fx-count')) {
                countUp(el);
            } else {
                el.classList.add('is-in');
            }
        });
    }, {rootMargin: '0px 0px -8% 0px', threshold: 0.12});
    document.querySelectorAll('[data-fx-reveal], [data-fx-count]').forEach(function(el) {
        io.observe(el);
    });

    // Typed words.
    document.querySelectorAll('[data-fx-words]').forEach(function(el) {
        var words;
        try {
            words = JSON.parse(el.getAttribute('data-fx-words'));
        } catch (e) {
            return;
        }
        if (!words || words.length < 2) {
            return;
        }
        var text = el.querySelector('.moon-fx-words__text') || el;
        var i = 0;
        var pos = words[0].length;
        var deleting = true;
        var tick = function() {
            var word = words[i];
            if (deleting) {
                pos--;
                text.textContent = word.substring(0, pos);
                if (pos <= 0) {
                    deleting = false;
                    i = (i + 1) % words.length;
                    setTimeout(tick, 280);
                    return;
                }
                setTimeout(tick, 45);
            } else {
                word = words[i];
                pos++;
                text.textContent = word.substring(0, pos);
                if (pos >= word.length) {
                    deleting = true;
                    setTimeout(tick, 2200);
                    return;
                }
                setTimeout(tick, 85);
            }
        };
        setTimeout(tick, 2600);
    });

    // Spotlight and tilt (mouse and pen only).
    if (fine) {
        document.querySelectorAll('[data-fx-spot]').forEach(function(box) {
            box.addEventListener('pointermove', function(ev) {
                var items = box.querySelectorAll('[data-fx-spot-item]');
                (items.length ? items : [box]).forEach(function(el) {
                    var r = el.getBoundingClientRect();
                    el.style.setProperty('--fx-x', (ev.clientX - r.left) + 'px');
                    el.style.setProperty('--fx-y', (ev.clientY - r.top) + 'px');
                });
            });
        });
        document.querySelectorAll('[data-fx-tilt]').forEach(function(el) {
            var max = parseFloat(el.getAttribute('data-fx-tilt')) || 6;
            el.addEventListener('pointermove', function(ev) {
                var r = el.getBoundingClientRect();
                var x = (ev.clientX - r.left) / r.width - 0.5;
                var y = (ev.clientY - r.top) / r.height - 0.5;
                el.style.setProperty('--fx-rx', (-y * max).toFixed(2) + 'deg');
                el.style.setProperty('--fx-ry', (x * max).toFixed(2) + 'deg');
            });
            el.addEventListener('pointerleave', function() {
                el.style.setProperty('--fx-rx', '0deg');
                el.style.setProperty('--fx-ry', '0deg');
            });
        });
    }

    // Scroll progress.
    var bars = document.querySelectorAll('[data-fx-progress]');
    if (bars.length) {
        var ticking = false;
        var update = function() {
            ticking = false;
            var vh = window.innerHeight;
            bars.forEach(function(el) {
                var r = el.getBoundingClientRect();
                var p = (vh * 0.85 - r.top) / (r.height + vh * 0.35);
                el.style.setProperty('--fx-progress', Math.max(0, Math.min(1, p)).toFixed(3));
            });
        };
        window.addEventListener('scroll', function() {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        }, {passive: true});
        window.addEventListener('resize', update);
        update();
    }
}
JS;
    }
}
