/**
 * Moon countdown widget: counts down to the Unix timestamp in data-time (seconds).
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
'use strict';

(function () {
    const pad = (n) => (n < 10 ? '0' : '') + n;
    const start = (el) => {
        const target = parseInt(el.dataset.time, 10) * 1000;
        if (!target) {
            return;
        }
        const parts = {};
        ['days', 'hours', 'minutes', 'seconds'].forEach((key) => {
            parts[key] = el.querySelector('.' + key + ' .count');
        });
        let timer = null;
        const tick = () => {
            let left = Math.max(0, Math.floor((target - Date.now()) / 1000));
            if (left === 0) {
                clearInterval(timer);
                const expired = document.createElement('div');
                expired.className = 'countdown-expired';
                expired.textContent = el.dataset.expired || '';
                el.replaceChildren(expired);
                return;
            }
            const days = Math.floor(left / 86400);
            left -= days * 86400;
            const hours = Math.floor(left / 3600);
            left -= hours * 3600;
            const minutes = Math.floor(left / 60);
            const values = {days: pad(days), hours: pad(hours), minutes: pad(minutes), seconds: pad(left - minutes * 60)};
            Object.keys(values).forEach((key) => {
                if (parts[key]) {
                    parts[key].textContent = values[key];
                }
            });
        };
        tick();
        timer = setInterval(tick, 1000);
    };
    const ready = () => document.querySelectorAll('.as-countdown[data-time]').forEach(start);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', ready);
    } else {
        ready();
    }
}());
