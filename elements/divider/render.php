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
 * Element output: divider.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\style;

$params = $this->params;
$element = $this;
$border_width   = $params->get('border_width', 1);
$type           = $params->get('type', '');
$border_style   = $params->get('style', 'solid');
$color          = style::get_color($params->get('color', ''));
$margin         = $params->get('margin', '');
$height         = $params->get('height_divider', '60');

echo '<div class="divider-content'. ($type == 'vertical' ? ' d-flex justify-content-center' : '') .'"></div>';
if ($type == 'vertical') {
    $element->style->child('.divider-content:after')->add_css('content', '""');
    $element->style->child('.divider-content:after')->add_css('height', $height . 'px');
    $element->style->child('.divider-content:after')->add_css('border-left', $border_width. 'px ' . $border_style . ' ' . $color['light']);
    $element->style_dark->child('.divider-content:after')->add_css('border-color', $color['dark']);
} else {
    $element->style->child('.divider-content')->add_css('border-top', $border_width. 'px ' . $border_style . ' ' . $color['light']);
    $element->style_dark->child('.divider-content')->add_css('border-color', $color['dark']);
}

if (!empty($margin)) {
    style::set_spacing_style($element->style->child('.divider-content'), $margin, 'margin');
}
