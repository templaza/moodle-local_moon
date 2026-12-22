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

namespace local_moon\library\helper;
defined('MOODLE_INTERNAL') || die;

use context_system;

/**
 * Brings data saved by older local_moon versions (1.0.x before 1.0.20) up to date.
 *
 * Used by db/upgrade.php. Each method is safe to run more than once.
 */
class legacy_data {

    /** File areas of a theme that hold layouts saved by the Layout Builder. */
    const LAYOUT_AREAS = ['main_layouts', 'layouts'];

    /**
     * Allow local/moon:view to the guest and authenticated user roles, as db/access.php declares.
     *
     * Older versions gave the capability only to the manager archetype. Moodle does not add new archetypes to a
     * capability that already exists, so on sites that installed an older version guests and users could not
     * open Moon pages (page.php, event.php). Roles that already have a value for the capability are left alone.
     *
     * @return int Number of roles changed.
     */
    public static function grant_view_capability(): int {
        global $DB;
        $context = context_system::instance();
        $count = 0;
        foreach (array_merge(get_archetype_roles('guest'), get_archetype_roles('user')) as $role) {
            $exists = $DB->record_exists('role_capabilities', [
                'roleid' => $role->id, 'contextid' => $context->id, 'capability' => 'local/moon:view',
            ]);
            if (!$exists) {
                assign_capability('local/moon:view', CAP_ALLOW, $role->id, $context->id);
                $count++;
            }
        }
        if ($count) {
            $context->mark_dirty();
        }
        return $count;
    }

    /**
     * Update the layouts saved in the database (file areas of every theme_* component).
     *
     * @param bool $showdescription True for layouts saved before local_moon 1.0.6: course_popular always showed
     *        the description and uk_slider always drew the overlay colour. False from 1.0.6 on (the
     *        "show_description" option existed and defaulted to off, and "overlay_type" chose the overlay).
     * @return int Number of widgets changed.
     */
    public static function update_saved_layouts(bool $showdescription = true): int {
        global $DB;
        $fs = get_file_storage();
        $context = context_system::instance();
        [$insql, $params] = $DB->get_in_or_equal(self::LAYOUT_AREAS, SQL_PARAMS_NAMED);
        $params['contextid'] = $context->id;
        $params['component'] = 'theme\_%';
        $params['dot'] = '.';
        $sql = "contextid = :contextid AND " . $DB->sql_like('component', ':component') . "
                 AND filearea $insql AND filename <> :dot";
        $total = 0;
        foreach ($DB->get_records_select('files', $sql, $params, 'id', 'id') as $record) {
            $file = $fs->get_file_by_id($record->id);
            if (!$file || !str_ends_with($file->get_filename(), '.json')) {
                continue;
            }
            try {
                $content = $file->get_content();
            } catch (\Exception $e) {
                // An unreadable file (e.g. missing from the file pool) must not stop the whole upgrade.
                debugging('local_moon: cannot read layout ' . $file->get_filepath() . $file->get_filename() .
                    ': ' . $e->getMessage(), DEBUG_DEVELOPER);
                continue;
            }
            $data = json_decode($content, true);
            if (!is_array($data)) {
                continue;
            }
            $count = self::update_layout($data, $showdescription);
            if ($count) {
                $filerecord = [
                    'contextid' => $file->get_contextid(), 'component' => $file->get_component(),
                    'filearea' => $file->get_filearea(), 'itemid' => $file->get_itemid(),
                    'filepath' => $file->get_filepath(), 'filename' => $file->get_filename(),
                    'userid' => $file->get_userid(), 'timecreated' => $file->get_timecreated(),
                ];
                $file->delete();
                $fs->create_file_from_string($filerecord, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                $total += $count;
            }
        }
        return $total;
    }

    /**
     * Update the widgets of one layout (decoded JSON), recursively.
     *
     * - course_popular: before local_moon 1.0.6, layouts without "show_description" always showed the course
     *   description (20 words in style 2, 15 otherwise). The widget now shows it for layouts without the option,
     *   so it is set explicitly: on for those old layouts, off for layouts saved by 1.0.6 or later.
     * - uk_slider: before local_moon 1.0.6 the overlay colour was always drawn, whatever "overlay_type" held.
     *   Old layouts with an overlay colour and no (or an empty) "overlay_type" get "color", so it stays visible.
     * - image: the mask was saved as "img_shape"; it is now "img_mask".
     *
     * @param array $node Layout or part of it, changed in place.
     * @param bool $showdescription True for layouts saved before local_moon 1.0.6 (see update_saved_layouts()).
     * @return int Number of widgets changed.
     */
    public static function update_layout(array &$node, bool $showdescription = true): int {
        $count = 0;
        if (isset($node['type'], $node['params']) && is_array($node['params'])) {
            $names = array_column($node['params'], 'name');
            if ($node['type'] === 'course_popular' && !in_array('show_description', $names, true)) {
                $style = self::value($node['params'], 'course_style');
                $node['params'][] = ['name' => 'show_description', 'value' => $showdescription ? '1' : '0'];
                if (!in_array('description_limit', $names, true)) {
                    $node['params'][] = ['name' => 'description_limit', 'value' => $style === 'style2' ? 20 : 15];
                }
                $count++;
            }
            if ($node['type'] === 'uk_slider' && $showdescription && (string) self::value($node['params'], 'overlay_type') === '') {
                $raw = (string) self::value($node['params'], 'overlay_bg_color');
                $color = json_decode($raw, true);
                $color = is_array($color) ? ($color['light'] ?? '') . ($color['dark'] ?? '') : $raw;
                if ($color !== '') {
                    $type = array_search('overlay_type', $names, true);
                    if ($type === false) {
                        $node['params'][] = ['name' => 'overlay_type', 'value' => 'color'];
                    } else {
                        $node['params'][$type]['value'] = 'color';
                    }
                    $count++;
                }
            }
            if ($node['type'] === 'image') {
                $shape = (string) self::value($node['params'], 'img_shape');
                $mask = array_search('img_mask', $names, true);
                if ($shape !== '' && $mask === false) {
                    $node['params'][] = ['name' => 'img_mask', 'value' => $shape];
                    $count++;
                } else if ($shape !== '' && (string) $node['params'][$mask]['value'] === '') {
                    $node['params'][$mask]['value'] = $shape;
                    $count++;
                }
            }
        }
        foreach ($node as &$child) {
            if (is_array($child)) {
                $count += self::update_layout($child, $showdescription);
            }
        }
        return $count;
    }

    /**
     * Value of a widget param.
     *
     * @param array $params List of ['name' => ..., 'value' => ...].
     * @param string $name
     * @return mixed|null
     */
    protected static function value(array $params, string $name) {
        foreach ($params as $param) {
            if (($param['name'] ?? null) === $name) {
                return $param['value'] ?? null;
            }
        }
        return null;
    }
}
