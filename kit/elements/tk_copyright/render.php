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
 * Moon element tk_copyright: output.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use local_moon\kit\widgets;

global $OUTPUT;

$links = [];
foreach (widgets::items($this->params, 'tk_links') as $item) {
    if (($text = widgets::text($item, 'text')) !== '' && ($url = widgets::url($item, 'url')) !== '') {
        $links[] = ['text' => $text, 'url' => $url];
    }
}
$name = widgets::text($this->params, 'tk_name')
    ?: format_string(get_site()->fullname, true, ['context' => \context_system::instance(), 'escape' => false]);
$text = widgets::text($this->params, 'tk_text') ?: get_string('kit_copyright_default', 'local_moon');
echo $OUTPUT->render_from_template('local_moon/kit/copyright', [
    // The year follows the calendar of the site: nothing to change every January.
    'text' => strtr($text, ['{year}' => userdate(time(), '%Y'), '{name}' => $name]),
    'links' => $links, 'haslinks' => !empty($links),
]);
