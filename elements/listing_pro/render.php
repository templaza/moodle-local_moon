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
 * Element output: listing_pro.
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


$params = $this->params;
$element = $this;
$items     = new sub_form($params->get('items', ''));
if (!count($items->get_data())) {
    return false;
}
$document           =   framework::get_document();
$style = new style('#'. $element->id);
$style_dark = new style('#'. $element->id, 'dark');

$title_html_element =   $params->get('title_html_element', 'h3');
$title_font_style   =   $params->get('title_font_style');
if (!empty($title_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-heading', $title_font_style);
}
$item_padding       =   $params->get('item_padding', '');

$meta_font_style    =   $params->get('meta_font_style');
if (!empty($meta_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-meta', $meta_font_style);
}

$meta_position      =   $params->get('meta_position', 'before');

$content_font_style =   $params->get('content_font_style');
if (!empty($content_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-text', $content_font_style);
}

$button_style       =   $params->get('button_style', 'primary');
$button_outline     =   $params->get('button_outline', 0);

$button_size        =   $params->get('button_size', '');
$button_size        =   $button_size ? ' '. $button_size : '';

$button_radius      =   $params->get('border_radius', '');
$button_bd_radius   =   $button_radius ? ' ' . $button_radius : '';

echo '<div class="as-listing-pro as-image-hover-menu">';
foreach ($items->get_data() as $key => $item) {
    $link_target    =   !empty($item->params->get('link_target', '')) ? ' target="'.s($item->params->get('link_target', '')).'"' : '';

    $media          =   '';
    if (!empty($item->params->get('image', ''))) {
        $media      =   ' data-img="'. s($item->params->get('image', '')) .'"';
    }

    echo '<div class="as-listing-pro-item as-image-hover-item"'.$media.'>';
    echo '<div class="row g-5 align-items-center">';
    if (!empty($item->params->get('meta', '')) && $meta_position == 'before') {
        echo '<div class="col-lg-auto col-4"><div class="astroid-meta">' . format_string($item->params->get('meta', '')) . '</div></div>';
    }
    if (!empty($item->params->get('title', ''))) {
        echo '<div class="col-lg-3 col-8'.($meta_position == 'before' ? ' text-lg-center text-end' : '').'"><'.$title_html_element.' class="astroid-heading as-image-hover-text d-inline"><span class="as-image-hover-text-inner">'. format_string($item->params->get('title', '')) . '</span></'.$title_html_element.'></div>';
    }
    if (!empty($item->params->get('meta', '')) && $meta_position == 'after') {
        echo '<div class="astroid-meta col-lg-auto col-4"><div>' . format_string($item->params->get('meta', '')) . '</div></div>';
    }
    if (!empty($item->params->get('description', ''))) {
        echo '<div class="astroid-text col-lg col-12">' . format_text($item->params->get('description', ''), FORMAT_HTML) . '</div>';
    }
    if (!empty($item->params->get('link', '')) && !empty(format_string($item->params->get('link_title', 'View More')))) {
        $button_class   =   $button_style !== 'text' ? 'btn btn-' . (intval($button_outline) ? 'outline-' : '') . $button_style . $button_size. $button_bd_radius : 'as-btn-text text-uppercase text-reset';
        $btn_title      =   $button_style == 'text' ? '<small>'. format_string($item->params->get('link_title', 'View More')) . '</small>' : format_string($item->params->get('link_title', 'View More'));
        echo '<div class="col-auto"><a class="'. $button_class .'" href="'.s($item->params->get('link', '')).'" role="button"'.$link_target.'>' . $btn_title . '</a></div>';
    }
    echo '</div>';
    echo '</div>';
}
echo '</div>';
$document->load_gsap('ScrollTrigger');
$document->load_images_loaded();
$document->load_widget_asset('image_hover_menu', ['image_hover_menu/base.css'], ['image_hover_menu/index.js']);

if (!empty($item_padding)) {
    $padding = \json_decode($item_padding, false);
    foreach ($padding as $device => $props) {
        $style->child('.as-image-hover-item')->add_style(style::spacing_value($props, "padding"), $device);
    }
}
$style->render();
$style_dark->render();
