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
use local_moon\library\framework;
use local_moon\library\helper\header;
use local_moon\library\helper\style;
global $OUTPUT, $PAGE, $SITE, $CFG, $FULLME;

$primary = new core\navigation\output\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$fullme = $FULLME;
if (\local_moon\kit\course_details::is_page($PAGE) || \local_moon\kit\learning_page::is_page($PAGE)) {
    // The detail page and the learning page of a course belong to "Courses". Moodle compares the custom menu with this address only.
    $FULLME = (new moodle_url('/course/index.php'))->out(false);
}
$primarymenu = $primary->export_for_template($renderer);
$FULLME = $fullme;

$theme = framework::get_theme();
$params = \local_moon\kit\site_logo::follow($theme->get_params(), $theme->name);

$header = $params->get('header', TRUE);
$mode = $params->get('header_mode', 'horizontal');
$header_mode = [
    'is_horizontal' => $header && $mode === 'horizontal',
    'is_stacked' => $header && $mode === 'stacked',
    'is_sidebar' => $header && $mode === 'sidebar',
];

// Logo options
$logo = new \stdClass();
$logo_type = $params->get('logo_type', 'image'); // Logo Type

$logo->class = 'moon-logo-' . $logo_type;
$logo->text = $params->get('logo_text', \format_string($SITE->shortname, true, ['context' => \context_course::instance(SITEID), "escape" => false]));
if ($logo_type == 'text') {
    $logo->is_text = true;
    $logo->tag_line = $params->get('tag_line', ''); // Logo Tagline
    if ($logo->tag_line) {
        $logo->has_tagline = true;
    } else {
        $logo->has_tagline = false;
    }
} else {
    // Logo file
    $logo->is_text = false;
    // Alternative text of the logo image: the site name. The "Logo text" option belongs to the
    // text logo and is hidden in the settings when an image logo is used, so it must not be read
    // out by screen readers for the image.
    $logo->alt = \format_string($SITE->fullname, true, ['context' => \context_course::instance(SITEID), "escape" => false]);
    $logo->class .= ' d-flex align-items-center';
    $system_logo = $OUTPUT->should_display_navbar_logo() ? $OUTPUT->get_compact_logo_url() : '';
    $logo->default = $params->get('default_logo', $system_logo);
    $logo->default_dark = $params->get('default_logo_dark', $system_logo);
    $logo->has_mobile = false;
    $logo->sticky_header = $params->get('sticky_header_logo', $system_logo);
    $logo->sticky_header_dark = $params->get('sticky_header_logo_dark', $system_logo);

    $default_logo_width  = trim((string) $params->get('default_logo_width', ''));
    $default_logo_height = trim((string) $params->get('default_logo_height', ''));
    $style = new style('.moon-logo', '', true);

    if ($default_logo_width !== '' && preg_match('/^\d+(\.\d+)?(px|rem|em|%|vw|vh)?$/', $default_logo_width)) {
        $style->child('.moon-logo-image > .moon-logo-desktop')->add_css('max-width', $default_logo_width);
    }
    if ($default_logo_height !== '' && preg_match('/^\d+(\.\d+)?(px|rem|em|%|vw|vh)?$/', $default_logo_height)) {
        $style->child('.moon-logo-image > .moon-logo-desktop')->add_css('max-height', $default_logo_height);
    }
    // Mobile logo: shown instead of the default logo below the header breakpoint.
    $mobile_logo = trim((string) $params->get('mobile_logo', ''));
    if ($mobile_logo !== '') {
        $mobile_logo_dark = trim((string) $params->get('mobile_logo_dark', ''));
        $logo->has_mobile = true;
        $logo->mobile = $mobile_logo;
        $logo->mobile_dark = $mobile_logo_dark !== '' ? $mobile_logo_dark : $mobile_logo;

        $mobile_logo_width  = trim((string) $params->get('mobile_logo_width', ''));
        $mobile_logo_height = trim((string) $params->get('mobile_logo_height', ''));
        if ($mobile_logo_width !== '' && preg_match('/^\d+(\.\d+)?(px|rem|em|%|vw|vh)?$/', $mobile_logo_width)) {
            $style->child('.moon-logo-image > .moon-logo-mobile')->add_css('max-width', $mobile_logo_width);
        }
        if ($mobile_logo_height !== '' && preg_match('/^\d+(\.\d+)?(px|rem|em|%|vw|vh)?$/', $mobile_logo_height)) {
            $style->child('.moon-logo-image > .moon-logo-mobile')->add_css('max-height', $mobile_logo_height);
        }

        $breakpoints = ['sm' => 576, 'md' => 768, 'lg' => 992, 'xl' => 1200, 'xxl' => 1400];
        $header_breakpoint = $params->get('header_breakpoint', 'lg');
        $document = framework::get_document();
        if ($header_breakpoint === 'always') {
            $document->add_style_declaration('.moon-logo .moon-logo-image > .moon-logo-desktop{display:none !important}');
        } else {
            $breakpoint = $breakpoints[$header_breakpoint] ?? $breakpoints['lg'];
            $document->add_style_declaration('@media (max-width: ' . ($breakpoint - 0.02) . 'px){'
                . '.moon-logo .moon-logo-image > .moon-logo-desktop{display:none !important}}');
            $document->add_style_declaration('@media (min-width: ' . $breakpoint . 'px){'
                . '.moon-logo .moon-logo-image > .moon-logo-mobile{display:none !important}}');
        }
    }
    $style->render();
}

$logo->link_type = $params->get('logo_link_type', 'default');
$logo->is_link = $logo->link_type !== 'none';

$logo->link = $CFG->wwwroot;
$logo->link_target = '_self';
$logo->link_rel = '';

if ($logo->link_type === 'custom') {
    $url = trim((string) $params->get('logo_link_custom', ''));
    // Allow only well-formed absolute URLs; fall back to site root if empty/invalid.
    $logo->link = clean_param($url, PARAM_URL) ?: $CFG->wwwroot;

    if (!empty($params->get('logo_link_target_blank', 0))) {
        $logo->link_target = '_blank';
        $logo->link_rel = 'noopener noreferrer';
    }
} elseif ($logo->link_type === 'none') {
    $logo->link = '';
}

$header_options = new header($mode);

$addblockbutton = $OUTPUT->addblockbutton('side-pre');
$drawer_html = $OUTPUT->blocks('side-pre');
$has_drawer = (strpos($drawer_html, 'data-block=') !== false || !empty($addblockbutton));
$templatecontext = [
    'output' => $OUTPUT,
    'primarymoremenu' => $primarymenu['moremenu'],
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'header_mode' => $header_mode,
    'headeroptions' => $header_options->get_options(),
    'logo' => $logo,
    'has_drawer' => $has_drawer,
    'drawer_html' => $drawer_html,
];

echo $OUTPUT->render_from_template('local_moon/header', $templatecontext);