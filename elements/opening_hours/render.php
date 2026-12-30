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
 * Element output: opening hours.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\framework;
use local_moon\library\helper\style;

$params = $this->params;
$element = $this;

// A time such as 9, 9:00, 9.00, 9am or 9:00 PM becomes the minute of the day.
$minute = static function (string $hour, string $minute, string $half): ?int {
    $hour = (int) $hour;
    $minute = (int) $minute;
    if ($half !== '') {
        if ($hour < 1 || $hour > 12) {
            return null;
        }
        $hour = $hour % 12 + (strtolower($half[0]) === 'p' ? 12 : 0);
    }
    return $minute > 59 || $hour * 60 + $minute > 1440 ? null : $hour * 60 + $minute;
};
// The text "09:00-12:30, 14:00-18:00 = Anna" becomes [[540, 750, ''], [840, 1080, 'Anna']], in minutes of the day.
// A part that ends before it starts runs into the next day: 22:00-02:00 is [1320, 1560].
$parse = static function ($value) use ($minute): array {
    $list = [];
    $time = '(\d{1,2})(?:[:.](\d{2}))?\s*([ap]\.?m\.?)?';
    foreach (preg_split('/[,;\r\n]+/', (string) $value) as $part) {
        if (!preg_match('/^\s*' . $time . '\s*(?:-|–|—)\s*' . $time . '\s*(?:=\s*(.*?))?\s*$/iu', $part, $match)) {
            continue;
        }
        $from = $minute($match[1], $match[2] ?? '', $match[3] ?? '');
        $to = $minute($match[4], $match[5] ?? '', $match[6] ?? '');
        if ($from === null || $to === null || $from > 1439) {
            continue;
        }
        $list[] = [$from, $to <= $from ? $to + 1440 : $to, trim((string) ($match[7] ?? ''))];
    }
    usort($list, static fn($a, $b) => $a[0] <=> $b[0]);
    return $list;
};

// Index 0 is Monday, as in the script.
$keys = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
$names = [];
foreach (['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day) {
    $names[] = get_string($day, 'calendar');
}
$days = [];
$empty = true;
foreach ($keys as $index => $key) {
    $days[$index] = $parse($params->get('oh_' . $key, ''));
    $empty = $empty && !count($days[$index]);
}

// The hours are those of the place, so the time zone of the site counts and not that of the visitor.
$zone = \core_date::get_server_timezone();
$today = (new \DateTime('now', \core_date::get_server_timezone_object()))->format('Y-m-d');

// Special days: "2027-12-24 | 09:00-13:00 | Christmas Eve". Without times the day is closed.
$special = [];
foreach (preg_split('/[\r\n]+/', (string) $params->get('oh_special', '')) as $line) {
    $cells = array_map('trim', explode('|', $line));
    if (
        !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $cells[0], $match)
        || !checkdate((int) $match[2], (int) $match[3], (int) $match[1])
    ) {
        continue;
    }
    $special[$cells[0]] = ['times' => $parse($cells[1] ?? ''), 'note' => (string) ($cells[2] ?? '')];
}
ksort($special);

if ($empty && !count($special)) {
    return false;
}

$twelve = (string) $params->get('oh_time', '24') === '12';
$clock = static function (int $minutes) use ($twelve): string {
    $hour = intdiv($minutes, 60) % 24;
    $minute = str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT);
    if (!$twelve) {
        return str_pad((string) $hour, 2, '0', STR_PAD_LEFT) . ':' . $minute;
    }
    return (($hour % 12) ?: 12) . ':' . $minute . ' ' . ($hour < 12 ? 'AM' : 'PM');
};
$closed = trim((string) $params->get('oh_closed', ''));
$closed = $closed !== '' ? $closed : get_string('opening_hours_closed', 'local_moon');
$allday = get_string('opening_hours_all_day', 'local_moon');
$times = static function (array $list) use ($clock, $closed, $allday): string {
    if (!count($list)) {
        return '<span class="as-hours__time">' . s($closed) . '</span>';
    }
    $html = '';
    foreach ($list as $part) {
        // From midnight to midnight is said in words.
        $html .= '<span class="as-hours__time">';
        $html .= $part[0] === 0 && $part[1] === 1440 ? s($allday) : $clock($part[0]) . ' – ' . $clock($part[1]);
        $html .= $part[2] !== '' ? ' <span class="as-hours__who">' . s($part[2]) . '</span>' : '';
        $html .= '</span>';
    }
    return $html;
};

