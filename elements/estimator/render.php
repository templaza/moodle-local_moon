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
 * Element output: estimator.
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

$items = (new sub_form($params->get('es_items', '')))->get_data();
if (!count($items)) {
    return false;
}

$esc = static fn($value) => s((string) $value);
$safe_url = static fn($url) => preg_match('#^\s*(javascript|data|vbscript):#i', (string) $url) ? '' : trim((string) $url);
$number       = static fn($value, $default = 0) => is_numeric($value = str_replace([',', ' '], '', (string) $value)) ? (float) $value : (float) $default;
$formula      = $params->get('es_mode', 'sum') === 'formula' ? trim((string) $params->get('es_formula', '')) : '';
// get() returns its default for an empty value too, so '$' is only used when nothing was saved.
$prefix       = $params->exists('es_prefix') ? (string) $params->get('es_prefix', '') : '$';
$suffix       = (string) $params->get('es_suffix', '');
$heading      = trim((string) $params->get('es_heading', ''));
$heading_tag  = $params->get('es_heading_tag', 'h3');
$heading_tag  = in_array($heading_tag, ['h2', 'h3', 'h4', 'h5', 'h6', 'div'], true) ? $heading_tag : 'h3';
$text         = trim((string) $params->get('es_text', ''));
$note         = trim((string) $params->get('es_note', ''));
$button       = trim((string) $params->get('es_button', ''));
$button_link  = $safe_url($params->get('es_button_link', ''));
$button_style = preg_replace('/[^a-z-]/', '', (string) $params->get('es_button_style', 'primary'));

$bs5 = !isset($CFG->branch) || (int) $CFG->branch >= 500;

framework::get_document()->load_widget_asset('estimator', ['estimator/style.css'], ['estimator/script.js']);

