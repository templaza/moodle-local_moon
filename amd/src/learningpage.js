// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.
/**
 * Learning page of a course (template kit/learning_page). A lesson that is marked as done changes the progress, the figures of
 * the sections and the next lesson without loading the page again. On narrow screens the parts of the course menu are tabs, and
 * a bar at the lower edge keeps the button "Continue" within reach.
 *
 * @module    local_moon/learningpage
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
define(['core/fragment', 'core/notification'], function(Fragment, Notification) {
    'use strict';

    /**
     * Start the page.
     *
     * @param {Number} contextid Context of the course.
     */
    const init = (contextid) => {
        const root = document.querySelector('.tk-study');
        if (!root) {
            return;
        }
        const narrow = window.matchMedia('(max-width: 991.98px)');
        const region = () => root.querySelector('[data-region="learning-progress"]');
        const parts = [...root.querySelectorAll('.tk-study__menu > details')];
        const tabs = [...root.querySelectorAll('.tk-study__parts [data-part]')];

        // Bar with "Continue": a copy of the button in the head, there while that button is out of sight.
        const bar = document.createElement('div');
        bar.className = 'tk-studybar';
        bar.hidden = true;
        document.body.append(bar);
        const placeBar = () => {
            const next = root.querySelector('[data-next] .tk-study__next .btn');
            bar.hidden = !next || !narrow.matches || next.getBoundingClientRect().bottom > 0;
            document.body.classList.toggle('tk-has-studybar', !bar.hidden);
        };
        const fillBar = () => {
            const next = root.querySelector('[data-next] .tk-study__next');
            bar.replaceChildren(...(next ? [...next.children].reverse().map((item) => item.cloneNode(true)) : []));
            placeBar();
        };

        /**
         * Show one part of the page. On wide screens the lessons and the menu stand side by side.
         *
         * @param {String} name
         */
        const show = (name) => {
            root.dataset.tab = name;
            tabs.forEach((tab) => {
                const current = tab.dataset.part === name;
                tab.setAttribute('aria-pressed', current ? 'true' : 'false');
                if (current && narrow.matches) {
                    const row = root.querySelector('.tk-study__tabs');
                    const [outer, inner] = [row.getBoundingClientRect(), tab.getBoundingClientRect()];
                    const edge = parseFloat(getComputedStyle(row).paddingLeft);
                    const rtl = getComputedStyle(row).direction === 'rtl';
                    row.scrollBy({left: rtl ? inner.right - outer.right + edge : inner.left - outer.left - edge});
                }
            });
            parts.forEach((part, index) => {
                part.open = narrow.matches ? part.dataset.part === name : index === 0;
                // On narrow screens the title is a heading, not a switch.
                part.firstElementChild.tabIndex = narrow.matches ? -1 : 0;
            });
            placeBar();
        };
        tabs.forEach((tab) => tab.addEventListener('click', () => show(tab.dataset.part)));
        parts.forEach((part) => part.firstElementChild.addEventListener('click', (e) => {
            if (narrow.matches) {
                e.preventDefault();
            }
        }));
        narrow.addEventListener('change', () => show('lessons'));

        /**
         * Read the progress again.
         *
         * @returns {Promise}
         */
        const refresh = async() => {
            try {
                const html = await new Promise((resolve, reject) => {
                    Fragment.loadFragment('local_moon', 'learning_progress', contextid, {}).then(resolve).catch(reject);
                });
                const fresh = new DOMParser().parseFromString(html, 'text/html').querySelector('[data-region="learning-progress"]');
                if (!fresh || !region()) {
                    return;
                }
                region().replaceWith(document.adoptNode(fresh));
                root.querySelectorAll('.activity.tk-next').forEach((lesson) => lesson.classList.remove('tk-next'));
                const next = fresh.dataset.next && document.getElementById('module-' + fresh.dataset.next);
                if (next && fresh.querySelector('.tk-study__bar')) {
                    next.classList.add('tk-next');
                }
                fillBar();
            } catch (error) {
                Notification.exception(error);
            }
        };
        document.addEventListener('core_course:manualcompletiontoggled', (e) => {
            // Moodle draws the button again, which loses the focus of the keyboard.
            if (document.activeElement === document.body) {
                e.target.focus({preventScroll: true});
            }
            refresh();
        });
        // Back from a lesson with the button of the browser: the page can come from its memory, with old figures.
        window.addEventListener('pageshow', (e) => {
            if (e.persisted && region()) {
                window.location.reload();
            }
        });

        let waiting = false;
        const later = () => {
            if (!waiting) {
                waiting = true;
                requestAnimationFrame(() => {
                    waiting = false;
                    placeBar();
                });
            }
        };
        window.addEventListener('scroll', later, {passive: true});
        window.addEventListener('resize', later);
        fillBar();
        if (narrow.matches) {
            show('lessons');
        }
    };

    return {init};
});
