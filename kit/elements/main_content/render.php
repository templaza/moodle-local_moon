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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * The theme kit output of the Moon element main_content: around it the learning page of a course.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG, $PAGE;

ob_start();
require($CFG->dirroot . '/local/moon/elements/main_content/render.php');
$content = ob_get_clean();
if (\local_moon\kit\learning_page::is_page($PAGE)) {
    $content = \local_moon\kit\learning_page::render($content);
} else if (\local_moon\kit\learning_page::has_lessons($PAGE)) {
    $content = \local_moon\kit\learning_page::type_styles() . $content;
}
echo $content;
