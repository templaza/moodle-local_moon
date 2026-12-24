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
 * @module    local_moon/videobg
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
define([], function() {
    'use strict';

    /**
     * Initialize the video background
     */
    function initASVideoBG() {
        const nodes = document.querySelectorAll('[data-as-video-bg]');
        nodes.forEach(function (el) {
            const url = el.dataset.asVideoBg;
            const poster = el.dataset.asVideoPoster;
            const parallax = JSON.parse(el.dataset.parallax || "{}");
            let position = el.dataset.asVideoPosition;
            if (typeof position === 'undefined' || position === '') {
                position = 'absolute';
            }

            el.classList.add('position-relative');

            // add classes to children
            Array.from(el.children).forEach(function (child) {
                child.classList.add('position-relative', 'z-1');
            });

            // build container
            const container = document.createElement('div');
            container.classList.add('moon-element-overlay', 'position-' + position,
                'top-0', 'start-0', 'w-100', 'h-100', 'overflow-hidden', 'z-0', 'pe-none');

            if (typeof poster !== 'undefined' && poster) {
                container.style.background = 'url(' + poster + ')';
                container.style.backgroundSize = 'cover';
                container.style.backgroundPosition = 'center center';
            }

            // build video
            const video = document.createElement('video');
            video.setAttribute('playsinline', '');
            video.playsInline = true;
            video.loop = true;
            video.src = url;
            video.classList.add('position-absolute', 'top-50', 'start-50', 'object-fit-cover');
            //
            video.style.minWidth = '100%';
            video.style.minHeight = '120%';
            video.style.transform = 'translate(-50%, -50%)';
            video.style.zIndex = '-100';

            container.appendChild(video);

            // prepend container
            if (el.firstChild) {
                el.insertBefore(container, el.firstChild);
            } else {
                el.appendChild(container);
            }

            video.muted = true;
            // attempt play (may return a promise)
            const playPromise = video.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(function () { /* autoplay blocked — leave muted */ });
            }

            // Parallax
            const gsapApi = window.gsap;
            const scrollTriggerApi = window.ScrollTrigger;
            if (el.dataset.parallax && parallax.type === 'video' && gsapApi && scrollTriggerApi) {
                // parse options from data-parallax (already parsed into `parallax` object)
                const speed = Number(parallax.speed) || 0.3;
                const startPercent = -70;
                const endPercent = (20 * speed)-50;
                const startTrigger = parallax.start || 'top bottom';
                const endTrigger = parallax.end || 'bottom top';

                // determine scrub: allow boolean or numeric value
                let scrub = true;
                if (typeof parallax.scrub !== 'undefined') {
                    if (parallax.scrub === false || parallax.scrub === 'false') {
                        scrub = false;
                    } else if (parallax.scrub === true || parallax.scrub === 'true') {
                        scrub = true;
                    } else {
                        scrub = Number(parallax.scrub) || true;
                    }
                }

                // Only proceed if ScrollTrigger is available
                // register plugin once
                if (!initASVideoBG._scrollTriggerRegistered) {
                    gsapApi.registerPlugin(scrollTriggerApi);
                    initASVideoBG._scrollTriggerRegistered = true;
                }
                video.style.minHeight = `${120 + (speed * 50)}%`;
                // Use will-change for smoother animations
                gsapApi.set(video, { xPercent: -50, yPercent: startPercent, y: 0, willChange: 'transform' });

                gsapApi.to(video, {
                    yPercent: endPercent,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: el,
                        start: startTrigger,
                        end: endTrigger,
                        scrub: scrub,
                        invalidateOnRefresh: true
                    }
                });
            }
        });
    }

    return {
        /**
         * Initialize the video background
         */
        init: function() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function () { initASVideoBG(); });
            } else {
                initASVideoBG();
            }
        }
    };
});