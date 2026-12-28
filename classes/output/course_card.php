<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_moon\output;

use context_course;
use core_course_category;
use core_course_list_element;
use local_moon\kit\course_fields;
use local_moon\kit\course_index;
use local_moon\library\helper\utilities;
use moodle_url;
use stdClass;

/**
 * Data for the Moon Kit course card (template local_moon/course_card), used by the course list of the
 * Courses page (\local_moon\output\course_renderer) and by course grid elements, so every place shows the
 * same design and the same figures.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class course_card {
    /** @var string[] Methods of Moodle by which other people or systems add somebody to a course. */
    const CLOSED_METHODS = [
        'category', 'cohort', 'database', 'flatfile', 'imsenterprise', 'ldap', 'lti', 'manual', 'meta',
    ];

    /** @var array Category names by id, for this request. */
    protected static $categorynames = [];

    /**
     * Template context for one course card. In a theme with the course pages of the kit ("coursepages" in its config.json)
     * the card also has the level, the length, a label and the last change, and it leads to the detail page of the course.
     *
     * @param stdClass|core_course_list_element $course The course.
     * @return array
     */
    public static function export($course): array {
        global $PAGE;

        if (!$course instanceof core_course_list_element) {
            $course = new core_course_list_element($course);
        }
        $context = context_course::instance($course->id);
        $haspages = utilities::has_course_pages($PAGE->theme->name);
        $url = $haspages ? self::page_url($context) : new moodle_url('/course/view.php', ['id' => $course->id]);
        $enrolments = self::enrolment_instances($course->id);
        $closed = false;
        if (utilities::get_kit_elements_path($PAGE->theme->name) !== null) {
            // The kit says nothing about money when nobody can join by themselves; the other themes keep their "Free".
            $enrolments = array_filter($enrolments, [self::class, 'is_joinable']);
            $closed = !$enrolments;
        }
        [$price, $isfree] = $closed ? ['', false] : self::price($enrolments);
        [$teacher, $teacheravatar] = self::teacher($course);

        $card = [
            'id' => $course->id,
            'url' => $url->out(false),
            // The format_string() result is already escaped, so the template prints it with {{{name}}}.
            'name' => format_string($course->fullname, true, ['context' => $context]),
            'dimmed' => empty($course->visible),
            'imageurl' => self::image_url($course),
            'category' => self::category_name((int) $course->category),
            'teacher' => $teacher,
            'teacheravatar' => $teacheravatar,
            'by' => get_string('coursecard_by', 'local_moon'),
            'lessons' => self::lessons_label(self::count_lessons($course->id, !$haspages)),
            'learners' => self::learners_label($course->id),
            'price' => $price,
            'free' => $isfree,
            'cta' => self::call_to_action($context, $enrolments, $closed),
        ];
        if ($haspages) {
            $card['full'] = true;
            $card['level'] = course_fields::text($course->id, 'level');
            $card['duration'] = course_fields::text($course->id, 'duration');
            $card['label'] = course_fields::text($course->id, 'label');
            $card['updated'] = self::updated_label($course->id);
            if ($url->get_path() !== (new moodle_url('/course/view.php'))->get_path()) {
                $card['cta'] = get_string('coursecard_view', 'local_moon');
            }
        }
        return $card;
    }

    /**
     * Where a card leads in a theme with the course pages: into the course for the people who take part in it, to the
     * enrolment page for the others who are logged in, to the public page of the course for visitors.
     *
     * The enrolment page opens at its forms (amd/src/coursepages.js). Somebody who comes from a card wants to read about the
     * course first: the anchor, which no element has, leaves the page at its top.
     *
     * @param context_course $context
     * @return moodle_url
     */
    public static function page_url(context_course $context): moodle_url {
        $path = '/course/info.php';
        $anchor = null;
        if (isloggedin() && !isguestuser()) {
            $inside = is_enrolled($context, null, '', true) || is_viewing($context);
            $path = $inside ? '/course/view.php' : '/enrol/index.php';
            $anchor = $inside ? null : 'tk-course';
        }
        return new moodle_url($path, ['id' => $context->instanceid], $anchor);
    }

    /**
     * Last change of a course, for example "Updated 18 Dec 2026".
     *
     * @param int $courseid
     * @return string
     */
    public static function updated_label(int $courseid): string {
        $time = course_index::updated($courseid);
        $date = $time ? userdate($time, get_string('strftimedatemonthabbr', 'langconfig')) : '';
        return $date === '' ? '' : get_string('coursecard_updated', 'local_moon', $date);
    }

    /**
     * Whether an enrolment method asks for money.
     *
     * @param stdClass $instance Record of the table enrol.
     * @return bool
     */
    public static function is_paid(stdClass $instance): bool {
        return in_array($instance->enrol, ['fee', 'paypal', 'stripepayment'], true) && (float) $instance->cost > 0;
    }

    /**
     * Whether people can join a course by themselves with this method, now or later. It does not depend on who asks, so a list
     * and its filters always agree. A method that Moodle does not bring counts, because only its plugin knows.
     *
     * @param stdClass $instance Enabled record of the table enrol.
     * @return bool
     */
    public static function is_joinable(stdClass $instance): bool {
        if (in_array($instance->enrol, self::CLOSED_METHODS, true) || !enrol_is_enabled($instance->enrol)) {
            return false;
        }
        if ($instance->enrolenddate && $instance->enrolenddate < time()) {
            return false;
        }
        // The setting "Allow new self enrolments".
        return $instance->enrol !== 'self' || (bool) $instance->customint6;
    }

    /**
     * Number of lessons = visible activities of the course (labels and subsections are not lessons).
     *
     * @param int $courseid
     * @param bool $announcements Also count the forum "Announcements" that Moodle adds to every course.
     * @return int
     */
    public static function count_lessons(int $courseid, bool $announcements = true): int {
        global $DB;

        $news = $announcements ? '' : " AND NOT EXISTS (SELECT 1 FROM {forum} f WHERE f.id = cm.instance
                    AND f.type = 'news' AND m.name = 'forum')";
        return (int) $DB->count_records_sql(
            "SELECT COUNT(cm.id)
               FROM {course_modules} cm
               JOIN {modules} m ON m.id = cm.module
              WHERE cm.course = :courseid AND cm.visible = 1 AND cm.deletioninprogress = 0
                    AND m.name NOT IN ('label', 'subsection')" . $news,
            ['courseid' => $courseid]
        );
    }

    /**
     * Real number of learners (users with a student archetype role in the course).
     *
     * @param int $courseid
     * @return int
     */
    public static function count_learners(int $courseid): int {
        global $DB;

        $roleids = array_keys(get_archetype_roles('student'));
        if (!$roleids) {
            return 0;
        }
        [$insql, $params] = $DB->get_in_or_equal($roleids, SQL_PARAMS_NAMED);
        $params['contextlevel'] = CONTEXT_COURSE;
        $params['courseid'] = $courseid;
        return (int) $DB->count_records_sql(
            "SELECT COUNT(DISTINCT ra.userid)
               FROM {role_assignments} ra
               JOIN {context} ctx ON ctx.id = ra.contextid
              WHERE ctx.contextlevel = :contextlevel AND ctx.instanceid = :courseid AND ra.roleid {$insql}",
            $params
        );
    }

    /**
     * Learners label. On a demo site (config "demolearners" = 1 of the current theme, e.g.
     * theme_unilearn | demolearners) a symbolic number is shown instead of the real count; it is derived
     * from the course, so the same course shows the same number on every page. Every other course shows its real number.
     *
     * @param int $courseid
     * @return string
     */
    public static function learners_label(int $courseid): string {
        global $PAGE;

        if (get_config('theme_' . $PAGE->theme->name, 'demolearners') && self::is_symbolic($courseid)) {
            // A demo course gets another id with every import. With the course pages its number stays the same.
            $seed = utilities::has_course_pages($PAGE->theme->name) ? crc32(get_course($courseid)->idnumber) : $courseid * 7919;
            $number = 150 + ($seed % 2850);
            $value = $number >= 1000
                ? format_float(floor($number / 100) / 10, 1, true, true) . 'k+'
                : (floor($number / 10) * 10) . '+';
            return kit_strings::get('coursecard_learners', $value);
        }
        $count = self::count_learners($courseid);
        return kit_strings::get($count === 1 ? 'coursecard_learner' : 'coursecard_learners', $count);
    }

    /**
     * Whether a course may show a symbolic number of learners: every course in the themes that set "demolearners"
     * themselves, only the demo courses in the themes of the kit.
     *
     * @param int $courseid
     * @return bool
     */
    protected static function is_symbolic(int $courseid): bool {
        global $PAGE;
        $theme = $PAGE->theme->name;
        return utilities::get_kit_elements_path($theme) === null
            || strpos((string) get_course($courseid)->idnumber, $theme . '-demo-') === 0;
    }

    /**
     * Lessons label ("1 Lesson" / "7 Lessons").
     *
     * @param int $count
     * @return string
     */
    public static function lessons_label(int $count): string {
        return kit_strings::get($count === 1 ? 'coursecard_lesson' : 'coursecard_lessons', $count);
    }

    /**
     * Enabled enrolment instances of the course.
     *
     * @param int $courseid
     * @return stdClass[]
     */
    public static function enrolment_instances(int $courseid): array {
        global $DB;

        return $DB->get_records('enrol', ['courseid' => $courseid, 'status' => ENROL_INSTANCE_ENABLED],
            'sortorder', 'id, enrol, cost, currency, enrolenddate, customint6');
    }

    /**
     * Price from a paid enrolment method (fee, PayPal, Stripe), otherwise "Free".
     *
     * @param stdClass[] $enrolments
     * @return array [label, is free]
     */
    public static function price(array $enrolments): array {
        foreach ($enrolments as $instance) {
            if (!self::is_paid($instance)) {
                continue;
            }
            $cost = (float) $instance->cost;
            $currency = (string) $instance->currency;
            if (class_exists(\core_payment\helper::class) && $currency !== '') {
                return [\core_payment\helper::get_cost_as_string($cost, $currency), false];
            }
            return [trim($currency . ' ' . format_float($cost, 2)), false];
        }
        return [get_string('coursecard_free', 'local_moon'), true];
    }

    /**
     * Button label – "Continue" for enrolled users, "View course" for visitors of a course with
     * guest access and of a closed one, otherwise "Enroll now".
     *
     * @param context_course $context
     * @param stdClass[] $enrolments
     * @param bool $closed Nobody can join by themselves.
     * @return string
     */
    protected static function call_to_action(context_course $context, array $enrolments, bool $closed = false): string {
        global $USER;

        $loggedin = isloggedin() && !isguestuser();
        if ($loggedin && is_enrolled($context, $USER, '', true)) {
            return get_string('coursecard_continue', 'local_moon');
        }
        if ($closed) {
            return get_string('coursecard_view', 'local_moon');
        }
        if (!$loggedin) {
            foreach ($enrolments as $instance) {
                if ($instance->enrol === 'guest') {
                    return get_string('coursecard_view', 'local_moon');
                }
            }
        }
        return get_string('coursecard_enroll', 'local_moon');
    }

    /**
     * First course contact (teacher) name and avatar URL.
     *
     * @param core_course_list_element $course
     * @return array [name, avatar URL]
     */
    protected static function teacher(core_course_list_element $course): array {
        global $PAGE;

        if (!$course->has_course_contacts()) {
            return ['', ''];
        }
        foreach ($course->get_course_contacts() as $userid => $contact) {
            $user = \core_user::get_user($userid);
            if (!$user) {
                continue;
            }
            $picture = new \user_picture($user);
            $picture->size = 64;
            return [$contact['username'], $picture->get_url($PAGE)->out(false)];
        }
        return ['', ''];
    }

    /**
     * Course image: first image of the course overview files, otherwise Moodle's generated pattern.
     *
     * @param core_course_list_element $course
     * @return string
     */
    public static function image_url(core_course_list_element $course): string {
        global $OUTPUT;

        return self::overview_image($course) ?: $OUTPUT->get_generated_image_for_id($course->id);
    }

    /**
     * Image that the course has itself.
     *
     * @param core_course_list_element $course
     * @return string Address, empty without an image.
     */
    public static function overview_image(core_course_list_element $course): string {
        foreach ($course->get_course_overviewfiles() as $file) {
            if ($file->is_valid_image()) {
                return moodle_url::make_pluginfile_url($file->get_contextid(), $file->get_component(),
                    $file->get_filearea(), null, $file->get_filepath(), $file->get_filename())->out(false);
            }
        }
        return '';
    }

    /**
     * Formatted category name (cached for the request).
     *
     * @param int $categoryid
     * @return string
     */
    public static function category_name(int $categoryid): string {
        if (!array_key_exists($categoryid, self::$categorynames)) {
            $category = $categoryid ? core_course_category::get($categoryid, IGNORE_MISSING, true) : null;
            self::$categorynames[$categoryid] = $category ? $category->get_formatted_name() : '';
        }
        return self::$categorynames[$categoryid];
    }
}
