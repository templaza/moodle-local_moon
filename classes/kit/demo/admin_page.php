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

namespace local_moon\kit\demo;

use local_moon\kit\course_lists;

/**
 * Admin page of a theme: import its demo content in one step, or remove it (theme/<name>/demo.php).
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class admin_page {
    /**
     * Print the page and run the chosen action. The caller has already checked the access with admin_externalpage_setup().
     *
     * @param string $theme Theme name.
     * @return void
     */
    public static function output(string $theme): void {
        global $CFG, $OUTPUT;
        $component = 'theme_' . $theme;
        $name = get_string('pluginname', $component);
        $importer = new importer($theme);
        $pageurl = new \moodle_url('/theme/' . $theme . '/demo.php');

        echo $OUTPUT->header();
        echo $OUTPUT->heading(get_string('kit_demo_import', 'local_moon', $name));

        $logger = function (string $line) {
            echo \html_writer::tag('li', s($line));
            if (ob_get_level()) {
                ob_flush();
            }
            flush();
        };

        if (optional_param('remove', 0, PARAM_BOOL) && confirm_sesskey()) {
            echo \html_writer::start_tag('ul', ['class' => 'list-unstyled']);
            (new importer($theme, $logger))->remove();
            echo \html_writer::end_tag('ul');
            echo $OUTPUT->notification(get_string('kit_demo_removed', 'local_moon'), \core\output\notification::NOTIFY_SUCCESS);
            // The words of the home page belong to the layout: they stay, and still speak of the demo.
            $layout = new \moodle_url('/local/moon/index.php', ['theme' => $theme], 'field-layout');
            $message = get_string('kit_demo_words', 'local_moon', $layout->out());
            echo $OUTPUT->notification($message, \core\output\notification::NOTIFY_WARNING, false);
            echo $OUTPUT->continue_button($pageurl);
            echo $OUTPUT->footer();
            return;
        }

        if (optional_param('courselists', 0, PARAM_BOOL) && confirm_sesskey()) {
            course_lists::turn_off();
            $message = get_string('kit_course_lists_done', 'local_moon', course_lists::settings_url()->out());
            echo $OUTPUT->notification($message, \core\output\notification::NOTIFY_SUCCESS, false);
            echo $OUTPUT->continue_button(new \moodle_url('/', ['redirect' => 0]));
            echo $OUTPUT->footer();
            return;
        }

        if (optional_param('images', 0, PARAM_BOOL) && confirm_sesskey()) {
            $count = $importer->refresh_images();
            $message = get_string('kit_demo_log_images', 'local_moon', $count);
            echo $OUTPUT->notification($message, \core\output\notification::NOTIFY_SUCCESS);
            echo $OUTPUT->continue_button($pageurl);
            echo $OUTPUT->footer();
            return;
        }

        if (optional_param('import', 0, PARAM_BOOL) && confirm_sesskey()) {
            $settings = optional_param('settings', 0, PARAM_BOOL);
            $use = optional_param('theme', 0, PARAM_BOOL);
            echo \html_writer::start_tag('ul', ['class' => 'list-unstyled']);
            $importer = new importer($theme, $logger);
            $home = optional_param('home', 0, PARAM_BOOL);
            $importer->run($settings, $use, $home);
            unset_config('setuperror', $component);
            echo \html_writer::end_tag('ul');
            echo $OUTPUT->notification(get_string('kit_demo_done', 'local_moon'), \core\output\notification::NOTIFY_SUCCESS);
            echo $OUTPUT->continue_button(new \moodle_url('/'));
            echo $OUTPUT->footer();
            return;
        }

        $summary = (object) ($importer->summary() + ['theme' => $name]);
        echo \html_writer::tag('p', get_string('kit_demo_intro', 'local_moon', $summary));
        echo \html_writer::tag('p', get_string('kit_demo_safe', 'local_moon', $name));

        echo course_lists::note($theme);

        if ($error = get_config($component, 'setuperror')) {
            $message = get_string('kit_demo_setup_failed', 'local_moon', s($error));
            echo $OUTPUT->notification($message, \core\output\notification::NOTIFY_ERROR);
        }

        echo \html_writer::start_tag('form', ['method' => 'post', 'action' => $pageurl->out(false)]);
        echo \html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo \html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'import', 'value' => 1]);
        $options = ['settings' => setup::site_is_new(), 'theme' => false];
        if (importer::home_is_off()) {
            $options['home'] = false;
        }
        foreach ($options as $option => $checked) {
            echo \html_writer::start_div('form-check mb-2');
            echo \html_writer::checkbox(
                $option,
                1,
                $checked,
                get_string('kit_demo_' . $option, 'local_moon', $name),
                ['class' => 'form-check-input', 'id' => 'demo-' . $option],
                ['class' => 'form-check-label']
            );
            if ($option !== 'theme') {
                echo \html_writer::div(get_string('kit_demo_' . $option . '_help', 'local_moon', $name), 'form-text text-muted');
            }
            echo \html_writer::end_div();
        }
        $attributes = ['type' => 'submit', 'class' => 'btn btn-primary mt-3'];
        echo \html_writer::tag('button', get_string('kit_demo_run', 'local_moon'), $attributes);
        echo \html_writer::end_tag('form');

        if ($importer->is_installed()) {
            echo $OUTPUT->box_start('mt-5');
            echo \html_writer::tag('p', get_string('kit_demo_installed', 'local_moon'));
            echo $OUTPUT->single_button(
                new \moodle_url($pageurl, ['images' => 1]),
                get_string('kit_demo_images', 'local_moon'),
                'post'
            );
            $remove = new \single_button(
                new \moodle_url($pageurl, ['remove' => 1]),
                get_string('kit_demo_remove', 'local_moon'),
                'post',
                \single_button::BUTTON_DANGER
            );
            $remove->add_confirm_action(get_string('kit_demo_remove_confirm', 'local_moon'));
            echo $OUTPUT->render($remove);
            echo $OUTPUT->box_end();
        }

        echo $OUTPUT->footer();
    }
}
