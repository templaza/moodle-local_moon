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
 * Moon element tk_photos: output.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use local_moon\kit\widgets;

global $OUTPUT;

$photos = [];
foreach (widgets::items($this->params, 'tk_images') as $index => $item) {
    if ($image = widgets::image($item, 'image')) {
        $photos[] = ['image' => $image, 'alt' => widgets::text($item, 'alt'), 'number' => $index + 1];
    }
}
$value = widgets::text($this->params, 'tk_value');
$text = widgets::text($this->params, 'tk_text');
if ($photos) {
    echo $OUTPUT->render_from_template('local_moon/kit/photos', ['photos' => $photos, 'value' => $value, 'text' => $text,
        'hasbadge' => $value . $text !== '']);
}
