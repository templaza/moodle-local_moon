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
 * Element output: codepen.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\framework;
use local_moon\library\helper\sub_form;


$params = $this->params;
$element = $this;
$document           =   framework::get_document();
$astroid_libs       =   json_decode($params->get('astroid_libs', '[]'), true);
if (count($astroid_libs)) {
    foreach ($astroid_libs as $lib) {
        switch ($lib['value']) {
            case 'gsap':
                $document->load_gsap();
                break;
            case 'gsap.Flip':
                $document->load_gsap('Flip');
                break;
            case 'gsap.ScrollTrigger':
                $document->load_gsap('ScrollTrigger');
                break;
            case 'uikit':
                $document->load_ui_kit();
                break;
            case 'fancybox':
                $document->load_fancy_box();
                break;
            case 'masonry':
                $document->load_masonry();
                break;
            case 'imagesloaded':
                $document->load_images_loaded();
                break;
            case 'lenis':
                $document->load_lenis();
                break;
            case 'counter':
                $document->load_animation_counter();
                break;
        }
    }
}
// External files: one URL per item.
global $PAGE;
foreach (['external_css' => 'css', 'external_js' => 'js'] as $field => $type) {
    $files = new sub_form($params->get($field, ''));
    foreach ($files->get_data() as $file) {
        $url = trim((string) $file->params->get('url', ''));
        if ($url === '' || !preg_match('#^(https?:)?//|^/#', $url)) {
            continue;
        }
        if ($type === 'css') {
            $PAGE->requires->css(new moodle_url($url));
        } else {
            $document->add_script($url);
        }
    }
}
echo $params->get('custom_html', '');
$custom_css     =   $params->get('custom_css', '');
$custom_js      =   $params->get('custom_js', '');
if (!empty($custom_css)) {
    $document->add_style_declaration($custom_css);
}
if (!empty($custom_js)) {
    $document->add_script_declaration($custom_js);
}
