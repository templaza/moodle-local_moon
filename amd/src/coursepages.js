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
 * Courses page and detail page of a course (templates kit/catalogue and kit/course_details). Both work without this script:
 * the filters are a form, the video is a link.
 *
 * @module    local_moon/coursepages
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
define([], function() {
    'use strict';

    /**
     * Filters: a choice changes the list and the address without loading the whole page.
     */
    const catalogue = () => {
        const root = document.querySelector('.tk-catalogue');
        const form = document.getElementById('tk-filters');
        if (!root || !form) {
            return;
        }
        const opener = root.querySelector('[data-action="open-filters"]');
        const narrow = window.matchMedia('(max-width: 991.98px)');
        let request = null;

        /**
         * Address of the current choices.
         *
         * @returns {string}
         */
        const address = () => {
            const params = new URLSearchParams();
            for (const [name, value] of new FormData(form)) {
                if (value !== '' && !(name === 'sort' && value === 'new')) {
                    params.append(name, value);
                }
            }
            const query = params.toString();
            return form.action + (query ? '?' + query : '');
        };

        /**
         * Show the list of an address.
         *
         * @param {string} url
         * @param {boolean} remember Add the address to the history of the browser.
         * @param {boolean} fill Also take over the choices of the form.
         * @returns {Promise<boolean>} Whether the list is shown.
         */
        const load = async(url, remember, fill) => {
            if (request) {
                request.abort();
            }
            const current = request = new AbortController();
            const results = root.querySelector('[data-region="results"]');
            results.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(url, {signal: current.signal, credentials: 'same-origin'});
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const fresh = page.querySelector('.tk-catalogue');
                if (!response.ok || !fresh) {
                    throw new Error('No list');
                }
                // The line with the number of courses stays, so that screen readers read its new text.
                const found = results.querySelector('.tk-found [role="status"]');
                const next = fresh.querySelector('[data-region="results"]');
                const line = next.querySelector('.tk-found [role="status"]');
                const text = line.textContent;
                line.replaceWith(found);
                results.replaceChildren(...next.childNodes);
                found.textContent = text;
                for (const mark of ['[data-chipcount]', '[data-show]']) {
                    root.querySelector(mark).textContent = fresh.querySelector(mark).textContent;
                }
                if (fill) {
                    form.querySelectorAll('input[type="checkbox"]').forEach((box) => {
                        const other = fresh.querySelector(`input[name="${box.name}"][value="${CSS.escape(box.value)}"]`);
                        box.checked = Boolean(other && other.checked);
                    });
                    document.getElementById('tk-search').value = fresh.querySelector('#tk-search').value;
                    document.getElementById('tk-sort').value = fresh.querySelector('#tk-sort').value;
                }
                if (remember) {
                    history.pushState({coursepages: true}, '', url);
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    window.location.assign(url);
                }
                return false;
            }
            results.removeAttribute('aria-busy');
            return true;
        };

        /**
         * Filters on phones and tablets: a panel over the page.
         *
         * @param {boolean} open
         */
        const panel = (open) => {
            const isopen = form.classList.contains('is-open');
            if (open === isopen || (open && !narrow.matches)) {
                return;
            }
            form.classList.toggle('is-open', open);
            document.body.classList.toggle('tk-filters-open', open);
            opener.setAttribute('aria-expanded', String(open));
            if (open) {
                form.setAttribute('role', 'dialog');
                form.setAttribute('aria-modal', 'true');
                form.querySelector('[data-action="close-filters"]').focus();
            } else {
                form.removeAttribute('role');
                form.removeAttribute('aria-modal');
                opener.focus();
            }
        };

        // In the panel the longer groups start closed, so that all of them can be seen.
        if (narrow.matches) {
            form.querySelectorAll('.tk-filter').forEach((group, index) => {
                group.open = index < 3 || Boolean(group.querySelector('input:checked'));
            });
        }
        narrow.addEventListener('change', () => panel(false));

        root.addEventListener('change', (e) => {
            if (e.target.matches('input[type="checkbox"], #tk-sort')) {
                load(address(), true, false);
            }
        });
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            load(address(), true, false);
        });
        // The cross in the search field of some browsers.
        document.getElementById('tk-search').addEventListener('search', () => load(address(), true, false));

        root.addEventListener('click', async(e) => {
            const target = e.target.closest('[data-action]');
            if (!target || !root.contains(target) || e.ctrlKey || e.metaKey || e.shiftKey) {
                return;
            }
            const action = target.dataset.action;
            if (action === 'open-filters' || action === 'close-filters') {
                panel(action === 'open-filters');
            } else if (action === 'all-values') {
                const list = target.previousElementSibling;
                list.classList.add('is-all');
                target.remove();
                list.querySelector('li:nth-child(9) input').focus();
            } else if (action === 'go' || action === 'clear') {
                e.preventDefault();
                const paging = target.closest('.tk-pages');
                if (await load(target.href, true, true)) {
                    // The link is gone with the old list: go on from the number of courses.
                    const found = root.querySelector('.tk-found [role="status"]');
                    if (!form.contains(target)) {
                        found.tabIndex = -1;
                        found.focus({preventScroll: true});
                    }
                    if (paging) {
                        root.scrollIntoView();
                    }
                }
            }
        });
        document.addEventListener('click', (e) => {
            // The path also knows a button that its own click has removed.
            const path = e.composedPath();
            if (!path.includes(form) && !path.includes(opener)) {
                panel(false);
            }
        });
        document.addEventListener('keydown', (e) => {
            if (!form.classList.contains('is-open')) {
                return;
            }
            if (e.key === 'Escape') {
                panel(false);
            } else if (e.key === 'Tab') {
                const items = [...form.querySelectorAll('a[href], button, input, summary')]
                    .filter((item) => item.getClientRects().length);
                const edge = e.shiftKey ? items[0] : items[items.length - 1];
                if (document.activeElement === edge) {
                    e.preventDefault();
                    (e.shiftKey ? items[items.length - 1] : items[0]).focus();
                }
            }
        });
        window.addEventListener('popstate', () => load(window.location.href, false, true));
    };

    /**
     * Detail page: video, copy link, marked tab and the bar with the price on phones.
     */
    const details = () => {
        const root = document.querySelector('.tk-details');
        if (!root) {
            return;
        }
        document.querySelectorAll('a[data-player]').forEach((link) => link.addEventListener('click', (e) => {
            if (e.ctrlKey || e.metaKey || e.shiftKey) {
                return;
            }
            e.preventDefault();
            // Nothing is loaded from the site of the video before this click.
            const player = document.createElement(link.dataset.player ? 'iframe' : 'video');
            player.title = link.textContent.trim();
            player.className = 'tk-buy__player';
            if (link.dataset.player) {
                player.allow = 'autoplay; fullscreen; picture-in-picture';
                player.referrerPolicy = 'strict-origin-when-cross-origin';
            } else {
                player.controls = true;
                player.autoplay = true;
            }
            player.src = link.dataset.player || link.dataset.file;
            const box = document.createElement('div');
            box.className = 'tk-buy__media is-playing';
            // Below the video, so it never covers the controls of the player.
            const close = document.createElement('button');
            close.type = 'button';
            close.className = 'tk-buy__close';
            close.textContent = link.dataset.close;
            close.insertAdjacentHTML('afterbegin', '<i class="fa-solid fa-xmark" aria-hidden="true"></i>');
            box.append(player, close);
            const place = document.createComment('');
            link.replaceWith(place);
            if (link.classList.contains('tk-buy__watch')) {
                // The banner has the picture: the player opens on top of the card.
                place.parentElement.closest('.tk-buy').prepend(box);
            } else {
                place.before(box);
            }
            const stop = () => {
                document.removeEventListener('keydown', escape);
                box.remove();
                place.replaceWith(link);
                link.focus();
            };
            // Keys pressed inside the player of another site do not reach this page; there the button closes it.
            const escape = (e) => {
                if (e.key === 'Escape' && !document.fullscreenElement) {
                    stop();
                }
            };
            close.addEventListener('click', stop);
            document.addEventListener('keydown', escape);
            player.focus();
        }));

        // A long introduction starts short.
        const about = root.querySelector('[data-region="about"]');
        const more = root.querySelector('[data-action="more"]');
        if (about && more && about.scrollHeight > 330) {
            const shorten = (short) => {
                about.classList.toggle('is-short', short);
                more.textContent = short ? more.dataset.more : more.dataset.less;
                more.setAttribute('aria-expanded', String(!short));
            };
            shorten(true);
            more.hidden = false;
            more.addEventListener('click', () => shorten(!about.classList.contains('is-short')));
            // A link inside the hidden lines shows them.
            about.addEventListener('focusin', () => shorten(false));
        }

        const all = root.querySelector('[data-action="all-sections"]');
        if (all) {
            const sections = [...root.querySelectorAll('#tk-content .tk-sec')];
            const label = () => {
                all.textContent = sections.every((section) => section.open) ? all.dataset.close : all.dataset.open;
            };
            all.hidden = false;
            all.addEventListener('click', () => {
                const open = !sections.every((section) => section.open);
                sections.forEach((section) => {
                    section.open = open;
                });
            });
            sections.forEach((section) => section.addEventListener('toggle', label));
        }

        const copy = root.querySelector('[data-copy]');
        if (copy) {
            copy.addEventListener('click', async() => {
                try {
                    await navigator.clipboard.writeText(copy.dataset.copy);
                } catch (error) {
                    // Without permission, or on a site without https.
                    window.prompt(copy.title, copy.dataset.copy);
                    return;
                }
                const icon = copy.querySelector('i');
                copy.parentElement.querySelector('[role="status"]').textContent = copy.dataset.copied;
                icon.className = 'fa-solid fa-check';
                setTimeout(() => {
                    icon.className = 'fa-solid fa-link';
                    copy.parentElement.querySelector('[role="status"]').textContent = '';
                }, 2500);
            });
        }

        const tabs = [...root.querySelectorAll('.tk-anchors a')];
        const blocks = tabs.map((tab) => document.getElementById(tab.hash.slice(1)));
        const bar = document.querySelector('.tk-buybar');
        const button = root.querySelector('.tk-buy .btn');
        const enrol = document.getElementById('tk-enrol');
        let waiting = false;
        const update = () => {
            waiting = false;
            let active = 0;
            blocks.forEach((block, index) => {
                if (block && block.getBoundingClientRect().top < window.innerHeight * .4) {
                    active = index;
                }
            });
            tabs.forEach((tab, index) => {
                if (index === active) {
                    tab.setAttribute('aria-current', 'true');
                } else {
                    tab.removeAttribute('aria-current');
                }
            });
            if (bar && button && enrol) {
                bar.hidden = button.getBoundingClientRect().bottom > 0 || enrol.getBoundingClientRect().top < window.innerHeight;
            }
        };
        const later = () => {
            if (!waiting) {
                waiting = true;
                requestAnimationFrame(update);
            }
        };
        window.addEventListener('scroll', later, {passive: true});
        window.addEventListener('resize', later);
        update();

        // The enrolment page opens at its forms. An address with an anchor keeps its own place: the cards of the course list
        // have one (course_card::page_url()). After "back" and "reload" the browser finds the old place by itself.
        const [visit] = performance.getEntriesByType('navigation');
        if (enrol && enrol.querySelector('.tk-enrol__widget') && !window.location.hash && (!visit || visit.type === 'navigate')) {
            enrol.scrollIntoView({behavior: 'instant'});
        }
    };

    return {catalogue, details};
});
