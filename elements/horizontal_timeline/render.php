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
 * Element output: horizontal_timeline.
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
$grids     = new sub_form($params->get('timeline_items', ''));
if (!count($grids->data)) {
    return false;
}
$document = framework::get_document();
$style = $element->style;
$style_dark = $element->style_dark;
$row_column_cls     =   '';

$card_style         =   $params->get('card_style', 'none');
$card_style         =   $card_style ? ' text-bg-' . $card_style : '';

$card_size          =   $params->get('card_size', '');
$card_size          =   $card_size ? ' card-size-' . $card_size : '';

$card_rounded_size  =   $params->get('card_rounded_size', '3');
$border_radius      =   $params->get('card_border_radius', '');
$bd_radius          =   $border_radius != '' ? ' rounded-' . $border_radius : ' rounded-' . $card_rounded_size;

$media_width_cls    =   '';
$media_position     =   $params->get('media_position', 'right');
if ($media_position == 'right') {
    $media_width_cls.=  'order-2';
} else {
    $media_width_cls.=  'order-0';
}
$responsive_key     =   ['xxl', 'xl', 'lg', 'md', 'sm', 'xs'];
foreach ($responsive_key as $device) {
    $default        =   match ($device) {
        'xxl', 'xl' =>  '',
        'lg', 'md'  =>  6,
        default     =>  12
    };
    $column_media   =   $params->get($device . '_column_media', $default);
    if ($device === 'xs') {
        $media_width_cls.=  $column_media ? ' col-' . $column_media . ($media_position == 'right' && $column_media < 12 ? ' text-end' : '') : '';
    } else {
        $media_width_cls.=  $column_media ? ' col-' . $device . '-' . $column_media . ($media_position == 'right' && $column_media < 12 ? ' text-'.$device.'-end' : '') : '';
    }
}

$icon_size          =   $params->get('icon_size', 60);

$icon_color         =   style::get_color($params->get('icon_color', ''));
$style->child('.astroid-icon')->add_css('color', $icon_color['light']);
$style_dark->child('.astroid-icon')->add_css('color', $icon_color['dark']);

$icon_color_hover   =   style::get_color($params->get('icon_color_hover', ''));
$style->child('.astroid-icon')->hover()->add_css('color', $icon_color_hover['light']);
$style_dark->child('.astroid-icon')->hover()->add_css('color', $icon_color_hover['dark']);

$layout             =   $params->get('layout', 'classic');
$enable_image_cover =   $params->get('enable_image_cover', 0);
$image_fullwidth    =   $enable_image_cover ? 1 : $params->get('image_fullwidth', 1);
$min_height         =   $params->get('min_height', 0);
$overlay_type       =   $params->get('overlay_type', '');
$enable_grid_match  =   $params->get('enable_grid_match', 0);
$vertical_middle    =   $params->get('vertical_middle', 1);

$box_shadow         =   $params->get('card_box_shadow', '');
$box_shadow         =   $box_shadow ? ' ' . $box_shadow : '';
$box_shadow_hover   =   $params->get('card_box_shadow_hover', '');
$box_shadow_hover   =   $box_shadow_hover ? ' ' . $box_shadow_hover : '';

$time_font_style   =   $params->get('time_font_style');
if (!empty($time_font_style)) {
    style::render_typography('#'.$element->id.' .as-htimeline-tab', $time_font_style, null, $element->is_root);
}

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

$meta_heading_margin=   $params->get('meta_heading_margin', '');
$meta_position      =   $params->get('meta_position', 'before');

