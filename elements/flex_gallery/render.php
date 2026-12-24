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
 * Element output: flex_gallery.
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
use local_moon\library\helper\utilities;


$params = $this->params;
$element = $this;
$items     = new sub_form($params->get('items', ''));
if (!count($items->get_data())) {
    return false;
}

$document = framework::get_document();

$style = $element->style;
$style_dark = $element->style_dark;

$gallerytype                            =   $params->get('flex_grid_gallery_type','vertical_masonry');
$flex_grid_style                        =   $params->get('flex_grid_style','1');
$flex_grid_width                        =   $params->get('flex_grid_width','300');
$flex_grid_height                       =   $params->get('flex_grid_height','300');
$flex_vertical_masonry_gallery_height   =   $params->get('flex_vertical_masonry_gallery_height','2000');
$flex_vertical_masonry_min_columns      =   $params->get('flex_vertical_masonry_min_columns','3');
$flex_horizontal_masonry_grid_height    =   $params->get('flex_horizontal_masonry_grid_height','250');
$flex_grid_gallery_hover_effect         =   $params->get('flex_grid_gallery_hover_effect','default');

$slide_rounded_size =   $params->get('slide_rounded_size', '3');
$border_radius      =   $params->get('slide_border_radius', '');
$bd_radius          =   $border_radius != '' ? ' rounded-' . $border_radius : ' rounded-' . $slide_rounded_size;

$overlay_text_color =   $params->get('overlay_text_color', '');
$overlay_text_color =   $overlay_text_color !== '' ? ' ' . $overlay_text_color : '';
$min_height         =   $params->get('min_height', '');
$slider_height      =   $params->get('slider_height', '');
$overlay_position   =   $params->get('overlay_position', 'justify-content-start align-items-end');
$overlay_position   =   $overlay_position !== '' ? ' ' . $overlay_position : '';
$image_effect       =   $params->get('image_effect', '');

$box_shadow         =   $params->get('box_shadow', '');
$box_shadow         =   $box_shadow ? ' ' . $box_shadow : '';
$box_shadow_hover   =   $params->get('box_shadow_hover', '');
$box_shadow_hover   =   $box_shadow_hover ? ' ' . $box_shadow_hover : '';

