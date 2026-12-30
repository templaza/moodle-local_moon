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
 * Element output: before / after.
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

$before = (string) $params->get('ba_before', '');
$after  = (string) $params->get('ba_after', '');
if ($before === '' || $after === '') {
    return false;
}

$esc = static fn($value) => s((string) $value);
$start        = max(0, min(100, (int) $params->get('ba_start', 50)));
$vertical     = $params->get('ba_direction', 'horizontal') === 'vertical';
$ratio        = $params->get('ba_ratio', '16/10');
$ratio        = preg_match('#^\d+/\d+$#', $ratio) ? $ratio : '16/10';
$alt          = trim((string) $params->get('ba_alt', ''));
$before_label = trim((string) $params->get('ba_before_label', ''));
$after_label  = trim((string) $params->get('ba_after_label', ''));

framework::get_document()->load_widget_asset('before_after', ['before_after/style.css'], ['before_after/script.js']);

echo '<div class="as-before-after' . ($vertical ? ' as-ba-vertical' : '') . '" style="--as-ba-pos:' . $start . '%">';
echo '<img class="as-ba-after" src="' . $esc($after) . '" alt="' . $esc(trim($alt . ' ' . $after_label)) . '" loading="lazy" decoding="async">';
echo '<img class="as-ba-before" src="' . $esc($before) . '" alt="' . $esc(trim($alt . ' ' . $before_label)) . '" loading="lazy" decoding="async">';
if ($before_label !== '') {
    echo '<span class="as-ba-label as-ba-label-before" aria-hidden="true">' . $esc($before_label) . '</span>';
}
if ($after_label !== '') {
    echo '<span class="as-ba-label as-ba-label-after" aria-hidden="true">' . $esc($after_label) . '</span>';
}
echo '<span class="as-ba-handle" aria-hidden="true"><i class="fa-solid ' . ($vertical ? 'fa-up-down' : 'fa-left-right') . '"></i></span>';
// The range input makes the handle work with touch, mouse and keyboard.
echo '<input class="as-ba-range" type="range" min="0" max="100" value="' . $start . '" aria-label="' . $esc(get_string('before_after_compare', 'local_moon')) . '"' . ($vertical ? ' aria-orientation="vertical"' : '') . '>';
echo '</div>';

$root = $element->style->child('.as-before-after');
$root->add_css('aspect-ratio', $ratio);
$root->add_css('border-radius', max(0, (int) $params->get('ba_radius', 0)) . 'px');
$handle_color = style::get_color($params->get('ba_handle_color', ''));
$root->add_css('--as-ba-color', $handle_color['light']);
$element->style_dark->child('.as-before-after')->add_css('--as-ba-color', $handle_color['dark']);