// The rows: one for each day, or one for each run of days with the same times.
$order = $params->get('oh_first', 'monday') === 'sunday' ? [6, 0, 1, 2, 3, 4, 5] : [0, 1, 2, 3, 4, 5, 6];
$group = (int) $params->get('oh_group', 0) === 1;
$rows = [];
foreach ($order as $index) {
    $last = count($rows) - 1;
    if ($group && $last >= 0 && $rows[$last]['times'] === $days[$index]) {
        $rows[$last]['days'][] = $index;
        continue;
    }
    $rows[] = ['days' => [$index], 'times' => $days[$index]];
}

$status = (int) $params->get('oh_status', 1) === 1;
$marktoday = (int) $params->get('oh_today', 1) === 1;
// The script puts the time in place of %s, and the day and the time in place of %1$s and %2$s.
$data = [
    'zone' => $zone,
    'twelve' => $twelve,
    'status' => $status,
    'today' => $marktoday,
    'days' => $days,
    'special' => array_map(static fn($day) => $day['times'], $special),
    'names' => $names,
    'text' => [
        'open' => get_string('opening_hours_open_now', 'local_moon'),
        'closed' => get_string('opening_hours_closed_now', 'local_moon'),
        'until' => get_string('opening_hours_until', 'local_moon', '%s'),
        'today' => get_string('opening_hours_opens_today', 'local_moon', '%s'),
        'tomorrow' => get_string('opening_hours_opens_tomorrow', 'local_moon', '%s'),
        'day' => get_string('opening_hours_opens_day', 'local_moon', ['day' => '%1$s', 'time' => '%2$s']),
    ],
];
if ($status || $marktoday) {
    framework::get_document()->load_widget_asset('opening_hours', [], ['opening_hours.js']);
}

$class = 'as-hours' . ((int) $params->get('oh_divider', 1) === 1 ? ' as-hours--divider' : '');
echo '<div class="' . $class . '" data-as-hours="' . s(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) . '">';
if ($status) {
    // Filled in by opening_hours.js, with the time of the site and not of the visitor.
    echo '<p class="as-hours__status" hidden><span class="as-hours__state"></span> <span class="as-hours__next"></span></p>';
}
if (!$empty) {
    echo '<dl class="as-hours__list">';
    foreach ($rows as $row) {
        $first = $names[$row['days'][0]];
        $label = count($row['days']) > 1 ? $first . ' – ' . $names[end($row['days'])] : $first;
        $rowclass = 'as-hours__row' . (!count($row['times']) ? ' as-hours__row--closed' : '');
        echo '<div class="' . $rowclass . '" data-days="' . implode(',', $row['days']) . '">';
        echo '<dt class="as-hours__day">' . s($label) . '</dt><dd class="as-hours__times">' . $times($row['times']) . '</dd></div>';
    }
    echo '</dl>';
}
// The special days that are still to come. The script hides those that have passed on a cached page.
$coming = array_slice(array_filter($special, static fn($date) => $date >= $today, ARRAY_FILTER_USE_KEY), 0, 10, true);
if (count($coming)) {
    $dateformat = get_string('strftimedate', 'langconfig');
    echo '<dl class="as-hours__list as-hours__special">';
    foreach ($coming as $date => $day) {
        $name = userdate(gmmktime(12, 0, 0, (int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4)),
            $dateformat, 'UTC');
        $note = $day['note'] !== '' ? ' <span class="as-hours__note">' . s($day['note']) . '</span>' : '';
        $rowclass = 'as-hours__row' . (!count($day['times']) ? ' as-hours__row--closed' : '');
        echo '<div class="' . $rowclass . '" data-date="' . $date . '">';
        echo '<dt class="as-hours__day">' . s($name) . $note . '</dt>';
        echo '<dd class="as-hours__times">' . $times($day['times']) . '</dd></div>';
    }
    echo '</dl>';
}
echo '</div>';

$hours = $element->style->child('.as-hours');
$hoursdark = $element->style_dark->child('.as-hours');
$colors = [
    'oh_open_color' => '--as-hours-open',
    'oh_closed_color' => '--as-hours-closed',
    'oh_today_bg' => '--as-hours-today-bg',
];
foreach ($colors as $name => $property) {
    $color = style::get_color($params->get($name, ''));
    $hours->add_css($property, $color['light']);
    $hoursdark->add_css($property, $color['dark']);
}
$fonts = [
    'oh_status_font' => '.as-hours__status',
    'oh_day_font' => '.as-hours__day',
    'oh_time_font' => '.as-hours__times',
];
foreach ($fonts as $name => $selector) {
    $fontstyle = $params->get($name);
    if (!empty($fontstyle)) {
        style::render_typography('#' . $element->id . ' ' . $selector, $fontstyle, null, $element->is_root);
    }
}
