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
 * Activity header: instructions and completion, plus the dates and the buttons that Moodle 5.3 puts in the page
 * header. The theme kit shows a banner in place of that header on activity pages, so they are printed here. The course page has
 * the header itself (element full_header) and does not need them twice.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG, $PAGE;

ob_start();
require($CFG->dirroot . '/local/moon/elements/activity_header/render.php');
$activityheader = ob_get_clean();

if ($PAGE->pagelayout === 'course') {
    echo $activityheader;
    return;
}

$actions = '';
foreach ($PAGE->get_header_actions() as $action) {
    $actions .= html_writer::div($action, 'header-action');
}
$extras = '';
if (method_exists($PAGE, 'get_header_extras')) {
    foreach ($PAGE->get_header_extras() as $extra) {
        $extras .= html_writer::div($extra, 'header-extra');
    }
}
if ($activityheader !== '' || $actions !== '' || $extras !== '') {
    // Moodle's scripts for the completion button look for "page-heading".
    echo html_writer::div(
        ($extras === '' ? '' : html_writer::div($extras, 'tk-activity-top__dates'))
            . ($actions === '' ? '' : html_writer::div($actions, 'tk-activity-top__actions')),
        'tk-activity-top',
        ['data-for' => 'page-heading']
    );
}
\local_moon\kit\page::$actionsshown = true;
echo $activityheader;
