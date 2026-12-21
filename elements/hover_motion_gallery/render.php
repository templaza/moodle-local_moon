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
 * Element output: hover_motion_gallery.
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
$document           =   framework::get_document();

$rows       =   $params->get('rows', 5);
$columns    =   ceil(count($images->get_data()) / $rows);

$images     =   array_merge($images->get_data(), array_slice($images->get_data(), 0, $columns));
$rows++;

$view_detail        =   $params->get('view_detail', 1);
$view_detail        =   $view_detail ? ' as-item-click' : '';
$enable_shuffle     =   $params->get('enable_shuffle', 1);
$rounded_size       =   $params->get('rounded_size', '3');
$border_radius      =   $params->get('item_border_radius', '');
$height             =   $params->get('height', '80vh');
$angle              =   $params->get('angle', '-5');
$gap                =   $params->get('gap', '1');
if ($border_radius == 'rounded') {
    $border_radius  = ' ' . $border_radius . '-' . $rounded_size;
} else {
    $border_radius  = $border_radius !== '' ? ' ' . $border_radius : '';
}
// Shuffle the images array
if ($enable_shuffle) {
    shuffle($images);
}
echo '<div class="as-hover-motion-gallery loading">';
echo '<div class="as-hover-motion-gallery-inner">';
foreach ($images as $index => $image) {
    if (($index + 1) % $columns === 1) {
        echo '<div class="as-hover-motion-row">';
    }
    if (!empty($image->params->get('image'))) {
        echo '<div class="as-hover-motion-row-item">';
        echo '<div class="as-hover-motion-row-item-inner position-relative overflow-hidden' . $border_radius . $view_detail . '">';
        echo '<img src="'. (s($image->params->get('image'))).'" alt="'.s($image->params->get('title')).'" class="as-hover-motion-row-item-image">';
        echo '</div>';
        echo '</div>';
    }
    if (($index + 1) % $columns === 0 || $index + 1 === count($images)) {
        echo '</div>';
    }
}
echo '</div>';
echo '</div>';

$document->load_gsap('Flip');
$document->load_images_loaded();
$document->load_widget_asset('hover_motion', ['hover_motion/base.css'], ['hover_motion/index.js']);
$element->style->child('.as-hover-motion-gallery')->add_css('height', $height);
$element->style->child('.as-hover-motion-gallery-inner')->add_css('grid-template-rows', 'repeat(' . $rows . ',1fr)');
$element->style->child('.as-hover-motion-row')->add_css('grid-template-columns', 'repeat(' . $columns . ',1fr)');
if (!empty($angle)) {
    $element->style->child('.as-hover-motion-gallery-inner')->add_css('--angle', $angle . 'deg');
}
$element->style->child('.as-hover-motion-gallery::after')->add_css('background-image', style::get_gradient_value($params->get('gallery_overlay_gradient', '')));
if (!empty($gap)) {
    $element->style->child('.as-hover-motion-gallery-inner')->add_css('gap', $gap . 'rem');
    $element->style->child('.as-hover-motion-row')->add_css('gap', $gap . 'rem');
}
