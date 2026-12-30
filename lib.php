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
use local_moon\library\framework;

$autoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once($autoload);
}
function local_moon_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $CFG;

    if ($context->contextlevel != CONTEXT_SYSTEM) {
        return false;
    }

    $fs = get_file_storage();
    $itemid = array_shift($args);
    $filename = array_pop($args);
    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';

    if ($filearea === 'event_description') {
        // Pictures of public site events, with the same access as in the calendar.
        if (!empty($CFG->forcelogin)) {
            require_login();
        }
        $file = \local_moon\output\events::category_file((int) $itemid, $filepath, $filename);
        if (!$file) {
            return false;
        }
        \core\session\manager::write_close();
        send_stored_file($file, HOURSECS, 0, $forcedownload, $options);
    }

    $file = $fs->get_file($context->id, 'local_moon', $filearea, $itemid, $filepath, $filename);

    if (!$file || $file->is_directory() || !\local_moon\library\helper\media::can_download($file)) {
        return false;
    }

    send_stored_file($file, 0, 0, $forcedownload, $options);
}

function local_moon_render_navbar_output() {
    $theme = framework::get_theme();
    $html = '';
    if (!$theme->is_moon()) {
        return $html;
    }
    $params = $theme->get_params();
    $color_mode_type = $params->get('astroid_color_mode_enable', 0);
    if ($color_mode_type != 1) {
        return $html;
    }
    $color_mode = $theme->get_color_mode();
    if ($color_mode) {
        $enable_color_mode_transform    =   $params->get('enable_color_mode_transform', 0);
        if (!$enable_color_mode_transform) {
            $attributes = [
                'class' => 'form-check-input switcher',
                'type' => 'checkbox',
                'role' => 'switch',
                'aria-label' => 'Color Mode',
                'name' => 'moon_color_mode',
            ];
            if ($color_mode == 'dark') {
                $attributes['checked'] = 'checked';
            }
            $html = html_writer::div(
                html_writer::div(html_writer::empty_tag('input', $attributes), 'form-check form-switch'),
                'd-flex align-items-center moon-color-mode'
            );
        }
    }
    return $html;
}
/**
 * Progress of the learning page, loaded again when a learner marks a lesson as done.
 *
 * @param array $args Arguments of the fragment; core_get_fragment() has checked the access to the context.
 * @return string
 */
function local_moon_output_fragment_learning_progress(array $args): string {
    global $PAGE;
    $context = $args['context'];
    if ($context->contextlevel !== CONTEXT_COURSE || !\local_moon\library\helper\utilities::has_learning_page($PAGE->theme->name)) {
        return '';
    }
    return \local_moon\kit\learning_page::render_progress(get_course($context->instanceid));
}

/**
 * Last step for the styles of a theme of the theme kit, set in {@see \local_moon\kit\styles::get()}. Moodle wants the name of a function here.
 *
 * @param string $css
 * @return string
 */
function local_moon_css_postprocess($css) {
    return \local_moon\kit\styles::keyboard_focus($css);
}
