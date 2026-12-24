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

/**
 * Ready-to-use site right after a theme is installed.
 *
 * On a new site (no courses, no site events) the theme becomes the site theme, Moodle's own front page lists are
 * hidden, visitors can open the home page without logging in and the demo content is imported with the demo site
 * settings, so every page of the theme has content.
 * A site that already has content or users only gets the main menu, and only when it has none.
 *
 * Courses with activities cannot be created while Moodle installs plugins, and a new Moodle site writes the
 * default value of every admin setting after the plugins are installed. So the installation only records what
 * is left to do ({@see self::start()}) and the first page after it does the work ({@see self::finish()}).
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setup {
    /** @var int How often the first pages may try to finish the setup before it is left to an administrator. */
    const MAXATTEMPTS = 3;

    /**
     * Called by the plugin installation: record what the first page must finish.
     *
     * @param string $theme Theme name.
     * @return void
     */
    public static function start(string $theme): void {
        $component = 'theme_' . $theme;
        $new = self::site_is_new();
        set_config('setuppending', $new ? 'site' : 'menu', $component);
        if ($new) {
            importer::apply_setting($theme, 'core', 'theme', $theme);
        }
    }

    /**
     * Whether nobody works on this site yet: no courses, no site events and no accounts apart from the
     * administrators and the guest. Only such a site is set up automatically.
     *
     * @return bool
     */
    public static function site_is_new(): bool {
        global $CFG, $DB;
        if (
            $DB->record_exists_select('course', 'id <> :siteid', ['siteid' => SITEID])
            || $DB->record_exists('event', ['eventtype' => 'site'])
        ) {
            return false;
        }
        $known = array_filter(array_map('intval', explode(',', (string) ($CFG->siteadmins ?? ''))));
        $known[] = (int) ($CFG->siteguest ?? 0);
        [$notin, $params] = $DB->get_in_or_equal($known, SQL_PARAMS_NAMED, 'known', false);
        // During the installation of Moodle itself the administrator is not in siteadmins yet.
        $select = "deleted = 0 AND id $notin AND username <> 'admin' AND username <> 'guest'";
        return !$DB->record_exists_select('user', $select, $params);
    }

    /**
     * Finish the setup started by the installation; does nothing when nothing is pending.
     *
     * When the import fails (a time limit, a full disk…) the next page continues it. After {@see self::MAXATTEMPTS}
     * failures it stops, and the administrators read the reason on the demo content page of the theme.
     *
     * @param string $theme Theme name.
     * @return void
     */
    public static function finish(string $theme): void {
        global $CFG;
        $component = 'theme_' . $theme;
        if (during_initial_install() || !empty($CFG->upgraderunning)) {
            return;
        }
        $lock = \core\lock\lock_config::get_lock_factory($component)->get_lock('setup', 0);
        if (!$lock) {
            return;
        }
        try {
            $pending = get_config($component, 'setuppending');
            if (!$pending) {
                return;
            }
            $attempts = (int) get_config($component, 'setupattempts') + 1;
            if ($attempts > self::MAXATTEMPTS) {
                // The last attempt ended without an exception, for example at the memory limit.
                self::close($theme, get_config($component, 'setuperror') ?: get_string('kit_demo_setup_stopped', 'local_moon'));
                return;
            }
            set_config('setupattempts', $attempts, $component);
            if ($pending === 'site' && !self::site_is_new()) {
                $pending = 'menu';
            }
            if ($pending === 'menu') {
                self::set_menu($theme);
            } else {
                // From here on the site is no longer empty: a new attempt continues instead of checking again.
                set_config('setuppending', 'continue', $component);
                self::open_site_home($theme);
                (new importer($theme))->run(true, true);
                self::hide_default_category($theme);
            }
            self::close($theme);
        } catch (\Throwable $e) {
            // The site works without the demo content; an administrator can import it from the demo page.
            debugging($component . ': demo content was not imported: ' . $e->getMessage(), DEBUG_DEVELOPER);
            set_config('setuperror', $e->getMessage(), $component);
            if ((int) get_config($component, 'setupattempts') >= self::MAXATTEMPTS) {
                self::close($theme, $e->getMessage());
            }
        } finally {
            $lock->release();
        }
    }

    /**
     * End the setup.
     *
     * @param string $theme Theme name.
     * @param string $error Reason why it could not be finished, empty after a success.
     * @return void
     */
    protected static function close(string $theme, string $error = ''): void {
        $component = 'theme_' . $theme;
        unset_config('setuppending', $component);
        unset_config('setupattempts', $component);
        if ($error === '') {
            unset_config('setuperror', $component);
        } else {
            set_config('setuperror', $error, $component);
        }
    }

    /**
     * Let visitors see the home page of the theme on a new site.
     *
     * Since Moodle 5.3 a new site asks every visitor to log in (forcelogin) and has no Home page (enablemyhome),
     * so the pages of the theme would only show the login form. Both are opened, as on earlier Moodle versions;
     * administrators can change them again ("Force users to log in" and "Enable Home" in Site administration).
     * The previous values are kept, and {@see importer::remove()} puts them back.
     *
     * @param string $theme Theme name.
     * @return void
     */
    protected static function open_site_home(string $theme): void {
        importer::apply_setting($theme, 'core', 'frontpage', 'none');
        importer::apply_setting($theme, 'core', 'frontpageloggedin', 'none');
        importer::apply_setting($theme, 'core', 'forcelogin', '0');
        if (get_config('core', 'enablemyhome') !== false) {
            importer::apply_setting($theme, 'core', 'enablemyhome', '1');
        }
    }

    /**
     * Set the main menu of the theme when the site has none.
     *
     * @param string $theme Theme name.
     * @return void
     */
    public static function set_menu(string $theme): void {
        global $CFG;
        if (trim((string) get_config('core', 'custommenuitems')) !== '') {
            return;
        }
        $content = json_decode((string) @file_get_contents($CFG->dirroot . '/theme/' . $theme . '/demo/content.json'), true);
        if (!empty($content['settings']['core']['custommenuitems'])) {
            set_config('custommenuitems', $content['settings']['core']['custommenuitems']);
        }
    }

    /**
     * Hide the empty default category of a new site ("Category 1"), so the course lists show the demo categories
     * only. {@see importer::remove()} shows it again.
     *
     * @param string $theme Theme name.
     * @return void
     */
    protected static function hide_default_category(string $theme): void {
        $component = 'theme_' . $theme;
        global $DB;
        $categories = $DB->get_records_select(
            'course_categories',
            'parent = 0 AND (idnumber IS NULL OR NOT ' . $DB->sql_like('idnumber', ':prefix') . ')',
            ['prefix' => $theme . '-demo-%']
        );
        if (count($categories) !== 1) {
            return;
        }
        $category = \core_course_category::get(reset($categories)->id, IGNORE_MISSING, true);
        if ($category && $category->visible && !$category->has_courses() && !$category->has_children()) {
            $category->hide();
            set_config('hiddencategory', $category->id, $component);
        }
    }
}
