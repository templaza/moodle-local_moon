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
use context_course;
use context_system;
use context_user;
use core_tag_tag;
use local_moon\library\helper\utilities;
use local_moon\output\course_card;
use stdClass;

/**
 * Loads the demo content of a theme (theme/<name>/demo) into a site.
 *
 * The import only adds content: categories, courses, instructors, blog entries and site events. Every item is
 * marked (idnumber, username, uuid or a theme setting), so running the import again skips what already exists.
 * Site settings (menus, blogs) and the site theme are changed only when asked for.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class importer {
    /** @var string Theme name, for example "acme". */
    protected $theme;

    /** @var array Custom fields of the demo courses: type by short name. Which ones a site gets depends on the demo data. */
    const FIELDS = [
        'duration' => 'text', 'rating' => 'text', 'level' => 'select', 'label' => 'text', 'about' => 'textarea',
        'outcomes' => 'textarea', 'requirements' => 'textarea', 'introvideo' => 'text', 'certificate' => 'checkbox',
        'language' => 'text', 'faq' => 'textarea', 'effort' => 'text',
    ];

    /** @var string Component of the theme, where the import keeps its records. */
    protected $component;

    /** @var string Prefix of the idnumbers and uuids of demo items. */
    protected $prefix;

    /** @var string Folder of the demo data. */
    protected $dir;

    /** @var array Decoded demo/content.json. */
    protected $content;

    /** @var callable|null Receives one progress line at a time. */
    protected $logger;

    /** @var array Category id by demo key. */
    protected $categories = [];

    /** @var stdClass[] Demo instructors by key. */
    protected $instructors = [];

    /** @var int|null End of an import without stored states, read before the first course is deleted. */
    protected $finished = null;

    /** @var stdClass|null First demo instructor, the author of the blog entries. */
    protected $instructor = null;

    /**
     * Constructor.
     *
     * @param string $theme Theme name, for example "acme".
     * @param callable|null $logger Function that receives each progress line.
     * @param string|null $dir Folder of the demo data, theme/<name>/demo by default.
     */
    public function __construct(string $theme, ?callable $logger = null, ?string $dir = null) {
        global $CFG;
        $this->theme = clean_param($theme, PARAM_ALPHANUMEXT);
        $this->component = 'theme_' . $this->theme;
        $this->prefix = $this->theme . '-demo-';
        $this->dir = $dir ?? $CFG->dirroot . '/theme/' . $this->theme . '/demo';
        $this->logger = $logger;
        $json = @file_get_contents($this->dir . '/content.json');
        $this->content = $json ? json_decode($json, true) : null;
        if (!is_array($this->content)) {
            throw new \moodle_exception('kit_demo_missing', 'local_moon');
        }
    }

    /**
     * Summary of what the import adds, for the admin page.
     *
     * @return array Counts by item type.
     */
    public function summary(): array {
        $activities = 0;
        foreach ($this->content['courses'] as $course) {
            foreach ($course['sections'] as $section) {
                $activities += count($section['activities']);
            }
        }
        $people = count($this->content['instructors']);
        return [
            'instructors' => $people === 1 ? get_string('kit_demo_instructor', 'local_moon') : get_string('kit_demo_instructors', 'local_moon', $people),
            'categories' => count($this->content['categories']),
            'courses' => count($this->content['courses']),
            'activities' => $activities,
            'blog' => count($this->content['blog']),
            'events' => count($this->content['events']),
        ];
    }

    /**
     * Run the import.
     *
     * @param bool $settings Also apply the demo site settings (custom menu, user menu, blogs).
     * @param bool $theme Also make the theme the site theme.
     * @param bool $home Also turn on Moodle's Home page (off by default since Moodle 5.3).
     * @return void
     */
    public function run(bool $settings = false, bool $theme = false, bool $home = false): void {
        global $CFG, $PAGE;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->dirroot . '/course/modlib.php');
        require_once($CFG->dirroot . '/user/lib.php');
        require_once($CFG->dirroot . '/calendar/lib.php');
        require_once($CFG->libdir . '/gdlib.php');
        require_once($CFG->libdir . '/resourcelib.php');

        \core_php_time_limit::raise(600);
        raise_memory_limit(MEMORY_EXTRA);
        // From the command line the page has no context yet, and core asks for one.
        $PAGE->set_context(\context_system::instance());

        foreach ($this->content['instructors'] as $data) {
            $this->instructors[$data['key']] = $this->instructor($data);
        }
        $this->instructor = reset($this->instructors) ?: null;
        $this->custom_fields();
        $this->categories();
        $this->courses();
        $this->blog();
        $this->events();
        $this->layouts();
        if ($settings) {
            $this->settings();
        }
        if ($home && self::home_is_off()) {
            self::apply_setting($this->theme, 'core', 'enablemyhome', '1');
        }
        if ($theme) {
            self::apply_setting($this->theme, 'core', 'theme', $this->theme);
            $this->log(get_string('kit_demo_log_theme', 'local_moon', get_string('pluginname', $this->component)));
        }
        theme_reset_all_caches();
        $this->log(get_string('kit_demo_log_done', 'local_moon'));
    }

    /**
     * Whether this Moodle has the setting "Enable Home" and it is off: the site address then opens the Dashboard or
     * the login page, and nobody sees the home page of the theme.
     *
     * @return bool
     */
    public static function home_is_off(): bool {
        $home = get_config('core', 'enablemyhome');
        return $home !== false && !$home;
    }

    /**
     * Whether demo content from an earlier import is on the site.
     *
     * @return bool
     */
    public function is_installed(): bool {
        global $DB;
        $like = $DB->sql_like('idnumber', ':prefix');
        return $DB->record_exists_select('course', $like, ['prefix' => $this->prefix . '%'])
            || $DB->record_exists_select('course_categories', $like, ['prefix' => $this->prefix . '%']);
    }

    /**
     * Remove everything the import added and restore what it changed.
     *
     * Deletes the demo courses, categories, events, blog entries and instructors, puts the layouts back on the
     * categories they had before the import and restores the site settings the import replaced. Everything the
     * site uses or changed since is kept: courses with learners or edited content, edited events and blog
     * entries, courses added to a demo category, and settings with another value than the demo one.
     *
     * @return void
     */
    public function remove(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->dirroot . '/calendar/lib.php');
        require_once($CFG->dirroot . '/blog/locallib.php');
        require_once($CFG->dirroot . '/user/lib.php');

        \core_php_time_limit::raise(600);
        $prefix = ['prefix' => $this->prefix . '%'];

        $instructors = [];
        foreach ($this->content['instructors'] as $data) {
            if ($user = $this->find_instructor($data)) {
                $instructors[$data['key']] = $user;
            }
        }
        $courses = $DB->get_records_select('course', $DB->sql_like('idnumber', ':prefix'), $prefix);
        $this->courses_finished();
        // Compared with each other and with the demo courses, so the events are checked before anything is deleted.
        $events = $DB->get_records_select('event', $DB->sql_like('uuid', ':prefix'), $prefix);
        $changed = array_filter($events, fn($record) => $this->event_changed($record));
        foreach ($courses as $course) {
            if ($this->course_in_use($course, array_column($instructors, 'id'))) {
                $this->log(get_string('kit_demo_log_kept', 'local_moon', $this->plain($course->fullname)));
                continue;
            }
            delete_course($course->id, false, false);
            $this->log(get_string('kit_demo_log_removed', 'local_moon', $this->plain($course->fullname)));
        }

        $categories = $DB->get_records_select(
            'course_categories',
            $DB->sql_like('idnumber', ':prefix'),
            $prefix,
            'depth DESC',
            'id'
        );
        foreach ($categories as $record) {
            $category = \core_course_category::get($record->id, IGNORE_MISSING, true);
            $empty = $category && !$category->has_children() && !$category->has_courses();
            if ($empty && !$this->category_changed((int) $record->id)) {
                $name = $category->get_formatted_name(['escape' => false]);
                $category->delete_full(false);
                $this->log(get_string('kit_demo_log_removed', 'local_moon', $name));
            }
        }

        foreach ($events as $record) {
            if (isset($changed[$record->id])) {
                $this->log(get_string('kit_demo_log_kept', 'local_moon', $this->plain($record->name)));
                continue;
            }
            \calendar_event::load($record->id)->delete();
            $this->log(get_string('kit_demo_log_removed', 'local_moon', $this->plain($record->name)));
        }

        foreach ($instructors as $key => $instructor) {
            $subjects = array_merge([], ...array_map(fn($data) => $this->titles($data), $this->content['blog']));
            $posts = $DB->get_records('post', ['module' => 'blog', 'userid' => $instructor->id]);
            foreach ($posts as $post) {
                // Moodle sets a new "last modified" when somebody edits the entry.
                if ($post->lastmodified != $post->created) {
                    $this->log(get_string('kit_demo_log_kept', 'local_moon', $this->plain($post->subject)));
                } else if (in_array(\core_text::strtolower($post->subject), $subjects)) {
                    (new \blog_entry($post->id))->delete();
                    $this->log(get_string('kit_demo_log_removed', 'local_moon', $this->plain($post->subject)));
                }
            }
            // A course that stays keeps only its own instructors.
            if (
                !$this->instructor_changed($instructor)
                && !$DB->record_exists('post', ['userid' => $instructor->id])
                && !$DB->record_exists('user_enrolments', ['userid' => $instructor->id])
                && !$DB->record_exists('role_assignments', ['userid' => $instructor->id])
                && !$DB->record_exists('cohort_members', ['userid' => $instructor->id])
            ) {
                if (method_exists(\core\user::class, 'delete_user')) {
                    \core\user::delete_user($instructor);
                } else {
                    user_delete_user($instructor);
                }
                unset_config('demo_instructorid_' . $key, $this->component);
                $this->log(get_string('kit_demo_log_removed', 'local_moon', fullname($instructor)));
            } else {
                $this->log(get_string('kit_demo_log_kept', 'local_moon', fullname($instructor)));
            }
        }

        $this->remove_custom_fields();
        $this->remove_degree_field();
        $this->forget_removed();
        // The pages keep their links to the demo categories that are still in use.
        if ($DB->record_exists_select('course_categories', $DB->sql_like('idnumber', ':prefix'), $prefix)) {
            $this->release_links();
        } else {
            $this->restore_layouts();
        }
        $this->restore_settings();
        // A site that had no menu before the import keeps the menu of the theme, so the pages stay reachable.
        setup::set_menu($this->theme);

        // Show the default category again if the setup of a new site hid it.
        if ($hidden = get_config($this->component, 'hiddencategory')) {
            $category = \core_course_category::get((int) $hidden, IGNORE_MISSING, true);
            if ($category && !$category->visible) {
                $category->show();
            }
            unset_config('hiddencategory', $this->component);
        }
        fix_course_sortorder();
        theme_reset_all_caches();
        $this->log(get_string('kit_demo_log_done', 'local_moon'));
    }

    /**
     * Delete the custom fields added by the import, unless the site uses them.
     *
     * @return void
     */
    protected function remove_custom_fields(): void {
        global $DB;
        $categoryid = (int) get_config($this->component, 'demo_fieldcategory');
        if (!$categoryid || !$DB->record_exists('customfield_category', ['id' => $categoryid])) {
            return;
        }
        // Only the fields of the import, and only when no course that stays has a value in them. The category goes with
        // them unless the site added fields of its own.
        $handler = \core_course\customfield\course_handler::create();
        // Where each type keeps its value; a list and a checkbox also save "nothing chosen".
        $values = ['text' => "d.charvalue <> ''", 'textarea' => $DB->sql_isnotempty('customfield_data', 'd.value', false, true),
            'select' => 'd.intvalue > 0', 'checkbox' => 'd.intvalue > 0'];
        foreach ($DB->get_records('customfield_field', ['categoryid' => $categoryid]) as $record) {
            if ((self::FIELDS[$record->shortname] ?? '') !== $record->type) {
                continue;
            }
            $used = $DB->record_exists_sql("SELECT 1
                  FROM {customfield_data} d
                  JOIN {course} c ON c.id = d.instanceid
                 WHERE d.fieldid = :fieldid AND " . $values[$record->type], ['fieldid' => $record->id]);
            if (!$used) {
                $handler->delete_field_configuration(\core_customfield\field_controller::create($record->id));
            }
        }
        if (!$DB->record_exists('customfield_field', ['categoryid' => $categoryid])) {
            $handler = \core_course\customfield\course_handler::create();
            $handler->delete_category(\core_customfield\category_controller::create($categoryid, null, $handler));
        }
        unset_config('demo_fieldcategory', $this->component);
    }

    /**
     * Whether a demo course is used by the site: somebody else than the demo instructors is enrolled, or anything in it
     * was edited or added after the import.
     *
     * @param stdClass $course
     * @param int[] $instructorids Ids of the demo instructors.
     * @param bool $finished False for a course that the import could not finish: it has fewer activities.
     * @return bool
     */
    protected function course_in_use(stdClass $course, array $instructorids, bool $finished = true): bool {
        global $DB;
        [$notin, $others] = $DB->get_in_or_equal($instructorids ?: [0], SQL_PARAMS_NAMED, 'teacher', false);
        $params = ['courseid' => $course->id] + $others;
        if (
            $DB->record_exists_sql("SELECT 1
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid
                 WHERE e.courseid = :courseid AND ue.userid $notin", $params)
            || $DB->record_exists_select('forum_discussions', "course = :courseid AND userid $notin", $params)
        ) {
            return true;
        }
        $state = $this->state('course', $course->id);
        if ($state !== null) {
            return $state !== $this->course_state((int) $course->id);
        }
        // Imported before the theme kit, which did not keep the state. The import made one course after the other: it was
        // ready with this one when it began with the next one.
        $next = (int) $DB->get_field_select(
            'course',
            'MIN(timecreated)',
            $DB->sql_like('idnumber', ':prefix') . ' AND id > :id',
            ['prefix' => $this->prefix . '%', 'id' => $course->id]
        );
        $imported = min($next ?: $course->timecreated + MINSECS, $course->timecreated + 10 * MINSECS);
        $params = ['course' => $course->id, 'imported' => $imported];
        if (
            $course->timemodified > $imported
            || $DB->record_exists('groups', ['courseid' => $course->id])
            || $DB->record_exists_select('course_sections', 'course = :course AND timemodified > :imported', $params)
            || $DB->record_exists_select('course_modules', 'course = :course AND added > :imported', $params)
            || $DB->record_exists_select(
                'block_instances',
                'parentcontextid = :context AND (timecreated > :imported OR timemodified > :importedtoo)',
                [
                    'context' => context_course::instance($course->id)->id,
                    'imported' => $imported,
                    'importedtoo' => $imported,
                ]
            )
            // Prices, keys and methods of the enrolment. The guest access comes after the last course.
            || $DB->record_exists_select(
                'enrol',
                'courseid = :course AND timemodified > :finished',
                ['course' => $course->id, 'finished' => $this->courses_finished()]
            )
            // Hiding or deleting an activity leaves no time.
            || $DB->record_exists('course_modules', ['course' => $course->id, 'visible' => 0])
            || ($finished && $this->activities_missing($course))
        ) {
            return true;
        }
        foreach (['page', 'url', 'forum', 'assign'] as $table) {
            if ($DB->record_exists_select($table, 'course = :course AND timemodified > :imported', $params)) {
                return true;
            }
        }
        return false;
    }

    /**
     * When an import without stored states was over at the latest: two minutes after the last demo course.
     *
     * @return int
     */
    protected function courses_finished(): int {
        global $DB;
        if ($this->finished === null) {
            $like = $DB->sql_like('idnumber', ':prefix');
            $last = (int) $DB->get_field_select('course', 'MAX(timecreated)', $like, ['prefix' => $this->prefix . '%']);
            $this->finished = $last + 2 * MINSECS;
        }
        return $this->finished;
    }

    /**
     * Whether a demo course has fewer activities than the import gives it.
     *
     * @param stdClass $course
     * @return bool
     */
    protected function activities_missing(stdClass $course): bool {
        global $DB;
        foreach ($this->content['courses'] as $data) {
            if ($course->idnumber === $this->prefix . $data['key']) {
                $wanted = array_sum(array_map(fn($section) => count($section['activities']), $data['sections']));
                // Moodle adds the forum for announcements by itself.
                $there = $DB->count_records('course_modules', ['course' => $course->id, 'deletioninprogress' => 0])
                    - $DB->count_records('forum', ['course' => $course->id, 'type' => 'news']);
                return $there < $wanted;
            }
        }
        return false;
    }

    /**
     * Forget the states of the items that are gone. The state of a kept item stays, so that removing the demo a second
     * time still knows that it was changed; an item of an older version gets a state that never matches.
     *
     * @return void
     */
    protected function forget_removed(): void {
        global $DB;
        $like = ['prefix' => $this->prefix . '%'];
        $left = [
            'course' => $DB->get_fieldset_select('course', 'id', $DB->sql_like('idnumber', ':prefix'), $like),
            'category' => $DB->get_fieldset_select('course_categories', 'id', $DB->sql_like('idnumber', ':prefix'), $like),
            'event' => $DB->get_fieldset_select('event', 'id', $DB->sql_like('uuid', ':prefix'), $like),
            'user' => [],
        ];
        foreach ($this->content['instructors'] as $data) {
            if ($user = $this->find_instructor($data)) {
                $left['user'][] = $user->id;
            }
        }
        foreach ($left as $type => $ids) {
            $states = json_decode((string) get_config($this->component, 'demo_state_' . $type), true) ?: [];
            $states = array_intersect_key($states, array_flip($ids));
            if (in_array($type, ['course', 'event'])) {
                $states += array_fill_keys($ids, 'kept');
            }
            if ($states) {
                set_config('demo_state_' . $type, json_encode($states), $this->component);
            } else {
                unset_config('demo_state_' . $type, $this->component);
            }
        }
    }

    /**
     * What the import left behind for one item, or null when it was imported by an older version.
     *
     * @param string $type "course", "event", "category" or "user".
     * @param int $id
     * @return string|null
     */
    protected function state(string $type, int $id): ?string {
        $states = json_decode((string) get_config($this->component, 'demo_state_' . $type), true) ?: [];
        return $states[$id] ?? null;
    }

    /**
     * Remember the state of an item right after its import, to see later whether the site changed it.
     *
     * @param string $type
     * @param int $id
     * @param string $state
     * @return void
     */
    protected function remember(string $type, int $id, string $state): void {
        $states = json_decode((string) get_config($this->component, 'demo_state_' . $type), true) ?: [];
        $states[$id] = $state;
        set_config('demo_state_' . $type, json_encode($states), $this->component);
    }

    /**
     * Fingerprint of everything somebody can edit in a course: settings, sections, activities, blocks, groups,
     * enrolment methods, custom fields and the names of its files.
     *
     * @param int $courseid
     * @return string
     */
    protected function course_state(int $courseid): string {
        global $DB;
        $context = context_course::instance($courseid);
        $below = $DB->sql_like('x.path', ':path');
        $course = ['course' => $courseid];
        $inside = ['path' => $context->path . '/%', 'own' => $context->id];
        $parts = [
            $DB->get_records('course', ['id' => $courseid], '', 'id, category, fullname, shortname, idnumber, summary, format,
                startdate, enddate, visible, theme, lang, timemodified'),
            $DB->get_records('course_sections', $course, 'id', 'id, section, name, summary, sequence, visible, availability'),
            $DB->get_records(
                'course_modules',
                $course,
                'id',
                'id, instance, section, visible, availability, completion, groupmode'
            ),
            $DB->get_records('groups', ['courseid' => $courseid], 'id', 'id, name'),
            $DB->get_records('enrol', ['courseid' => $courseid], 'id', 'id, enrol, status, cost, password, timemodified'),
            $DB->get_records_sql("SELECT b.id, b.blockname, b.configdata
                FROM {block_instances} b JOIN {context} x ON x.id = b.parentcontextid
                WHERE x.id = :own OR $below ORDER BY b.id", $inside),
            $DB->get_records_sql("SELECT f.id, f.component, f.filearea, f.filename
                FROM {files} f JOIN {context} x ON x.id = f.contextid
                WHERE (x.id = :own OR $below) AND f.filename <> '.' ORDER BY f.component, f.filearea, f.filename", $inside),
            $DB->get_records('customfield_data', ['contextid' => $context->id], 'fieldid', 'id, fieldid, value'),
        ];
        // The number of a file changes when the import replaces its picture; the names tell what is there.
        $parts[6] = array_values(array_map(fn($file) => [$file->component, $file->filearea, $file->filename], $parts[6]));
        foreach (['page', 'url', 'forum', 'assign'] as $table) {
            $parts[] = $DB->get_records($table, $course, 'id', 'id, name, intro, timemodified');
        }
        return sha1(json_encode($parts));
    }

    /**
     * Fingerprint of an event: text, place, time and the names of its pictures.
     *
     * @param int $id
     * @return string
     */
    protected function event_state(int $id): string {
        global $DB;
        $fields = 'name, description, location, timestart, timeduration, visible, eventtype';
        $event = $DB->get_record('event', ['id' => $id], $fields, MUST_EXIST);
        $files = get_file_storage()->get_area_files(
            context_course::instance(SITEID)->id,
            'calendar',
            'event_description',
            $id,
            'filename',
            false
        );
        return sha1(json_encode([$event, array_values(array_map(fn($file) => $file->get_filename(), $files))]));
    }

    /**
     * Whether a demo event was edited since the import.
     *
     * @param stdClass $event
     * @return bool
     */
    protected function event_changed(stdClass $event): bool {
        global $DB;
        $state = $this->state('event', $event->id);
        if ($state !== null) {
            return $state !== $this->event_state((int) $event->id);
        }
        // Imported before the theme kit. The import made the events right after the last course; without the courses
        // nobody can tell when that was, and the event is kept.
        if ($event->timemodified > $this->courses_finished()) {
            return true;
        }
        foreach ($this->content['events'] as $data) {
            if ($event->uuid === $this->prefix . $data['key']) {
                return $this->event_version($event, $data) === null
                    || $event->location !== $data['location']
                    || $this->event_moved($event);
            }
        }
        return $this->event_moved($event);
    }

    /**
     * The version of the demo that an event without a stored state came from.
     *
     * @param stdClass $event
     * @param array $data One of the events of demo/content.json.
     * @return array|null The event with the name, start and length of that version; null when its name or text was edited.
     */
    protected function event_version(stdClass $event, array $data): ?array {
        // Heading of the demo events before 1.3.9 and their phone number before 1.4.6.
        $text = fn(string $html): string => trim(str_replace(
            ['Where The Event?', '+1 555 0100 200'],
            ['Where Is The Event?', '1-700-345-6789'],
            $html
        ));
        // A theme may write its titles with other capitals than before, that is no edit of the site.
        $name = \core_text::strtolower($event->name);
        $description = (string) $event->description;
        if ($name === \core_text::strtolower($data['name']) && $text($description) === $text($data['description'])) {
            return $data;
        }
        foreach ($data['earlier'] ?? [] as $earlier) {
            if ($name === \core_text::strtolower($earlier['name']) && sha1($description) === $earlier['description']) {
                unset($data['start'], $data['minutes']);
                return $earlier + $data;
            }
        }
        return null;
    }

    /**
     * Titles of a demo blog entry in lower case: the one it has now and those of earlier versions of the theme.
     *
     * Field "earlier" of demo/content.json. For a blog entry it is a list of titles, for an event a list of objects with
     * "name" and "description", the sha1 of the text, and with "start" and "minutes" when it had them.
     *
     * @param array $data One of the blog entries of demo/content.json.
     * @return string[]
     */
    protected function titles(array $data): array {
        return array_map([\core_text::class, 'strtolower'], [$data['subject'], ...($data['earlier'] ?? [])]);
    }

    /**
     * Seconds between the first day of the demo events and the start of one of them.
     *
     * @param array $data One of the events of demo/content.json.
     * @return int
     */
    protected function event_offset(array $data): int {
        // Field "start": minutes after midnight; otherwise from 9 am, the hour of the first day.
        return $data['offsetdays'] * DAYSECS + (isset($data['start']) ? $data['start'] * MINSECS - 9 * HOURSECS : 0);
    }

    /**
     * Length of a demo event in seconds.
     *
     * @param array $data One of the events of demo/content.json.
     * @return int
     */
    protected function event_length(array $data): int {
        // Field "minutes": length of a short lesson; otherwise whole days from 9 am.
        return isset($data['minutes']) ? $data['minutes'] * MINSECS : max(0, $data['days'] * DAYSECS - 15 * HOURSECS);
    }

    /**
     * Whether a demo event without a stored state has another date or length than the import gave it.
     *
     * The first day depends on the day of the import, but the distance between the events does not. An event that
     * does not fit to the others was moved; when no two events fit together, none of them counts as unchanged.
     *
     * @param stdClass $event
     * @return bool
     */
    protected function event_moved(stdClass $event): bool {
        global $DB;
        $starts = [];
        $own = null;
        foreach ($this->content['events'] as $data) {
            $record = $DB->get_record('event', ['uuid' => $this->prefix . $data['key']]);
            if (!$record) {
                continue;
            }
            // An earlier version of the theme may have given the event another time of the day.
            $data = $this->event_version($record, $data) ?? $data;
            $start = $record->timestart - $this->event_offset($data);
            if ($record->id == $event->id) {
                if ($record->timeduration != $this->event_length($data)) {
                    return true;
                }
                $own = $start;
            }
            $starts[] = $start;
        }
        if ($own === null || count($this->content['events']) < 2) {
            return false;
        }
        $votes = array_count_values($starts);
        return $votes[$own] < 2 || $votes[$own] < max($votes);
    }

    /**
     * Fingerprint of a course category.
     *
     * @param int $id
     * @return string
     */
    protected function category_state(int $id): string {
        global $DB;
        return sha1(json_encode($DB->get_record(
            'course_categories',
            ['id' => $id],
            'name, idnumber, description, parent, visible, theme',
            MUST_EXIST
        )));
    }

    /**
     * Whether a demo category was renamed, described or moved since the import.
     *
     * @param int $id
     * @return bool
     */
    protected function category_changed(int $id): bool {
        global $DB;
        $state = $this->state('category', $id);
        if ($state !== null) {
            return $state !== $this->category_state($id);
        }
        $category = $DB->get_record('course_categories', ['id' => $id], '*', MUST_EXIST);
        foreach ($this->content['categories'] as $data) {
            if ($category->idnumber === $this->prefix . $data['key']) {
                $before = trim(html_to_text('<p>' . s($data['description']) . '</p>', 0));
                // Other capitals only: from an older version of the theme, or from the site when that was after the import.
                $renamed = \core_text::strtolower($category->name) !== \core_text::strtolower($data['name'])
                    || ($category->name !== $data['name'] && $category->timemodified > $this->courses_finished());
                return $renamed || $category->parent != 0
                    || trim(html_to_text((string) $category->description, 0)) !== $before;
            }
        }
        return false;
    }

    /**
     * Whether the account of a demo instructor was edited: Moodle then sets a new "last modified".
     *
     * @param stdClass $user
     * @return bool
     */
    protected function instructor_changed(stdClass $user): bool {
        $state = $this->state('user', $user->id);
        return $state !== null ? $state !== (string) $user->timemodified : $user->timemodified > $user->timecreated + MINSECS;
    }

    /**
     * The demo instructor of this site: the account of the import, as long as it has the address of the demo and no way
     * to log in. An account that the site gave to a real person is not a demo account any more.
     *
     * @param array $data One of the instructors of demo/content.json.
     * @return stdClass|null
     */
    protected function find_instructor(array $data): ?stdClass {
        global $CFG, $DB;
        $demo = ['email' => $data['email'], 'auth' => 'nologin', 'mnethostid' => $CFG->mnet_localhost_id, 'deleted' => 0];
        $id = (int) get_config($this->component, 'demo_instructorid_' . $data['key']);
        if ($id && ($user = $DB->get_record('user', ['id' => $id] + $demo))) {
            return $user;
        }
        return $DB->get_record('user', ['username' => $data['username']] + $demo) ?: null;
    }

    /**
     * Put the layouts saved by the import back on the category ids of the theme files.
     *
     * A saved layout that is again the same as the theme file is deleted; one that was edited on the site since
     * is kept, with the category ids changed back.
     *
     * @return void
     */
    protected function restore_layouts(): void {
        global $CFG;
        $map = json_decode((string) get_config($this->component, 'demo_categorymap'), true) ?: [];
        if (!$map) {
            return;
        }
        $map = array_combine(array_map('intval', array_keys($map)), array_map('intval', $map));
        $fs = get_file_storage();
        $contextid = context_system::instance()->id;
        foreach (['main_layouts', 'layouts'] as $area) {
            foreach (glob($CFG->dirroot . '/theme/' . $this->theme . '/moon/' . $area . '/*.json') as $path) {
                $name = basename($path);
                $stored = $fs->get_file($contextid, $this->component, $area, 0, '/', $name);
                if (!$stored) {
                    continue;
                }
                $json = $stored->get_content();
                $new = $this->unmap_categories($json, $map);
                if ($new === $json) {
                    continue;
                }
                $stored->delete();
                if ($new !== file_get_contents($path)) {
                    $fs->create_file_from_string(['contextid' => $contextid, 'component' => $this->component,
                        'filearea' => $area, 'itemid' => 0, 'filepath' => '/', 'filename' => $name], $new);
                }
                $this->log(get_string('kit_demo_log_layout', 'local_moon', $name));
            }
        }
        unset_config('demo_categorymap', $this->component);
    }

    /**
     * Some demo categories stay because the site uses them: links to those that are gone open the list of all courses.
     *
     * The map stays complete, so that a later import or removal still knows every id that the saved layouts hold.
     *
     * @return void
     */
    protected function release_links(): void {
        global $DB;
        $map = json_decode((string) get_config($this->component, 'demo_categorymap'), true) ?: [];
        $gone = array_filter($map, fn($id) => !$DB->record_exists('course_categories', ['id' => (int) $id]));
        if (!$gone) {
            return;
        }
        $fs = get_file_storage();
        $contextid = context_system::instance()->id;
        foreach (['main_layouts', 'layouts'] as $area) {
            foreach ($fs->get_area_files($contextid, $this->component, $area, 0, 'filename', false) as $stored) {
                $json = $stored->get_content();
                $new = $this->unmap_links($json, $gone);
                if ($new === $json || $stored->get_filepath() !== '/') {
                    continue;
                }
                $name = $stored->get_filename();
                $stored->delete();
                $fs->create_file_from_string(['contextid' => $contextid, 'component' => $this->component,
                    'filearea' => $area, 'itemid' => 0, 'filepath' => '/', 'filename' => $name], $new);
                $this->log(get_string('kit_demo_log_layout', 'local_moon', $name));
            }
        }
    }

    /**
     * Restore the site settings that the import replaced (saved as theme_<name> | demo_previous_*).
     *
     * A setting that an administrator changed after the import keeps its value. The course lists of the home page stay off while the
     * theme is the theme of the site, see {@see course_lists}. The site theme stays: the
     * administrator chooses another one in "Select theme".
     *
     * @return void
     */
    protected function restore_settings(): void {
        global $DB;
        $restored = false;
        $off = [];
        $live = $DB->record_exists_select('course', 'id <> :siteid', ['siteid' => SITEID]);
        $settings = $this->content['settings'];
        // Set on a new site by setup::open_site_home().
        $settings['core'] += ['frontpage' => 'none', 'frontpageloggedin' => 'none', 'forcelogin' => '0', 'enablemyhome' => '1'];
        // Set by settings() for the prices of the demo courses. Courses of the site that use the method keep it.
        if (!$DB->record_exists('enrol', ['enrol' => 'fee', 'status' => ENROL_INSTANCE_ENABLED])) {
            $settings['core'] += ['enrol_plugins_enabled' => ''];
        }
        foreach ($settings as $plugin => $values) {
            foreach ($values as $name => $value) {
                $previous = get_config($this->component, 'demo_previous_' . $name);
                $applied = get_config($this->component, 'demo_applied_' . $name);
                unset_config('demo_previous_' . $name, $this->component);
                unset_config('demo_applied_' . $name, $this->component);
                if ($previous === false) {
                    continue;
                }
                // The home page of the theme shows the courses of the site. The lists of Moodle would repeat them, so they stay off while the
                // theme is in use. The values are kept: with another theme on the site they come back.
                if (in_array($name, course_lists::SETTINGS) && course_lists::in_theme($this->theme)) {
                    $new = course_lists::without((string) $previous);
                    $current = (string) get_config($plugin, $name);
                    if ($new !== (string) $previous && $current === (string) ($applied === false ? $value : $applied)) {
                        set_config($name, $new);
                        set_config('demo_previous_' . $name, $previous, $this->component);
                        set_config('demo_applied_' . $name, $new, $this->component);
                        $off[] = $name;
                        continue;
                    }
                }
                // The setup of a new site opened it to visitors. Once it has courses of its own, it stays open.
                if (in_array($name, ['forcelogin', 'enablemyhome']) && $live) {
                    $this->log(get_string('kit_demo_log_settings_open', 'local_moon', $name));
                    continue;
                }
                // Imports before 1.4.0 did not keep the demo value: compare with the one of this package.
                if ((string) get_config($plugin, $name) !== (string) ($applied === false ? $value : $applied)) {
                    $this->log(get_string('kit_demo_log_settings_kept', 'local_moon', $name));
                    continue;
                }
                set_config($name, $previous, $plugin === 'core' ? null : $plugin);
                $restored = true;
            }
        }
        unset_config('demo_previous_theme', $this->component);
        unset_config('demo_applied_theme', $this->component);
        if ($restored) {
            $this->log(get_string('kit_demo_log_settings_restored', 'local_moon'));
        }
        if ($off) {
            $this->log(get_string('kit_demo_log_course_lists', 'local_moon', implode(', ', $off)));
        }
    }

    /**
     * A name for the progress lines: filtered, without HTML entities (the page escapes the whole line).
     *
     * @param string $name
     * @return string
     */
    protected function plain(string $name): string {
        return format_string($name, true, ['context' => context_system::instance(), 'escape' => false]);
    }

    /**
     * Report one line of progress.
     *
     * @param string $line
     * @return void
     */
    protected function log(string $line): void {
        if ($this->logger) {
            call_user_func($this->logger, $line);
        }
    }

    /**
     * Path of a demo image, or null when the file is missing.
     *
     * @param string $name File name in demo/images.
     * @return string|null
     */
    protected function image(string $name): ?string {
        $path = $this->dir . '/images/' . clean_param($name, PARAM_FILE);
        return is_readable($path) ? $path : null;
    }

    /**
     * Create a demo instructor (cannot log in) with a profile picture.
     *
     * @param array $data
     * @return stdClass User record.
     */
    protected function instructor(array $data): stdClass {
        global $CFG, $DB;
        if ($user = $this->find_instructor($data)) {
            set_config('demo_instructorid_' . $data['key'], $user->id, $this->component);
            $this->log(get_string('kit_demo_log_skip', 'local_moon', fullname($user)));
            return $user;
        }
        $username = $data['username'];
        for ($n = 2; $DB->record_exists('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id]); $n++) {
            $username = $data['username'] . $n;
        }
        $user = (object) [
            'username' => $username,
            'auth' => 'nologin',
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'],
            'email' => $data['email'],
            'country' => $data['country'],
            'description' => $data['description'],
            'descriptionformat' => FORMAT_HTML,
            'confirmed' => 1,
            'mnethostid' => $CFG->mnet_localhost_id,
            'lang' => $CFG->lang,
        ];
        // Moodle 5.3 moved the functions of user/lib.php to \core\user.
        $user->id = method_exists(\core\user::class, 'create_user')
            ? \core\user::create_user($user, false, false)
            : user_create_user($user, false, false);
        set_config('demo_instructorid_' . $data['key'], $user->id, $this->component);
        if ($path = $this->image($data['picture'])) {
            $iconid = process_new_icon(context_user::instance($user->id), 'user', 'icon', 0, $path);
            if ($iconid) {
                $DB->set_field('user', 'picture', $iconid, ['id' => $user->id]);
            }
        }
        if (!empty($data['degree'])) {
            $DB->insert_record('user_info_data', (object) [
                'userid' => $user->id, 'fieldid' => $this->degree_field(), 'data' => $data['degree'], 'dataformat' => 0,
            ]);
        }
        $user = $DB->get_record('user', ['id' => $user->id]);
        $this->remember('user', $user->id, (string) $user->timemodified);
        $this->log(get_string('kit_demo_log_user', 'local_moon', fullname($user)));
        return $user;
    }

    /**
     * The profile field "degree" of the teachers, made when the site has none.
     *
     * @return int
     */
    protected function degree_field(): int {
        global $DB;
        $id = (int) $DB->get_field('user_info_field', 'id', ['shortname' => 'degree'], IGNORE_MULTIPLE);
        if (!$id) {
            $order = (int) $DB->get_field_sql('SELECT MAX(sortorder) FROM {user_info_category}');
            $category = $DB->insert_record('user_info_category', (object) [
                'name' => get_string('kit_demo_field_category', 'local_moon'), 'sortorder' => $order + 1,
            ]);
            // Visible to everybody, and locked: the site decides who has a degree.
            $id = $DB->insert_record('user_info_field', (object) [
                'shortname' => 'degree', 'name' => get_string('kit_demo_field_degree', 'local_moon'), 'datatype' => 'text',
                'description' => '', 'descriptionformat' => FORMAT_HTML, 'categoryid' => $category, 'sortorder' => 1,
                'required' => 0, 'locked' => 1, 'visible' => 2, 'forceunique' => 0, 'signup' => 0,
                'defaultdata' => '', 'defaultdataformat' => 0, 'param1' => 30, 'param2' => 120, 'param3' => 0,
            ]);
            set_config('demo_degreefield', $id, $this->component);
        }
        return $id;
    }

    /**
     * Remove the profile field of the import, unless somebody who stays has a degree.
     *
     * @return void
     */
    protected function remove_degree_field(): void {
        global $DB;
        $id = (int) get_config($this->component, 'demo_degreefield');
        if (!$id || !$field = $DB->get_record('user_info_field', ['id' => $id])) {
            unset_config('demo_degreefield', $this->component);
            return;
        }
        $filled = $DB->sql_isnotempty('user_info_data', 'data', false, true);
        if ($DB->record_exists_select('user_info_data', "fieldid = ? AND $filled", [$id])) {
            return;
        }
        $DB->delete_records('user_info_data', ['fieldid' => $id]);
        $DB->delete_records('user_info_field', ['id' => $id]);
        if (!$DB->record_exists('user_info_field', ['categoryid' => $field->categoryid])) {
            $DB->delete_records('user_info_category', ['id' => $field->categoryid]);
        }
        unset_config('demo_degreefield', $this->component);
    }

    /**
     * The category of course fields that an earlier import made: of this theme, or one that stayed because the site uses
     * its fields, or of another theme of the kit. Without it a second import would add a second category of the same name.
     *
     * @return int 0 when there is none.
     */
    protected function field_category(): int {
        global $DB;
        $categoryid = (int) get_config($this->component, 'demo_fieldcategory');
        if ($categoryid && $DB->record_exists('customfield_category', ['id' => $categoryid])) {
            return $categoryid;
        }
        $categories = $DB->get_records(
            'customfield_category',
            ['component' => 'core_course', 'area' => 'course', 'name' => get_string('kit_demo_field_category', 'local_moon')],
            'id'
        );
        foreach ($categories as $category) {
            foreach ($DB->get_records('customfield_field', ['categoryid' => $category->id]) as $field) {
                if ((self::FIELDS[$field->shortname] ?? '') === $field->type) {
                    return (int) $category->id;
                }
            }
        }
        return 0;
    }

    /**
     * Create the course custom fields that the demo courses use, see {@see self::FIELDS}.
     *
     * @return void
     */
    protected function custom_fields(): void {
        global $DB;
        $handler = \core_course\customfield\course_handler::create();
        $existing = [];
        foreach ($handler->get_fields() as $field) {
            $existing[] = $field->get('shortname');
        }
        // The cards of the home page know "duration" and "rating"; the other fields belong to the course pages.
        $used = ['duration' => true, 'rating' => true];
        foreach ($this->content['courses'] as $data) {
            $used += array_filter($data);
        }
        $missing = array_diff(array_keys(array_intersect_key(self::FIELDS, $used)), $existing);
        if (!$missing) {
            return;
        }
        $categoryid = $this->field_category() ?: $handler->create_category(get_string('kit_demo_field_category', 'local_moon'));
        $category = \core_customfield\category_controller::create($categoryid, null, $handler);
        foreach ($missing as $shortname) {
            $config = ['required' => 0, 'uniquevalues' => 0, 'locked' => 0,
                // Shown on the theme's course cards and pages only, not repeated in Moodle's own course lists.
                'visibility' => \core_course\customfield\course_handler::NOTVISIBLE];
            $config += match (self::FIELDS[$shortname]) {
                'select' => ['options' => implode("\n", $this->options($shortname)), 'defaultvalue' => ''],
                'checkbox' => ['checkbydefault' => 0],
                'textarea' => ['defaultvalue' => '', 'defaultvalueformat' => FORMAT_HTML],
                default => ['defaultvalue' => '', 'displaysize' => $shortname === 'introvideo' ? 60 : 20,
                    'maxlength' => $shortname === 'introvideo' ? 255 : 40, 'ispassword' => 0, 'link' => ''],
            };
            $field = \core_customfield\field_controller::create(0, (object) ['type' => self::FIELDS[$shortname]], $category);
            $handler->save_field_configuration($field, (object) [
                'name' => get_string('kit_demo_field_' . $shortname, 'local_moon'),
                'shortname' => $shortname,
                'description' => match ($shortname) {
                    'outcomes', 'requirements' => get_string('kit_demo_field_lines', 'local_moon'),
                    'faq' => get_string('kit_demo_field_faq_help', 'local_moon'),
                    default => '',
                },
                'descriptionformat' => FORMAT_HTML,
                'configdata' => $config,
            ]);
        }
        set_config('demo_fieldcategory', $categoryid, $this->component);
    }

    /**
     * Options of a dropdown field: the list "options" of the demo data, or the values of the courses.
     *
     * @param string $shortname
     * @return string[]
     */
    protected function options(string $shortname): array {
        return $this->content['options'][$shortname]
            ?? array_values(array_unique(array_filter(array_column($this->content['courses'], $shortname))));
    }

    /**
     * Fill in the custom fields of a demo course.
     *
     * @param int $courseid
     * @param array $data Course of content.json.
     * @return void
     */
    protected function custom_field_values(int $courseid, array $data): void {
        $handler = \core_course\customfield\course_handler::create();
        $context = context_course::instance($courseid);
        foreach ($handler->get_instance_data($courseid, true) as $field) {
            $shortname = $field->get_field()->get('shortname');
            $type = $field->get_field()->get('type');
            // A field of the site with the same name and another type is not ours.
            if (empty($data[$shortname]) || (self::FIELDS[$shortname] ?? '') !== $type) {
                continue;
            }
            $value = $data[$shortname];
            if ($type === 'select') {
                $value = (int) array_search($value, $field->get_field()->get_options(), true);
            } else if ($type === 'checkbox') {
                $value = 1;
            } else if ($type === 'textarea') {
                $value = '<p>' . implode('</p><p>', array_map('s', (array) $value)) . '</p>';
                $field->set('valueformat', FORMAT_HTML);
            }
            $field->set($field->datafield(), $value);
            $field->set('value', $value);
            $field->set('contextid', $context->id);
            $field->save();
        }
    }

    /**
     * Create the course categories.
     *
     * @return void
     */
    protected function categories(): void {
        global $DB;
        foreach ($this->content['categories'] as $data) {
            $idnumber = $this->prefix . $data['key'];
            $id = $DB->get_field('course_categories', 'id', ['idnumber' => $idnumber]);
            if ($id) {
                $this->log(get_string('kit_demo_log_skip', 'local_moon', $data['name']));
            } else {
                $category = \core_course_category::create([
                    'name' => $data['name'],
                    'idnumber' => $idnumber,
                    'description' => '<p>' . s($data['description']) . '</p>',
                    'descriptionformat' => FORMAT_HTML,
                    'parent' => 0,
                ]);
                $id = $category->id;
                $this->remember('category', $id, $this->category_state((int) $id));
                $this->log(get_string('kit_demo_log_category', 'local_moon', $data['name']));
            }
            $this->categories[$data['key']] = (int) $id;
        }
    }

    /**
     * Create the courses with their sections, activities, image and instructor.
     *
     * @return void
     */
    protected function courses(): void {
        global $DB;
        $teacherrole = $DB->get_field('role', 'id', ['shortname' => 'editingteacher']);
        $start = usergetmidnight(time()) - 30 * DAYSECS;
        // A course that an earlier import could not finish is made again.
        $unfinished = $DB->get_record('course', ['id' => (int) get_config($this->component, 'demo_unfinished')]);
        if ($unfinished && $unfinished->id != SITEID && strpos((string) $unfinished->idnumber, $this->prefix) === 0) {
            if ($this->course_in_use($unfinished, array_column($this->instructors, 'id'), false)) {
                // Somebody works with it already.
                $this->log(get_string('kit_demo_log_kept', 'local_moon', $this->plain($unfinished->fullname)));
                unset_config('demo_unfinished', $this->component);
            } else {
                delete_course($unfinished, false, false);
            }
        }
        foreach ($this->content['courses'] as $data) {
            $idnumber = $this->prefix . $data['key'];
            if ($DB->record_exists('course', ['idnumber' => $idnumber])) {
                $this->log(get_string('kit_demo_log_skip', 'local_moon', $data['fullname']));
                continue;
            }
            $shortname = $data['shortname'];
            for ($n = 2; $DB->record_exists('course', ['shortname' => $shortname]); $n++) {
                $shortname = $data['shortname'] . '-' . $n;
            }
            $course = create_course((object) [
                'category' => $this->categories[$data['category']],
                'fullname' => $data['fullname'],
                'shortname' => $shortname,
                'idnumber' => $idnumber,
                'summary' => $data['summary'],
                'summaryformat' => FORMAT_HTML,
                'format' => 'topics',
                'numsections' => count($data['sections']),
                // A course can open later: the detail page shows the day.
                'startdate' => empty($data['opensindays']) ? $start : $start + (30 + $data['opensindays']) * DAYSECS,
                'enddate' => 0,
                'enablecompletion' => 1,
                'tags' => $data['tags'] ?? [],
            ]);
            set_config('demo_unfinished', $course->id, $this->component);
            $context = context_course::instance($course->id);

            if ($path = $this->image($data['image'])) {
                get_file_storage()->create_file_from_pathname([
                    'contextid' => $context->id, 'component' => 'course', 'filearea' => 'overviewfiles',
                    'itemid' => 0, 'filepath' => '/', 'filename' => basename($path),
                ], $path);
            }

            foreach ($data['sections'] as $index => $section) {
                $number = $index + 1;
                $DB->set_field('course_sections', 'name', $section['name'], ['course' => $course->id, 'section' => $number]);
                if (!empty($section['summary'])) {
                    $DB->set_field('course_sections', 'summary', $section['summary'], [
                        'course' => $course->id, 'section' => $number,
                    ]);
                }
                foreach ($section['activities'] as $activity) {
                    $this->activity($course, $number, $activity);
                }
            }
            rebuild_course_cache($course->id, true);

            $this->custom_field_values((int) $course->id, $data);

            // Each course has its instructor; learners can enrol themselves.
            $manual = enrol_get_plugin('manual');
            $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual'], '*', IGNORE_MULTIPLE);
            if (!$instance && $manual) {
                $instance = $DB->get_record('enrol', ['id' => $manual->add_default_instance($course)]);
            }
            $teacher = $this->instructors[$data['teacher']] ?? $this->instructor;
            if ($instance && $teacher && $teacherrole) {
                $manual->enrol_user($instance, $teacher->id, $teacherrole);
                foreach ($data['otherteachers'] ?? [] as $key) {
                    if (!empty($this->instructors[$key])) {
                        $manual->enrol_user($instance, $this->instructors[$key]->id, $teacherrole);
                    }
                }
            }
            // A price is shown through Moodle's "Enrolment on payment"; the other courses are free to join.
            $fee = enrol_get_plugin('fee');
            if ($fee && !empty($data['price'])) {
                $fee->add_instance($course, ['status' => ENROL_INSTANCE_ENABLED, 'cost' => $data['price'], 'currency' => 'USD',
                    'roleid' => $fee->get_config('roleid'), 'customint1' => 0]);
            }
            $self = enrol_get_plugin('self');
            if ($self && empty($data['price'])) {
                // Moodle adds this method to every new course, switched off.
                $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'self'], '*', IGNORE_MULTIPLE);
                if (!$instance) {
                    $self->add_instance($course, ['status' => ENROL_INSTANCE_ENABLED, 'customint6' => 1]
                        + $self->get_instance_defaults());
                } else if ($instance->status != ENROL_INSTANCE_ENABLED) {
                    $self->update_status($instance, ENROL_INSTANCE_ENABLED);
                }
            }
            // Demo courses that were not all changed on the same day.
            if (!empty($data['updateddays'])) {
                $changed = time() - $data['updateddays'] * DAYSECS;
                $DB->set_field('course', 'timemodified', $changed, ['id' => $course->id]);
                $DB->set_field('course_sections', 'timemodified', $changed, ['course' => $course->id]);
            }
            $this->remember('course', $course->id, $this->course_state((int) $course->id));
            unset_config('demo_unfinished', $this->component);
            $this->log(get_string('kit_demo_log_course', 'local_moon', $data['fullname']));
        }
    }

    /**
     * Add one activity to a course section.
     *
     * The activity is added without the capability checks of create_module(), so that the import also runs
     * on the first page after a new installation (see {@see setup::finish()}). Callers check the capability.
     *
     * @param stdClass $course
     * @param int $section Section number.
     * @param array $data Activity type, name and text.
     * @return void
     */
    protected function activity(stdClass $course, int $section, array $data): void {
        global $DB;
        $module = $DB->get_record('modules', ['name' => $data['type'], 'visible' => 1]);
        if (!$module) {
            return;
        }
        $text = '<p>' . s($data['text']) . '</p>';
        $info = (object) [
            'modulename' => $data['type'],
            'module' => $module->id,
            'course' => $course->id,
            'section' => $section,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'name' => $data['name'],
            // Plain intro (no editor draft area), so the import also works when no user is logged in.
            'intro' => $text,
            'introformat' => FORMAT_HTML,
            'showdescription' => 0,
            'cmidnumber' => '',
            'groupmode' => 0,
            'groupingid' => 0,
            'completion' => 1, // Learners mark the activity as done.
        ];
        switch ($data['type']) {
            case 'page':
                $info->content = $text . '<p>' . s(get_string('kit_demo_page_more', 'local_moon')) . '</p>';
                $info->contentformat = FORMAT_HTML;
                $info->display = RESOURCELIB_DISPLAY_AUTO;
                $info->printintro = 0;
                $info->printlastmodified = 1;
                $info->printheading = 1;
                break;
            case 'url':
                $info->externalurl = 'https://moodle.org/';
                $info->display = RESOURCELIB_DISPLAY_AUTO;
                $info->printintro = 1;
                break;
            case 'forum':
                $info->type = 'general';
                $info->assessed = 0;
                $info->scale = 0;
                $info->forcesubscribe = 0; // Learners choose to subscribe.
                $info->grade_forum = 0;
                break;
            case 'assign':
                $defaults = [
                    'alwaysshowdescription' => 1, 'submissiondrafts' => 0, 'requiresubmissionstatement' => 0,
                    'sendnotifications' => 0, 'sendstudentnotifications' => 1, 'sendlatenotifications' => 0,
                    'duedate' => 0, 'allowsubmissionsfromdate' => 0, 'grade' => 100, 'cutoffdate' => 0,
                    'gradingduedate' => 0, 'teamsubmission' => 0, 'requireallteammemberssubmit' => 0,
                    'teamsubmissiongroupingid' => 0, 'blindmarking' => 0, 'attemptreopenmethod' => 'untilpass',
                    'maxattempts' => -1, 'markingworkflow' => 0, 'markingallocation' => 0, 'markercount' => 1,
                    'markinganonymous' => 0, 'activityformat' => 0, 'timelimit' => 0, 'submissionattachments' => 0,
                    'preventsubmissionnotingroup' => 0, 'hidegrader' => 0,
                    'assignsubmission_onlinetext_enabled' => 1, 'assignsubmission_file_enabled' => 1,
                    'assignsubmission_file_maxfiles' => 1, 'assignsubmission_file_maxsizebytes' => 0,
                    'assignsubmission_file_filetypes' => '', 'assignfeedback_comments_enabled' => 1,
                ];
                foreach ($defaults as $key => $value) {
                    $info->$key = $value;
                }
                break;
        }
        add_moduleinfo($info, $course, null);
    }

    /**
     * Create the blog entries of the instructor, with image and tags.
     *
     * @return void
     */
    protected function blog(): void {
        global $DB;
        if (!$this->instructor) {
            return;
        }
        $fs = get_file_storage();
        $syscontext = context_system::instance();
        $count = count($this->content['blog']);
        // Compared here and not in the database: PostgreSQL tells capitals apart.
        $there = $DB->get_fieldset_select('post', 'subject', 'module = ? AND userid = ?', ['blog', $this->instructor->id]);
        $there = array_map([\core_text::class, 'strtolower'], $there);
        foreach ($this->content['blog'] as $index => $data) {
            if (array_intersect($this->titles($data), $there)) {
                $this->log(get_string('kit_demo_log_skip', 'local_moon', $data['subject']));
                continue;
            }
            // Newest entry last in the file, so it is the first one shown.
            $created = time() - ($count - $index) * 3 * DAYSECS;
            $post = (object) [
                'module' => 'blog',
                'userid' => $this->instructor->id,
                'courseid' => 0,
                'groupid' => 0,
                'moduleid' => 0,
                'coursemoduleid' => 0,
                'subject' => $data['subject'],
                'summary' => $data['summary'],
                'summaryformat' => FORMAT_HTML,
                'content' => '',
                'uniquehash' => '',
                'rating' => 0,
                'format' => FORMAT_HTML,
                'attachment' => null,
                'publishstate' => 'public',
                'created' => $created,
                'lastmodified' => $created,
            ];
            $post->id = $DB->insert_record('post', $post);
            if ($path = $this->image($data['image'])) {
                $fs->create_file_from_pathname([
                    'contextid' => $syscontext->id, 'component' => 'blog', 'filearea' => 'attachment',
                    'itemid' => $post->id, 'filepath' => '/', 'filename' => basename($path),
                ], $path);
                $DB->set_field('post', 'attachment', 1, ['id' => $post->id]);
            }
            core_tag_tag::set_item_tags(
                'core',
                'post',
                $post->id,
                context_user::instance($this->instructor->id),
                $data['tags']
            );
            $this->log(get_string('kit_demo_log_blog', 'local_moon', $data['subject']));
        }
    }

    /**
     * Create the site events, starting ten days from now (Moodle's list of upcoming events looks 21 days ahead), with their images.
     *
     * @return void
     */
    protected function events(): void {
        global $DB;
        $fs = get_file_storage();
        // Where the calendar keeps the files of site events.
        $sitecontext = context_course::instance(SITEID);
        $first = usergetmidnight(time()) + 10 * DAYSECS + 9 * HOURSECS;
        foreach ($this->content['events'] as $data) {
            $uuid = $this->prefix . $data['key'];
            if ($DB->record_exists('event', ['uuid' => $uuid])) {
                $this->log(get_string('kit_demo_log_skip', 'local_moon', $data['name']));
                continue;
            }
            $event = \calendar_event::create((object) [
                'name' => $data['name'],
                'description' => $data['description'],
                'format' => FORMAT_HTML,
                'eventtype' => 'site',
                'courseid' => SITEID,
                'categoryid' => 0,
                'groupid' => 0,
                'userid' => get_admin()->id,
                'modulename' => '',
                'instance' => 0,
                'uuid' => $uuid,
                'location' => $data['location'],
                'timestart' => $first + $this->event_offset($data),
                'timeduration' => $this->event_length($data),
                'visible' => 1,
            ], false);
            foreach (array_unique($data['images']) as $name) {
                if ($path = $this->image($name)) {
                    $fs->create_file_from_pathname([
                        'contextid' => $sitecontext->id, 'component' => 'calendar', 'filearea' => 'event_description',
                        'itemid' => $event->id, 'filepath' => '/', 'filename' => basename($path),
                    ], $path);
                }
            }
            $this->remember('event', $event->id, $this->event_state((int) $event->id));
            $this->log(get_string('kit_demo_log_event', 'local_moon', $data['name']));
        }
    }

    /**
     * Put the images of the installed package in the demo items that are already on the site.
     *
     * Only a file that still has its demo name is replaced: images added by the site stay as they are.
     *
     * @return int Number of images replaced.
     */
    public function refresh_images(): int {
        global $CFG, $DB;
        require_once($CFG->libdir . '/gdlib.php');
        $count = 0;
        foreach ($this->content['courses'] as $data) {
            if ($course = $DB->get_record('course', ['idnumber' => $this->prefix . $data['key']], 'id')) {
                $context = context_course::instance($course->id);
                $count += $this->replace_image($context->id, 'course', 'overviewfiles', 0, $data['image']);
                \cache::make('core', 'course_image')->delete($course->id);
            }
        }
        $syscontext = context_system::instance();
        $sitecontext = context_course::instance(SITEID);
        foreach ($this->content['events'] as $data) {
            if ($event = $DB->get_record('event', ['uuid' => $this->prefix . $data['key']], 'id', IGNORE_MULTIPLE)) {
                foreach (array_unique($data['images']) as $name) {
                    $count += $this->replace_image($sitecontext->id, 'calendar', 'event_description', $event->id, $name);
                }
            }
        }
        foreach ($this->content['instructors'] as $person) {
            $user = $this->find_instructor($person);
            if (!$user) {
                continue;
            }
            $entries = $DB->get_records('post', ['module' => 'blog', 'userid' => $user->id], '', 'id, subject');
            foreach ($this->content['blog'] as $data) {
                $titles = $this->titles($data);
                $posts = array_filter($entries, fn($post) => in_array(\core_text::strtolower($post->subject), $titles));
                foreach ($posts as $post) {
                    $count += $this->replace_image($syscontext->id, 'blog', 'attachment', $post->id, $data['image']);
                }
            }
            if (!$this->instructor_changed($user) && ($path = $this->image($person['picture']))) {
                $iconid = process_new_icon(context_user::instance($user->id), 'user', 'icon', 0, $path);
                if ($iconid) {
                    $DB->set_field('user', 'picture', $iconid, ['id' => $user->id]);
                    $count++;
                }
            }
        }
        theme_reset_all_caches();
        $this->log(get_string('kit_demo_log_images', 'local_moon', $count));
        return $count;
    }

    /**
     * Replace one stored demo image with the file of the same name in the package.
     *
     * @param int $contextid
     * @param string $component
     * @param string $filearea
     * @param int $itemid
     * @param string $name File name in demo/images.
     * @return int 1 when the image was replaced, 0 when there was nothing to replace.
     */
    protected function replace_image(int $contextid, string $component, string $filearea, int $itemid, string $name): int {
        $path = $this->image($name);
        $fs = get_file_storage();
        $old = $fs->get_file($contextid, $component, $filearea, $itemid, '/', $name);
        if (!$path || !$old || $old->get_contenthash() === \file_storage::hash_from_path($path)) {
            return 0;
        }
        $old->delete();
        $fs->create_file_from_pathname(['contextid' => $contextid, 'component' => $component, 'filearea' => $filearea,
            'itemid' => $itemid, 'filepath' => '/', 'filename' => $name], $path);
        return 1;
    }

    /**
     * Point the category links and course lists of the layouts at the demo categories.
     *
     * The links of the shipped layouts name a demo category (/course/index.php?demo=design). Without demo content
     * they open the list of all courses. The import saves copies of these layouts with the ids of the categories to
     * the theme (the same as saving them in the Moon layout builder); layouts already edited on the site are
     * updated in place.
     *
     * @return void
     */
    protected function layouts(): void {
        global $CFG;
        $map = [];
        foreach ($this->content['categories'] as $data) {
            if (!empty($data['layoutid']) && isset($this->categories[$data['key']])) {
                $map[(int) $data['layoutid']] = $this->categories[$data['key']];
            }
        }
        // The map applied by an earlier import, so that running the import again does not remap twice.
        $previous = json_decode((string) get_config($this->component, 'demo_categorymap'), true) ?: [];
        if ($previous) {
            $previous = array_combine(array_map('intval', array_keys($previous)), array_map('intval', $previous));
        }
        if (!$map) {
            return;
        }
        $fs = get_file_storage();
        $contextid = context_system::instance()->id;
        foreach (['main_layouts', 'layouts'] as $area) {
            foreach (glob($CFG->dirroot . '/theme/' . $this->theme . '/moon/' . $area . '/*.json') as $path) {
                $name = basename($path);
                $stored = $fs->get_file($contextid, $this->component, $area, 0, '/', $name);
                $json = $stored ? $stored->get_content() : file_get_contents($path);
                // Undo the earlier import first: its copies hold the ids it mapped to.
                $base = $stored && $previous ? $this->unmap_categories($json, $previous) : $json;
                $new = $this->map_categories($base, $map);
                if ($new === $json) {
                    continue;
                }
                if ($stored) {
                    $stored->delete();
                }
                $fs->create_file_from_string(['contextid' => $contextid, 'component' => $this->component,
                    'filearea' => $area, 'itemid' => 0, 'filepath' => '/', 'filename' => $name], $new);
                $this->log(get_string('kit_demo_log_layout', 'local_moon', $name));
            }
        }
        set_config('demo_categorymap', json_encode($map), $this->component);
    }

    /**
     * Demo key of each category number of the theme files.
     *
     * @return array
     */
    protected function layout_keys(): array {
        return array_column(array_filter($this->content['categories'], fn($data) => !empty($data['layoutid'])), 'key', 'layoutid');
    }

    /**
     * Put the category ids of this site in a layout (JSON text, any escaping level).
     *
     * @param string $json
     * @param array $map Category id of the site by category number of the theme files.
     * @return string
     */
    protected function map_categories(string $json, array $map): string {
        foreach ($this->layout_keys() as $number => $key) {
            if (isset($map[$number])) {
                $json = preg_replace(
                    '~(course/index\.php\?)demo=' . preg_quote($key, '~') . '(?![\w-])~',
                    '${1}categoryid=' . $map[$number],
                    $json
                );
            }
        }
        return $this->swap_choices($json, $map);
    }

    /**
     * The opposite of {@see self::map_categories()}.
     *
     * @param string $json
     * @param array $map Category id of the site by category number of the theme files.
     * @return string
     */
    protected function unmap_categories(string $json, array $map): string {
        return $this->swap_choices($this->unmap_links($json, $map), array_flip($map));
    }

    /**
     * Links to categories of this site name the demo category again.
     *
     * @param string $json
     * @param array $map Category id of the site by category number of the theme files.
     * @return string
     */
    protected function unmap_links(string $json, array $map): string {
        foreach ($this->layout_keys() as $number => $key) {
            if (isset($map[$number])) {
                $json = preg_replace('~(course/index\.php\?)categoryid=' . $map[$number] . '(?!\d)~', '${1}demo=' . $key, $json);
            }
        }
        return $json;
    }

    /**
     * Replace the ids in the category choices of the course lists: a value (the id) followed by a text (the name).
     * Only the choices with the name of a demo category: the others were made on this site.
     *
     * @param string $json
     * @param array $map New id by old id.
     * @return string
     */
    protected function swap_choices(string $json, array $map): string {
        $names = array_column($this->content['categories'], 'name');
        return preg_replace_callback(
            '~(\\\\*"value\\\\*":)(\d+)(,\\\\*"text\\\\*":\\\\*")([^"\\\\]*)~',
            fn(array $m): string => $m[1] . (in_array(trim($m[4]), $names) ? ($map[(int) $m[2]] ?? $m[2]) : $m[2]) . $m[3] . $m[4],
            $json
        );
    }

    /**
     * After the upgrade of a theme from before the theme kit: move the pictures of the demo events to the context where the
     * calendar looks for them (the front page course), and put each paragraph of the demo blog entries on its own line, so
     * that the excerpts keep a space between them.
     *
     * @return void
     */
    public function upgrade_content(): void {
        global $DB;
        $fs = get_file_storage();
        $systemid = \context_system::instance()->id;
        $siteid = \context_course::instance(SITEID)->id;
        $like = $DB->sql_like_escape($this->prefix) . '%';
        $events = $DB->get_records_select('event', $DB->sql_like('uuid', '?'), [$like], '', 'id');
        foreach ($events as $event) {
            foreach ($fs->get_area_files($systemid, 'calendar', 'event_description', $event->id, 'id', false) as $file) {
                $path = [$file->get_filepath(), $file->get_filename()];
                if (!$fs->file_exists($siteid, 'calendar', 'event_description', $event->id, ...$path)) {
                    $fs->create_file_from_storedfile(['contextid' => $siteid], $file);
                }
            }
            $fs->delete_area_files($systemid, 'calendar', 'event_description', $event->id);
        }
        foreach ($this->content['instructors'] as $data) {
            if ($user = $this->find_instructor($data)) {
                $DB->execute(
                    'UPDATE {post} SET summary = REPLACE(summary, ?, ?) WHERE module = ? AND userid = ?',
                    ['</p><p>', "</p>\n<p>", 'blog', $user->id]
                );
            }
        }
    }

    /**
     * Change a site setting for the demo. The value of the site and the demo value are kept in the theme
     * settings, for {@see self::restore_settings()}.
     *
     * @param string $theme Theme name.
     * @param string $plugin "core" or a component.
     * @param string $name
     * @param string $value
     * @return void
     */
    public static function apply_setting(string $theme, string $plugin, string $name, string $value): void {
        $old = get_config($plugin, $name);
        if ((string) $old === $value) {
            return;
        }
        // A second import: a value that the site changed since the first one is the one to go back to.
        $applied = get_config('theme_' . $theme, 'demo_applied_' . $name);
        $changed = $applied !== false && (string) $old !== (string) $applied;
        if (get_config('theme_' . $theme, 'demo_previous_' . $name) === false || $changed) {
            set_config('demo_previous_' . $name, $old === false ? '' : $old, 'theme_' . $theme);
        }
        set_config('demo_applied_' . $name, $value, 'theme_' . $theme);
        set_config($name, $value, $plugin === 'core' ? null : $plugin);
    }

    /**
     * Apply the demo site settings; the previous values are kept in the theme settings.
     *
     * A site that asks every visitor to log in stays closed, and so do courses of the site itself that guests may
     * open after logging in: visitors are then not logged in as guests automatically.
     *
     * @return void
     */
    protected function settings(): void {
        $closed = (bool) get_config('core', 'forcelogin');
        $skip = [];
        if ($closed) {
            $skip = ['bloglevel', 'autologinguests'];
        } else if ($this->other_guest_courses()) {
            $skip = ['autologinguests'];
        }
        foreach ($this->content['settings'] as $plugin => $values) {
            foreach ($values as $name => $value) {
                if (in_array($name, $skip)) {
                    $this->log(get_string('kit_demo_log_settings_skipped', 'local_moon', $name));
                    continue;
                }
                self::apply_setting($this->theme, $plugin, $name, (string) $value);
            }
        }
        // The detail page of a course lists the methods to enrol: the demo prices need "Enrolment on payment".
        $enabled = array_filter(explode(',', (string) get_config('core', 'enrol_plugins_enabled')));
        if (utilities::has_course_pages($this->theme) && !in_array('fee', $enabled) && enrol_get_plugin('fee')) {
            self::apply_setting($this->theme, 'core', 'enrol_plugins_enabled', implode(',', array_merge($enabled, ['fee'])));
        }
        if (!$closed) {
            $this->guest_access();
        }
        $this->log(get_string('kit_demo_log_settings', 'local_moon'));
    }

    /**
     * Whether guests may open a course that is not part of the demo.
     *
     * @return bool
     */
    protected function other_guest_courses(): bool {
        global $DB;
        $sql = "SELECT 1
                  FROM {enrol} e
                  JOIN {course} c ON c.id = e.courseid
                 WHERE e.enrol = 'guest' AND e.status = :enabled
                       AND (c.idnumber IS NULL OR NOT " . $DB->sql_like('c.idnumber', ':prefix') . ')';
        return $DB->record_exists_sql($sql, ['enabled' => ENROL_INSTANCE_ENABLED, 'prefix' => $this->prefix . '%']);
    }

    /**
     * Open the demo courses to visitors: with "autologinguests" their course page shows without logging in.
     *
     * @return void
     */
    protected function guest_access(): void {
        global $DB;
        $guest = enrol_get_plugin('guest');
        if (!$guest) {
            return;
        }
        foreach ($this->content['courses'] as $data) {
            $course = $DB->get_record('course', ['idnumber' => $this->prefix . $data['key']]);
            if (!$course) {
                continue;
            }
            // With a public detail page visitors need no way into a course that costs money.
            if (
                utilities::has_course_pages($this->theme)
                && array_filter(course_card::enrolment_instances((int) $course->id), [course_card::class, 'is_paid'])
            ) {
                continue;
            }
            // Guest access is part of the import: a course that nobody changed stays "unchanged" for remove().
            $unchanged = $this->state('course', (int) $course->id) === $this->course_state((int) $course->id);
            $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'guest'], '*', IGNORE_MULTIPLE);
            if (!$instance) {
                $guest->add_instance($course, ['status' => ENROL_INSTANCE_ENABLED, 'password' => '']);
            } else if ($instance->status != ENROL_INSTANCE_ENABLED) {
                $guest->update_status($instance, ENROL_INSTANCE_ENABLED);
            }
            if ($unchanged) {
                $this->remember('course', (int) $course->id, $this->course_state((int) $course->id));
            }
        }
    }
}
