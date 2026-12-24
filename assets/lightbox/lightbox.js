/**
 * Lightbox of Moon Framework: pictures and videos in a dialog over the page.
 *
 * Usage: MoonLightbox.bind('[data-moon-lightbox="gallery"]'). The href of each link is a picture, a video file or an
 * address of YouTube or Vimeo. Links of one selector form a group with previous and next buttons.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
(function() {
    'use strict';

    if (window.MoonLightbox) {
        return;
    }

    const selectors = [];
    let dialog = null;
    let stage = null;
    let caption = null;
    let items = [];
    let index = 0;

    /**
     * Element with attributes.
     *
     * @param {String} tag
     * @param {Object} attributes
     * @returns {HTMLElement}
     */
    const create = (tag, attributes = {}) => {
        const element = document.createElement(tag);
        Object.entries(attributes).forEach(([name, value]) => element.setAttribute(name, value));
        return element;
    };

    /**
     * Player address for a YouTube or Vimeo page, or an empty string.
     *
     * @param {String} href
     * @returns {String}
     */
    const player = (href) => {
        const youtube = href.match(
            /(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:[^#]*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{6,})/i
        );
        if (youtube) {
            return 'https://www.youtube-nocookie.com/embed/' + youtube[1] + '?autoplay=1&rel=0';
        }
        const vimeo = href.match(/vimeo\.com\/(?:video\/)?(\d+)(?:\/(\w+))?/i);
        if (vimeo) {
            return 'https://player.vimeo.com/video/' + vimeo[1] + '?autoplay=1' + (vimeo[2] ? '&h=' + vimeo[2] : '');
        }
        return '';
    };

    /**
     * Show one item of the group.
     *
     * @param {Number} position
     */
    const show = (position) => {
        index = (position + items.length) % items.length;
        const link = items[index];
        const picture = link.querySelector('img');
        const text = link.dataset.caption || link.title || (picture ? picture.alt : '');
        const video = player(link.href);
        let content;
        if (video) {
            content = create('iframe', {
                src: video,
                title: text || 'Video',
                allow: 'autoplay; fullscreen; picture-in-picture',
                allowfullscreen: '',
                referrerpolicy: 'strict-origin-when-cross-origin',
            });
        } else if (/\.(mp4|webm|ogv|mov)(\?|#|$)/i.test(link.href)) {
            content = create('video', {src: link.href, controls: '', autoplay: '', playsinline: ''});
        } else {
            content = create('img', {src: link.href, alt: text});
        }
        stage.replaceChildren(content);
        caption.textContent = video ? '' : text;
        dialog.classList.toggle('moon-lightbox--group', items.length > 1);
    };

    /**
     * Build the dialog at the first use.
     */
    const build = () => {
        dialog = create('dialog', {'class': 'moon-lightbox', 'aria-label': 'Lightbox'});
        stage = create('div', {'class': 'moon-lightbox__stage'});
        caption = create('p', {'class': 'moon-lightbox__caption'});
        const button = (name, label, icon, action) => {
            const element = create('button', {
                type: 'button',
                'class': 'moon-lightbox__button moon-lightbox__' + name,
                'aria-label': label,
            });
            element.textContent = icon;
            element.addEventListener('click', action);
            return element;
        };
        dialog.append(
            button('close', 'Close', '\u00d7', () => dialog.close()),
            button('previous', 'Previous', '\u2039', () => show(index - 1)),
            button('next', 'Next', '\u203a', () => show(index + 1)),
            stage,
            caption
        );
        // A click beside the picture closes the dialog; the browser handles the Escape key and the focus.
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog || event.target === stage) {
                dialog.close();
            }
        });
        dialog.addEventListener('close', () => {
            stage.replaceChildren();
            document.documentElement.classList.remove('moon-lightbox-open');
        });
        dialog.addEventListener('keydown', (event) => {
            if (items.length > 1 && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
                const forward = (event.key === 'ArrowRight') !== (document.documentElement.dir === 'rtl');
                show(index + (forward ? 1 : -1));
            }
        });
        document.body.append(dialog);
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }
        const selector = selectors.find((candidate) => event.target.closest(candidate));
        if (!selector) {
            return;
        }
        event.preventDefault();
        const link = event.target.closest(selector);
        // Sliders repeat their slides: every address once.
        items = [...document.querySelectorAll(selector)]
            .filter((item, position, all) => item === link
                || (item.href !== link.href && all.findIndex((other) => other.href === item.href) === position));
        if (!dialog) {
            build();
        }
        show(items.indexOf(link));
        document.documentElement.classList.add('moon-lightbox-open');
        dialog.showModal();
    });

    window.MoonLightbox = {
        /**
         * Open the links of a selector in the lightbox.
         *
         * @param {String} selector
         */
        bind(selector) {
            if (!selectors.includes(selector)) {
                selectors.push(selector);
            }
        },
    };
})();
