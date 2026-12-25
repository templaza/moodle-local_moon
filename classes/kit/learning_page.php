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

use core_course_list_element;
use html_writer;
use local_moon\library\helper\utilities;
use local_moon\output\course_card;
use local_moon\output\kit_strings;
use moodle_page;
use moodle_url;
use stdClass;

/**
 * The learning page: /course/view.php for the people in the course. One grid holds the head with the progress, the content of
 * Moodle and a column with the picture and the course menu (templates/kit/learning_page.mustache). Moodle still draws
 * sections, activities and course index, so every course format, its editing tools and its scripts work as before.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class learning_page {
    /** @var int Longest summary shown in the head. */
    const LEAD = 220;

    /** @var int Dates listed in "Coming Up". */
    const DATES = 5;

    /** @var string[] Activities of the plugins that give out certificates; Moodle has none of its own. */
    const CERTIFICATES = ['customcert', 'coursecertificate'];

    /** @var string Course index of Moodle, set by the layout file. A page can have only one, so here it leaves the drawer. */
    public static $courseindex = '';

    /** @var course_progress|null Progress of the current user. */
    protected static $progress = null;

    /**
     * Whether a page is the learning page of its course.
     *
     * @param moodle_page $page
     * @return bool
     */
    public static function is_page(moodle_page $page): bool {
        return self::is_course($page) && $page->url->compare(new moodle_url('/course/view.php'), URL_MATCH_BASE);
    }

    /**
     * Whether a page lists activities in the style of the learning page: that page and the page of one section.
     *
     * @param moodle_page $page
     * @return bool
     */
    public static function has_lessons(moodle_page $page): bool {
        return self::is_page($page)
            || (self::is_course($page) && $page->url->compare(new moodle_url('/course/section.php'), URL_MATCH_BASE));
    }

    /**
     * Whether a page belongs to a course with a list of sections (not the social format), in a theme that has the learning page.
     *
     * @param moodle_page $page
     * @return bool
     */
    protected static function is_course(moodle_page $page): bool {
        return $page->has_set_url() && $page->course->id != SITEID && utilities::has_learning_page($page->theme->name)
            && course_get_format($page->course)->uses_course_index();
    }

    /**
     * The whole page.
     *
     * @param string $content Main region of Moodle.
     * @return string
     */
    public static function render(string $content): string {
        global $OUTPUT, $PAGE;
        $course = $PAGE->course;
        self::open_current_section($course);
        $progress = self::progress($course);
        if (($next = $progress->next) && $progress->total && !$PAGE->user_is_editing()) {
            $next->set_extra_classes(trim($next->extraclasses . ' tk-next'));
        }
        $PAGE->requires->js_call_amd('local_moon/learningpage', 'init', [\context_course::instance($course->id)->id]);
        return $OUTPUT->render_from_template('local_moon/kit/learning_page', self::export($course, $content));
    }

    /**
     * Head of the page as far as it changes with the progress. The page loads it again when a lesson is marked as done.
     *
     * @param stdClass $course
     * @return string
     */
    public static function render_progress(stdClass $course): string {
        global $OUTPUT;
        return $OUTPUT->render_from_template('local_moon/kit/learning_progress', self::export_progress($course));
    }

    /**
     * Names of the activity types as custom properties. As styles they also reach activities that Moodle draws again after an
     * edit, and no template of Moodle has to be replaced.
     *
     * @return string A style element.
     */
    public static function type_styles(): string {
        $css = '';
        foreach (array_keys(\core_component::get_plugin_list('mod')) as $name) {
            $css .= '.modtype_' . $name . '{--tk-type:' . self::css_string(get_string('modulename', 'mod_' . $name)) . '}';
        }
        return html_writer::tag('style', $css);
    }

    /**
     * Data of the page.
     *
     * @param stdClass $course
     * @param string $content
     * @return array
     */
    protected static function export(stdClass $course, string $content): array {
        global $OUTPUT, $PAGE;
        $context = \context_course::instance($course->id);
        $editing = $PAGE->user_is_editing();
        $teachers = course_details::teachers($course);
        $lead = shorten_text(course_details::summary($course, true), self::LEAD);
        $parts = self::parts($course, $lead, $teachers, $editing);
        foreach ($parts as $index => $part) {
            $parts[$index]['open'] = $index === 0;
        }
        $tabs = '';
        if ($PAGE->has_secondary_navigation()) {
            $menu = new \core\navigation\output\more_menu(
                $PAGE->secondarynav,
                'nav-tabs',
                true,
                $PAGE->has_tablist_secondary_navigation()
            );
            $tabs = $OUTPUT->render_from_template('core/moremenu', $menu->export_for_template($OUTPUT));
        }
        return [
            'crumbs' => self::crumbs(),
            'name' => format_string($course->fullname, true, ['context' => $context]),
            'lead' => $lead,
            'teacher' => $teachers[0] ?? null,
            'cover' => course_card::overview_image(new core_course_list_element($course)),
            'progress' => $editing ? '' : self::render_progress($course),
            'tabs' => $tabs,
            // On narrow screens the course index is not needed: the lessons themselves are the first tab.
            'parttabs' => array_values(array_filter($parts, fn($part) => $part['id'] !== 'index')),
            'hasparttabs' => count($parts) > (int) ($parts && $parts[0]['id'] === 'index'),
            'parts' => $parts,
            'hasside' => (bool) $parts,
            'types' => self::type_styles(),
            'notices' => $OUTPUT->course_content_header(),
            'contenttitle' => kit_strings::get('coursepage_content'),
            'content' => $content,
        ];
    }

    /**
     * Data of the progress.
     *
     * @param stdClass $course
     * @return array
     */
    protected static function export_progress(stdClass $course): array {
        $progress = self::progress($course);
        $complete = $progress->is_complete();
        $certificate = $complete ? self::certificate($course) : null;
        $next = $progress->next;
        if ($progress->total) {
            $label = $progress->started ? 'learning_next' : 'learning_first';
        } else {
            $label = $progress->started ? 'learning_last' : 'learning_first';
        }
        return [
            'learner' => $progress->learner && ($progress->total || $next),
            'tracked' => $progress->total > 0,
            'done' => $progress->done,
            'count' => self::count($progress->done, $progress->total),
            'percentage' => $progress->percentage(),
            'next' => $next ? [
                'id' => $next->id,
                'url' => $next->url->out(false),
                'name' => $next->get_formatted_name(),
                'label' => get_string($label, 'local_moon'),
                'button' => get_string($progress->started ? 'coursecard_continue' : 'learning_start', 'local_moon'),
            ] : null,
            'complete' => $complete,
            'waiting' => $progress->total > 0 && !$complete && !$next,
            'certificateurl' => $certificate && $certificate->uservisible ? $certificate->url->out(false) : '',
            'styles' => self::section_styles($progress),
        ];
    }

    /**
     * Figures of the sections, read by the styles of the section titles and of the course index.
     *
     * @param course_progress $progress
     * @return string A style element, empty without figures.
     */
    protected static function section_styles(course_progress $progress): string {
        $css = '';
        foreach ($progress->sections as $id => $section) {
            $short = self::css_string($section['done'] . '/' . $section['total']);
            $css .= '[data-for="section"][data-id="' . (int) $id . '"]{'
                . '--tk-count:' . $short . '/' . self::css_string(self::count($section['done'], $section['total'])) . ';'
                . '--tk-share:' . floor($section['done'] / $section['total'] * 100) . '%;'
                . ($section['done'] === $section['total'] ? '--tk-check:"\f00c"/"";--tk-ring-inside:transparent' : '--tk-check:""')
                . '}';
        }
        if ($progress->next && $progress->total) {
            $css .= '.tk-study .courseindex-item[data-for="cm"][data-id="' . (int) $progress->next->id
                . '"]{--tk-index-bg:var(--tk-cp-tone);--tk-index-ink:var(--tk-cp-tone-ink);--tk-index-weight:700}';
        }
        return $css === '' ? '' : html_writer::tag('style', $css);
    }

    /**
     * Parts of the course menu. What a course does not have is left out.
     *
     * @param stdClass $course
     * @param string $lead
     * @param array $teachers
     * @param bool $editing
     * @return array
     */
    protected static function parts(stdClass $course, string $lead, array $teachers, bool $editing): array {
        global $CFG, $USER;
        $id = (int) $course->id;
        $parts = [];
        if (self::$courseindex !== '') {
            $parts[] = ['id' => 'index', 'icon' => 'fa-solid fa-list-check',
                'name' => kit_strings::get('learning_index'), 'index' => self::$courseindex];
        }
        if ($dates = self::dates($course)) {
            $parts[] = ['id' => 'dates', 'icon' => 'fa-solid fa-calendar-day', 'name' => kit_strings::get('learning_dates'),
                'tab' => kit_strings::get('learning_dates'), 'number' => count($dates), 'dates' => $dates,
                'note' => $dates[0]['short']];
        }
        $specs = array_values(array_filter([
            ['icon' => 'fa-solid fa-signal', 'name' => get_string('coursepage_level', 'local_moon'),
                'value' => course_fields::text($id, 'level')],
            ['icon' => 'fa-solid fa-clock', 'name' => get_string('coursepage_length', 'local_moon'),
                'value' => course_fields::text($id, 'duration')],
            ['icon' => 'fa-solid fa-globe', 'name' => get_string('language'),
                'value' => course_fields::text($id, 'language') ?: course_details::language((string) $course->lang)],
        ], fn($spec) => $spec['value'] !== ''));
        $parts[] = ['id' => 'about', 'icon' => 'fa-solid fa-circle-info', 'name' => kit_strings::get('coursepage_about'),
            'tab' => get_string('learning_about', 'local_moon'), 'about' => [
                'lead' => $lead, 'specs' => $specs, 'hasspecs' => (bool) $specs,
                'url' => (new moodle_url('/course/info.php', ['id' => $id]))->out(false),
            ]];
        if ($certificate = self::certificate($course)) {
            $ready = $certificate->uservisible && self::progress($course)->learner;
            $parts[] = ['id' => 'certificate', 'icon' => 'fa-solid fa-award',
                'name' => get_string('coursepage_certificate', 'local_moon'),
                'tab' => get_string('coursepage_certificate', 'local_moon'),
                'note' => $ready ? get_string('learning_ready', 'local_moon') : '',
                'certificate' => ['url' => $ready ? $certificate->url->out(false) : '']];
        }
        if ($teachers && !$editing) {
            foreach ($teachers as $index => $teacher) {
                $write = !empty($CFG->messaging) && $teacher['id'] !== (int) $USER->id && isloggedin() && !isguestuser()
                    && \core_message\api::can_send_message($teacher['id'], $USER->id);
                $teachers[$index]['messageurl'] = $write
                    ? (new moodle_url('/message/index.php', ['id' => $teacher['id']]))->out(false) : '';
            }
            $parts[] = ['id' => 'teacher', 'icon' => 'fa-solid fa-chalkboard-user',
                'name' => kit_strings::get(count($teachers) > 1 ? 'coursepage_teachers' : 'coursepage_your_teacher'),
                'tab' => get_string('coursepage_teacher', 'local_moon'), 'teachers' => $teachers];
        }
        return $parts;
    }

    /**
     * The next dates of the calendar on which this person has something to do. Handed in work is no longer among them.
     *
     * @param stdClass $course
     * @return array
     */
    protected static function dates(stdClass $course): array {
        if (!isloggedin() || isguestuser()) {
            return [];
        }
        $dates = [];
        $modinfo = get_fast_modinfo($course);
        foreach (\core_calendar\local\api::get_action_events_by_course($course, time(), null, null, self::DATES) as $event) {
            $cm = $event->get_course_module();
            $cm = $cm ? ($modinfo->cms[$cm->get('id')] ?? null) : null;
            if (!$cm || !$cm->uservisible) {
                continue;
            }
            $time = $event->get_times()->get_sort_time()->getTimestamp();
            $text = component_callback('mod_' . $cm->modname, 'core_calendar_get_event_action_string', [$event->get_type()]);
            $text = $text ?: get_string('requiresaction', 'calendar', $cm->modfullname);
            $dates[] = [
                'day' => userdate($time, '%d'),
                'month' => userdate($time, '%b'),
                'short' => userdate($time, get_string('strftimedateshort', 'langconfig')),
                'name' => $cm->get_formatted_name(),
                'url' => ($cm->url ?? $event->get_action()->get_url())->out(false),
                'text' => $text . ', ' . userdate($time, get_string('strftimetime', 'langconfig')),
            ];
        }
        return $dates;
    }

    /**
     * The activity that gives out the certificate of the course.
     *
     * @param stdClass $course
     * @return \cm_info|null
     */
    protected static function certificate(stdClass $course): ?\cm_info {
        foreach (get_fast_modinfo($course)->cms as $cm) {
            if (in_array($cm->modname, self::CERTIFICATES, true) && $cm->url && $cm->is_visible_on_course_page()) {
                return $cm;
            }
        }
        return null;
    }

    /**
     * On the first visit of a learner only the section with the next lesson is open. From then on Moodle remembers what the
     * person opens and closes.
     *
     * @param stdClass $course
     */
    protected static function open_current_section(stdClass $course): void {
        global $PAGE;
        $progress = self::progress($course);
        if (
            !$progress->learner || $PAGE->user_is_editing()
            || get_user_preferences('coursesectionspreferences_' . $course->id) !== null
            || !($current = $progress->current_section())
        ) {
            return;
        }
        $closed = [];
        foreach (get_fast_modinfo($course)->get_section_info_all() as $section) {
            if (empty($section->component) && (int) $section->id !== $current) {
                $closed[] = (int) $section->id;
            }
        }
        $format = course_get_format($course);
        $format->set_sections_preference('contentcollapsed', $closed);
        $format->set_sections_preference('indexcollapsed', $closed);
    }

    /**
     * Breadcrumb of Moodle.
     *
     * @return array
     */
    protected static function crumbs(): array {
        global $PAGE;
        $crumbs = [];
        foreach ($PAGE->navbar->get_items() as $item) {
            $name = $item->get_content();
            if ($crumbs && end($crumbs)['name'] === $name) {
                continue;
            }
            $crumbs[] = ['name' => $name, 'url' => $item->action instanceof moodle_url ? $item->action->out(false) : ''];
        }
        if ($crumbs) {
            $crumbs[array_key_last($crumbs)]['url'] = '';
        }
        return $crumbs;
    }

    /**
     * Progress of the current user, read once.
     *
     * @param stdClass $course
     * @return course_progress
     */
    protected static function progress(stdClass $course): course_progress {
        return self::$progress ??= new course_progress($course);
    }

    /**
     * "4 of 8 lessons done".
     *
     * @param int $done
     * @param int $total
     * @return string
     */
    protected static function count(int $done, int $total): string {
        return get_string($total === 1 ? 'learning_count_one' : 'learning_count', 'local_moon', (object) [
            'done' => $done, 'total' => $total,
        ]);
    }

    /**
     * A text as a string of CSS.
     *
     * @param string $text
     * @return string
     */
    protected static function css_string(string $text): string {
        $escape = fn($match) => '\\' . dechex(\core_text::utf8ord($match[0])) . ' ';
        return '"' . preg_replace_callback('/["\'\\\\<>&\x00-\x1f]/', $escape, $text) . '"';
    }
}
