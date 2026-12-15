<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Moon element contact_info: output.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\output\kit_strings;

global $OUTPUT;

$params = $this->params;
$text = function(string $field) use ($params): string {
    $value = trim((string) $params->get($field, ''));
    return $value !== '' ? $value : kit_strings::get($field);
};
$email = $text('contact_email');
$phone = $text('contact_phone');
$address = $text('contact_address');

$items = [];
if ($email !== '') {
    $items[] = ['icon' => 'fa-solid fa-envelope', 'label' => kit_strings::get('contact_email_label'),
        'value' => $email, 'href' => 'mailto:' . $email];
}
if ($phone !== '') {
    $items[] = ['icon' => 'fa-solid fa-phone', 'label' => kit_strings::get('contact_phone_label'),
        'value' => $phone, 'href' => 'tel:' . preg_replace('/[^0-9+]/', '', $phone)];
}
if ($address !== '') {
    $items[] = ['icon' => 'fa-solid fa-location-dot', 'label' => kit_strings::get('contact_address_label'),
        'value' => $address, 'href' => ''];
}

echo $OUTPUT->render_from_template('local_moon/contact_info', [
    'label' => format_string($text('contact_label')),
    'title' => format_string($text('contact_title')),
    'desc' => format_text($text('contact_desc'), FORMAT_PLAIN),
    'items' => $items,
]);