$config = [
    'base'     => $number($params->get('es_base', 0)),
    'formula'  => $formula,
    'prefix'   => $prefix,
    'suffix'   => $suffix,
    'decimals' => max(0, min(2, (int) $params->get('es_decimals', 0))),
];
echo '<div class="as-estimator' . ($params->get('es_layout', 'beside') === 'below' ? ' as-es-below' : '') . '" data-as-estimator="' . $esc(json_encode($config)) . '">';
echo '<div class="as-es-form">';
if ($heading !== '') {
    echo '<' . $heading_tag . ' class="as-es-heading">' . format_string($heading) . '</' . $heading_tag . '>';
}
if ($text !== '') {
    echo '<p class="as-es-text">' . nl2br($esc($text)) . '</p>';
}
foreach ($items as $index => $item) {
    $type   = $item->params->get('esi_type', 'range');
    $type   = in_array($type, ['range', 'number', 'select', 'radio', 'checkbox'], true) ? $type : 'range';
    $label  = trim((string) $item->params->get('esi_label', ''));
    $help   = trim((string) $item->params->get('esi_help', ''));
    $id     = $element->id . '-es-' . $index;
    $amount = $number($item->params->get('esi_amount', 0));
    $data   = ' data-name="' . $esc(trim((string) $item->params->get('esi_name', ''))) . '" data-label="' . $esc($label) . '" data-effect="' . ($item->params->get('esi_effect', 'add') === 'percent' ? 'percent' : 'add') . '"';
    $about  = $help !== '' ? ' aria-describedby="' . $id . '-help"' : '';
    $help   = $help !== '' ? '<div class="form-text" id="' . $id . '-help">' . $esc($help) . '</div>' : '';

    // Options: one "Label | amount" per line.
    $options = [];
    foreach (preg_split('/\r\n|\r|\n/', (string) $item->params->get('esi_options', '')) as $line) {
        if (trim($line) !== '') {
            $parts     = array_map('trim', explode('|', $line, 2));
            $options[] = [$parts[0], $number($parts[1] ?? 0)];
        }
    }

    switch ($type) {
        case 'range':
        case 'number':
            $min   = $number($item->params->get('esi_min', 0));
            $max   = max($min, $number($item->params->get('esi_max', 10), 10));
            $step  = $number($item->params->get('esi_step', 1), 1);
            $step  = $step > 0 ? $step : 1;
            $value = max($min, min($max, $number($item->params->get('esi_default', 1), $min)));
            $unit  = trim((string) $item->params->get('esi_unit', ''));
            $attrs = ' id="' . $id . '" min="' . $min . '" max="' . $max . '" step="' . $step . '" value="' . $value . '" data-amount="' . $amount . '" data-unit="' . $esc($unit) . '"' . $about;
            echo '<div class="as-es-field"' . $data . ' data-type="number"><label for="' . $id . '">' . $esc($label) . '</label>';
            if ($type === 'range') {
                echo '<output for="' . $id . '">' . $esc(trim($value . ' ' . $unit)) . '</output><input type="range" class="' . ($bs5 ? 'form-range' : 'custom-range') . '"' . $attrs . '>';
            } elseif ($unit !== '') {
                // Bootstrap 4 (Moodle 4.x) wants a wrapper around the unit.
                $addon = '<span class="input-group-text">' . $esc($unit) . '</span>';
                echo '<div class="input-group"><input type="number" class="form-control"' . $attrs . '>' . ($bs5 ? $addon : '<div class="input-group-append">' . $addon . '</div>') . '</div>';
            } else {
                echo '<input type="number" class="form-control"' . $attrs . '>';
            }
            echo $help . '</div>';
            break;

        case 'select':
            echo '<div class="as-es-field"' . $data . ' data-type="option"><label for="' . $id . '">' . $esc($label) . '</label><select class="' . ($bs5 ? 'form-select' : 'custom-select') . '" id="' . $id . '"' . $about . '>';
            foreach ($options as [$name, $price]) {
                echo '<option value="' . $price . '">' . $esc($name) . '</option>';
            }
            echo '</select>' . $help . '</div>';
            break;

        case 'radio':
            echo '<fieldset class="as-es-field"' . $data . ' data-type="option"' . $about . '><legend>' . $esc($label) . '</legend><div class="as-es-choices">';
            foreach ($options as $key => [$name, $price]) {
                echo '<label class="as-es-choice"><input type="radio" class="form-check-input" name="' . $id . '" value="' . $price . '" data-text="' . $esc($name) . '"' . ($key === 0 ? ' checked' : '') . '><span>' . $esc($name) . '</span></label>';
            }
            echo '</div>' . $help . '</fieldset>';
            break;

        case 'checkbox':
            echo '<div class="as-es-field"' . $data . ' data-type="check"><label class="as-es-choice"><input type="checkbox" class="form-check-input" id="' . $id . '" value="' . $amount . '"' . ((int) $item->params->get('esi_checked', 0) ? ' checked' : '') . $about . '><span>' . $esc($label) . '</span></label>' . $help . '</div>';
            break;
    }
}
echo '</div>';

echo '<div class="as-es-result">';
echo '<div class="as-es-label">' . $esc($params->get('es_result_label', '')) . '</div>';
echo '<div class="as-es-total" aria-live="polite">' . $esc($prefix) . '&hellip;' . $esc($suffix) . '</div>';
if ($formula === '' && (int) $params->get('es_breakdown', 1)) {
    echo '<dl class="as-es-breakdown"></dl>';
}
if ($button !== '' && $button_link !== '') {
    echo '<a class="btn btn-' . $button_style . '" href="' . $esc($button_link) . '">' . $esc($button) . '</a>';
}
if ($note !== '') {
    echo '<p class="as-es-note">' . nl2br($esc($note)) . '</p>';
}
echo '</div></div>';

$root      = $element->style->child('.as-es-result');
$root_dark = $element->style_dark->child('.as-es-result');
foreach (['es_result_bg' => 'background-color', 'es_result_color' => 'color'] as $name => $property) {
    $color = style::get_color($params->get($name, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}
foreach (['es_heading_font' => '.as-es-heading', 'es_total_font' => '.as-es-total'] as $name => $selector) {
    $font_style = $params->get($name, null);
    if (!empty($font_style)) {
        style::render_typography('#' . $element->id . ' ' . $selector, $font_style, null, $element->is_root);
    }
}
