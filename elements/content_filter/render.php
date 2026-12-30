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
 * Element output: content filter.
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

$option = static function ($name, array $allowed) use ($params) {
    $value = (string) $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$esc = static fn($value) => s((string) $value);

framework::get_document()->load_widget_asset('content_filter', ['content_filter/style.css'], ['content_filter/script.js']);

// The script finds the items on the page and makes the buttons, so there is nothing to show without it.
$config = [
    'by'     => $option('cf_by', ['tags', 'category', 'none']),
    'all'    => trim((string) $params->get('cf_all', '')) ?: get_string('all'),
    'count'  => (int) $params->get('cf_count', 0) === 1,
    'target' => ltrim(trim((string) $params->get('cf_target', '')), '#'),
    'found'  => get_string('content_filter_found', 'local_moon', '%d'),
    'empty'  => get_string('content_filter_empty', 'local_moon'),
];
echo '<div class="as-content-filter as-cf-' . $option('cf_style', ['pills', 'underline']) . ' as-cf-' . $option('cf_align', ['start', 'center', 'end']) . '" data-as-content-filter="' . $esc(json_encode($config)) . '" hidden>';
if ($config['by'] !== 'none') {
    echo '<div class="as-cf-buttons" role="group" aria-label="' . $esc(get_string('content_filter_widget', 'local_moon')) . '"></div>';
}
if ((int) $params->get('cf_search', 0)) {
    echo '<input type="search" class="form-control as-cf-search" autocomplete="off" placeholder="' . $esc(get_string('search')) . '" aria-label="' . $esc(get_string('search')) . '">';
}
echo '<p class="as-cf-status visually-hidden sr-only" role="status"></p>';
echo '</div>';
// A manager of the layouts is told when the script finds nothing to filter.
if (has_capability('local/moon:manage', \context_system::instance())) {
    echo '<div class="as-cf-hint alert alert-info mb-0" hidden>' . $esc(get_string('content_filter_hint', 'local_moon')) . '</div>';
}

$root      = $element->style->child('.as-content-filter');
$root_dark = $element->style_dark->child('.as-content-filter');
foreach (['cf_active_bg' => '--as-cf-active-bg', 'cf_active_color' => '--as-cf-active-color'] as $name => $property) {
    $color = style::get_color($params->get($name, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}
$font_style = $params->get('cf_font', null);
if (!empty($font_style)) {
    style::render_typography('#' . $element->id . ' .as-cf-button', $font_style, null, $element->is_root);
}
