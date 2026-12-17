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
 * Moon element featured_courses: output.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\output\course_card;

global $OUTPUT;

$params = $this->params;
$category = $params->get('course_category', '');
$categories = is_array($category) ? $category : (json_decode((string) $category, true) ?: []);
$limit = max(1, (int) $params->get('course_limit', 6));

$courses = [];
if ($params->get('course_source', 'category') === 'latest') {
    // Newest visible courses of the whole site, so the block works on any site without choosing categories.
    $categories = [];
    $courses = \core_course_category::top()->get_courses(['recursive' => true, 'sort' => ['id' => -1],
        'limit' => $limit]);
}
foreach ($categories as $cat) {
    $id = is_array($cat) ? ($cat['value'] ?? 0) : $cat;
    $coursecat = \core_course_category::get((int) $id, IGNORE_MISSING);
    if ($coursecat) {
        $courses += $coursecat->get_courses(['sort' => ['sortorder' => 1]]);
    }
}
$courses = array_slice($courses, 0, $limit, true);
if (!$courses) {
    return;
}

// KC1-KC4: same card and the same figures as the Courses page.
$cards = [];
foreach ($courses as $course) {
    $cards[] = course_card::export($course);
}

echo $OUTPUT->render_from_template('local_moon/featured_courses', ['cards' => $cards]);
