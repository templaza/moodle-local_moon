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

use local_moon\library\helper\sub_form;
use local_moon\library\helper\utilities;
use local_moon\output\content_blocks;
use local_moon\output\course_card;

/**
 * Data of the Moon elements that come with this theme.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class widgets {
    /**
     * Items of a repeatable field.
     *
     * @param \local_moon\library\helper\registry|object $params
     * @param string $name
     * @return array Params object of each item.
     */
    public static function items($params, string $name): array {
        $raw = $params->get($name, '');
        if (!is_string($raw)) {
            $raw = json_encode($raw);
        }
        return array_map(fn($item) => $item->params, (new sub_form($raw))->get_data());
    }

    /**
     * Plain text of an option, ready for {{escaped}} output.
     *
     * @param object $params
     * @param string $name
     * @param string $default
     * @return string
     */
    public static function text($params, string $name, string $default = ''): string {
        $value = trim((string) $params->get($name, $default));
        return $value === '' ? '' : format_string($value, true, ['context' => \context_system::instance(), 'escape' => false]);
    }

    /**
     * Address of a link option; anything but web, mail and phone links is dropped.
     *
     * @param object $params
     * @param string $name
     * @return string
     */
    public static function url($params, string $name): string {
        $url = trim((string) $params->get($name, ''));
        if ($url === '' || $url[0] === '#') {
            return clean_param($url, PARAM_URL) ?: preg_replace('/[^#\w-]/', '', $url);
        }
        if ($url[0] === '/' && strpos($url, '//') !== 0) {
            return utilities::site_url(clean_param($url, PARAM_LOCALURL) ?: '/');
        }
        // PARAM_URL knows no phone numbers and drops them.
        if (preg_match('~^tel:\+?[\d\s().-]+$~i', $url)) {
            return 'tel:' . preg_replace('/[^\d+]/', '', $url);
        }
        if (preg_match('~^mailto:([^?\s]+)$~i', $url, $match)) {
            return validate_email($match[1]) ? 'mailto:' . $match[1] : '';
        }
        return preg_match('~^https?://~i', $url) ? clean_param($url, PARAM_URL) : '';
    }

    /**
     * Address of an image option.
     *
     * @param object $params
     * @param string $name
     * @return string
     */
    public static function image($params, string $name): string {
        return content_blocks::media_url((string) $params->get($name, ''));
    }

    /**
     * Icon classes of an option.
     *
     * @param object $params
     * @param string $name
     * @return string
     */
    public static function icon($params, string $name = 'icon'): string {
        return trim(preg_replace('/[^a-z0-9 _-]/i', '', (string) $params->get($name, '')));
    }

    /**
     * Title split around its highlighted phrase; "|" starts a new line.
     *
     * @param string $title
     * @param string $highlight
     * @return array[] Lines of parts: ['parts' => [['text' => …, 'mark' => bool]]]
     */
    public static function title(string $title, string $highlight): array {
        $lines = [];
        foreach (explode('|', $title) as $line) {
            $line = trim($line);
            $parts = [];
            $at = $highlight === '' ? false : \core_text::strpos($line, $highlight);
            if ($at === false) {
                $parts[] = ['text' => $line, 'mark' => false];
            } else {
                $length = \core_text::strlen($highlight);
                foreach (
                    [[\core_text::substr($line, 0, $at), false], [$highlight, true],
                        [\core_text::substr($line, $at + $length), false]] as [$text, $mark]
                ) {
                    if ($text !== '') {
                        $parts[] = ['text' => $text, 'mark' => $mark];
                    }
                }
            }
            $lines[] = ['parts' => $parts];
        }
        return $lines;
    }

    /**
     * Course category named by an option: its id, ID number, demo key or name.
     *
     * @param string $value
     * @return \core_course_category|null Null when it does not exist or this user cannot see it.
     */
    public static function category(string $value): ?\core_course_category {
        global $DB;
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        $id = ctype_digit($value) ? (int) $value : 0;
        $demo = \local_moon\library\framework::get_theme()->name . '-demo-' . $value;
        foreach (['idnumber' => [$value, $demo], 'name' => [$value]] as $field => $values) {
            foreach ($values as $candidate) {
                $id = $id ?: (int) $DB->get_field('course_categories', 'id', [$field => $candidate], IGNORE_MULTIPLE);
            }
        }
        return $id ? \core_course_category::get($id, IGNORE_MISSING) : null;
    }

    /**
     * Number of courses this user can see in a category and its subcategories.
     *
     * @param \core_course_category $category
     * @return string
     */
    public static function course_count(\core_course_category $category): string {
        $count = $category->get_courses_count(['recursive' => true]);
        return get_string($count === 1 ? 'kit_course_count_one' : 'kit_course_count', 'local_moon', $count);
    }

    /**
     * Category tiles.
     *
     * @param object $params
     * @return array
     */
    public static function categories_context($params): array {
        $tiles = [];
        foreach (self::items($params, 'tk_items') as $item) {
            $category = self::category((string) $item->get('category', ''));
            $title = self::text($item, 'title');
            if (!$category && ($title === '' || (string) $item->get('category', '') !== '')) {
                continue;
            }
            $tiles[] = self::category_tile($category, $title, $item);
        }
        if (!$tiles) {
            // Nothing chosen, or the chosen categories are not on this site: show the top categories.
            $limit = max(1, (int) $params->get('tk_limit', 8));
            foreach (array_slice(\core_course_category::top()->get_children(), 0, $limit) as $category) {
                $tiles[] = self::category_tile($category, '', null);
            }
        }
        foreach ($tiles as $index => &$tile) {
            $tile['tone'] = $tile['tone'] ?: ($index % 6) + 1;
        }
        return ['tiles' => $tiles, 'hastiles' => !empty($tiles)];
    }

    /**
     * One category tile.
     *
     * @param \core_course_category|null $category
     * @param string $title
     * @param object|null $item
     * @return array
     */
    protected static function category_tile(?\core_course_category $category, string $title, $item): array {
        $url = new \moodle_url('/course/index.php', $category ? ['categoryid' => $category->id] : []);
        return [
            'title' => $title !== '' ? $title : html_entity_decode($category->get_formatted_name(), ENT_QUOTES),
            'url' => $url->out(false),
            'count' => $category ? self::course_count($category) : '',
            'icon' => ($item ? self::icon($item) : '') ?: 'fa-solid fa-book-open',
            'image' => $item ? self::image($item, 'image') : '',
            'tone' => $item ? (int) $item->get('tone', 0) : 0,
        ];
    }

    /**
     * Course cards with optional tabs.
     *
     * @param object $params
     * @param string $id Unique id of the element.
     * @return array
     */
    public static function courses_context($params, string $id): array {
        $limit = max(1, min(48, (int) $params->get('tk_limit', 6)));
        $sort = $params->get('tk_sort', 'first') === 'latest' ? ['id' => -1] : ['id' => 1];
        $courses = [];
        $chosen = array_filter(array_map('trim', explode(',', (string) $params->get('tk_categories', ''))));
        foreach ($chosen as $value) {
            if ($category = self::category($value)) {
                $courses += $category->get_courses(['recursive' => true, 'sort' => $sort, 'limit' => $limit]);
            }
        }
        if (!$courses) {
            $courses = \core_course_category::top()->get_courses(['recursive' => true, 'sort' => $sort, 'limit' => $limit]);
        }
        $courses = array_slice($courses, 0, $limit, true);

        $tabs = [];
        foreach (self::items($params, 'tk_tabs') as $index => $tab) {
            $ids = [];
            foreach (explode(',', (string) $tab->get('categories', '')) as $value) {
                if ($category = self::category($value)) {
                    $ids = array_merge($ids, [$category->id], $category->get_all_children_ids());
                }
            }
            if ($ids) {
                $tabs[] = ['name' => self::text($tab, 'title'), 'key' => 't' . $index, 'ids' => $ids];
            }
        }

        $cards = [];
        foreach (array_values($courses) as $index => $course) {
            $keys = [];
            foreach ($tabs as $tab) {
                if (in_array($course->category, $tab['ids'])) {
                    $keys[] = $tab['key'];
                }
            }
            $cards[] = self::course($course) + ['tabs' => implode(' ', $keys), 'number' => $index + 1, 'tone' => ($index % 6) + 1];
        }
        $buttonurl = self::url($params, 'tk_button_url');
        return [
            'id' => $id,
            'cards' => $cards,
            'hascards' => !empty($cards),
            'hastabs' => count($tabs) > 0,
            'tabs' => array_map(fn($tab) => ['name' => $tab['name'], 'key' => $tab['key']], $tabs),
            'button' => $buttonurl ? self::text($params, 'tk_button') : '',
            'buttonurl' => $buttonurl,
        ];
    }

    /**
     * One course: the data of the Moon course card plus summary, length and rating.
     *
     * @param \core_course_list_element $course
     * @return array
     */
    public static function course(\core_course_list_element $course): array {
        $card = course_card::export($course);
        // The filters choose the language of the visitor.
        $context = \context_course::instance($course->id);
        $summary = format_text((string) $course->summary, $course->summaryformat, ['context' => $context]);
        $summary = plain_text::from_html($summary);
        $card['summary'] = $summary === '' ? '' : shorten_text($summary, 110);
        $fields = self::course_fields((int) $course->id);
        $card['duration'] = $fields['duration'] ?? '';
        $card['rating'] = $fields['rating'] ?? '';
        $card['hascourseprice'] = $card['price'] !== '' && !$card['free'];
        return $card;
    }

    /**
     * Course custom fields "duration" and "rating" (Site administration > Courses > Course custom fields).
     *
     * @param int $courseid
     * @return array Text by short name; empty values are left out.
     */
    public static function course_fields(int $courseid): array {
        $values = [];
        foreach (\core_course\customfield\course_handler::create()->get_instance_data($courseid, true) as $data) {
            $name = $data->get_field()->get('shortname');
            $value = trim((string) $data->get_value());
            if ($value !== '' && in_array($name, ['duration', 'rating'], true)) {
                $context = \context_course::instance($courseid);
                $values[$name] = format_string($value, true, ['context' => $context, 'escape' => false]);
            }
        }
        return $values;
    }

    /**
     * Coming events as a list of lessons.
     *
     * @param object $params
     * @return array
     */
    public static function lessons_context($params): array {
        global $DB;
        $limit = max(1, min(20, (int) $params->get('tk_limit', 4)));
        $events = $DB->get_records_select(
            'event',
            "eventtype = 'site' AND visible = 1 AND timestart >= :now",
            ['now' => time()],
            'timestart ASC, id ASC',
            '*',
            0,
            $limit
        );
        $system = \context_system::instance();
        $button = self::text($params, 'tk_button') ?: get_string('kit_lesson_button', 'local_moon');
        $lessons = [];
        $fs = get_file_storage();
        foreach ($events as $event) {
            // The calendar keeps the files of site events with the front page course; older imports used the system.
            $context = \context_course::instance(SITEID);
            if ($fs->is_area_empty($context->id, 'calendar', 'event_description', $event->id)) {
                $context = $system;
            }
            $html = file_rewrite_pluginfile_urls(
                $event->description,
                'pluginfile.php',
                $context->id,
                'calendar',
                'event_description',
                $event->id
            );
            $name = format_string($event->name, true, ['context' => $context, 'escape' => false]);
            $lessons[] = [
                'name' => $name,
                'url' => \local_moon\output\events::url($event)->out(false),
                'time' => userdate($event->timestart, get_string('strftimetime24', 'langconfig')),
                'date' => userdate($event->timestart, get_string('kit_lesson_date', 'local_moon')),
                'place' => format_string((string) $event->location, true, ['context' => $context, 'escape' => false]),
                'length' => self::length((int) $event->timeduration),
                'image' => \local_moon\output\events::first_image($html),
                'button' => $button,
            ];
        }
        return ['lessons' => $lessons, 'haslessons' => !empty($lessons), 'empty' => get_string('kit_lesson_empty', 'local_moon')];
    }

    /**
     * Length of an event in words.
     *
     * @param int $seconds
     * @return string
     */
    protected static function length(int $seconds): string {
        if ($seconds <= 0) {
            return '';
        }
        return $seconds < 2 * HOURSECS ? get_string('numminutes', 'moodle', round($seconds / MINSECS)) : format_time($seconds);
    }

    /**
     * Price plans with a monthly / yearly switch.
     *
     * @param object $params
     * @param string $id Unique id of the element.
     * @return array
     */
    public static function pricing_context($params, string $id): array {
        $plans = [];
        $switch = false;
        foreach (self::items($params, 'tk_plans') as $index => $item) {
            $month = self::text($item, 'monthly');
            $year = self::text($item, 'yearly');
            $switch = $switch || ($year !== '' && $year !== $month);
            $features = [];
            foreach (preg_split('/\R/', (string) $item->get('features', '')) as $line) {
                if (trim($line) !== '') {
                    $features[] = ['text' => format_string(trim($line), true, ['escape' => false])];
                }
            }
            $plans[] = [
                'name' => self::text($item, 'name'),
                'text' => self::text($item, 'text'),
                'monthly' => $month,
                'yearly' => $year !== '' ? $year : $month,
                'period' => self::text($item, 'period'),
                'periodyear' => self::text($item, 'period_year') ?: self::text($item, 'period'),
                'features' => $features,
                'button' => self::text($item, 'button'),
                'url' => self::url($item, 'url') ?: '#',
                'popular' => (int) $item->get('popular', 0) === 1,
                'tone' => $index + 1,
            ];
        }
        return [
            'id' => $id, 'plans' => $plans, 'hasplans' => !empty($plans), 'switch' => $switch,
            'monthly' => self::text($params, 'tk_monthly') ?: get_string('kit_pricing_monthly', 'local_moon'),
            'yearly' => self::text($params, 'tk_yearly') ?: get_string('kit_pricing_yearly', 'local_moon'),
            'badge' => self::text($params, 'tk_popular') ?: get_string('kit_pricing_popular', 'local_moon'),
            'note' => self::text($params, 'tk_note'),
        ];
    }

    /**
     * Grid of tiles of different kinds.
     *
     * @param object $params
     * @return array
     */
    public static function bento_context($params): array {
        $tiles = [];
        foreach (self::items($params, 'tk_items') as $index => $item) {
            $bars = [];
            foreach (array_filter(array_map('trim', explode(',', (string) $item->get('bars', '')))) as $bar) {
                [$label, $value] = array_pad(explode(':', $bar, 2), 2, '0');
                $bars[] = ['label' => trim($label), 'value' => max(0, min(100, (int) $value))];
            }
            $lines = [];
            foreach (preg_split('/\R/', (string) $item->get('lines', '')) as $line) {
                if (trim($line) !== '') {
                    $lines[] = ['text' => format_string(trim($line), true, ['escape' => false])];
                }
            }
            $progress = trim((string) $item->get('progress', ''));
            $tiles[] = [
                'number' => $index + 1,
                'tone' => (int) $item->get('tone', 0) ?: ($index % 6) + 1,
                'icon' => self::icon($item),
                'value' => self::text($item, 'value'),
                'title' => self::text($item, 'title'),
                'text' => self::text($item, 'text'),
                'image' => self::image($item, 'image'),
                'alt' => self::text($item, 'image_alt'),
                'cover' => $item->get('image_fit', 'cover') === 'cover',
                'url' => self::url($item, 'url'),
                'link' => self::text($item, 'link'),
                'bars' => $bars, 'hasbars' => !empty($bars),
                'lines' => $lines, 'haslines' => !empty($lines),
                'hasprogress' => $progress !== '',
                'progress' => max(0, min(100, (int) $progress)),
                'hastext' => $lines || $bars || (string) $item->get('title', '') . $item->get('text', '') . $item->get('value', '')
                    . $item->get('link', '') . $progress !== '',
            ];
        }
        return ['tiles' => $tiles, 'hastiles' => !empty($tiles)];
    }
}
