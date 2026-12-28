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

namespace local_moon\kit;

use core_course_category;
use local_moon\output\course_card;

/**
 * Figures of all courses, for the filters and the order of the Courses page. They are kept in a cache for five minutes and
 * hold no names; what a person may see is decided on every request by {@see self::visible()}.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_index {
    /** @var array|null Rows of the courses this person may see, for this request. */
    protected static $visible = null;

    /**
     * The courses that the current user may see in the course list.
     *
     * @return array Rows by course id: category, level (number of the option), free (null when nobody can join
     *               by themselves), teachers and topics (ids), updated.
     */
    public static function visible(): array {
        if (self::$visible === null) {
            $top = core_course_category::user_top();
            // Moodle leaves out hidden courses and the courses of hidden categories.
            $ids = $top ? $top->get_courses(['recursive' => true, 'idonly' => true]) : [];
            self::$visible = array_intersect_key(self::all(), array_flip($ids));
        }
        return self::$visible;
    }

    /**
     * When something in a course last changed.
     *
     * @param int $courseid
     * @return int
     */
    public static function updated(int $courseid): int {
        $rows = self::all();
        return (int) ($rows[$courseid]['updated'] ?? 0);
    }

    /**
     * Forget what this request has read, for tests and imports.
     */
    public static function reset(): void {
        self::$visible = null;
        \cache::make('local_moon', 'course_index')->purge();
    }

    /**
     * Rows of all courses, hidden ones too: never show them without {@see self::visible()}.
     *
     * @return array
     */
    protected static function all(): array {
        global $DB;
        $cache = \cache::make('local_moon', 'course_index');
        $rows = $cache->get('rows');
        if (is_array($rows)) {
            return $rows;
        }
        $rows = [];
        $courses = $DB->get_records_select('course', 'id <> :site', ['site' => SITEID], 'id', 'id, category, timemodified');
        foreach ($courses as $id => $course) {
            $rows[$id] = ['category' => (int) $course->category, 'level' => 0, 'free' => null, 'teachers' => [], 'topics' => [],
                'updated' => (int) $course->timemodified];
        }
        $sections = $DB->get_records_sql_menu('SELECT course, MAX(timemodified) FROM {course_sections} GROUP BY course');
        $prices = $DB->get_recordset(
            'enrol',
            ['status' => ENROL_INSTANCE_ENABLED],
            'courseid, sortorder',
            'courseid, enrol, cost, enrolenddate, customint6'
        );
        foreach ($prices as $instance) {
            if (!isset($rows[$instance->courseid]) || !course_card::is_joinable($instance)) {
                continue;
            }
            if (course_card::is_paid($instance)) {
                $rows[$instance->courseid]['free'] = false;
            } else {
                $rows[$instance->courseid]['free'] ??= true;
            }
        }
        $prices->close();
        if (\core_tag_tag::is_enabled('core', 'course')) {
            $tags = $DB->get_recordset(
                'tag_instance',
                ['component' => 'core', 'itemtype' => 'course'],
                'itemid, ordering, id',
                'itemid, tagid'
            );
            foreach ($tags as $tag) {
                if (isset($rows[$tag->itemid])) {
                    $rows[$tag->itemid]['topics'][] = (int) $tag->tagid;
                }
            }
            $tags->close();
        }
        $haslevels = (bool) course_fields::options('level');
        foreach (array_chunk($courses, 500, true) as $some) {
            core_course_category::preload_course_contacts($some);
            if ($haslevels) {
                course_fields::load(array_keys($some));
            }
            foreach ($some as $id => $course) {
                $teachers = array_map('intval', array_column($course->managers ?? [], 'id'));
                $rows[$id]['teachers'] = array_values(array_unique($teachers));
                $rows[$id]['updated'] = max($rows[$id]['updated'], (int) ($sections[$id] ?? 0));
                $rows[$id]['level'] = $haslevels ? course_fields::option($id, 'level') : 0;
            }
        }
        $cache->set('rows', $rows);
        return $rows;
    }
}
