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
 * Element output: svg.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\style;
use local_moon\library\helper\svg;

$params = $this->params;
$element = $this;
$svg = $params->get('svg', '');

if ($svg === '') {
    return;
}

$content = svg::sanitize((string) svg::read((string) $svg));
if ($content === null) {
    return;
}

echo '<div class="as-svg-wrapper">' . $content . '</div>';

$svg_style = $element->style->child('.as-svg-wrapper > svg');
$svg_width = $params->get('svg_width', '160');
$svg_width_data = \json_decode($svg_width, true);
$svg_style->add_responsive_css('width', $svg_width, $svg_width_data['postfix'] ?? 'px');

$svg_height = $params->get('svg_height', '160');
$svg_height_data = \json_decode($svg_height, true);
$svg_style->add_responsive_css('height', $svg_height, $svg_height_data['postfix'] ?? 'px');

$svg_color = style::get_color($params->get('svg_color', ''));
foreach (['light' => $element->style, 'dark' => $element->style_dark] as $mode => $style) {
    if ($svg_color[$mode] === '') {
        continue;
    }

    $style->child('.as-svg-wrapper > svg')->add_css('color', $svg_color[$mode]);
    $style->child('.as-svg-wrapper > svg:not([fill="none"]), .as-svg-wrapper > svg [fill]:not([fill="none"])')
        ->add_css('fill', $svg_color[$mode] . ' !important');
    $style->child('.as-svg-wrapper > svg[stroke]:not([stroke="none"]), .as-svg-wrapper > svg [stroke]:not([stroke="none"])')
        ->add_css('stroke', $svg_color[$mode] . ' !important');
}
