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
 * Element output: navigation.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\style;
use local_moon\library\helper\sub_form;


$params = $this->params;
$element = $this;
$menu_items     = new sub_form($params->get('menu_items', ''));
if (!count($menu_items->get_data())) {
    return false;
}
$font_style     = $params->get('font_style', null);
$item_margin    = $params->get('item_margin', '');
$item_padding   = $params->get('item_padding', '');
$list_style     = $params->get('list_style', '');
$list_style     = $list_style !== '' ? ' ' . $list_style : '';
$text_alignment             =   $params->get('text_alignment','');
$text_alignment_breakpoint  =   $params->get('text_alignment_breakpoint','');
$text_alignment_fallback    =   $params->get('text_alignment_fallback','');

$alignment                  =   '';
if ($text_alignment) {
    $alignment              =   ' justify-content' . ($text_alignment_breakpoint ? '-' . $text_alignment_breakpoint : '') . '-' . $text_alignment . ($text_alignment_fallback ? ' justify-content-' . $text_alignment_fallback : '');
}
$color          = style::get_color($params->get('color', ''));
$color_hover    = style::get_color($params->get('color_hover', ''));
$color_active   = style::get_color($params->get('color_active', ''));
$bgcolor        = style::get_color($params->get('bgcolor', ''));
$bgcolor_hover  = style::get_color($params->get('bgcolor_hover', ''));
$bgcolor_active = style::get_color($params->get('bgcolor_active', ''));

$nav_column_cls        =   'as-nav-'. (empty($list_style) ? 'bar' : 'list');
$xxl_column             =   $params->get('nav_column_xxl', '');
$nav_column_cls        .=  $xxl_column ? ' as-column-xxl-' . $xxl_column : '';
$xl_column              =   $params->get('nav_column_xl', '');
$nav_column_cls        .=  $xl_column ? ' as-column-xl-' . $xl_column : '';
$lg_column              =   $params->get('nav_column_lg', '');
$nav_column_cls        .=  $lg_column ? ' as-column-lg-' . $lg_column : '';
$md_column              =   $params->get('nav_column_md', '');
$nav_column_cls        .=  $md_column ? ' as-column-md-' . $md_column : '';
$sm_column              =   $params->get('nav_column_sm', '');
$nav_column_cls        .=  $sm_column ? ' as-column-sm-' . $sm_column : '';
$xs_column              =   $params->get('nav_column_xs', '');
$nav_column_cls        .=  $xs_column ? ' as-column-' . $xs_column : '';
echo '<nav id="'.$element->id.'-nav" class="'.$nav_column_cls.'" aria-label="'.s($params->get('title', '')).'">';
echo '<ul class="nav' . $alignment . $list_style . '">';
foreach ($menu_items->get_data() as $item) {
    $target         =   $item->params->get('target') ? ' target="'.s($item->params->get('target')).'"' : '';
    $show_title     =   $item->params->get('show_title', 0) ? ' title="'.s($item->params->get('title', '')).'"' : '';
    $active         =   $item->params->get('active', 0) ? ' active' : '';
    $rel            =   $item->params->get('rel', '') ? ' rel="'.s($item->params->get('rel', '')).'"' : '';
    $icon           =   $item->params->get('icon', '') ? '<i class="me-2 '.$item->params->get('icon', '').'"></i>' : '';
    echo '<li class="nav-item"><a id="item-'.$item->id.'"  class="nav-link'.$active.'" href="' .s($item->params->get('link', '')). '"'. $show_title . $target . $rel . '>'.$icon.format_string($item->params->get('title', '')).'</a></li>';
}
echo '</ul>';
echo '</nav>';

// Set styles for widget
$style = $element->style;
$style_dark = $element->style_dark;

// Font style
if (!empty($font_style)) {
    style::render_typography('#'.$element->id.' .nav-link', $font_style, null, $element->is_root);
}
// Color style
$style->child('.nav-link')->add_css('color', $color['light']);
$style_dark->child('.nav-link')->add_css('color', $color['dark']);
$style->child('.nav-link')->hover()->add_css('color', $color_hover['light']);
$style_dark->child('.nav-link')->hover()->add_css('color', $color_hover['dark']);
$style->child('.nav-link')->active('.active')->add_css('color', $color_active['light']);
$style_dark->child('.nav-link')->active('.active')->add_css('color', $color_active['dark']);

// Background color style
$style->child('.nav-link')->add_css('background-color', $bgcolor['light']);
$style_dark->child('.nav-link')->add_css('background-color', $bgcolor['dark']);
$style->child('.nav-link')->hover()->add_css('background-color', $bgcolor_hover['light']);
$style_dark->child('.nav-link')->hover()->add_css('background-color', $bgcolor_hover['dark']);
$style->child('.nav-link')->active('.active')->add_css('background-color', $bgcolor_active['light']);
$style_dark->child('.nav-link')->active('.active')->add_css('background-color', $bgcolor_active['dark']);

// Item Margin
if (!empty($item_margin)) {
    style::set_spacing_style($element->style->child('.nav-link'), $item_margin, 'margin');
}
// Item Padding
if (!empty($item_padding)) {
    style::set_spacing_style($element->style->child('.nav-link'), $item_padding);
}
