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
 * Element output: image_motion_cursor.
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
$image_array = [];
foreach ($images->get_data() as $index => $image) {
    $src = ($image->params->get('image', ''));
    $image_array[]  =   [
        'src'       =>  $src,
        'alt'       =>  $image->params->get('title', ''),
    ];
}

$img_exclude_effect = !empty($params->get('img_exclude_effect', '')) ? explode(',', $params->get('img_exclude_effect', '')) : [];
$data = [
    'images' => $image_array,
    'options' => [
        'img_exclude_effect' => $img_exclude_effect
    ]
];
echo '<script type="application/json" class="image_motion_cursor">' . json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
$document = framework::get_document();
$document->load_gsap();
$document->load_widget_asset('image_motion_cursor', ['image_motion_cursor/base.css'], ['image_motion_cursor/index.js']);

$img_item_width = $params->get('img_item_width', 190);
$img_aspect_ratio = $params->get('img_aspect_ratio', 1.1);
$img_border_radius = $params->get('img_border_radius', 7);
$style = new style('.as-img-motion-item');
$style->add_css('width', $img_item_width.'px');
$style->add_css('aspect-ratio', $img_aspect_ratio);
$style->add_css('border-radius', $img_border_radius.'px');
$style->render();
