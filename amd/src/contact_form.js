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
 * Contact Form element: client-side validation and AJAX submit.
 *
 * @module    local_moon/contact_form
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
define('local_moon/contact_form', ['core/ajax', 'core/str'], function(Ajax, Str) {
    'use strict';

    var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var PHONE = /^[0-9+().\-\s]{6,40}$/;

    /**
     * Check one field and mark it valid/invalid.
     * @param {HTMLElement} field
     * @returns {boolean}
     */
    function check(field) {
        var value = field.value.trim();
        var ok = true;
        if (field.required && value === '') {
            ok = false;
        } else if (value !== '' && field.type === 'email') {
            ok = EMAIL.test(value);
        } else if (value !== '' && field.type === 'tel') {
            ok = PHONE.test(value);
        } else if (field.tagName === 'TEXTAREA' && field.required) {
            ok = value.length >= 10;
        }
        field.classList.toggle('is-invalid', !ok);
        field.setAttribute('aria-invalid', ok ? 'false' : 'true');
        return ok;
    }

    /**
     * Show a message under the form.
     * @param {HTMLElement} box
     * @param {string} text
     * @param {boolean} success
     */
    function status(box, text, success) {
        box.className = 'moon-contact-form__status mt-3 alert ' + (success ? 'alert-success' : 'alert-danger');
        box.textContent = text;
    }

    return {
        /**
         * @param {string} formid
         * @param {boolean} loginrequired true when the visitor is logged in (sends the session).
         */
        init: function(formid, loginrequired) {
            var form = document.getElementById(formid);
            if (!form || form.dataset.moonInit) {
                return;
            }
            form.dataset.moonInit = '1';
            var fields = form.querySelectorAll('input.form-control, textarea.form-control');
            var button = form.querySelector('button[type="submit"]');
            var box = form.querySelector('.moon-contact-form__status');

            fields.forEach(function(field) {
                field.addEventListener('blur', function() {
                    if (field.value.trim() !== '' || field.classList.contains('is-invalid')) {
                        check(field);
                    }
                });
                field.addEventListener('input', function() {
                    if (field.classList.contains('is-invalid')) {
                        check(field);
                    }
                });
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var firstbad = null;
                fields.forEach(function(field) {
                    if (!check(field) && !firstbad) {
                        firstbad = field;
                    }
                });
                if (firstbad) {
                    firstbad.focus();
                    return;
                }
                var data = {
                    firstname: form.elements.firstname.value.trim(),
                    lastname: form.elements.lastname.value.trim(),
                    email: form.elements.email.value.trim(),
                    phone: form.elements.phone ? form.elements.phone.value.trim() : '',
                    message: form.elements.message.value.trim(),
                    website: form.elements.website.value,
                    pageurl: window.location.href,
                    phonemode: form.dataset.phonemode || 'required',
                    phonetoken: form.dataset.phonetoken || ''
                };
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                Ajax.call([{methodname: 'local_moon_submit_contact_form', args: data}], true, !!loginrequired)[0]
                    .then(function(result) {
                        if (result.status) {
                            status(box, form.dataset.success || result.message, true);
                            form.elements.message.value = '';
                        } else {
                            status(box, result.message, false);
                        }
                        return result;
                    })
                    .catch(function() {
                        return Str.get_string('contactform_failed', 'local_moon').then(function(s) {
                            status(box, s, false);
                            return s;
                        });
                    })
                    .then(function() {
                        button.disabled = false;
                        button.removeAttribute('aria-busy');
                        return null;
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
