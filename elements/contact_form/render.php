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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;
global $OUTPUT, $PAGE, $USER;

$params = $this->params;
$formid = 'moon-contact-form-' . $this->id;
$loggedin = isloggedin() && !isguestuser();

$showphone = (int) $params->get('show_phone', 1) === 1;
$successmessage = trim((string) $params->get('success_message', ''));

$phonemode = !$showphone ? 'off' : ((int) $params->get('phone_required', 1) === 1 ? 'required' : 'optional');

$context = [
    'formid'         => $formid,
    'card'           => (int) $params->get('card_style', 1) === 1,
    'showphone'      => $showphone,
    'phonerequired'  => $showphone && (int) $params->get('phone_required', 1) === 1,
    'phonemode'      => $phonemode,
    'phonetoken'     => \local_moon\external\submit_contact_form::phone_token($phonemode),
    'placeholder'    => format_string($params->get('message_placeholder', '') ?: get_string('contactform_message_placeholder_default', 'local_moon'), true, ['escape' => false]),
    'buttontext'     => format_string($params->get('button_text', '') ?: get_string('submit'), true, ['escape' => false]),
    'firstname'      => $loggedin ? $USER->firstname : '',
    'lastname'       => $loggedin ? $USER->lastname : '',
    'email'          => $loggedin ? $USER->email : '',
    'phonevalue'     => $loggedin ? ($USER->phone1 ?: $USER->phone2) : '',
    'successmessage' => $successmessage !== '' ? $successmessage : '',
];

echo $OUTPUT->render_from_template('local_moon/elements/contact_form/default', $context);

$PAGE->requires->js_call_amd('local_moon/contact_form', 'init', [$formid, $loggedin]);
