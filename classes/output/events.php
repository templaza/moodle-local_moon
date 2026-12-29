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
use context_coursecat;
use context_system;
use moodle_url;

defined('MOODLE_INTERNAL') || die();

/**
 * Moon Kit events: data for the Events grid, the event detail page (/local/moon/event.php) and its sidebar.
 *
 * Events are "Site events" in the Moodle calendar: administrators add/edit them in
 * Calendar > New event > Type of event: Site. From each event we take:
 *  - Title: Event name.
 *  - Time: Date + Duration (start - end).
 *  - Venue: Location.
 *  - Image: first image inserted in the Description (otherwise the element's default image).
 *  - Seats, phone: lines "Seats: 850" and "Phone: 1-700-345-6789" in the Description
 *    (Vietnamese labels are accepted too). Missing lines are not shown.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class events {

    /** @var string Page parameter in the URL (avoids clashing with Moodle's "page"). */
    const PAGE_PARAM = 'evpage';

    /** @var string[] Labels of the seats line in the description (case-insensitive, English and Vietnamese). */
    const SEATS_LABELS = ['seats', 'số chỗ', 'so cho'];

    /** @var string[] Labels of the phone line in the description (English and Vietnamese). */
    const PHONE_LABELS = ['phone', 'tel', 'điện thoại', 'dien thoai', 'sđt', 'sdt'];

    /**
     * SQL condition selecting publicly visible events.
     *
     * @param string $show 'upcoming' (ongoing and upcoming) or 'all'
     * @return array [where, params]
     */
    protected static function where(string $show): array {
        $where = "eventtype = :etype AND visible = 1";
        $params = ['etype' => 'site'];
        if ($show !== 'all') {
            // Still shown until the event ends.
            $where .= " AND (timestart + timeduration) >= :now";
            $params['now'] = time();
        }
        return [$where, $params];
    }

    /**
     * Context for the local_moon/events_grid template.
     *
     * @param array $options limit, show, buttontext, defaultimage, pagination
     * @return array
     */
    public static function grid_context(array $options): array {
        global $DB;
        $limit = max(1, min(60, (int) ($options['limit'] ?? 9)));
        $show = ($options['show'] ?? 'upcoming') === 'all' ? 'all' : 'upcoming';
        $pagination = !empty($options['pagination']);
        $page = $pagination ? max(0, optional_param(self::PAGE_PARAM, 0, PARAM_INT)) : 0;

        [$where, $params] = self::where($show);
        $total = $DB->count_records_select('event', $where, $params);
        $order = $show === 'all' ? 'timestart DESC, id DESC' : 'timestart ASC, id ASC';
        $records = $DB->get_records_select('event', $where, $params, $order,
            'id, name, description, format, timestart, timeduration, location, categoryid', $page * $limit, $limit);

        $buttontext = trim((string) ($options['buttontext'] ?? '')) ?: kit_strings::get('events_readmore');
        $items = [];
        foreach ($records as $event) {
            $items[] = self::item($event, $buttontext, (string) ($options['defaultimage'] ?? ''));
        }

        $context = [
            'items' => $items,
            'hasitems' => !empty($items),
            'empty' => kit_strings::get('events_empty'),
            'canmanage' => has_capability('moodle/calendar:manageentries', context_system::instance()),
            'manageurl' => (new moodle_url('/calendar/view.php', ['view' => 'upcoming']))->out(false),
            'managetext' => kit_strings::get('events_manage'),
        ];
        if ($pagination && $total > $limit) {
            $context['pagingbar'] = self::paging_bar($total, $page, $limit);
        }
        return $context;
    }

    /**
     * Description of a site event with working addresses of its files.
     *
     * The calendar keeps these files in the context of the front page course. Files that an import put in the system
     * context, which Moodle serves as well, are found too. When the event form also sent a category, the files are in
     * the context of that category. Moodle does not serve those for a site event, so Moon does.
     *
     * @param \stdClass $event
     * @return string
     */
    protected static function description(\stdClass $event): string {
        $description = (string) $event->description;
        $context = context_course::instance(SITEID);
        $component = 'calendar';
        if (strpos($description, '@@PLUGINFILE@@') !== false) {
            $system = context_system::instance();
            $fs = get_file_storage();
            if ($fs->is_area_empty($context->id, 'calendar', 'event_description', $event->id)) {
                if (!$fs->is_area_empty($system->id, 'calendar', 'event_description', $event->id)) {
                    $context = $system;
                } else if (self::category_context($event)) {
                    $context = $system;
                    $component = 'local_moon';
                }
            }
        }
        return file_rewrite_pluginfile_urls($description, 'pluginfile.php', $context->id, $component,
            'event_description', $event->id);
    }

    /**
     * Context of the category that a site event was saved with.
     *
     * @param \stdClass $event
     * @return context_coursecat|null
     */
    protected static function category_context(\stdClass $event): ?context_coursecat {
        if (empty($event->categoryid)) {
            return null;
        }
        return context_coursecat::instance($event->categoryid, IGNORE_MISSING) ?: null;
    }

    /**
     * File of a public site event that the calendar keeps in the context of a category.
     *
     * @param int $eventid
     * @param string $filepath
     * @param string $filename
     * @return \stored_file|null
     */
    public static function category_file(int $eventid, string $filepath, string $filename): ?\stored_file {
        global $DB;
        $event = $DB->get_record('event', ['id' => $eventid, 'eventtype' => 'site', 'visible' => 1], 'id, categoryid');
        $context = $event ? self::category_context($event) : null;
        if (!$context) {
            return null;
        }
        $file = get_file_storage()->get_file($context->id, 'calendar', 'event_description', $eventid, $filepath, $filename);
        return $file && !$file->is_directory() ? $file : null;
    }

    /**
     * One event card.
     *
     * @param \stdClass $event
     * @param string $buttontext
     * @param string $defaultimage
     * @return array
     */
    protected static function item(\stdClass $event, string $buttontext, string $defaultimage): array {
        $context = context_system::instance();
        $description = self::description($event);
        $meta = self::parse_meta($description);
        $image = self::first_image($description) ?: $defaultimage;
        // Plain text: the templates and the map address escape these values.
        $options = ['context' => $context, 'escape' => false];
        $name = format_string($event->name, true, $options);

        return [
            'id' => $event->id,
            'name' => $name,
            'url' => self::url($event)->out(false),
            'image' => $image,
            'hasimage' => $image !== '',
            'location' => trim(format_string((string) $event->location, true, $options)),
            'date' => self::date_range((int) $event->timestart, (int) $event->timeduration),
            'dateshort' => self::date_range((int) $event->timestart, (int) $event->timeduration, 'events_strftimedateshort'),
            'datetime' => date('c', (int) $event->timestart),
            'day' => userdate((int) $event->timestart, '%d'),
            'month' => userdate((int) $event->timestart, '%B'),
            'timeshort' => userdate((int) $event->timestart, get_string('strftimedaytime', 'langconfig')),
            'seats' => $meta['seats'] !== '' ? kit_strings::get('events_seats', $meta['seats']) : '',
            'phone' => $meta['phone'],
            'phonehref' => preg_replace('/[^0-9+]/', '', $meta['phone']),
            'buttontext' => $buttontext,
            'buttonlabel' => kit_strings::get('events_readmore_about', $name),
        ];
    }

    /**
     * Whether the location of an event is no place on a map: a web address, or words like "Online" or "Zoom" at its start.
     *
     * An address that starts with such a word ("Online Learning Centre, 5 Main Street") is a place.
     *
     * @param string $location Location as plain text.
     * @return bool
     */
    protected static function is_online(string $location): bool {
        if (preg_match('~^https?://\S+$~i', $location)) {
            return true;
        }
        $words = array_filter(array_map('trim', explode(',', kit_strings::get('events_online_words'))));
        if (!$words || preg_match('~,.*\d|\d.*,~u', $location)) {
            return false;
        }
        $words = implode('|', array_map(fn(string $word): string => preg_quote($word, '~'), $words));
        return (bool) preg_match('~^(?:' . $words . ')(?![\p{L}\p{N}])~iu', $location);
    }

    /**
     * "Read more" link: the theme's event detail page.
     *
     * @param \stdClass $event
     * @return moodle_url
     */
    public static function url(\stdClass $event): moodle_url {
        return new moodle_url('/local/moon/event.php', ['id' => $event->id]);
    }

    /**
     * Get one visible site event.
     *
     * @param int $id
     * @return \stdClass|null
     */
    public static function get_event(int $id): ?\stdClass {
        global $DB;
        $event = $DB->get_record('event', ['id' => $id, 'eventtype' => 'site', 'visible' => 1],
            'id, name, description, format, timestart, timeduration, location, categoryid, userid, timemodified');
        return $event ?: null;
    }

    /**
     * Context for the local_moon/event_detail template (page /local/moon/event.php?id=…).
     *
     * @param \stdClass $event
     * @param array $options buttontext, defaultimage, related (number of other events)
     * @return array
     */
    public static function detail_context(\stdClass $event, array $options = []): array {
        global $DB;
        $context = context_system::instance();
        $buttontext = trim((string) ($options['buttontext'] ?? '')) ?: kit_strings::get('events_readmore');
        $defaultimage = (string) ($options['defaultimage'] ?? '');
        $card = self::item($event, $buttontext, $defaultimage);

        // Description: drop the first image (already shown above) and the Seats/Phone lines (already in the info box).
        $description = self::description($event);
        $description = self::strip_detail_extras($description);
        $description = format_text($description, $event->format, ['context' => $context, 'overflowdiv' => false]);

        $end = (int) $event->timestart + (int) $event->timeduration;
        $card['description'] = trim(strip_tags($description, '<img>')) !== '' ? $description : '';
        $card['start'] = userdate((int) $event->timestart, kit_strings::get('events_strftimedatetime'));
        $card['end'] = (int) $event->timeduration > 0
            ? userdate($end, kit_strings::get('events_strftimedatetime')) : '';
        $card['status'] = self::status((int) $event->timestart, $end);
        // The Moodle calendar requires login: only show the button to logged-in users (not guests).
        $card['showcalendar'] = isloggedin() && !isguestuser();
        $card['calendarurl'] = (new moodle_url('/calendar/view.php', ['view' => 'day', 'time' => $event->timestart],
            'event_' . $event->id))->out(false);
        $card['listurl'] = (new moodle_url('/local/moon/page.php', ['id' => 'events']))->out(false);
        $card['strings'] = [
            'info' => kit_strings::get('events_detail_info'),
            'start' => kit_strings::get('events_detail_start'),
            'end' => kit_strings::get('events_detail_end'),
            'location' => kit_strings::get('events_detail_location'),
            'seats' => kit_strings::get('events_detail_seats'),
            'phone' => kit_strings::get('events_detail_phone'),
            'calendar' => kit_strings::get('events_detail_calendar'),
            'back' => kit_strings::get('events_detail_back'),
            'related' => kit_strings::get('events_detail_related'),
        ];
        $card['seatsnumber'] = self::parse_meta(self::description($event))['seats'];

        // Other events: the nearest upcoming events, excluding the current one.
        $limit = max(0, min(6, (int) ($options['related'] ?? 3)));
        $related = [];
        if ($limit) {
            [$where, $params] = self::where('upcoming');
            $params['id'] = $event->id;
            $records = $DB->get_records_select('event', $where . ' AND id <> :id', $params, 'timestart ASC, id ASC',
                'id, name, description, format, timestart, timeduration, location, categoryid', 0, $limit);
            foreach ($records as $record) {
                $related[] = self::item($record, $buttontext, $defaultimage);
            }
        }
        $card['related'] = $related;
        $card['hasrelated'] = !empty($related);
        $card['canmanage'] = has_capability('moodle/calendar:manageentries', $context);
        $card['editurl'] = (new moodle_url('/calendar/view.php', ['view' => 'day', 'time' => $event->timestart]))->out(false);
        $card['edittext'] = kit_strings::get('events_detail_edit');

        // ED3: info line below the title.
        $author = !empty($event->userid) ? \core_user::get_user($event->userid) : null;
        $words = count(preg_split('/\s+/u', trim(html_entity_decode(strip_tags($description), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
            -1, PREG_SPLIT_NO_EMPTY));
        $card['meta'] = [
            ['icon' => 'fa-regular fa-user', 'label' => kit_strings::get('events_meta_author'),
                'value' => $author ? fullname($author) : kit_strings::get('events_meta_admin')],
            ['icon' => 'fa-regular fa-folder-open', 'label' => kit_strings::get('events_meta_category'),
                'value' => kit_strings::get('events_page_title')],
            ['icon' => 'fa-regular fa-clock', 'label' => kit_strings::get('events_meta_readtime'),
                'value' => kit_strings::get('events_meta_mins', max(1, (int) ceil($words / 200)))],
            ['icon' => 'fa-regular fa-calendar', 'label' => kit_strings::get('events_meta_published'),
                'value' => userdate((int) ($event->timemodified ?: $event->timestart),
                    kit_strings::get('events_strftimedate'))],
        ];

        // ED6: share links.
        $card['share'] = kit_strings::share_links(self::url($event)->out(false), $card['name']);

        // ED7: map, countdown, Join button.
        $location = $card['location'];
        $card['hasmap'] = $location !== '';
        $card['online'] = self::is_online($location);
        $card['mapembed'] = 'https://maps.google.com/maps?q=' . rawurlencode($location) . '&z=15&hl='
            . rawurlencode(str_replace('_', '-', current_language())) . '&output=embed';
        $card['maplink'] = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($location);
        $card['timestart'] = (int) $event->timestart;
        $card['timeend'] = $end;
        $card['joinurl'] = (new moodle_url('/local/moon/page.php', ['id' => 'contact']))->out(false);
        $card['seatstext'] = $card['seatsnumber'] !== ''
            ? kit_strings::get('events_seats', $card['seatsnumber']) : '';
        $card['daterange'] = $card['date'];
        $card['daterangeshort'] = $card['dateshort'];
        foreach (['share', 'countdown', 'countdown_value', 'ongoing', 'ended', 'join', 'map', 'days', 'hours',
                'minutes', 'seconds'] as $key) {
            $card['strings'][$key] = kit_strings::get('events_detail_' . $key);
        }
        return $card;
    }

    /**
     * Context for the right column (event_sidebar element).
     *
     * @param \stdClass $event
     * @return array
     */
    public static function sidebar_context(\stdClass $event): array {
        return self::detail_context($event, ['related' => 0]);
    }

    /**
     * Context for the "Other events" section (event_related element).
     *
     * @param \stdClass $event
     * @param array $options related, buttontext, defaultimage
     * @return array
     */
    public static function related_context(\stdClass $event, array $options = []): array {
        $ctx = self::detail_context($event, $options);
        return ['hasrelated' => $ctx['hasrelated'], 'related' => $ctx['related'], 'listurl' => $ctx['listurl'],
            'strings' => [
                'related' => $ctx['strings']['related'],
                'relatedlabel' => kit_strings::get('events_detail_related_label'),
                'viewall' => kit_strings::get('events_detail_viewall'),
            ]];
    }

    /**
     * Status: upcoming / ongoing / finished.
     *
     * @param int $start
     * @param int $end
     * @return array
     */
    protected static function status(int $start, int $end): array {
        $now = time();
        $key = $now < $start ? 'upcoming' : ($now <= $end ? 'ongoing' : 'ended');
        return ['key' => $key, 'text' => kit_strings::get('events_status_' . $key)];
    }

    /**
     * Remove the first image and the Seats/Phone lines from the description.
     *
     * @param string $html
     * @return string
     */
    public static function strip_detail_extras(string $html): string {
        $html = preg_replace('~<img[^>]*>~i', '', $html, 1);
        $labels = array_map(fn($l) => preg_quote($l, '~'), array_merge(self::SEATS_LABELS, self::PHONE_LABELS));
        $pattern = '~(^|<br\s*/?>|<p[^>]*>|\n)\s*(?:' . implode('|', $labels) . ')\s*[:：][^<\n]*~iu';
        $html = preg_replace($pattern, '$1', $html);
        // Drop the remaining empty paragraphs.
        $html = preg_replace('~<p[^>]*>(\s|&nbsp;|<br\s*/?>)*</p>~i', '', $html);
        return trim($html);
    }

    /**
     * "Tuesday, 18 July 2028 16:58 - Thursday, 21 December 2028 16:58"; on the same day only the end time is shown.
     *
     * @param int $start
     * @param int $duration
     * @param string $formatstring Name of the string with the date format; the theme kit has a shorter one.
     * @return string
     */
    public static function date_range(int $start, int $duration, string $formatstring = 'events_strftimedatetime'): string {
        $format = kit_strings::get($formatstring);
        $text = userdate($start, $format);
        if ($duration <= 0) {
            return $text;
        }
        $end = $start + $duration;
        $sameday = userdate($start, '%Y%m%d') === userdate($end, '%Y%m%d');
        $endtext = $sameday ? userdate($end, get_string('strftimetime24', 'langconfig')) : userdate($end, $format);
        return $text . ' - ' . $endtext;
    }

    /**
     * Read seats and phone from the description.
     *
     * @param string $html
     * @return array ['seats' => string, 'phone' => string]
     */
    public static function parse_meta(string $html): array {
        $text = html_entity_decode(strip_tags(preg_replace('~<(br|/p|/div|/li)[^>]*>~i', "\n", $html)),
            ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $result = ['seats' => '', 'phone' => ''];
        foreach (preg_split('/\R/u', $text) as $line) {
            if (!preg_match('/^\s*([^:：]{2,20})\s*[:：]\s*(.+?)\s*$/u', $line, $m)) {
                continue;
            }
            $label = \core_text::strtolower(trim($m[1]));
            if ($result['seats'] === '' && in_array($label, self::SEATS_LABELS, true)) {
                $result['seats'] = trim($m[2]);
            } else if ($result['phone'] === '' && in_array($label, self::PHONE_LABELS, true)) {
                $result['phone'] = trim($m[2]);
            }
        }
        return $result;
    }

    /**
     * URL of the first image in the description.
     *
     * @param string $html
     * @return string
     */
    public static function first_image(string $html): string {
        if (preg_match('~<img[^>]+src\s*=\s*["\']([^"\']+)["\']~i', $html, $m)) {
            return clean_param(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'), PARAM_URL);
        }
        return '';
    }

    /**
     * Pagination bar (same style as the Blog page).
     *
     * @param int $total
     * @param int $page
     * @param int $perpage
     * @return string
     */
    protected static function paging_bar(int $total, int $page, int $perpage): string {
        global $OUTPUT, $PAGE;
        $url = new moodle_url($PAGE->url);
        $url->remove_params(self::PAGE_PARAM);
        $bar = new \paging_bar($total, $page, $perpage, $url, self::PAGE_PARAM);
        return $OUTPUT->render($bar);
    }
}
