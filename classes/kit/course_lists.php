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

namespace local_moon\kit;

use local_moon\library\helper\utilities;

/**
 * The course lists that Moodle adds to the home page ("Available courses"), next to the home page of the theme.
 *
 * The home page of a theme of the theme kit shows the courses and the categories in blocks of its own, so a list of Moodle below
 * them says the same a second time. The settings belong to the site: they are only changed by the demo content or by a button.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_lists {
    /** @var string[] Settings of the home page: for visitors, and for people who logged in. */
    const SETTINGS = ['frontpage', 'frontpageloggedin'];

    /** @var string[] Items that list courses or categories: categories, categories with courses, my courses, all courses. */
    const LISTS = ['2', '4', '5', '6'];

    /**
     * The value of a setting without the lists of courses. News and the search stay.
     *
     * @param string $value
     * @return string
     */
    public static function without(string $value): string {
        $items = array_filter(array_map('trim', explode(',', $value)), fn($item) => $item !== '' && $item !== 'none');
        return implode(',', array_diff($items, self::LISTS)) ?: 'none';
    }

    /**
     * Whether the theme is the theme of the site, and shows the courses on its home page.
     *
     * @param string $theme Theme name.
     * @return bool
     */
    public static function in_theme(string $theme): bool {
        return get_config('core', 'theme') === $theme && utilities::get_kit_elements_path($theme) !== null;
    }

    /**
     * Whether Moodle adds a list of its own below the blocks of the theme.
     *
     * @param string $theme Theme name.
     * @return bool
     */
    public static function doubled(string $theme): bool {
        if (!self::in_theme($theme)) {
            return false;
        }
        foreach (self::SETTINGS as $name) {
            if (array_intersect(array_map('trim', explode(',', (string) get_config('core', $name))), self::LISTS)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Turn the lists off, the wish of an administrator.
     *
     * @return void
     */
    public static function turn_off(): void {
        foreach (self::SETTINGS as $name) {
            $old = (string) get_config('core', $name);
            $new = self::without($old);
            if ($new !== $old) {
                set_config($name, $new);
                add_to_config_log($name, $old, $new, null);
            }
        }
    }

    /**
     * Note for administrators, with a button to turn the lists off.
     *
     * @param string $theme Theme name.
     * @return string HTML, empty when there is nothing to say.
     */
    public static function note(string $theme): string {
        global $OUTPUT;
        if (!self::doubled($theme) || !has_capability('moodle/site:config', \context_system::instance())) {
            return '';
        }
        $url = new \moodle_url('/theme/' . $theme . '/demo.php', ['courselists' => 1]);
        $button = $OUTPUT->single_button($url, get_string('kit_course_lists_off', 'local_moon'), 'post');
        $text = get_string('kit_course_lists_note', 'local_moon', self::settings_url()->out());
        return $OUTPUT->notification($text . $button, \core\output\notification::NOTIFY_INFO, false);
    }

    /**
     * Address of the settings of the home page.
     *
     * @return \moodle_url
     */
    public static function settings_url(): \moodle_url {
        return new \moodle_url('/admin/settings.php', ['section' => 'frontpagesettings']);
    }
}
