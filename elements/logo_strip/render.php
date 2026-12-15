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
 * Moon element logo_strip: output.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\output\kit_strings;

global $OUTPUT;

$params = $this->params;
$title = trim((string) $params->get('partners_title', ''));
$logos = [];
for ($i = 1; $i <= 6; $i++) {
    $image = trim((string) $params->get('partner_logo_' . $i, ''));
    if ($image === '') {
        continue;
    }
    $link = trim((string) $params->get('partner_link_' . $i, ''));
    $logos[] = [
        'image' => $image,
        'link' => ($link !== '' && $link !== '#') ? $link : '',
        'external' => (bool) preg_match('~^https?://~i', $link),
        'alt' => kit_strings::get('partners_logo_alt', $i),
    ];
}
if (!$logos) {
    return;
}
echo $OUTPUT->render_from_template('local_moon/logo_strip', [
    'title' => format_string($title !== '' ? $title : kit_strings::get('partners_title_field_default')),
    'logos' => $logos,
    'count' => count($logos),
]);
