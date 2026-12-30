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
 * Moon element tk_hero: output.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use local_moon\kit\widgets;

global $OUTPUT;

$params = $this->params;
$buttons = [];
foreach (widgets::items($params, 'tk_buttons') as $item) {
    $buttons[] = ['text' => widgets::text($item, 'text'),
        'url' => widgets::url($item, 'url') ?: '#', 'icon' => widgets::icon($item),
        'primary' => $item->get('style', 'primary') !== 'plain'];
}
$cards = [];
foreach (widgets::items($params, 'tk_cards') as $index => $item) {
    $cards[] = ['number' => $index + 1, 'icon' => widgets::icon($item), 'image' => widgets::image($item, 'image'),
        'title' => widgets::text($item, 'title'), 'text' => widgets::text($item, 'text'), 'url' => widgets::url($item, 'url')];
}
$faces = [];
foreach (widgets::items($params, 'tk_faces') as $item) {
    $faces[] = ['image' => widgets::image($item, 'image')];
}
$stars = min(5, max(0, (int) $params->get('tk_stars', 0)));
$proof = widgets::text($params, 'tk_proof');
echo $OUTPUT->render_from_template('local_moon/kit/hero', [
    'eyebrow' => widgets::text($params, 'tk_eyebrow'),
    'lines' => widgets::title(widgets::text($params, 'tk_title'), widgets::text($params, 'tk_highlight')),
    'text' => widgets::text($params, 'tk_text'),
    'buttons' => $buttons, 'hasbuttons' => !empty($buttons),
    'search' => (int) $params->get('tk_search', 0) === 1,
    'searchid' => 'tk-search-' . $this->id,
    'searchurl' => (new \moodle_url('/course/search.php'))->out(false),
    'searchhint' => widgets::text($params, 'tk_search_hint') ?: get_string('searchcourses'),
    'image' => widgets::image($params, 'tk_image'),
    'alt' => widgets::text($params, 'tk_image_alt'),
    'frame' => \local_moon\kit\photo::classes($params, widgets::image($params, 'tk_image')),
    'faces' => $faces,
    'stars' => $stars ? array_fill(0, $stars, true) : [],
    'starslabel' => $stars ? get_string('kit_stars_label', 'local_moon', $stars) : '',
    'proof' => $proof,
    'hasproof' => $faces || $proof !== '' || $stars,
    'cards' => $cards, 'hascards' => !empty($cards),
]);
