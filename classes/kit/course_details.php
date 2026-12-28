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

use context_course;
use core_course_list_element;
use local_moon\library\helper\utilities;
use local_moon\output\course_card;
use local_moon\output\kit_strings;
use moodle_page;
use moodle_url;
use stdClass;

/**
 * The detail page of a course, for people who are not in the course yet: the enrolment page (/enrol/index.php) and the public
 * page (/course/info.php). The banner shows the head (templates/kit/course_head.mustache), the page the rest
 * (templates/kit/course_details.mustache). What a course does not have is left out.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_details {
    /** @var string[] Headings of the blocks; a theme can write them in its own way with strings of the same names. */
    const TITLES = [
        'about' => 'coursepage_about',
        'certificate' => 'coursepage_your_certificate',
        'certificatename' => 'coursepage_certificate_name',
        'certificatetitle' => 'coursepage_certificate_title',
        'content' => 'coursepage_content',
        'enrol' => 'coursepage_enrolment_options',
        'faq' => 'coursepage_faq',
        'includes' => 'coursepage_includes',
        'learn' => 'coursepage_learn',
        'need' => 'coursepage_need',
        'related' => 'coursepage_related',
    ];

    /** @var string[] Icons of the activities; other ones get the icon of a file. */
    const ICONS = [
        'assign' => 'fa-solid fa-file-arrow-up', 'bigbluebuttonbn' => 'fa-solid fa-video', 'book' => 'fa-solid fa-book-open',
        'choice' => 'fa-solid fa-square-poll-vertical', 'data' => 'fa-solid fa-database', 'feedback' => 'fa-solid fa-bullhorn',
        'folder' => 'fa-regular fa-folder', 'forum' => 'fa-regular fa-comments', 'glossary' => 'fa-solid fa-spell-check',
        'h5pactivity' => 'fa-solid fa-hand-pointer', 'lesson' => 'fa-solid fa-chalkboard', 'lti' => 'fa-solid fa-puzzle-piece',
        'qbank' => 'fa-solid fa-circle-question', 'quiz' => 'fa-solid fa-circle-question', 'scorm' => 'fa-solid fa-box-archive',
        'url' => 'fa-solid fa-link', 'wiki' => 'fa-solid fa-pen-to-square', 'workshop' => 'fa-solid fa-people-group',
    ];

    /** @var int Longest summary shown in the banner; a longer one is shown in full below it. */
    const LEAD = 220;

    /**
     * Whether a page shows the details of its course.
     *
     * @param moodle_page $page
     * @return bool
     */
    public static function is_page(moodle_page $page): bool {
        if (!$page->has_set_url() || $page->course->id == SITEID || !utilities::has_course_pages($page->theme->name)) {
            return false;
        }
        return $page->url->compare(new moodle_url('/enrol/index.php'), URL_MATCH_BASE)
            || $page->url->compare(new moodle_url('/course/info.php'), URL_MATCH_BASE);
    }

    /**
     * Data of the banner.
     *
     * @param stdClass $course
     * @return array
     */
    public static function export_head(stdClass $course): array {
        global $PAGE;

        $id = (int) $course->id;
        $context = context_course::instance($id);
        $crumbs = [
            ['name' => get_string('home'), 'url' => (new moodle_url('/'))->out(false)],
            ['name' => get_string('courses'), 'url' => (new moodle_url('/course/index.php'))->out(false)],
        ];
        if ($category = course_card::category_name((int) $course->category)) {
            $crumbs[] = ['name' => $category, 'url' => self::list_url('subject', (int) $course->category)];
        }
        $teachers = self::teachers($course);
        $style = utilities::course_head($PAGE->theme->name);
        return [
            'photo' => $style === 'photo',
            'media' => $style === 'video',
            'image' => $style === 'colour' ? '' : course_card::overview_image(new core_course_list_element($course)),
            'video' => $style === 'video' ? self::video(course_fields::text($id, 'introvideo')) : null,
            'crumbs' => $crumbs,
            'name' => format_string($course->fullname, true, ['context' => $context]),
            'lead' => shorten_text(self::summary($course, true), self::LEAD),
            'label' => course_fields::text($id, 'label'),
            'learners' => course_card::learners_label($id),
            'updated' => course_card::updated_label($id),
            'teacher' => $teachers[0] ?? null,
        ];
    }

    /**
     * Data of the page.
     *
     * @param stdClass $course
     * @param string[]|null $widgets Forms of the enrolment methods; null on the public page, which lists the methods.
     * @param string $notice What the enrolment page says when there is no method for this person, as HTML.
     * @return array
     */
    public static function export(stdClass $course, ?array $widgets = null, string $notice = ''): array {
        $id = (int) $course->id;
        $context = context_course::instance($id);
        $joinable = array_filter(course_card::enrolment_instances($id), [course_card::class, 'is_joinable']);
        $price = $joinable ? course_card::price($joinable)[0] : '';
        $level = course_fields::text($id, 'level');
        $duration = course_fields::text($id, 'duration');
        $inside = course_card::page_url($context);
        $inside = $inside->compare(new moodle_url('/course/view.php'), URL_MATCH_BASE) ? $inside->out(false) : '';
        $methods = $widgets === null && !$inside ? self::methods($course) : [];
        // A method that is closed can still have a box on the enrolment page, which says why: no button leads there.
        $canenrol = $methods || array_intersect_key($joinable, $widgets ?? []);

        $about = course_fields::html($id, 'about');
        if ($about === '' && \core_text::strlen(self::summary($course, true)) > self::LEAD) {
            $about = self::summary($course, false);
        }
        $sections = self::sections($course);
        $lessons = array_sum(array_column($sections, 'number'));
        $teachers = self::teachers($course);
        $outcomes = course_fields::lines($id, 'outcomes');
        $requirements = course_fields::lines($id, 'requirements');
        $topics = self::topics($id);
        $enrolled = is_enrolled($context, null, '', true);
        $faq = course_fields::questions($id, 'faq');
        // Moodle gives every course a start date: only one that is still to come tells a visitor something.
        $opens = $course->startdate > time() ? userdate($course->startdate, get_string('strftimedate', 'langconfig')) : '';
        $specs = array_values(array_filter([
            ['icon' => 'fa-solid fa-signal', 'name' => get_string('coursepage_level', 'local_moon'), 'value' => $level],
            ['icon' => 'fa-solid fa-clock', 'name' => get_string('coursepage_length', 'local_moon'), 'value' => $duration],
            ['icon' => 'fa-solid fa-hourglass-half', 'name' => get_string('coursepage_effort', 'local_moon'),
                'value' => course_fields::text($id, 'effort')],
            ['icon' => 'fa-solid fa-calendar-day', 'name' => get_string('coursepage_opens', 'local_moon'), 'value' => $opens],
            ['icon' => 'fa-solid fa-globe', 'name' => get_string('language'),
                'value' => course_fields::text($id, 'language') ?: self::language((string) $course->lang)],
            ['icon' => 'fa-solid fa-award', 'name' => get_string('coursepage_certificate', 'local_moon'),
                'value' => course_fields::checked($id, 'certificate') ? get_string('yes') : ''],
        ], fn($spec) => $spec['value'] !== ''));

        $tabs = array_values(array_filter([
            $about !== '' ? ['id' => 'tk-overview', 'name' => get_string('coursepage_overview', 'local_moon')] : null,
            $sections ? ['id' => 'tk-content', 'name' => kit_strings::get('coursepage_content')] : null,
            $teachers ? ['id' => 'tk-teacher', 'name' => get_string('coursepage_teacher', 'local_moon')] : null,
            $faq ? ['id' => 'tk-faq', 'name' => get_string('coursepage_faq_short', 'local_moon')] : null,
            !$inside ? ['id' => 'tk-enrol', 'name' => get_string('coursepage_enrolment', 'local_moon')] : null,
        ]));
        $related = catalogue::cards(self::related($id));
        $certificate = course_fields::checked($id, 'certificate') ? [
            'course' => format_string($course->fullname, true, ['context' => $context, 'escape' => false]),
            'site' => format_string(get_site()->fullname, true, ['context' => \context_system::instance(), 'escape' => false]),
            'signature' => $teachers[0]['name'] ?? '',
        ] : null;
        return [
            'titles' => array_map(fn($key) => kit_strings::get($key), self::TITLES),
            'image' => course_card::image_url(new core_course_list_element($course)),
            'video' => self::video(course_fields::text($id, 'introvideo')),
            'price' => $price,
            'insideurl' => $inside,
            'insidetext' => get_string($enrolled ? 'coursecard_continue' : 'coursecard_view', 'local_moon'),
            'specs' => $specs,
            'hasspecs' => (bool) $specs,
            'includes' => self::includes($sections),
            'hasincludes' => (bool) $sections,
            'share' => self::share($course),
            'tabs' => $tabs,
            'hastabs' => count($tabs) > 1,
            'about' => $about,
            'outcomes' => $outcomes,
            'hasoutcomes' => (bool) $outcomes,
            'sections' => $sections,
            'hassections' => (bool) $sections,
            'manysections' => count($sections) > 1,
            'certificate' => $certificate,
            'sectioncount' => self::plural('coursepage_section', count($sections)),
            'lessoncount' => course_card::lessons_label($lessons),
            'length' => $duration,
            'requirements' => $requirements,
            'hasrequirements' => (bool) $requirements,
            'teachers' => $teachers,
            'hasteachers' => (bool) $teachers,
            'teachertitle' => kit_strings::get(count($teachers) > 1 ? 'coursepage_teachers' : 'coursepage_your_teacher'),
            'topics' => $topics,
            'hastopics' => (bool) $topics,
            'faq' => $faq,
            'hasfaq' => (bool) $faq,
            'enrol' => !$inside,
            'canenrol' => !$inside && $canenrol,
            'widgets' => array_values($widgets ?? []),
            'methods' => $methods,
            'notice' => $notice !== '' || $widgets || $methods ? $notice : s(get_string('notenrollable', 'enrol')),
            'related' => $related,
            'hasrelated' => (bool) $related,
        ];
    }

    /**
     * Address of the Courses page with one filter.
     *
     * @param string $filter
     * @param int $value
     * @return string
     */
    protected static function list_url(string $filter, int $value): string {
        return (new moodle_url('/course/index.php', [$filter . '[0]' => $value]))->out(false);
    }

    /**
     * "1 section" or "3 sections": the string with "s" is the plural.
     *
     * @param string $string
     * @param int $count
     * @return string
     */
    protected static function plural(string $string, int $count): string {
        return get_string($count === 1 ? $string : $string . 's', 'local_moon', $count);
    }

    /**
     * Summary of the course.
     *
     * @param stdClass $course
     * @param bool $plain As one line of text instead of HTML.
     * @return string
     */
    public static function summary(stdClass $course, bool $plain): string {
        global $CFG;
        // Moodle loads this class only with its course renderer.
        require_once($CFG->dirroot . '/course/renderer.php');
        $html = (new \coursecat_helper())->get_course_formatted_summary(
            new core_course_list_element($course),
            ['noclean' => false, 'para' => false]
        );
        return $plain ? plain_text::from_html($html) : $html;
    }

    /**
     * Name of the language that the course is set to.
     *
     * @param string $code
     * @return string Empty when the course follows the language of its users.
     */
    public static function language(string $code): string {
        if ($code === '') {
            return '';
        }
        $names = get_string_manager()->get_list_of_translations(true);
        // Without the code: "English (en)" becomes "English".
        return trim(preg_replace('/\s*[\x{200e}\x{200f}]*\([^()]*\)[\x{200e}\x{200f}]*$/u', '', $names[$code] ?? ''));
    }

    /**
     * People who teach the course (the course contacts of the site).
     *
     * @param stdClass $course
     * @return array
     */
    public static function teachers(stdClass $course): array {
        global $PAGE;
        $element = new core_course_list_element($course);
        $teachers = [];
        if (!$element->has_course_contacts()) {
            return [];
        }
        $rows = course_index::visible();
        foreach ($element->get_course_contacts() as $userid => $contact) {
            $user = \core_user::get_user($userid);
            if (!$user || count($teachers) === 4) {
                continue;
            }
            $picture = new \user_picture($user);
            $picture->size = 200;
            // The profile is written for people who are logged in, so a site decides whether everybody may read it here.
            $bio = '';
            if (get_config('local_moon', 'teacherbio') && trim((string) $user->description) !== '') {
                $bio = file_rewrite_pluginfile_urls(
                    $user->description,
                    'pluginfile.php',
                    \context_user::instance($userid)->id,
                    'user',
                    'profile',
                    null
                );
                $bio = shorten_text(plain_text::from_html(format_text($bio, $user->descriptionformat)), 400);
            }
            $count = count(array_filter($rows, fn($row) => in_array((int) $userid, $row['teachers'], true)));
            // With one course there is nothing more to see, so the number is only a fact.
            $facts = array_filter([
                self::degree((int) $userid), $count === 1 ? self::plural('coursepage_course', $count) : '',
            ], fn($fact) => $fact !== '');
            $teachers[] = [
                'id' => (int) $userid,
                'name' => $contact['username'],
                'picture' => $picture->get_url($PAGE)->out(false),
                'facts' => implode(' · ', $facts),
                'bio' => $bio,
                'more' => $count > 1 ? get_string('coursepage_more', 'local_moon', (object) [
                    'count' => $count, 'name' => $user->firstname,
                ]) : '',
                'moreurl' => self::list_url('teacher', (int) $userid),
            ];
        }
        return $teachers;
    }

    /**
     * Degree or title of a teacher: the profile field of the site with the short name "degree".
     *
     * @param int $userid
     * @return string Plain text, empty when the profile stays private or the site has no such field.
     */
    protected static function degree(int $userid): string {
        global $DB;
        if (!get_config('local_moon', 'teacherbio')) {
            return '';
        }
        // Only a field that the site shows to everybody (PROFILE_VISIBLE_ALL).
        $degree = $DB->get_field_sql("SELECT d.data
              FROM {user_info_data} d
              JOIN {user_info_field} f ON f.id = d.fieldid
             WHERE d.userid = :userid AND f.shortname = :name AND f.datatype <> 'textarea' AND f.visible = 2", [
            'userid' => $userid, 'name' => 'degree',
        ], IGNORE_MULTIPLE);
        return format_string(trim((string) $degree), true, ['context' => \context_system::instance(), 'escape' => false]);
    }

    /**
     * Topics (tags) of the course.
     *
     * @param int $courseid
     * @return array
     */
    protected static function topics(int $courseid): array {
        $topics = [];
        foreach (\core_tag_tag::get_item_tags('core', 'course', $courseid) as $tag) {
            $topics[] = ['name' => $tag->get_display_name(), 'url' => self::list_url('topic', (int) $tag->id)];
        }
        return $topics;
    }

    /**
     * Sections with the names of their activities. Hidden ones are left out, also those that a condition hides completely;
     * the activities of a subsection are listed in the section it belongs to.
     *
     * @param stdClass $course
     * @return array
     */
    protected static function sections(stdClass $course): array {
        global $DB;
        $modinfo = get_fast_modinfo($course);
        // Moodle adds the forum "Announcements" to every course; it is no lesson.
        $news = $DB->get_records_menu('forum', ['course' => $course->id, 'type' => 'news'], '', 'id, type');
        $seen = fn($item) => $item->visible && ($item->available || $item->availableinfo);
        $collect = function (\section_info $section) use (&$collect, $modinfo, $seen, $news): array {
            $items = [];
            foreach ($modinfo->sections[$section->section] ?? [] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if (!$seen($cm) || !$cm->visibleoncoursepage || $cm->deletioninprogress || $cm->modname === 'label') {
                    continue;
                }
                if ($cm->modname === 'forum' && isset($news[$cm->instance])) {
                    continue;
                }
                if ($cm->modname === 'subsection') {
                    $below = method_exists($cm, 'get_delegated_section_info') ? $cm->get_delegated_section_info() : null;
                    $items = array_merge($items, $below && $seen($below) ? $collect($below) : []);
                    continue;
                }
                $items[] = [
                    'name' => $cm->get_formatted_name(),
                    'type' => (string) $cm->modfullname,
                    'types' => (string) $cm->modplural,
                    'icon' => self::ICONS[$cm->modname] ?? 'fa-regular fa-file-lines',
                ];
            }
            return $items;
        };
        $sections = [];
        foreach ($modinfo->get_section_info_all() as $section) {
            // A subsection is part of another section.
            if (!empty($section->component) || !$seen($section)) {
                continue;
            }
            if ($items = $collect($section)) {
                $intro = plain_text::from_html(format_text((string) $section->summary, $section->summaryformat, [
                    'context' => context_course::instance($course->id),
                ]));
                $sections[] = [
                    'index' => count($sections) + 1,
                    'intro' => shorten_text($intro, 300),
                    'name' => get_section_name($course, $section),
                    'items' => $items,
                    'number' => count($items),
                    'count' => course_card::lessons_label(count($items)),
                    'open' => !$sections,
                ];
            }
        }
        return $sections;
    }

    /**
     * Number of activities by type, for example "5 Pages".
     *
     * @param array $sections Result of {@see self::sections()}.
     * @return array
     */
    protected static function includes(array $sections): array {
        $types = [];
        foreach ($sections as $section) {
            foreach ($section['items'] as $item) {
                $types[$item['type']] ??= $item + ['number' => 0];
                $types[$item['type']]['number']++;
            }
        }
        return array_values(array_map(fn($type) => [
            'icon' => $type['icon'],
            'text' => $type['number'] . ' ' . ($type['number'] === 1 ? $type['type'] : $type['types']),
        ], $types));
    }

    /**
     * Enrolment methods that are open now, for people who have to log in first.
     *
     * @param stdClass $course
     * @return array
     */
    protected static function methods(stdClass $course): array {
        $plugins = enrol_get_plugins(true);
        $context = context_course::instance($course->id);
        $visitor = !isloggedin() || isguestuser();
        $enrolurl = new moodle_url('/enrol/index.php', ['id' => $course->id]);
        if ($visitor) {
            $enrolurl = isguestuser() ? new moodle_url(get_login_url())
                : new moodle_url($enrolurl, ['wantsurl' => $enrolurl->out_as_local_url(false)]);
        }
        $methods = [];
        foreach (enrol_get_instances($course->id, true) as $instance) {
            $plugin = $plugins[$instance->enrol] ?? null;
            if (!$plugin) {
                continue;
            }
            // A method without an icon in the course list is not open to everybody, or not at this time. Self enrolment has
            // no icon for visitors, because they have to log in first; the other methods answer false to the second question.
            $open = $plugin->get_info_icons([$instance])
                || (method_exists($plugin, 'is_self_enrol_available') && $plugin->is_self_enrol_available($instance) === true);
            if (!$open) {
                continue;
            }
            $isguest = $instance->enrol === 'guest';
            $text = '';
            if (course_card::is_paid($instance)) {
                $text = get_string('cost') . ': ' . course_card::price([$instance])[0];
            } else if (in_array($instance->enrol, ['self', 'guest'], true)) {
                // Self enrolment can also ask for the key of a group.
                $haskey = (string) $instance->password !== '' || ($instance->enrol === 'self' && $instance->customint1);
                $text = get_string($haskey ? 'coursepage_key' : 'coursepage_nokey', 'local_moon');
            }
            $button = $isguest ? 'coursecard_view' : ($visitor ? 'coursepage_login' : 'coursepage_enrol');
            $methods[] = [
                'name' => format_string($plugin->get_instance_name($instance), true, ['context' => $context, 'escape' => false]),
                'text' => $text,
                'url' => ($isguest ? new moodle_url('/course/view.php', ['id' => $course->id]) : $enrolurl)->out(false),
                'button' => get_string($button, 'local_moon'),
            ];
        }
        return $methods;
    }

    /**
     * The introduction video.
     *
     * @param string $address
     * @return array|null Address of the page, and of the player or the file when it can play on this page.
     */
    protected static function video(string $address): ?array {
        $url = clean_param($address, PARAM_URL);
        if ($url === '' || !preg_match('~^https?://~i', $url)) {
            return null;
        }
        $player = '';
        $youtube = '(?:www\.|m\.)?(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)';
        if (preg_match('~^https?://' . $youtube . '([\w-]{6,20})~i', $url, $id)) {
            $player = 'https://www.youtube-nocookie.com/embed/' . $id[1] . '?autoplay=1&rel=0';
        } else if (preg_match('~^https?://(?:www\.|player\.)?vimeo\.com/(?:video/)?(\d+)~i', $url, $id)) {
            $player = 'https://player.vimeo.com/video/' . $id[1] . '?autoplay=1&dnt=1';
        }
        $isfile = (bool) preg_match('~\.(mp4|m4v|webm|ogv)(\?|$)~i', $url);
        return ['url' => $url, 'player' => $player, 'file' => $isfile ? $url : '', 'here' => $player !== '' || $isfile];
    }

    /**
     * Links that share the public page of the course. They load nothing from the networks.
     *
     * @param stdClass $course
     * @return array
     */
    protected static function share(stdClass $course): array {
        $link = (new moodle_url('/course/info.php', ['id' => $course->id]))->out(false);
        $name = html_entity_decode(format_string($course->fullname), ENT_QUOTES, 'UTF-8');
        return [
            'link' => $link,
            'mail' => 'mailto:?subject=' . rawurlencode($name) . '&body=' . rawurlencode($link),
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($link),
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($link),
        ];
    }

    /**
     * Three other courses: the same category first, then the ones with most topics in common, then the newest.
     *
     * @param int $courseid
     * @return int[]
     */
    protected static function related(int $courseid): array {
        $rows = course_index::visible();
        $own = $rows[$courseid] ?? ['category' => 0, 'topics' => []];
        unset($rows[$courseid]);
        $near = fn($row) => [
            $row['category'] === $own['category'], count(array_intersect($row['topics'], $own['topics'])), $row['updated'],
        ];
        uasort($rows, fn($a, $b) => $near($b) <=> $near($a));
        return array_slice(array_keys($rows), 0, 3);
    }
}