$title_html_element =   $params->get('title_html_element', 'h3');
$title_font_style   =   $params->get('title_font_style');
if (!empty($title_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-heading', $title_font_style, null, $element->is_root);
}
$title_heading_margin=  $params->get('title_heading_margin', '');

$meta_font_style    =   $params->get('meta_font_style');
if (!empty($meta_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-meta', $meta_font_style, null, $element->is_root);
}
$meta_position      =   $params->get('meta_position', 'before');
$meta_heading_margin=   $params->get('meta_heading_margin', '');

$content_font_style =   $params->get('content_font_style');
if (!empty($content_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-text', $content_font_style, null, $element->is_root);
}

$show_button        =   $params->get('show_button', 1);
$button_size        =   $params->get('button_size', '');
$button_size        =   $button_size ? ' '. $button_size : '';

$btn_radius         =   $params->get('btn_border_radius', '');
$btn_radius         =   $btn_radius ? ' '. $btn_radius : '';

$btn_margin_top     =   $params->get('btn_margin_top', 4);
$btn_margin_top     =   $btn_margin_top ? ' mt-' . $btn_margin_top : '';

echo '<div id="tz-flex-grid-'.$element->id.'" class="tz-flex-grid">';
echo '<div class="tz-flex-items '.$gallerytype.'">';
foreach ($items->get_data() as $key => $item) {
    $cls_bg_overlay    =   $params->get('show_lightbox', 1) || !empty($item->params->get('meta')) || !empty($item->params->get('title')) || !empty($item->params->get('description')) || ($show_button && !empty($item->params->get('link'))) ? ' bg-dark bg-gradient bg-opacity-75' : '';
    echo '<div class="tz-flex-item'.$bd_radius.'">';
    echo '<div class="tz-flex-grid-media object-fit-cover w-100 h-100"><img src="'. (s($item->params->get('image'))) .'" class="object-fit-cover w-100 h-100" alt="'.s($item->params->get('title')).'"></div>';
    echo '<div class="tz-flex-grid-content d-flex card-img-overlay'.$overlay_position.$cls_bg_overlay.'">';
    if ($params->get('show_lightbox', 1)) {
        echo '<a href="'. (s($item->params->get('image'))) .'" data-moon-lightbox="astroid-'.$element->id.'" class="tz-flex-lightbox p-5 position-absolute top-0 start-0 bottom-0 end-0 text-end text-light"><i class="as-icon as-icon-plus fa-xl"></i></a>';
    }
    echo '<div class="astroid-text-container z-1 overlay-inner'.(empty($item->params->get('link')) ? ' pe-none' : '').'">';
    if (!empty($item->params->get('meta')) && $meta_position == 'before') {
        echo '<div class="astroid-meta">' . format_string($item->params->get('meta')) . '</div>';
    }
    if (!empty($item->params->get('title'))) {
        echo '<'.$title_html_element.' class="astroid-heading as-light">'. (!empty($item->params->get('link')) ? '<a href="' . s($item->params->get('link')) . '">' : '') . format_string($item->params->get('title')) . (!empty($item->params->get('link')) ? '</a>' : '') . '</'.$title_html_element.'>';
    }
    if (!empty($item->params->get('meta')) && $meta_position == 'after') {
        echo '<div class="astroid-meta">' . format_string($item->params->get('meta')) . '</div>';
    }
    if (!empty($item->params->get('description'))) {
        echo '<div class="astroid-text">' . format_text($item->params->get('description'), FORMAT_HTML) . '</div>';
    }
    $target = !empty($item->params->get('link_target')) ? ' target="'.s($item->params->get('link_target')).'"' : '';
    if ($show_button && !empty($item->params->get('link'))) {
        echo '<div class="astroid-button'.$btn_margin_top.'"><a class="btn btn-' .(intval($params->get('button_outline', 0)) ? 'outline-' : ''). $params->get('button_style', 'primary') . $button_size . $btn_radius . '" href="' . s($item->params->get('link')) . '"'.$target.'>' . format_string($item->params->get('link_title')) . '</a></div>';
    }
    echo '</div>'; // astroid-text-container
    echo '</div>'; // tz-flex-grid-content
    echo '</div>'; // tz-flex-item
}
echo '</div>'; // tz-flex-items
echo '</div>'; // tz-flex-grid
$document->load_widget_asset('flex_gallery', ['flex_gallery/style.css'], ['flex_gallery/script.js']);

if ($params -> get('show_lightbox', 1)){
    $document->load_fancy_box();
    $document->load_as_icon();
    $document->add_script_declaration('MoonLightbox.bind(\'[data-moon-lightbox="astroid-'.$element->id.'"]\');');
}

switch ($gallerytype) {
    case 'vertical_masonry':
        $style  =   '#tz-flex-grid-'.$element -> id.' > .vertical_masonry {max-height:100%;}';
        $document->add_style_declaration($style);
        $flex_vertical_masonry_gallery_height = utilities::is_json_string($flex_vertical_masonry_gallery_height) ? \json_decode($flex_vertical_masonry_gallery_height, true) : ['global' => $flex_vertical_masonry_gallery_height];
        foreach (style::$_devices as $device) {
            if (!empty($flex_vertical_masonry_gallery_height[$device])) {
                $style  =   '#tz-flex-grid-'.$element -> id.' > .vertical_masonry {max-height:'.$flex_vertical_masonry_gallery_height[$device].'px;}';
                $document->add_style_declaration($style, $device);
            }
        }
        $style = '';
        for ($i = 0; $i<count($items->get_data()); $i++) {
            $style      .=   '#tz-flex-grid-'.$element -> id.' > .vertical_masonry > div:nth-child('.($i+1).') {height: '.(rand(300,600)).'px;}';
        }
        $document->add_style_declaration($style);
        $document->add_script_declaration('
                tz_flex_grid.verticle_masonry('.$flex_vertical_masonry_min_columns.', "tz-flex-grid-'.$element -> id.'");
      ');
        break;

    case 'horizontal_masonry':
        $style  =   '#tz-flex-grid-'.$element -> id.' > .horizontal_masonry .tz-flex-item {height:'.$flex_horizontal_masonry_grid_height.'px;}';
        $style  .=   '@media (max-width: 767px) {#tz-flex-grid-'.$element -> id.' > .horizontal_masonry > div {max-width:100%; width: 320px !important;}}';
        for ($i = 0; $i<count($items->get_data()); $i++) {
            $style      .=   '#tz-flex-grid-'.$element -> id.' > .horizontal_masonry > div:nth-child('.($i+1).') {width: '.(rand(intval($flex_horizontal_masonry_grid_height/1.2),intval($flex_horizontal_masonry_grid_height*1.8))).'px;}';
        }
        $document->add_style_declaration($style);
        break;

    case 'grid':
        $flex_grid_width = utilities::is_json_string($flex_grid_width) ? \json_decode($flex_grid_width, true) : ['global' => $flex_grid_width];
        $flex_grid_height = utilities::is_json_string($flex_grid_height) ? \json_decode($flex_grid_height, true) : ['global' => $flex_grid_height];
        $js_grid_width = [];
        $last_width = 300;
        // From the widest screen down: a device without its own width takes that of the next wider one.
        foreach (array_reverse(style::$_devices) as $device) {
            if (!empty($flex_grid_width[$device])) {
                $style  =   '#tz-flex-grid-'.$element -> id.' > .grid {grid-template-columns: repeat(auto-fill, minmax('.$flex_grid_width[$device].'px, 1fr));}';
                $document->add_style_declaration($style, $device);
                $js_grid_width[] = '"'.$device.'" : "' . $flex_grid_width[$device] . '"';
                $last_width = $flex_grid_width[$device];
            } else {
                $js_grid_width[] = '"'.$device.'" : "' . $last_width . '"';
            }
            if (!empty($flex_grid_height[$device])) {
                $style  =   '#tz-flex-grid-'.$element -> id.' > .grid {grid-auto-rows: minmax('.$flex_grid_height[$device].'px, '.round($flex_grid_height[$device]*1.2).'px);}';
                $document->add_style_declaration($style, $device);
            }
        }

        if ($flex_grid_style > 1) {
            // The braces keep the constants of several galleries on one page apart.
            $document->add_script_declaration('{
                const widths = {' . implode(',', $js_grid_width) . '};
                const arrange = () => tz_flex_grid.grid_style_' . $flex_grid_style . '("tz-flex-grid-' . $element->id . '", widths);
                arrange();
                window.addEventListener("resize", arrange);
            }');
        }
        break;
}
if (!empty($title_heading_margin)) {
    style::set_spacing_style($element->style->child('.astroid-heading'), $title_heading_margin, 'margin');
}
if (!empty($meta_heading_margin)) {
    style::set_spacing_style($element->style->child('.astroid-meta'), $meta_heading_margin, 'margin');
}
