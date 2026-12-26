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
 * Behaviour of the theme widgets: course tabs, price switch and newsletter form.
 *
 * @module     local_moon/kit_widgets
 * @copyright  Copyright (C) 2026 MoonFrame.work.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define('local_moon/kit_widgets', ['core/ajax', 'core/str'], function(Ajax, Str) {
    /**
     * Mark one button of a group as pressed.
     * @param {NodeList} buttons
     * @param {HTMLElement} current
     */
    function press(buttons, current) {
        buttons.forEach(function(button) {
            button.setAttribute('aria-pressed', button === current ? 'true' : 'false');
        });
    }

    return {
        /**
         * Show the courses of the chosen tab.
         * @param {string} id
         */
        tabs: function(id) {
            var root = document.getElementById(id);
            if (!root) {
                return;
            }
            var buttons = root.querySelectorAll('.tk-tab');
            var cards = root.querySelectorAll('.tk-card');
            buttons.forEach(function(button) {
                button.addEventListener('click', function() {
                    press(buttons, button);
                    cards.forEach(function(card) {
                        var tabs = (card.dataset.tabs || '').split(' ');
                        card.hidden = button.dataset.tab !== '' && tabs.indexOf(button.dataset.tab) < 0;
                    });
                });
            });
        },

        /**
         * Switch the prices between monthly and yearly.
         * @param {string} id
         */
        pricing: function(id) {
            var root = document.getElementById(id);
            if (!root) {
                return;
            }
            var buttons = root.querySelectorAll('.tk-tab');
            buttons.forEach(function(button) {
                button.addEventListener('click', function() {
                    press(buttons, button);
                    root.querySelectorAll('[data-monthly]').forEach(function(price) {
                        price.textContent = price.dataset[button.dataset.period];
                    });
                });
            });
        },

        /**
         * Send the address to the site support contact (local_moon contact form service).
         * @param {string} id
         * @param {boolean} loggedin
         */
        newsletter: function(id, loggedin) {
            var form = document.getElementById(id);
            if (!form || form.dataset.ready) {
                return;
            }
            form.dataset.ready = '1';
            var field = form.elements.email;
            var button = form.querySelector('button[type="submit"]');
            var status = form.querySelector('.tk-newsletter__status');
            var say = function(text, good) {
                status.textContent = text;
                status.classList.toggle('is-error', !good);
            };
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var bad = !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim());
                field.setAttribute('aria-invalid', bad ? 'true' : 'false');
                if (bad) {
                    Str.get_string('invalidemail').then(function(text) {
                        say(text, false);
                        return text;
                    }).catch(function() {
                        say('', false);
                    });
                    field.focus();
                    return;
                }
                button.disabled = true;
                Ajax.call([{methodname: 'local_moon_submit_contact_form', args: {
                    firstname: form.dataset.firstname,
                    lastname: form.dataset.lastname,
                    email: field.value.trim(),
                    phone: '',
                    message: form.dataset.message,
                    website: form.elements.website.value,
                    pageurl: window.location.href,
                    phonemode: 'off',
                    phonetoken: form.dataset.token
                }}], true, !!loggedin)[0].then(function(result) {
                    say(result.status ? form.dataset.success : result.message, result.status);
                    if (result.status) {
                        field.value = '';
                    }
                    button.disabled = false;
                    return result;
                }).catch(function() {
                    button.disabled = false;
                    Str.get_string('contactform_failed', 'local_moon').then(function(text) {
                        say(text, false);
                        return text;
                    }).catch(function() {
                        say('', false);
                    });
                });
            });

            // Until now the attribute of the form kept the browser from leaving the page. Send what was asked for meanwhile.
            form.onsubmit = null;
            if (form.dataset.pending) {
                delete form.dataset.pending;
                button.click();
            }
        }
    };
});
