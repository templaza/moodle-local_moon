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
 * @module    local_moon/stickymenu
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
define([], function() {
    'use strict';

    /**
     * Sticky Menu function
     * @param {HTMLElement} el The element to get the offset top for
     * @returns {number} The offset top of the element
     */
    function getOffsetTop(el) {
        return el.getBoundingClientRect().top + window.scrollY;
    }

    // Pages without a Moon header (login, popups...) still load this module: keep every value safe there.
    const header = document.getElementById('moon-header');
    const headerHeight = header ? header.offsetHeight : 0;
    const wrap = header ? header.querySelector('.header-wrap') : null;
    const headerTop = header ? getOffsetTop(header) : 0;
    const headerBottom = headerTop + headerHeight + 30;
    let container = '';
    let stickyheader = '';
    let stickyheadertablet = '';
    let stickyheadermobile = '';


    let lastScrollTop = 0;
    let stickyActive = false;

    /**
     * Ask Moodle's primary navigation (core/moremenu) to recalculate which items fit.
     *
     * Turning the sticky header on or off (and the container class it may add to the header wrap)
     * changes the width available to the menu without resizing the window, so core/moremenu keeps
     * its old layout and the last items can wrap onto a second line. core/moremenu recalculates on
     * window resize, so fire one on the next frame.
     * @return {void}
     */
    function relayoutMenus() {
        window.requestAnimationFrame(function() {
            window.dispatchEvent(new Event('resize'));
        });
    }

    let initLastScrollTop = function() {
        lastScrollTop = window.scrollY;
    };

    let isScrollDown = () => window.scrollY > lastScrollTop;

    let deviceBreakpoint = function() {
        const _sizes = ['xs', 'sm', 'md', 'lg', 'xl'];
        let _device = 'undefined';
        _sizes.forEach(function(_size) {
            const el = document.querySelector('.moon-breakpoints .device-' + _size);
            if (el && getComputedStyle(el).display === 'block') {
                _device = _size;
            }
        });
        return _device;
    };

    /**
     * Toggle sticky header
     * @param {string} status The status of the sticky header
     * @param {string} stickyHeaderType The sticky header type
     * @return {void}
     */
    let toggleStickyHeader = function(status, stickyHeaderType) {
        const wasActive = stickyActive;
        if (status === 'active') {
            stickyActive = true;
            header.classList.add('sticky-header-active');
            if (stickyHeaderType === 'stickyonscroll' && header.classList.contains('inactive')) {
                header.classList.remove('inactive');
            }
            header.style.paddingTop = headerHeight + 'px';
            header.style.setProperty('--mf-sticky-header-mark-height', headerHeight + 'px');
            if (container) {
                wrap.classList.add(container);
            }
        } else if (status === 'inactive') {
            header.classList.add('inactive');
        } else {
            stickyActive = false;
            header.classList.remove('sticky-header-active');
            header.style.paddingTop = '';
            header.style.removeProperty('--mf-sticky-header-mark-height');
            if (container) {
                wrap.classList.remove(container);
            }
        }
        // Below the desktop widths the menu is in a drawer: nothing has to be measured there, and the resize event
        // would make Moodle close the drawer that the visitor has just opened from the sticky header.
        if (wasActive !== stickyActive && ['lg', 'xl'].includes(deviceBreakpoint())) {
            relayoutMenus();
        }
    };

    /**
     * Init header
     * @return {void}
     */
    /**
     * Toggle sticky header by current scroll state.
     * @param {number} winScroll Current window scroll position
     * @param {string} stickyHeaderType Sticky header type
     * @return {void}
     */
    function toggleByScrollState(winScroll, stickyHeaderType) {
        if (winScroll > headerBottom) {
            if (stickyHeaderType === 'sticky' || (stickyHeaderType === 'stickyonscroll' && !isScrollDown())) {
                toggleStickyHeader('active', stickyHeaderType);
            } else if (stickyHeaderType === 'stickyonscroll' && header.classList.contains('sticky-header-active')) {
                toggleStickyHeader('inactive', stickyHeaderType);
            }
        } else if (winScroll <= headerTop) {
            toggleStickyHeader('default', stickyHeaderType);
        }
    }

    /**
     * Handle static sticky header mode.
     * @param {string} stickyHeaderType Sticky header type
     * @return {boolean} True if static mode was handled
     */
    function toggleStaticHeader(stickyHeaderType) {
        if (stickyHeaderType === 'static') {
            if (header.classList.contains('sticky-header-active')) {
                toggleStickyHeader('default', stickyHeaderType);
            }
            return true;
        }
        return false;
    }

    /**
     * Resolve sticky header type by breakpoint.
     * @param {string} breakpoint Active device breakpoint
     * @return {string} Sticky header type
     */
    function getStickyHeaderType(breakpoint) {
        if (breakpoint === 'xl' || breakpoint === 'lg') {
            return stickyheader;
        }

        if (breakpoint === 'sm' || breakpoint === 'md') {
            return stickyheadertablet;
        }

        return stickyheadermobile;
    }

    /**
     * Init header.
     * @return {void}
     */
    function initHeader() {
        if (!header) {
            return;
        }
        const winScroll = window.scrollY;
        const _breakpoint = deviceBreakpoint();
        const stickyHeaderType = getStickyHeaderType(_breakpoint);

        if (_breakpoint !== 'xl' && _breakpoint !== 'lg' && toggleStaticHeader(stickyHeaderType)) {
            return;
        }

        toggleByScrollState(winScroll, stickyHeaderType);
    }
    return {
        /**
         * Initialize the sticky menu
         * @param {string} containerParam The container element
         * @param {string} stickyheaderParam The sticky header type
         * @param {string} stickyheadertabletParam The sticky header type for tablet
         * @param {string} stickyheadermobileParam The sticky header type for mobile
         * @returns {void}
         */
        init: function(containerParam, stickyheaderParam, stickyheadertabletParam, stickyheadermobileParam) {
            if (!header) {
                return;
            }
            container = containerParam;
            stickyheader = stickyheaderParam;
            stickyheadertablet = stickyheadertabletParam;
            stickyheadermobile = stickyheadermobileParam;

            document.addEventListener('DOMContentLoaded', function() {
                initHeader();
            });
            // Web fonts can load after core/moremenu has measured the menu; measure again then.
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function() {
                    relayoutMenus();
                    return null;
                }).catch(function() {
                    return null;
                });
            }
            window.addEventListener('resize', function() {
                initHeader();
            });
            window.addEventListener('scroll', function() {
                initHeader();
                initLastScrollTop();
            });
            window.addEventListener('orientationchange', function() {
                initHeader();
            });
        }
    };
});