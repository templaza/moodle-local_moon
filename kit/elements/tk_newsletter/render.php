<?php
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
 * Moon element tk_newsletter: output.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use local_moon\kit\widgets;

global $OUTPUT, $PAGE;

// The address goes to the site support contact through the contact form service of the Moon Framework: validated, limited to
// one message a minute per visitor, and nothing is stored on the site.
$formid = 'tk-newsletter-' . $this->id;
echo $OUTPUT->render_from_template('local_moon/kit/newsletter', [
    'id' => $formid,
    'hint' => widgets::text($this->params, 'tk_hint') ?: get_string('kit_email_hint_default', 'local_moon'),
    'button' => widgets::text($this->params, 'tk_button') ?: get_string('kit_newsletter_button', 'local_moon'),
    'success' => widgets::text($this->params, 'tk_success') ?: get_string('kit_newsletter_success', 'local_moon'),
    'note' => widgets::text($this->params, 'tk_note'),
    'token' => \local_moon\external\submit_contact_form::phone_token('off'),
]);
$PAGE->requires->js_call_amd('local_moon/kit_widgets', 'newsletter', [$formid, isloggedin() && !isguestuser()]);
