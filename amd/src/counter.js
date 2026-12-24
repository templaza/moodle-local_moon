// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * @module    local_moon/counter
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
define([], function() {
    'use strict';

    /**
     * Format a number with a fixed number of decimals and a thousands separator.
     * @param {number} value The number
     * @param {number} decimals Number of decimals
     * @param {string} separator Thousands separator, empty for none
     * @returns {string}
     */
    function format(value, decimals, separator) {
        const parts = value.toFixed(decimals).split('.');
        if (separator) {
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, separator);
        }
        return parts.join('.');
    }

    /**
     * Count one element from 0 up to its target number.
     * @param {HTMLElement} el The counter value element
     */
    function run(el) {
        const target = parseFloat(el.dataset.moonCounter);
        const decimals = parseInt(el.dataset.decimals, 10) || 0;
        const separator = el.dataset.separator || '';
        const duration = parseInt(el.dataset.duration, 10) || 500;
        let start = null;

        /**
         * Animation frame.
         * @param {number} now Timestamp
         */
        function step(now) {
            if (start === null) {
                start = now;
            }
            const progress = Math.min((now - start) / duration, 1);
            el.textContent = format(target * progress, decimals, separator);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        }
        window.requestAnimationFrame(step);
    }

    return {
        /**
         * Start the counters inside a Counter widget when they scroll into view.
         * @param {string} selector Selector of the widget
         */
        init: function(selector) {
            const root = document.querySelector(selector);
            if (!root) {
                return;
            }
            const counters = root.querySelectorAll('[data-moon-counter]:not(.moon-counter-init)');
            if (!counters.length) {
                return;
            }
            const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce || !('IntersectionObserver' in window)) {
                return;
            }
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        observer.unobserve(entry.target);
                        run(entry.target);
                    }
                });
            }, {threshold: 0.3});
            counters.forEach(function(el) {
                el.classList.add('moon-counter-init');
                observer.observe(el);
            });
        }
    };
});
