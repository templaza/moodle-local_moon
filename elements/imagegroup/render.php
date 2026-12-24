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
 * Element output: imagegroup.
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
$images     = new sub_form($params->get('images', ''));
if (!count($images->get_data())) {
    return false;
}

$enable_slider      =   $params->get('enable_slider', 0);
$use_masonry        =   $params->get('use_masonry', 0);
$use_lightbox       =   $params->get('use_lightbox', 0);
$enable_image_cover =   $params->get('enable_image_cover', 0);
$min_height         =   $params->get('min_height', 500);
$height             =   $params->get('height', '');
$slider_autoplay    =   $params->get('slider_autoplay', 0);
$slider_nav         =   $params->get('slider_nav', 1);
$slider_dotnav      =   $params->get('slider_dotnav', 0);
$interval           =   $params->get('interval', 3);
$slide_settings     =   array();
$slide_responsive   =   array();

$enable_column_alignment    =   $params->get('enable_column_alignment', 0);
$column_alignment           =   $params->get('column_alignment', '');
$text_alignment             =   $params->get('text_alignment', '');

$row_column_cls     =   'row';

if ($enable_column_alignment) {
    $row_column_cls .=  ' ' . $column_alignment;
}

if ($text_alignment) {
    $row_column_cls .=  ' justify-content-' . $text_alignment;
}

if ($use_masonry && !$enable_slider) {
    $row_column_cls .=  ' as-masonry as-loading';
}
$wrapper_cls        =   '';
$xxl_column         =   $params->get('xxl_column', '');
if ($xxl_column) {
    $slide_settings[]=  'slidesToShow: ' . $xxl_column;
    $row_column_cls .=  ' row-cols-xxl-' . $xxl_column;
}

$xl_column          =   $params->get('xl_column', '');
if ($xl_column) {
    $row_column_cls .=  ' row-cols-xl-' . $xl_column;
    if (!count($slide_settings)) {
        $slide_settings[]       =  'slidesToShow: ' . $xl_column;
    } else {
        $slide_responsive[]     =   '{breakpoint: 1400,settings: {slidesToShow: ' . $xl_column.'}}';
    }
}

$lg_column          =   $params->get('lg_column', 3);
if ($lg_column) {
    $row_column_cls .=  ' row-cols-lg-' . $lg_column;
    if (!count($slide_settings)) {
        $slide_settings[]       =  'slidesToShow: ' . $lg_column;
    } else {
        $slide_responsive[]     =   '{breakpoint: 1200,settings: {slidesToShow: ' . $lg_column.'}}';
    }
}

$md_column          =   $params->get('md_column', 1);
if ($md_column) {
    $row_column_cls .=  ' row-cols-md-' . $md_column;
    if (!count($slide_settings)) {
        $slide_settings[]       =  'slidesToShow: ' . $md_column;
    } else {
        $slide_responsive[]     =   '{breakpoint: 992,settings: {slidesToShow: ' . $md_column.'}}';
    }
}

$sm_column          =   $params->get('sm_column', 1);
if ($sm_column) {
    $row_column_cls .=  ' row-cols-sm-' . $sm_column;
    if (!count($slide_settings)) {
        $slide_settings[]       =  'slidesToShow: ' . $sm_column;
    } else {
        $slide_responsive[]     =   '{breakpoint: 768,settings: {slidesToShow: ' . $sm_column.'}}';
    }
}

$xs_column          =   $params->get('xs_column', 1);
if ($xs_column) {
    $row_column_cls .=  ' row-cols-' . $xs_column;
    if (!count($slide_settings)) {
        $slide_settings[]       =  'slidesToShow: ' . $xs_column;
    } else {
        $slide_responsive[]     =   '{breakpoint: 576,settings: {slidesToShow: ' . $xs_column.'}}';
    }
}

if ($slider_autoplay) {
    $slide_settings[]       =   'autoplay: true';
    $slide_settings[]       =   'autoplaySpeed: '. ($interval * 1000);
}

if ($slider_dotnav) {
    $slide_settings[]       =   'dots: true';
}

if (!$slider_nav) {
    $slide_settings[]       =   'arrows: false';
}

if (count($slide_responsive)) {
    $slide_settings[]       =   'responsive: ['.implode(',', $slide_responsive).']';
}
$gutter_cls         =   '';
$responsive_key     =   ['xxl', 'xl', 'lg', 'md', 'sm', 'xs'];
foreach ($responsive_key as $key) {
    if ($key !== 'xs') {
        $row_gutter         =   $params->get('row_gutter_'.$key, '');
        $column_gutter      =   $params->get('column_gutter_'. $key, '');
        if ($row_gutter) {
            $gutter_cls     .=  ' gy-' . $key . '-' . $row_gutter;
        }
        if ($column_gutter) {
            $gutter_cls     .=  ' gx-' . $key . '-' . $column_gutter;
            $wrapper_cls    .=  ' px-' . $key . '-' . $column_gutter;
        }
    } else {
        $row_gutter         =   $params->get('row_gutter', 3);
        $column_gutter      =   $params->get('column_gutter', 3);
        $gutter_cls         .=  ' gy-' . $row_gutter;
        $gutter_cls         .=  ' gx-' . $column_gutter;
        $wrapper_cls        .=  ' px-' . $column_gutter;
    }
}

