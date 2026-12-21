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

/**
 * Upgrade steps of local_moon.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_moon_upgrade($oldversion) {
    if ($oldversion < 2026121801) {
        // Sites that started on an older local_moon: guests and users may view Moon pages, and layouts saved
        // with old widget options keep their look (course description, image mask).
        \local_moon\library\helper\legacy_data::grant_view_capability();
        // local_moon 1.0.6 (2026082503) added the course_popular "show_description" option (off by default).
        \local_moon\library\helper\legacy_data::update_saved_layouts($oldversion < 2026082503);
        upgrade_plugin_savepoint(true, 2026121801, 'local', 'moon');
    }
    return true;
}
