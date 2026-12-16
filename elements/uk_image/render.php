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
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;
use local_moon\library\framework;
use local_moon\library\helper\style;

$document = framework::get_document();

$params         = $this->params;
$element = $this;
$style = $element->style;
$title          = $params->get('title', '');
$image          = $params->get('image', '');
$image_dark     = $params->get('image_dark', '');
$figure_caption = $params->get('figure_caption', '');
$use_link       = $params->get('use_link', 0);
$link           = $params->get('link', '');
$target         = $params->get('target', '');
$target         = $target !== '' ? ' target="'.$target.'"' : '';

$shape          = $params->get('img_mask', '');

$border_radius      =   $params->get('img_border_radius', '');
$rounded_size       =   $params->get('image_rounded_size', '3');
$enable_rotate  = $params->get('enable_rotate', '');
$img_border_radius='';
if ($border_radius == 'rounded') {
    $border_radius  =   ' ' . $border_radius . '-' . $rounded_size;
} elseif($border_radius =='custom') {
    $image_radius=  $params->get('image_radius', '');
    if (!empty($image_radius)) {
        if($enable_rotate){
            style::set_spacing_style($element->style->child('.as-image'), $image_radius, 'radius');
        }else{
            style::set_spacing_style($element->style->child('.moon-image-element'), $image_radius, 'radius');
        }
    }
} else{
    $border_radius  =   $border_radius !== '' ? ' ' . $border_radius : '';
    }

if($enable_rotate){
    $img_border_radius = $border_radius;
    $border_radius = '';
}

$image_height      =   $params->get('image_height', '');
$image_width      =   $params->get('image_width', '');

$image_height_data = json_decode($image_height, true);
$image_width_data = json_decode($image_width, true);
if($enable_rotate){
    if (json_last_error() === JSON_ERROR_NONE && is_array($image_width_data)) {
        $style->child('.as-image')->add_responsive_css('width', $image_width_data, $image_width_data['postfix']);
    }
    if (json_last_error() === JSON_ERROR_NONE && is_array($image_height_data)) {
        $style->child('.as-image')->add_responsive_css('height', $image_height_data, $image_height_data['postfix']);
    }
}else{
    if (json_last_error() === JSON_ERROR_NONE && is_array($image_width_data)) {
        $style->child('.moon-image-element')->add_responsive_css('width', $image_width_data, $image_width_data['postfix']);
    }
    if (json_last_error() === JSON_ERROR_NONE && is_array($image_height_data)) {
        $style->child('.moon-image-element')->add_responsive_css('height', $image_height_data, $image_height_data['postfix']);
    }
}
$cus_cl = $toggle= $img_transition ='';
$hover_transition      =   $params->get('hover_transition', '');
if($hover_transition !=''){
    $toggle = ' uk-transition-toggle';
    $img_transition = ' uk-transition-scale-up uk-transition-opaque';
}
if($image_width_data['global'] && $image_height_data['global']){
    $cus_cl = ' custom-size ';
}

$image_border    =   json_decode($params->get('image_border', ''), true);
if (!empty($image_border)) {
    style::add_border_style('#'. $element->id . ' .as-image', $image_border, 'global', $element->is_root);
}

$box_shadow     = $params->get('box_shadow', '');
$box_shadow     = $box_shadow !== '' ? ' ' . $box_shadow : '';
$hover_effect   = $params->get('hover_effect', '');
$hover_effect   = $hover_effect !== '' ? ' as-effect-' . $hover_effect : '';
$display        = $params->get('display', '');
$display        = $display !== '' ? ' ' . $display : '';
if (!empty($image)) {
    if ($use_link) {
        echo '<a class="uk-inline" href="'.$link.'" title="'.$title.'"'.$target.'>';
    }

    if (!empty($figure_caption)) {
        echo '<figure class="m-0">';
    }
    echo '<div class="as-image-wrapper uk-overflow-hidden moon-image-element uk-position-relative '. $display .$cus_cl. $border_radius . $box_shadow . $hover_effect .$toggle.'">';
    if($enable_rotate){
        echo '<div class="image-box-wrapper imgbox-point">';
        echo '<div class="img-wrapper uk-flex uk-flex-middle uk-flex-center">';
    }
    echo '<img class="as-image '.$img_border_radius.$img_transition.' " src="'. $image .'" alt="'.$title.'">';
    if (!empty($image_dark)) {
        echo '<img class="as-image-dark d-none '.$img_transition.'" src="'. $image_dark.'" alt="'.$title.'">';
        $this->style_dark->child('.as-image')->add_css('display', 'none !important');
        $this->style_dark->child('.as-image-dark')->add_css('display', 'inline-block !important');
    }
    if($enable_rotate){
        echo '</div></div>';
    }
    echo '</div>';
    if (!empty($figure_caption)) {
        echo '<figcaption class="figure-caption">'.$figure_caption.'</figcaption>';
        echo '</figure>';
    }
    if ($use_link) {
        echo '</a>';
    }
}

$mask_scale         = $params->get('mask_scale', '');
$mask_repeat         = $params->get('mask_repeat', '');
$mask_position         = $params->get('mask_position', '');
global $CFG;
$shape_style = '';
if ($shape == 'style1') {
    $shape_style = $CFG->wwwroot . '/local/moon/assets/images/shapes/style1.svg';
} else if ($shape == 'custom') {
    $shape_style = trim((string) $params->get('mask_image', ''));
}
if ($shape_style !== '') {
    $style->child('.as-image-wrapper img')->add_css('-webkit-mask-image', 'url('.$shape_style.')');
    $style->child('.as-image-wrapper img')->add_css('-webkit-mask-repeat', $mask_repeat);
    $style->child('.as-image-wrapper img')->add_css('-webkit-mask-position', $mask_position);
}
$mask_scale_size = json_decode($mask_scale, true);
if (json_last_error() === JSON_ERROR_NONE && is_array($mask_scale_size)) {
    $element->style->child('.as-image-wrapper img')->add_responsive_css('-webkit-mask-size', $mask_scale_size, $mask_scale_size['postfix']);
}
$box_size      =   $params->get('img_box_size', '');
$box_size = json_decode($box_size, true);
if (json_last_error() === JSON_ERROR_NONE && is_array($box_size)) {
    $element->style->child('.img-wrapper')->add_responsive_css('height', $box_size, $box_size['postfix']);
    $element->style->child('.img-wrapper')->add_responsive_css('width', $box_size, $box_size['postfix']);
}

$dot1_color     = style::get_color($params->get('dot1_color', ''));
$element->style->child('.imgbox-point .dot:first-child')->add_css('background-color', $dot1_color['light']);

$dot2_color     = style::get_color($params->get('dot2_color', ''));
$element->style->child('.imgbox-point .dot')->add_css('background-color', $dot2_color['light']);

$dot3_color     = style::get_color($params->get('dot3_color', ''));
$element->style->child('.imgbox-point .dot:last-child')->add_css('background-color', $dot3_color['light']);

$box_border    =   json_decode($params->get('box_border', ''), true);
if (!empty($box_border)) {
    style::add_border_style('#'. $element->id . ' .imgbox-point .point-rotator', $box_border, 'global', $element->is_root);
}