$content_font_style =   $params->get('content_font_style');
if (!empty($content_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-text', $content_font_style, null, $element->is_root);
}

$button_style       =   $params->get('button_style', 'primary');
$button_outline     =   $params->get('button_outline', 0);

$button_size        =   $params->get('button_size', '');
$button_size        =   $button_size ? ' '. $button_size : '';

$button_radius      =   $params->get('btn_border_radius', '');
$button_bd_radius   =   $button_radius ? ' ' . $button_radius : '';

$image_rounded_size     =   $params->get('image_rounded_size', '3');
$image_border_radius    =   $params->get('image_border_radius', '0');
$image_border_radius    =   $image_border_radius != 'rounded' ? ' rounded-' . $image_border_radius : ' rounded-' . $image_rounded_size;

$hover_effect   = $params->get('hover_effect', '');
$hover_effect   = $hover_effect !== '' ? ' as-effect-' . $hover_effect : '';
$transition     = $params->get('hover_transition', '');
$transition     = $transition !== '' ? ' as-transition-' . $transition : '';

$card_hover_transition     = $params->get('card_hover_transition', '');
$card_hover_transition     = $card_hover_transition !== '' ? ' as-transition-' . $card_hover_transition : '';

$button_margin_top  =   $params->get('button_margin_top', '');

// Timeline specific styles
$date_format          =   $params->get('date_format', 'Y');
if ($date_format == 'custom') {
    $date_format   =   $params->get('date_format_custom', 'l, d F Y');
}
$time_style           =   $params->get('time_style', 'none');
$time_class           =   $time_style === 'none' ? '' : 'badge text-bg-' . $time_style . ' px-4 py-3 ';
$enable_arrows        =   (int) $params->get('enable_arrows', 1);
$time_text_color      =   $params->get('time_text_color', '');
$time_bg_color        =   $params->get('time_bg_color', '');
$default_item         =   max(1, min(count($grids->data), (int) $params->get('default_item', 1))) - 1;
$transition_speed     =   max(0, (int) $params->get('transition_speed', 500));
$nav_html             =   '';
ob_start();
foreach ($grids->get_data() as $key => $grid) {
    $link_target    =   !empty($grid->params->get('link_target', '')) ? ' target="'.s($grid->params->get('link_target', '')).'"' : '';
        $time           =   $grid->params->get('start_date', '');
    if ($time) {
        $time       =   date($date_format, strtotime($time));
    }
    if ($grid->params->get('start_date', '') && $grid->params->get('end_date', '')) {
        $end_date    =   $grid->params->get('end_date', '');
        if ($end_date) {
            $end_date   =   date($date_format, strtotime($end_date));
        }
        $time       .=  ' <i class="fa-solid fa-caret-right"></i> ' . $end_date;
    }
    $nav_label      =   $time !== '' ? $time : htmlspecialchars((string) $grid->params->get('title', ''), ENT_QUOTES, 'UTF-8');
    $nav_html       .=  '<li class="timeline-time" role="presentation"><button type="button" role="tab" id="tab-'. $grid->id .'" aria-controls="timeline-'. $grid->id .'" aria-selected="'.($key === $default_item ? 'true' : 'false').'" tabindex="'.($key === $default_item ? '0' : '-1').'" class="'.$time_class.'as-htimeline-tab'.($key === $default_item ? ' active' : '').'">'.$nav_label.'</button></li>';
    echo '<div id="timeline-'. $grid->id .'" class="as-htimeline-panel" role="tabpanel" tabindex="0" aria-labelledby="tab-'. $grid->id .'"'.($key === $default_item ? '' : ' aria-hidden="true" inert').'>';
    $media          =   '';
    if ($grid->params->get('type', '') == 'image' && $grid->params->get('image', '')) {
        $media      =   '<div class="as-image-cover position-relative overflow-hidden' . $image_border_radius . $hover_effect . $transition . ($media_position == 'bottom' ? ' order-2 ' : '') . '">';
        $media      .=  $layout == 'overlay' ? '<div class="as-image-cover astroid-image-overlay-cover">' : '';
        $media      .=  '<img class="' . ($image_fullwidth ? 'w-100' : '') . ($enable_image_cover || $media_position == 'left' || $media_position == 'right' ? ' object-fit-cover h-100' : '') . ($params->get('card_style', '') == 'none' ? '' : ' card-img-'. $media_position) .'" src="'. ($grid->params->get('image', '')) .'" alt="'.htmlspecialchars((string) $grid->params->get('title', ''), ENT_QUOTES, 'UTF-8').'">';
        $media      .=  $layout == 'overlay' ? '</div>' : '';
        $media      .=  '</div>';
        if ( !empty($grid->params->get('link', '')) ) {
            $media      =   '<a href="'. s($grid->params->get('link', '')) . '"'.$link_target.' class="'.($media_position == 'bottom' ? 'order-2 ' : '').'">'. $media .'</a>';
        }
    } elseif ($grid->params->get('type', '') == 'icon') {
        switch ($grid->params->get('icon_type', '')) {
            case 'fontawesome':
                $media  =   '<i class="astroid-icon '. ($media_position == 'bottom' ? 'order-2 ' : '') .$grid->params->get('fa_icon', '').'"></i>';
                break;
            case 'astroid':
                $media  =   '<i class="astroid-icon '. ($media_position == 'bottom' ? 'order-2 ' : '') .$grid->params->get('as_icon', '').'"></i>';
                $document->load_as_icon();
                break;
            default:
                $media  =   '<i class="astroid-icon '. ($media_position == 'bottom' ? 'order-2 ' : '') .$grid->params->get('custom_icon', '').'"></i>';
                break;
        }
        if ( !empty($grid->params->get('link', '')) && !empty($params->get('enable_icon_link', 0)) ) {
            $media      =   '<a href="'. s($grid->params->get('link', '')) . '"'.$link_target.' class="'.($media_position == 'bottom' ? 'order-2 ' : '').'">'. $media .'</a>';
        }
    }

    echo '<div id="grid-'. $grid->id .'" class="astroid-grid">';
    echo '<div class="as-grid"><div class="card' . $card_style . $box_shadow . $box_shadow_hover .$bd_radius . $card_hover_transition . ($enable_grid_match ? ' h-100' : '') . '">';
    if ($media_position == 'left' || $media_position == 'right') {
        echo '<div class="row g-0'.($vertical_middle ? ' align-items-center' : '').'">';
        echo '<div class="'.$media_width_cls.'">';
    }
    if ($media_position != 'inside') {
        echo $media;
    }
    if ($media_position == 'left' || $media_position == 'right') {
        echo '</div>';
        echo '<div class="col order-1">';
    }

    echo '<div class="' . ($layout == 'overlay' && $enable_image_cover ? 'card-img-overlay as-light' : 'order-1 card-body' ) . $card_size . '">'; // Start Card-Body

    if ($media_position == 'inside') {
        echo $media;
    }
    if (!empty($grid->params->get('meta', '')) && $meta_position == 'before') {
        echo '<div class="astroid-meta">' . format_string($grid->params->get('meta', '')) . '</div>';
    }
    $title = format_string($grid->params->get('title', ''));
    if (!empty($title)) {
        $enable_animation = (int) $grid->params->get('enable_animation', 0);

        if ($enable_animation && is_numeric($title)) {
            $document->load_animation_counter();

            $target = (int) $title;
            $animation_duration = (float) $grid->params->get('animation_duration', 3);

            $counterHtml = '<span data-as-animation-counter="' . $target . '" data-as-animation-duration="' . htmlspecialchars((string) $animation_duration, ENT_QUOTES, 'UTF-8') . '">0</span>';

            $prefix = $grid->params->get('prefix', '');
            if ($prefix !== '') {
                $prefix = htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8');
                $prefix_position = $grid->params->get('prefix_position', 'after');
                $counterHtml = $prefix_position === 'before' ? ($prefix . $counterHtml) : ($counterHtml . $prefix);
            }

            $title = $counterHtml;
        }

        echo '<'.$title_html_element.' class="astroid-heading">'. $title . '</'.$title_html_element.'>';
    }
    if (!empty($grid->params->get('meta', '')) && $meta_position == 'after') {
        echo '<div class="astroid-meta">' . format_string($grid->params->get('meta', '')) . '</div>';
    }
    if (!empty($grid->params->get('description', ''))) {
        echo '<div class="astroid-text">' . format_text($grid->params->get('description', ''), FORMAT_HTML) . '</div>';
    }
    if (!empty($grid->params->get('link', '')) && !empty(format_string($grid->params->get('link_title', '')))) {
        $button_class   =   $button_style !== 'text' ? 'btn btn-' . (intval($button_outline) ? 'outline-' : '') . $button_style . $button_size. $button_bd_radius : 'as-btn-text text-uppercase text-reset';
        $btn_title      =   $button_style == 'text' ? '<small>'. format_string($grid->params->get('link_title', '')) . '</small>' : format_string($grid->params->get('link_title', ''));
        echo '<a class="d-block '. $button_class . (!empty($button_margin_top) ? ' mt-' . $button_margin_top : '') .'" href="'.s($grid->params->get('link', '')).'" role="button"'.$link_target.'>' . $btn_title . '</a>';
    }

    echo '</div>'; // End Card-Body

    if ($media_position == 'left' || $media_position == 'right') {
        echo '</div>';
        echo '</div>';
    }

    echo '</div></div>';
    echo '</div>'; // End Column
    echo '</div>'; // End Panel

    if ($grid->params->get('enable_background_image', 0)) {
        $image = $grid->params->get('background_image', '');
        if (!empty($image)) {
            $element->style->child('#grid-' . $grid->id)->child('.card')->add_css('background-image', 'url(' . $image . ')');
            $element->style->child('#grid-' . $grid->id)->child('.card')->add_css('background-repeat', $grid->params->get('background_repeat', ''));
            $element->style->child('#grid-' . $grid->id)->child('.card')->add_css('background-size', $grid->params->get('background_size', ''));
            $element->style->child('#grid-' . $grid->id)->child('.card')->add_css('background-attachment', $grid->params->get('background_attchment', ''));
            $element->style->child('#grid-' . $grid->id)->child('.card')->add_css('background-position', $grid->params->get('background_position', ''));
        }
    }
}
$panels_html = ob_get_clean();
echo '<div class="as-htimeline" data-default="'.$default_item.'">';
echo '<div class="as-htimeline-nav"><ul class="as-htimeline-list" role="tablist">'.$nav_html.'</ul></div>';
echo '<div class="as-htimeline-body">';
if ($enable_arrows) {
    echo '<button type="button" class="as-htimeline-arrow as-htimeline-prev" aria-label="'.get_string('previous').'"'.($default_item === 0 ? ' disabled' : '').'><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>';
}
echo '<div class="as-htimeline-viewport"><div class="as-htimeline-track" style="--as-htimeline-speed:'.$transition_speed.'ms;--as-htimeline-index:'.$default_item.'">'.$panels_html.'</div></div>';
if ($enable_arrows) {
    echo '<button type="button" class="as-htimeline-arrow as-htimeline-next" aria-label="'.get_string('next').'"'.($default_item === count($grids->data) - 1 ? ' disabled' : '').'><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>';
}
echo '</div>';
echo '</div>';
$dot_color = style::get_color($params->get('dot_color', ''));
$style->child('.as-htimeline')->add_css('--as-htimeline-accent', $dot_color['light']);
$style_dark->child('.as-htimeline')->add_css('--as-htimeline-accent', $dot_color['dark']);
$document->load_widget_asset('horizontal_timeline', ['horizontal_timeline/base.css'], ['horizontal_timeline/index.js']);
$style->child('.astroid-icon')->add_css('font-size', $icon_size.'px');
if ($time_style == 'custom') {
    $time_text_color    =   style::get_color($time_text_color);
    $style->child('.as-htimeline-tab')->add_css('color', $time_text_color['light']);
    $style_dark->child('.as-htimeline-tab')->add_css('color', $time_text_color['dark']);

    $time_bg_color      =   style::get_color($time_bg_color);
    $style->child('.as-htimeline-tab')->add_css('background-color', $time_bg_color['light']);
    $style_dark->child('.as-htimeline-tab')->add_css('background-color', $time_bg_color['dark']);
}
if ($params->get('card_size', '') == 'custom') {
    $card_padding   =   $params->get('card_padding', '');
    if (!empty($card_padding)) {
        style::set_spacing_style($element->style->child('.card-size-custom'), $card_padding);
    }
}
if (!empty($title_heading_margin)) {
    style::set_spacing_style($element->style->child('.astroid-heading'), $title_heading_margin, 'margin');
}
if (!empty($meta_heading_margin)) {
    style::set_spacing_style($element->style->child('.astroid-meta'), $meta_heading_margin, 'margin');
}
if ($enable_image_cover) {
    $style->child('.as-image-cover')->add_css('height', $min_height . 'px');
}
if ($params->get('card_style', '') == 'custom') {
    $text_color     =   style::get_color($params->get('text_color', ''));
    $style->child('.as-grid > .card')->add_css('color', $text_color['light']);
    $style_dark->child('.as-grid > .card')->add_css('color', $text_color['dark']);

    $bg_color       =   style::get_color($params->get('bg_color', ''));
    $style->child('.as-grid > .card')->add_css('background-color', $bg_color['light']);
    $style_dark->child('.as-grid > .card')->add_css('background-color', $bg_color['dark']);

    $card_border    =   json_decode($params->get('card_border', ''), true);
    if (!empty($card_border)) {
        style::add_border_style('#'. $element->id . ' .as-grid > .card', $card_border, 'global', $element->is_root);
    }
}
switch ($overlay_type) {
    case 'color':
        $overlay_color      =   style::get_color($params->get('overlay_color', ''));
        $style->child('.astroid-image-overlay-cover:after')->add_css('background-color', $overlay_color['light']);
        $style_dark->child('.astroid-image-overlay-cover:after')->add_css('background-color', $overlay_color['dark']);
        break;
    case 'gradient':
        $overlay_gradient   =   $params->get('overlay_gradient', '');
        if (!empty($overlay_gradient)) {
            $style->child('.astroid-image-overlay-cover:after')->add_css('background-image', style::get_gradient_value($overlay_gradient));
        }
        break;
}