$rounded_size       =   $params->get('rounded_size', '3');
$border_radius      =   $params->get('img_border_radius', '');
if ($border_radius == 'rounded') {
    $border_radius  = ' ' . $border_radius . '-' . $rounded_size;
} else {
    $border_radius  = $border_radius !== '' ? ' ' . $border_radius : '';
}
$box_shadow     = $params->get('box_shadow', '');
$box_shadow     = $box_shadow !== '' ? ' ' . $box_shadow : '';
$hover_effect   = $params->get('hover_effect', '');
$hover_effect_cls   = $hover_effect !== '' ? ' as-effect-' . $hover_effect : ' astroid-image-overlay-cover';
$transition     = $params->get('hover_transition', '');
$transition     = $transition !== '' ? ' as-transition-' . $transition : '';

$text_color_mode    =   $params->get('text_color_mode', '');
$text_color_mode    =   $text_color_mode !== '' ? ' ' . $text_color_mode : '';

$display_title      =   $params->get('display_title', 0);
$title_html_element =   $params->get('title_html_element', 'h3');
$title_font_style   =   $params->get('title_font_style');
if (!empty($display_title) && !empty($title_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-heading', $title_font_style, null, $element->is_root);
}

$overlay_type       =   $params->get('overlay_type', '');
echo '<div class="image-group-wrapper' . ($enable_slider ? ' position-relative' : $wrapper_cls) . '">';
if ($enable_slider) {
    echo '<div class="swiper overflow-hidden' . $text_color_mode . '"><div class="swiper-wrapper">';
} else {
    echo '<div class="' . $row_column_cls . $gutter_cls . $text_color_mode . '">';
}
foreach ($images->get_data() as $image) {
    if (!empty($image->params->get('image'))) {
        echo '<div' . ($enable_slider ? ' class="swiper-slide"' : '') . '>';
        if ($image->params->get('use_link')) {
            echo '<a href="'.s($image->params->get('link')).'" title="'.s($image->params->get('title')).'">';
        } elseif ($use_lightbox) {
            echo '<a href="'. (s($image->params->get('image'))).'" data-moon-lightbox="astroid-'.$element->id.'">';
        }
        echo '<div class="as-image-group-item position-relative overflow-hidden' . ($enable_image_cover ? ' as-image-cover' : '') . $border_radius . $box_shadow . $hover_effect_cls . $transition . '">';
        echo '<img src="'. (s($image->params->get('image'))).'" alt="'.s($image->params->get('title')).'" class="d-inline-block'.($enable_image_cover ? ' object-fit-cover w-100 h-100' : '').'">';
        echo !empty($display_title) && !empty($image->params->get('title')) ? '<'.$title_html_element.' class="astroid-heading position-absolute bottom-0 w-100 p-5 m-0 pe-none">'. format_string($image->params->get('title')) .'</'.$title_html_element.'>' : '';
        echo '</div>';
        if ($image->params->get('use_link') || $use_lightbox) {
            echo '</a>';
        }
        echo '</div>';
    }
}
echo '</div>';
if ($enable_slider) {
    echo '</div>';
    if ($slider_dotnav) {
        echo '<div class="swiper-pagination position-relative mt-3"></div>';
    }
    if ($slider_nav) {
        echo '<div class="swiper-button-prev"></div><div class="swiper-button-next"></div>';
    }
}
echo '</div>';
$document = framework::get_document();

if ($use_lightbox) {
    $document->load_fancy_box();
    $document->add_script_declaration('MoonLightbox.bind(\'[data-moon-lightbox="astroid-'.$element->id.'"]\');');
}
if ($enable_slider) {
    // Swiper replaces Astroid's jQuery Slick carousel (Moodle has no global jQuery).
    $breakpoints = [];
    foreach (['sm' => 576, 'md' => 768, 'lg' => 992, 'xl' => 1200, 'xxl' => 1400] as $key => $width) {
        $columns = (int) $params->get($key . '_column', $key === 'lg' ? 3 : ($key === 'xl' || $key === 'xxl' ? 0 : 1));
        if ($columns) {
            $breakpoints[$width] = ['slidesPerView' => $columns];
        }
    }
    $swiper = [
        'slidesPerView' => max(1, (int) $xs_column),
        'spaceBetween' => 24,
        'breakpoints' => (object) $breakpoints,
    ];
    if ($slider_autoplay) {
        $swiper['autoplay'] = ['delay' => (int) $interval * 1000];
    }
    if ($slider_dotnav) {
        $swiper['pagination'] = ['el' => '#' . $element->id . ' .swiper-pagination', 'clickable' => true];
    }
    if ($slider_nav) {
        $swiper['navigation'] = ['nextEl' => '#' . $element->id . ' .swiper-button-next',
            'prevEl' => '#' . $element->id . ' .swiper-button-prev'];
    }
    $config = json_encode($swiper);
    $document->load_swiper('#' . $element->id . ' .swiper', substr($config, 1, -1));
} elseif ($use_masonry) {
    $document->load_masonry('#'. $element->id .' .as-masonry');
}

if ($enable_image_cover) {
    if (!empty($height)) {
        $element->style->child('.as-image-cover')->add_css('min-height', $min_height . 'px');
        $element->style->child('.as-image-cover')->add_css('height', $height);
    } else {
        $element->style->child('.as-image-cover')->add_css('height', $min_height . 'px');
    }
}

if ($hover_effect == '') {
    switch ($overlay_type) {
        case 'color':
            $overlay_color      =   style::get_color($params->get('overlay_color', ''));
            $element->style->child('.astroid-image-overlay-cover:after')->add_css('background-color', $overlay_color['light']);
            $element->style_dark->child('.astroid-image-overlay-cover:after')->add_css('background-color', $overlay_color['dark']);
            break;
        case 'gradient':
            $overlay_gradient   =   $params->get('overlay_gradient', '');
            if (!empty($overlay_gradient)) {
                $element->style->child('.astroid-image-overlay-cover:after')->add_css('background-image', style::get_gradient_value($overlay_gradient));
            }
            break;
    }
}
