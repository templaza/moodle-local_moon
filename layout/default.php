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

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');
use local_moon\library\element\layout;
use local_moon\library\features;
use local_moon\library\framework;

// Pages that need the whole window (the assignment grader) and pop-up windows: no header, banner or footer.
if (in_array($PAGE->pagelayout, ['embedded', 'popup'], true)) {
    require(__DIR__ . '/embedded.php');
    return;
}

// Upgrade, installation and maintenance pages: no menus, blocks or layout, which take too much memory without caches.
if ($PAGE->pagelayout === 'maintenance') {
    require(__DIR__ . '/maintenance.php');
    return;
}

// Moon Asset Manager.
$document = framework::get_document();
$params = framework::get_theme()->get_params();

$header = $params->get('header', TRUE);
$header_mode = $params->get('header_mode', 'horizontal');
$offcanvas_heading_text = $params->get('offcanvas_heading_text', '');
$layout_container_class = ['moon-layout-container']; // container class
$layout_content_class = ['moon-layout-content'];
$sidebar_content = '';
if ($header && !empty($header_mode) && $header_mode == 'sidebar') {
    $layout_content_class[] = 'has-sidebar';
    $header_sidebar_menu_mode = $params->get('header_sidebar_menu_mode', 'left');
    if ($header_sidebar_menu_mode == 'topbar') {
        $sidebar_position = $params->get('sidebar_position', 'left');
    } else {
        $sidebar_position = $header_sidebar_menu_mode;
    }
    $layout_content_class[] = 'sidebar-dir-' . $sidebar_position;
    array_push($layout_container_class, 'row', 'g-0');
    $layout_content_class[] = 'col';
    $sidebar_content = $document->include('sidebar', [], true);
}

// Add block button in editing mode.
$addblockbutton = $OUTPUT->addblockbutton();

if (isloggedin()) {
    $courseindexopen = (get_user_preferences('drawer-open-index', true) == true);
    $blockdraweropen = (get_user_preferences('drawer-open-block') == true);
} else {
    $courseindexopen = false;
    $blockdraweropen = false;
}

if (defined('BEHAT_SITE_RUNNING') && get_user_preferences('behat_keep_drawer_closed') != 1) {
    $blockdraweropen = true;
}

$extraclasses = ['uses-drawers', 'moon-layout'];
if ($courseindexopen) {
    $extraclasses[] = 'drawer-open-index';
}

$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
if (!$hasblocks) {
    $blockdraweropen = false;
}
// Secure layout (e.g. quiz in a secure window): no way out of the page, so no course index (not even built, or its
// JavaScript still runs), and the blocks (quiz navigation) are shown on the page because the Moon header with the
// drawer buttons is not there.
$issecure = $PAGE->pagelayout === 'secure';
$courseindex = $issecure ? '' : core_course_drawer();
if ($courseindex && \local_moon\kit\learning_page::is_page($PAGE)) {
    // The learning page shows the course index in its own column.
    \local_moon\kit\learning_page::$courseindex = $courseindex;
    $courseindex = '';
}
if (!$courseindex) {
    $courseindexopen = false;
}

$bodyattributes = $OUTPUT->body_attributes($extraclasses);
// In `local/moon/layout/default.php`
$forceblockdraweropen = method_exists($OUTPUT, 'firstview_fakeblocks') ? $OUTPUT->firstview_fakeblocks() : false;

$buildregionmainsettings = !$PAGE->include_region_main_settings_in_header_actions() && !$PAGE->has_secondary_navigation();
// If the settings menu will be included in the header then don't add it here.
$regionmainsettingsmenu = $buildregionmainsettings ? $OUTPUT->region_main_settings_menu() : false;

$coursefullname = ($PAGE->course?->fullname) ? format_string(
    $PAGE->course->fullname,
    true,
    ['context' => context_course::instance($PAGE->course->id), 'escape' => false],
) : '';
$courseurl = $PAGE->course ? new \core\url('/course/view.php', ['id' => $PAGE->course->id]) : null;

// Render the layout first: elements and theme-wide scripts must request their <head> assets before the header is printed.
$layoutbuilder = layout::render('root');
$document->get_scripts();
if ((int) $CFG->branch < 500) {
    features::offcanvas_4x($PAGE);
}

$templatecontext = [
    'output' => $OUTPUT,
    'coursefullname' => $coursefullname,
    'courseurl' => $courseurl ? $courseurl->out(false) : null,
    'offcanvas_heading_text' => $offcanvas_heading_text,
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'issecure' => $issecure,
    'bodyattributes' => $bodyattributes,
    'courseindexopen' => $courseindexopen,
    'blockdraweropen' => $blockdraweropen,
    'courseindex' => $courseindex,
    'forceblockdraweropen' => $forceblockdraweropen,
    'regionmainsettingsmenu' => $regionmainsettingsmenu,
    'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
    'addblockbutton' => $addblockbutton,
    'document' => $document,
    'layoutbuilder' => $layoutbuilder,
    'has_sidebar' => $header_mode == 'sidebar',
    'layout_container_class' => implode(' ', $layout_container_class),
    'layout_content_class' => implode(' ', $layout_content_class),
    'sidebar_content' => $sidebar_content,
];

echo \local_moon\kit\footer_links::place($OUTPUT->render_from_template('local_moon/default', $templatecontext), $PAGE);