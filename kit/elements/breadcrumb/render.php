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
 * The theme kit output of the Moon element breadcrumb: the banner of a course page shows the full course name.
 *
 * The breadcrumb itself comes from Moon; it only knows the short name (for example "BUS102") and prints an h2.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG, $PAGE;

if (\local_moon\kit\learning_page::is_page($PAGE)) {
    // The learning page has its own head.
    return;
}

$bannertitle = \local_moon\kit\page::banner_title($PAGE);
$bannertrail = fn(array $items): array => \local_moon\kit\page::banner_trail($PAGE, $items);
// The button of a page ("Search wikis", "Reset Dashboard for all users") stands above the content, see core_renderer::page_actions().
$this->params->set('show_page_button', 0);
ob_start();
require($CFG->dirroot . '/local/moon/elements/breadcrumb/render.php');
$banner = ob_get_clean();
if ($PAGE->pagelayout === 'course' && $PAGE->course->id != SITEID) {
    $options = ['context' => \context_course::instance($PAGE->course->id)];
    $short = '<h2 class="breadcrumb-heading">' . format_string($PAGE->course->shortname, true, $options) . '</h2>';
    $full = '<h2 class="breadcrumb-heading">' . format_string($PAGE->course->fullname, true, $options) . '</h2>';
    $banner = str_replace($short, $full, $banner);
}
// The banner holds the title of the page, so it is the main heading. A blog entry prints its own h1 below the banner.
if (!($PAGE->pagetype === 'blog-index' && optional_param('entryid', 0, PARAM_INT))) {
    $banner = preg_replace('~<h2 (class="breadcrumb-heading")>(.*?)</h2>~s', '<h1 $1>$2</h1>', $banner, 1);
}
echo $banner;
