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
 * Moon Kit motion: scroll and page-load effects for Moon pages, configured by the theme (styles in
 * scss/kit/_motion.scss). Everything except the accent words is skipped when the visitor prefers reduced
 * motion or the browser has no IntersectionObserver.
 *
 *     \local_moon\library\motion::init($page, [
 *         // Highlight a phrase of a heading and draw a curved stroke under its first word.
 *         'accents' => [['#hero .heading', 'skills', 'skills']],
 *         // Elements that fade up one after another as they come into view:
 *         // [selector, delay step in ms, items per row (0 = no wrap), switch off Moon's wrapper animation].
 *         'groups' => [['.moon-course-card', 100, 3, true]],
 *         // Headings without a Moon animation fade up too.
 *         'headings' => ['selector' => '#page-content .moon-heading', 'exclude' => '#hero'],
 *         // Items of a container appear one after another on page load.
 *         'sequence' => ['container' => '#hero .col-lg-8', 'items' => 'h1, .moon-button', 'start' => 150, 'step' => 120],
 *         // Elements whose text starts with a number count up (they get data-moon-count).
 *         'counters' => ['selector' => '.moon-section span', 'pattern' => '^\\s*\\d+\\+\\s'],
 *         // Decoration images: float gently; 'spin' / 'twinkle' file patterns turn or twinkle instead.
 *         'decorations' => ['selector' => '.moon-image img', 'pattern' => 'shape-', 'spin' => 'Sun\\.png$'],
 *         // Other floating elements: [selector, animation delay step in seconds].
 *         'floats' => [['.my-shape', -2]],
 *         // Visibility needed before a curved stroke draws (0-1).
 *         'swooshthreshold' => .6,
 *     ]);
 *
 * Elements with data-moon-count="30+" count up from 0 when they come into view, on any page that calls init().
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class motion {
    /**
     * Add the motion engine with its configuration to the page.
     *
     * @param moodle_page $page
     * @param array $config See the class description.
     */
    public static function init(moodle_page $page, array $config): void {
        $json = json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES);
        $page->requires->js_init_code('(' . self::engine() . ')(' . $json . ');', true);
    }

    /**
     * The motion engine (a JS function taking the configuration).
     *
     * @return string
     */
    public static function engine(): string {
        return <<<'JS'
function(cfg) {
    var ns = 'http://www.w3.org/2000/svg';
    var swooshSvg = function() {
        var svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('viewBox', '0 0 94 13');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('focusable', 'false');
        var path = document.createElementNS(ns, 'path');
        path.setAttribute('d', 'M2 9.4C27 5.4 58.6 .5 92 2.4');
        path.setAttribute('fill', 'none');
        path.setAttribute('stroke', 'currentColor');
        path.setAttribute('stroke-width', '4');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        svg.appendChild(path);
        return svg;
    };

    // Accent words: [heading selector, phrase, word with the curved stroke] - case-insensitive.
    (cfg.accents || []).forEach(function(a) {
        document.querySelectorAll(a[0]).forEach(function(h) {
            if (h.querySelector('.moon-accent')) {
                return;
            }
            var walker = document.createTreeWalker(h, NodeFilter.SHOW_TEXT);
            var node;
            while ((node = walker.nextNode())) {
                var at = node.nodeValue.toLowerCase().lastIndexOf(a[1].toLowerCase());
                if (at === -1) {
                    continue;
                }
                var phrase = node.nodeValue.substr(at, a[1].length);
                var after = node.splitText(at);
                after.nodeValue = after.nodeValue.substr(a[1].length);
                var accent = document.createElement('span');
                accent.className = 'moon-accent';
                var word = document.createElement('span');
                word.className = 'moon-swoosh';
                word.textContent = phrase.substr(0, a[2].length);
                word.appendChild(swooshSvg());
                accent.appendChild(word);
                accent.appendChild(document.createTextNode(phrase.substr(a[2].length)));
                node.parentNode.insertBefore(accent, after);
                break;
            }
        });
    });

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce || !('IntersectionObserver' in window)) {
        return;
    }
    document.documentElement.classList.add('moon-motion');

    // Items of a container appear one after another as soon as the page loads.
    if (cfg.sequence) {
        var box = document.querySelector(cfg.sequence.container);
        if (box) {
            box.classList.add('moon-anim-off');
            box.querySelectorAll(cfg.sequence.items).forEach(function(el, i) {
                el.classList.add('moon-seq');
                el.style.animationDelay = ((cfg.sequence.start || 0) + i * (cfg.sequence.step || 120)) + 'ms';
            });
        }
    }

    // Counters.
    var countUp = function(el) {
        var raw = el.getAttribute('data-moon-count');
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
            var p = Math.min((t - start) / 1400, 1);
            el.textContent = m[1] + (target * (1 - Math.pow(1 - p, 3))).toFixed(decimals) + m[3];
            if (p < 1) {
                requestAnimationFrame(frame);
            } else {
                el.textContent = raw;
            }
        };
        requestAnimationFrame(frame);
    };
    if (cfg.counters) {
        var re = new RegExp(cfg.counters.pattern);
        document.querySelectorAll(cfg.counters.selector).forEach(function(el) {
            if (el.children.length === 0 && re.test(el.textContent)) {
                el.setAttribute('data-moon-count', el.textContent.trim());
            }
        });
    }
    var counters = document.querySelectorAll('[data-moon-count]');
    counters.forEach(function(el) {
        var raw = el.getAttribute('data-moon-count');
        var m = raw.match(/^(\D*)([\d.,]+)(.*)$/);
        if (m) {
            el.textContent = m[1] + (0).toFixed((m[2].split('.')[1] || '').length) + m[3];
        }
    });

    // Groups that appear one item after another.
    var targets = [];
    (cfg.groups || []).forEach(function(g) {
        document.querySelectorAll(g[0]).forEach(function(el, i) {
            if (g[3]) {
                var wrap = el.parentElement && el.parentElement.closest('.animate__animated, [data-animation]');
                if (wrap && wrap.closest('.moon-section') === el.closest('.moon-section')) {
                    wrap.classList.add('moon-anim-off');
                }
            }
            el.classList.add('moon-reveal');
            el.style.transitionDelay = ((g[2] ? i % g[2] : i) * (g[1] || 0)) + 'ms';
            targets.push(el);
        });
    });
    // Headings without a Moon animation.
    if (cfg.headings) {
        document.querySelectorAll(cfg.headings.selector).forEach(function(el) {
            if (!el.closest('.animate__animated, [data-animation], .moon-anim-off, .moon-reveal')
                    && !(cfg.headings.exclude && el.closest(cfg.headings.exclude))) {
                el.classList.add('moon-reveal');
                targets.push(el);
            }
        });
    }

    // Decorations: float gently; files matching 'spin' turn slowly, 'twinkle' twinkle.
    if (cfg.decorations) {
        var pattern = new RegExp(cfg.decorations.pattern, 'i');
        var spin = cfg.decorations.spin ? new RegExp(cfg.decorations.spin, 'i') : null;
        var twinkle = cfg.decorations.twinkle ? new RegExp(cfg.decorations.twinkle, 'i') : null;
        var n = 0;
        document.querySelectorAll(cfg.decorations.selector).forEach(function(img) {
            var src = decodeURIComponent(img.getAttribute('src') || '');
            if (!pattern.test(src)) {
                return;
            }
            img.classList.add('moon-deco');
            if (spin && spin.test(src)) {
                img.classList.add('moon-spin');
            } else if (twinkle && twinkle.test(src)) {
                img.classList.add('moon-twinkle');
            } else {
                img.classList.add('moon-float');
                if (n % 2) {
                    img.classList.add('moon-float--alt');
                }
                if (n % 3 === 2) {
                    img.classList.add('moon-float--slow');
                }
                img.style.animationDelay = (-1.3 * n) + 's';
                n++;
            }
        });
    }
    (cfg.floats || []).forEach(function(f) {
        document.querySelectorAll(f[0]).forEach(function(el, i) {
            el.classList.add('moon-float');
            el.style.animationDelay = ((f[1] || 0) * i) + 's';
        });
    });

    var io = new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
            if (!e.isIntersecting) {
                return;
            }
            e.target.classList.add('is-in');
            if (e.target.hasAttribute('data-moon-count')) {
                countUp(e.target);
            }
            io.unobserve(e.target);
        });
    }, {threshold: .15, rootMargin: '0px 0px -40px 0px'});
    targets.forEach(function(el) {
        io.observe(el);
    });
    counters.forEach(function(el) {
        io.observe(el);
    });
    // Curved strokes draw in once they are visible enough.
    var swooshIo = new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
            if (e.isIntersecting) {
                e.target.classList.add('is-in');
                swooshIo.unobserve(e.target);
            }
        });
    }, {threshold: cfg.swooshthreshold || .6});
    document.querySelectorAll('.moon-swoosh').forEach(function(el) {
        swooshIo.observe(el);
    });
}
JS;
    }
}
