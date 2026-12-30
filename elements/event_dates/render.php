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
 * Element output: events.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\framework;
use local_moon\library\helper\style;
use local_moon\library\helper\sub_form;

global $CFG;

$params = $this->params;
$element = $this;

$items = (new sub_form($params->get('ev_items', '')))->get_data();
if (!count($items)) {
    return false;
}

$option = static function ($name, array $allowed) use ($params) {
    $value = (string) $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$esc = static fn($value) => s((string) $value);
$safe_url = static fn($url) => preg_match('#^\s*(javascript|data|vbscript):#i', (string) $url) ? '' : trim((string) $url);
// Dates are entered in the time zone of the site.
$zone = \core_date::get_server_timezone_object();
$date = static function ($value) use ($zone) {
    $value = trim((string) $value);
    if ($value === '' || str_starts_with($value, '0000')) {
        return null;
    }
    try {
        return new \DateTime(str_replace('/', '-', $value), $zone);
    } catch (\Exception $e) {
        return null;
    }
};
// Names of months and days in the language of the page.
$named = static fn(\DateTime $value, string $format) => userdate($value->getTimestamp(), $format, $zone->getName());
$long  = get_string('strftimedaydate', 'langconfig');

$now    = time();
$events = [];
foreach ($items as $item) {
    $start = $date($item->params->get('evi_start', ''));
    if ($start === null) {
        continue;
    }
    $end      = $date($item->params->get('evi_end', ''));
    $end      = $end !== null && $end >= $start ? $end : null;
    $whole    = $start->format('H:i') === '00:00' && ($end === null || $end->format('H:i') === '00:00');
    $last     = clone ($end ?? $start);
    if ($whole || $end === null) {
        $last->setTime(23, 59, 59);
    }
    $events[] = ['params' => $item->params, 'start' => $start, 'end' => $end, 'whole' => $whole, 'last' => $last->getTimestamp(), 'past' => $last->getTimestamp() < $now];
}
if ($params->get('ev_past', 'hide') !== 'show') {
    $events = array_filter($events, static fn($event) => !$event['past']);
}
// Upcoming events first, the next one on top. Then the past ones, the latest on top.
usort($events, static function ($a, $b) {
    if ($a['past'] !== $b['past']) {
        return $a['past'] <=> $b['past'];
    }
    return ($a['start']->getTimestamp() <=> $b['start']->getTimestamp()) * ($a['past'] ? -1 : 1);
});
$limit = (int) $params->get('ev_limit', 0);
if ($limit > 0) {
    $events = array_slice($events, 0, $limit);
}

framework::get_document()->load_widget_asset('event_dates', ['event_dates/style.css'], ['event_dates/script.js']);

$layout    = $option('ev_layout', ['list', 'cards']);
$months    = $layout === 'list' && (int) $params->get('ev_months', 0) === 1;
$time      = $params->get('ev_time', '24') === '12' ? 'g:i A' : 'H:i';
$few       = (int) $params->get('ev_few', 5);
$tag       = $option('ev_title_tag', ['h3', 'h2', 'h4', 'h5', 'h6', 'div']);
$button_cl = preg_replace('/[^a-z-]/', '', (string) $params->get('ev_button_style', 'primary'));
$empty     = trim((string) $params->get('ev_empty', '')) ?: get_string('event_dates_none', 'local_moon');
$ics       = static fn($value) => str_replace(["\\", ';', ',', "\r\n", "\n"], ["\\\\", '\;', '\,', '\n', '\n'], (string) $value);
$schema    = [];
$month     = '';

echo '<div class="as-events as-ev-' . $layout . '"' . ($params->get('ev_past', 'hide') !== 'show' ? ' data-as-events' : '') . '>';
foreach ($events as $event) {
    ['params' => $data, 'start' => $start, 'end' => $end, 'whole' => $whole] = $event;
    $title  = trim((string) $data->get('evi_title', ''));
    $place  = trim((string) $data->get('evi_place', ''));
    $text   = trim((string) $data->get('evi_text', ''));
    $image  = trim((string) $data->get('evi_image', ''));
    $price  = trim((string) $data->get('evi_price', ''));
    $left   = trim((string) $data->get('evi_left', ''));
    $left   = is_numeric($left) ? max(0, (int) $left) : null;
    $button = trim((string) $data->get('evi_button', ''));
    $link   = $safe_url($data->get('evi_link', ''));
    $day    = $start->format('Ymd');
    $same   = $end === null || $end->format('Ymd') === $day;

    if ($months && $start->format('Ym') . (int) $event['past'] !== $month) {
        $month = $start->format('Ym') . (int) $event['past'];
        echo '<div class="as-ev-month">' . $esc($named($start, '%B %Y')) . '</div>';
    }

    $when = $named($start, $long) . ($whole ? '' : ', ' . $start->format($time));
    if ($end !== null && (!$same || !$whole)) {
        $when .= ' – ' . ($same ? '' : $named($end, $long) . ($whole ? '' : ', ')) . ($whole ? '' : $end->format($time));
    }

    echo '<article class="as-ev-item' . ($event['past'] ? ' as-ev-past' : '') . '" data-end="' . $event['last'] . '">';
    if ($image !== '') {
        echo '<img class="as-ev-image" src="' . $esc($image) . '" alt="" loading="lazy" decoding="async">';
    }
    echo '<div class="as-ev-date" aria-hidden="true"><span>' . $esc($named($start, '%b')) . '</span><strong>' . $start->format('j') . '</strong><span>' . $esc($named($start, '%a')) . '</span></div>';
    echo '<div class="as-ev-body"><' . $tag . ' class="as-ev-title">' . format_string($title) . '</' . $tag . '>';
    echo '<p class="as-ev-meta"><time datetime="' . $start->format($whole ? 'Y-m-d' : 'c') . '">' . $esc($when) . '</time>' . ($place !== '' ? '<span class="as-ev-place">' . $esc($place) . '</span>' : '') . '</p>';
    if ($text !== '') {
        echo '<p class="as-ev-text">' . nl2br($esc($text)) . '</p>';
    }
    if ((int) $params->get('ev_calendar', 1) && !$event['past']) {
        $utc   = static fn(\DateTime $value) => gmdate('Ymd\THis\Z', $value->getTimestamp());
        $stop  = $whole ? (clone ($end ?? $start))->modify('+1 day') : $end;
        $lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Moon Framework//Event Dates//EN', 'BEGIN:VEVENT', 'UID:' . md5($title . $start->getTimestamp()) . '@' . parse_url($CFG->wwwroot, PHP_URL_HOST), 'DTSTAMP:' . gmdate('Ymd\THis\Z')];
        $lines[] = $whole ? 'DTSTART;VALUE=DATE:' . $day : 'DTSTART:' . $utc($start);
        if ($stop !== null) {
            $lines[] = $whole ? 'DTEND;VALUE=DATE:' . $stop->format('Ymd') : 'DTEND:' . $utc($stop);
        }
        array_push($lines, 'SUMMARY:' . $ics($title), 'LOCATION:' . $ics($place), 'DESCRIPTION:' . $ics($text), 'END:VEVENT', 'END:VCALENDAR');
        echo '<a class="as-ev-add" download="event-' . $day . '.ics" href="data:text/calendar;charset=utf-8,' . rawurlencode(implode("\r\n", $lines) . "\r\n") . '" aria-label="' . $esc(get_string('event_dates_add_name', 'local_moon', $title)) . '">' . $esc(get_string('event_dates_add', 'local_moon')) . '</a>';
    }
    echo '</div>';

    $side = $price !== '' ? '<div class="as-ev-price">' . $esc($price) . '</div>' : '';
    if ($event['past']) {
        $side .= '<div class="as-ev-left">' . $esc(get_string('event_dates_ended', 'local_moon')) . '</div>';
    } elseif ($left !== null) {
        $side .= '<div class="as-ev-left' . ($left > 0 && $left <= $few ? ' as-ev-few' : '') . '">' . $esc($left ? get_string('event_dates_left', 'local_moon', $left) : get_string('event_dates_sold_out', 'local_moon')) . '</div>';
    }
    if ($button !== '' && $link !== '' && $left !== 0 && !$event['past']) {
        $side .= '<a class="btn btn-' . $button_cl . '" href="' . $esc($link) . '" aria-label="' . $esc($button . ': ' . $title) . '">' . $esc($button) . '</a>';
    }
    echo $side !== '' ? '<div class="as-ev-side">' . $side . '</div>' : '';
    echo '</article>';

    if ((int) $params->get('ev_schema', 1) && !$event['past'] && $title !== '' && $place !== '') {
        $schema[] = array_filter([
            '@context'    => 'https://schema.org',
            '@type'       => 'Event',
            'name'        => $title,
            'startDate'   => $start->format($whole ? 'Y-m-d' : 'c'),
            'endDate'     => $end !== null ? $end->format($whole ? 'Y-m-d' : 'c') : null,
            'location'    => ['@type' => 'Place', 'name' => $place, 'address' => $place],
            'description' => $text,
        ]);
    }
}
echo '<p class="as-ev-empty"' . (count($events) ? ' hidden' : '') . '>' . $esc($empty) . '</p>';
echo '</div>';
if ($schema) {
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
}

$root      = $element->style->child('.as-events');
$root_dark = $element->style_dark->child('.as-events');
foreach (['ev_accent' => '--as-ev-accent'] as $name => $property) {
    $color = style::get_color($params->get($name, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}
foreach (['ev_title_font' => '.as-ev-title'] as $name => $selector) {
    $font_style = $params->get($name, null);
    if (!empty($font_style)) {
        style::render_typography('#' . $element->id . ' ' . $selector, $font_style, null, $element->is_root);
    }
}
