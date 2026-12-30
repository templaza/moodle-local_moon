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
 * Element output: popup.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\element\layout;
use local_moon\library\framework;
use local_moon\library\helper\style;

$params = $this->params;
$element = $this;

$option = static function ($name, array $allowed) use ($params) {
    $value = (string) $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$esc = static fn($value) => s((string) $value);

// The two dates are entered in the time zone of the site.
$zone = \core_date::get_server_timezone_object();
$date = static function ($value) use ($zone) {
    try {
        return trim((string) $value) !== '' ? (new \DateTime(str_replace('/', '-', (string) $value), $zone))->getTimestamp() : 0;
    } catch (\Exception $e) {
        return 0;
    }
};
$from  = $date($params->get('pu_from', ''));
$until = $date($params->get('pu_until', ''));
if ($until && $until < time()) {
    return false;
}

$title      = trim((string) $params->get('pu_title', ''));
$show_title = $title !== '' && (int) $params->get('pu_show_title', 1);
$title_tag  = $option('pu_title_tag', ['h3', 'h2', 'h4', 'h5', 'h6', 'div']);
$image      = (string) $params->get('pu_image', '');
$open       = $option('pu_open', ['click', 'time', 'scroll', 'exit']);
$position   = $option('pu_position', ['center', 'full', 'start', 'end', 'bottom']);
$name       = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $params->get('pu_name', '')), '-');
$name       = $name !== '' ? $name : 'popup-' . $element->id;
// get() returns its default for an empty value too, so 'Open' is only used when nothing was saved.
$button     = $params->exists('pu_button') ? trim((string) $params->get('pu_button', '')) : 'Open';
// Only a popup in the middle or on the full screen stops the visitor. The others leave the page usable.
$modal      = in_array($position, ['center', 'full'], true);

if ($params->get('pu_content_type', 'text') === 'sublayout') {
    $source  = (string) $params->get('pu_sublayout', '');
    // A sub layout that has this popup in it would show itself without end.
    static $open_popups = [];
    $content = '';
    if ($source !== '' && !isset($open_popups[$source])) {
        $open_popups[$source] = true;
        $content = layout::render_sublayout($source, 'layouts', [], 'sublayout');
        unset($open_popups[$source]);
    }
} else {
    $content = format_text((string) $params->get('pu_text', ''), FORMAT_HTML);
}

framework::get_document()->load_widget_asset('popup', ['popup/style.css'], ['popup/script.js']);

if ($open === 'click' && $button !== '') {
    echo '<button type="button" class="btn btn-' . preg_replace('/[^a-z-]/', '', (string) $params->get('pu_button_style', 'primary')) . '" data-as-popup="' . $esc($name) . '" aria-haspopup="dialog">' . $esc($button) . '</button>';
}

$config = [
    'open'   => $open,
    'modal'  => $modal,
    'delay'  => max(0, (int) $params->get('pu_delay', 5)),
    'scroll' => max(0, min(100, (int) $params->get('pu_scroll', 50))),
    'repeat' => $option('pu_repeat', ['days', 'session', 'always']),
    'days'   => max(1, (int) $params->get('pu_days', 7)),
    // Checked by the script too: the page can come from the cache.
    'from'   => $from,
    'until'  => $until,
];
echo '<dialog class="as-popup as-popup-' . $position . ($image !== '' && $params->get('pu_image_position', 'top') === 'side' ? ' as-popup-side' : '') . '" id="' . $esc($name) . '"'
    . ' data-as-popup-config="' . $esc(json_encode($config)) . '" aria-label="' . $esc($title !== '' ? $title : get_string('popup', 'local_moon')) . '">';
echo '<div class="as-popup-inner">';
if ($image !== '') {
    echo '<img class="as-popup-image" src="' . $esc($image) . '" alt="" loading="lazy" decoding="async">';
}
echo '<div class="as-popup-body">';
if ($show_title) {
    echo '<' . $title_tag . ' class="as-popup-title">' . format_string($title) . '</' . $title_tag . '>';
}
echo $content;
echo '</div></div>';
echo '<button type="button" class="btn-close as-popup-close" aria-label="' . $esc(get_string('closebuttontitle')) . '"></button>';
echo '</dialog>';

$root      = $element->style->child('.as-popup');
$root_dark = $element->style_dark->child('.as-popup');
$root->add_css('--as-popup-width', max(240, (int) $params->get('pu_width', 600)) . 'px');
$root->add_css('--as-popup-padding', max(0, (int) $params->get('pu_padding', 32)) . 'px');
$root->add_css('--as-popup-radius', max(0, (int) $params->get('pu_radius', 8)) . 'px');
foreach (['pu_bg' => '--as-popup-bg', 'pu_color' => '--as-popup-color', 'pu_backdrop' => '--as-popup-backdrop'] as $field => $property) {
    $color = style::get_color($params->get($field, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}
$title_font = $params->get('pu_title_font', null);
if (!empty($title_font)) {
    style::render_typography('#' . $element->id . ' .as-popup-title', $title_font, null, $element->is_root);
}
