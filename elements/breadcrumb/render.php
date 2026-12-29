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

defined('MOODLE_INTERNAL') || die;
use local_moon\library\helper\style;
global $OUTPUT, $PAGE;
$show_admin = (int) $this->params->get('show_admin', 0);
if (is_siteadmin() && $show_admin==0) {
    return;
}
if (\local_moon\kit\course_details::is_page($PAGE)) {
    // Themes with the course pages of the kit: the banner introduces the course.
    echo $OUTPUT->render_from_template('local_moon/kit/course_head', \local_moon\kit\course_details::export_head($PAGE->course));
    return;
}
$heading = '';
// Items can hold text that people typed (course and activity names): get_content() filters and cleans it.
$breadcrumbs = array_map(static function($item) {
    return (object) [
        'text' => method_exists($item, 'get_content') ? $item->get_content() : format_string((string) $item->text),
        'action' => $item->action,
    ];
}, $PAGE->navbar->get_items());
// Skip an item that repeats the text of the item before it (e.g. "Home / Home / Profile" when the
// site node has the same name as the home node), like Boost's navbar does.
$uniquebreadcrumbs = [];
$previoustext = null;
foreach ($breadcrumbs as $item) {
    $text = trim(strip_tags((string) $item->text));
    if ($text !== $previoustext) {
        $uniquebreadcrumbs[] = $item;
    }
    $previoustext = $text;
}
$breadcrumbs = $uniquebreadcrumbs;
if (isset($bannertrail)) {
    // The theme kit starts the path at the course.
    $breadcrumbs = $bannertrail($breadcrumbs);
}
$show_heading = (int) $this->params->get('show_heading', 1);
$show_page_button = (int) $this->params->get('show_page_button', 1);
// Error pages (core_renderer::fatal_error()) point the page at the site home, so the navbar only
// holds "Home" and the banner would read "Home". Detect them (the URL is the site home but another
// script is running) and show "Error" instead, with "Home / Error" as breadcrumb.
global $SCRIPT;
if (count($breadcrumbs) <= 1 && $PAGE->has_set_url() && $PAGE->url->compare(new moodle_url('/'), URL_MATCH_BASE)
        && !empty($SCRIPT) && $SCRIPT !== '/index.php') {
    $breadcrumbs[] = (object) ['text' => get_string('error'), 'action' => null];
}
$lastitem = end($breadcrumbs);
if($lastitem){
    $heading = $lastitem->text;
}

if (!empty($bannertitle)) {
    $heading = $bannertitle;
}

if($heading==''){
    $heading =  $PAGE->heading;
}

$heading_content = $show_heading ? '<h2 class="breadcrumb-heading">' . $heading . '</h2>' : '';
$heading_content .= $show_page_button ? $PAGE->button : '';
if (!empty($heading_content)) {
    $heading_content = '<div class="pagetitle d-flex justify-content-between">' . $heading_content . '</div>';
}

$breadcrumb_html = '<nav aria-label="breadcrumb">';
$breadcrumb_html .= '<ol class="breadcrumb">';
foreach ($breadcrumbs as $key => $item) {
    $url = $item->action instanceof moodle_url ? $item->action->out() : '';
    $text = !empty($url) && $key < count($breadcrumbs) - 1 ? '<a href="' . $url . '">' . $item->text . '</a>' : '<span>' . $item->text . '</span>';
    if ($key == count($breadcrumbs) - 1) {
        $breadcrumb_html .= '<li class="breadcrumb-item active" aria-current="page">' . $text . '</li>';
    } else {
        $breadcrumb_html .= '<li class="breadcrumb-item">' . $text . '</li>';
    }
}
$breadcrumb_html .= '</ol>';
$breadcrumb_html .= '</nav>';
echo "<div class='pageinfo-block'>{$heading_content}{$breadcrumb_html}</div>";

$heading_font_style   =   $this->params->get('heading_font_style');
if (!empty($heading_font_style)) {
    style::render_typography('#'.$this->id.' .breadcrumb-heading', $heading_font_style, null, $this->is_root);
}

$content_font_style =   $this->params->get('content_font_style');
if (!empty($content_font_style)) {
    style::render_typography('#'.$this->id.' .breadcrumb-item > *', $content_font_style, null, $this->is_root);
}