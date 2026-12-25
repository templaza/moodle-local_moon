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

use cm_info;
use completion_info;
use stdClass;

/**
 * How far a person is in a course: finished lessons of the course and of each section, and the lesson to go on with.
 *
 * A lesson counts when the person sees it on the course page and Moodle tracks its completion, also while a condition still
 * locks it. All figures come from the same list, so the sections always add up to the course.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_progress {
    /** @var int Lessons that count. */
    public $total = 0;

    /** @var int Finished lessons. */
    public $done = 0;

    /** @var array[] Lessons by section id, subsections included: ['total' => int, 'done' => int]. */
    public $sections = [];

    /** @var cm_info|null The lesson to go on with. */
    public $next = null;

    /** @var bool The person has opened a lesson of this course before. */
    public $started = false;

    /** @var bool The person learns in this course; teachers and visitors do not. */
    public $learner;

    /** @var stdClass The course. */
    protected $course;

    /** @var \course_modinfo The activities as the person sees them. */
    protected $modinfo;

    /**
     * Read the progress of the current user.
     *
     * @param stdClass $course
     */
    public function __construct(stdClass $course) {
        global $CFG, $USER;
        require_once($CFG->libdir . '/completionlib.php');

        $this->course = $course;
        $this->modinfo = get_fast_modinfo($course);
        $completion = new completion_info($course);
        // The capability that Moodle asks for in its completion reports: students have it, teachers do not.
        $this->learner = isloggedin() && !isguestuser() && $completion->is_tracked_user($USER->id);
        if (!$this->learner) {
            return;
        }
        $lessons = $this->lessons();
        $tracked = $completion->is_enabled() ? array_filter($lessons, fn($cm) => (int) $completion->is_enabled($cm) !== 0) : [];
        if (!$tracked) {
            $this->next = $this->last_opened($lessons);
            $this->started = $this->next !== null;
            $this->next ??= $this->first($lessons);
            return;
        }
        $handedin = $this->handed_in($tracked);
        foreach ($tracked as $cm) {
            $state = (int) $completion->get_data($cm, false, $USER->id)->completionstate;
            $done = in_array($state, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS], true);
            // A lesson in a subsection counts there and in the section around it.
            foreach (array_unique([(int) $this->section_of($cm)->id, (int) $cm->section]) as $section) {
                $this->sections[$section] ??= ['total' => 0, 'done' => 0];
                $this->sections[$section]['total']++;
                $this->sections[$section]['done'] += (int) $done;
            }
            $this->total++;
            $this->done += (int) $done;
            if (!$done && !$this->next && $cm->uservisible && $cm->url && !isset($handedin[$cm->id])) {
                $this->next = $cm;
            }
        }
        $this->started = $this->done > 0;
    }

    /**
     * Whether every lesson is finished.
     *
     * @return bool
     */
    public function is_complete(): bool {
        return $this->total > 0 && $this->done === $this->total;
    }

    /**
     * Share of the finished lessons. It says 100 only when nothing is left.
     *
     * @return int 0 to 100
     */
    public function percentage(): int {
        return $this->total ? (int) floor($this->done / $this->total * 100) : 0;
    }

    /**
     * The section to show open: the one with the next lesson, or else the last one that was worked on.
     *
     * @return int Id of the section, 0 without one.
     */
    public function current_section(): int {
        if ($this->next) {
            return (int) $this->section_of($this->next)->id;
        }
        $current = 0;
        foreach ($this->sections as $id => $section) {
            if ($section['done'] > 0 && empty($this->modinfo->get_section_info_by_id($id)->component)) {
                $current = $id;
            }
        }
        return $current;
    }

    /**
     * Section of the course page that shows an activity. A subsection belongs to the section around it.
     *
     * @param cm_info $cm
     * @return \section_info
     */
    protected function section_of(cm_info $cm): \section_info {
        $section = $this->modinfo->get_section_info($cm->sectionnum);
        if (!empty($section->component) && $section->component === 'mod_subsection') {
            foreach ($this->modinfo->get_instances_of('subsection') as $parent) {
                if ((int) $parent->instance === (int) $section->itemid) {
                    return $this->modinfo->get_section_info($parent->sectionnum);
                }
            }
        }
        return $section;
    }

    /**
     * Activities on the course page in the order of the page, those of a subsection at its place.
     *
     * @return cm_info[]
     */
    protected function lessons(): array {
        $delegated = [];
        foreach ($this->modinfo->get_section_info_all() as $section) {
            if (!empty($section->component)) {
                $delegated[$section->component . '/' . $section->itemid] = $section;
            }
        }
        $collect = function (\section_info $section) use (&$collect, $delegated): array {
            $lessons = [];
            if (!$section->uservisible && !$section->availableinfo) {
                return $lessons;
            }
            foreach ($this->modinfo->sections[$section->section] ?? [] as $id) {
                $cm = $this->modinfo->cms[$id];
                if ($cm->deletioninprogress || !$cm->is_visible_on_course_page()) {
                    continue;
                }
                if ($cm->modname === 'subsection') {
                    $below = $delegated['mod_subsection/' . $cm->instance] ?? null;
                    $lessons = array_merge($lessons, $below ? $collect($below) : []);
                } else {
                    $lessons[] = $cm;
                }
            }
            return $lessons;
        };
        $lessons = [];
        foreach ($this->modinfo->get_section_info_all() as $section) {
            if (empty($section->component)) {
                $lessons = array_merge($lessons, $collect($section));
            }
        }
        return $lessons;
    }

    /**
     * Assignments that are handed in and wait for the teacher: nothing to do there now.
     *
     * @param cm_info[] $lessons
     * @return array Any value by course module id.
     */
    protected function handed_in(array $lessons): array {
        global $DB, $USER;
        $assignments = array_filter($lessons, fn($cm) => $cm->modname === 'assign');
        if (!$assignments) {
            return [];
        }
        [$in, $params] = $DB->get_in_or_equal(array_map(fn($cm) => (int) $cm->instance, $assignments), SQL_PARAMS_NAMED);
        $found = $DB->get_records_select_menu(
            'assign_submission',
            "assignment $in AND userid = :userid AND latest = 1 AND status = :status",
            $params + ['userid' => $USER->id, 'status' => 'submitted'],
            '',
            'assignment, id'
        );
        $result = [];
        foreach ($assignments as $cm) {
            if (isset($found[$cm->instance])) {
                $result[$cm->id] = true;
            }
        }
        return $result;
    }

    /**
     * The lesson that was opened last, for a course without completion. Moodle remembers the last nine activities of a person
     * on the whole site (block "Recently accessed items").
     *
     * @param cm_info[] $lessons
     * @return cm_info|null
     */
    protected function last_opened(array $lessons): ?cm_info {
        global $DB, $USER;
        if (!class_exists(\block_recentlyaccesseditems\helper::class)) {
            return null;
        }
        $open = [];
        foreach ($lessons as $cm) {
            if ($cm->uservisible && $cm->url) {
                $open[$cm->id] = $cm;
            }
        }
        $conditions = ['userid' => $USER->id, 'courseid' => $this->course->id];
        foreach ($DB->get_records('block_recentlyaccesseditems', $conditions, 'timeaccess DESC', 'id, cmid') as $row) {
            if (isset($open[$row->cmid])) {
                return $open[$row->cmid];
            }
        }
        return null;
    }

    /**
     * The first lesson that can be opened. The forum "Announcements" that Moodle adds to every course is no lesson.
     *
     * @param cm_info[] $lessons
     * @return cm_info|null
     */
    protected function first(array $lessons): ?cm_info {
        global $DB;
        $news = null;
        foreach ($lessons as $cm) {
            if (!$cm->uservisible || !$cm->url) {
                continue;
            }
            if ($cm->modname === 'forum') {
                $news ??= $DB->get_records_menu('forum', ['course' => $this->course->id, 'type' => 'news'], '', 'id, type');
                if (isset($news[$cm->instance])) {
                    continue;
                }
            }
            return $cm;
        }
        return null;
    }
}
