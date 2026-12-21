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
 * Element output: countdown.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\framework;
use local_moon\library\helper\style;

$params = $this->params;
$element = $this;
$countdown = $params->get('countdown_date', '');
if ($countdown) {
    // The date is entered in the site/user timezone; the browser counts down to the matching Unix time.
    $countdown_time = 0;
    try {
        $date = new \DateTime(str_replace('/', '-', $countdown), \core_date::get_user_timezone_object());
        $countdown_time = $date->getTimestamp();
    } catch (\Exception $e) {
        $countdown_time = 0;
    }
    $document = framework::get_document();
    $document->load_widget_asset('countdown', [], ['countdown.js']);
    $finish_text = $params->get('finish_text', '');
    $diplay_mode = $params->get('display_mode', '');
    $counter_rounded_size   =   $params->get('counter_rounded_size', '3');
    $counter_border_radius  =   $params->get('counter_border_radius', '0');
    $style  =   $counter_border_radius != 'rounded' ? ' rounded-' . $counter_border_radius : ' rounded-' . $counter_rounded_size;
    switch ($diplay_mode) {
        case 'd-block':
            $style .= ' flex-column';
            break;
    }
    echo '<div class="as-countdown row row-cols-auto" data-time="' . $countdown_time . '" data-expired="' . s($finish_text) . '">';
    echo '<div class="days"><div class="counter-wrap d-flex align-items-center justify-content-center'.$style.'"><span class="count">-</span><span class="label">'.get_string('countdown_days', 'local_moon').'</span></div></div>';
    echo '<div class="hours"><div class="counter-wrap d-flex align-items-center justify-content-center'.$style.'"><span class="count">-</span><span class="label">'.get_string('countdown_hours', 'local_moon').'</span></div></div>';
    echo '<div class="minutes"><div class="counter-wrap d-flex align-items-center justify-content-center'.$style.'"><span class="count">-</span><span class="label">'.get_string('countdown_minutes', 'local_moon').'</span></div></div>';
    echo '<div class="seconds"><div class="counter-wrap d-flex align-items-center justify-content-center'.$style.'"><span class="count">-</span><span class="label">'.get_string('countdown_seconds', 'local_moon').'</span></div></div>';
    echo '</div>';
    $number_style   =   $params->get('number_style');
    if (!empty($number_style)) {
        style::render_typography('#'.$element->id.' .count', $number_style, null, $element->is_root);
    }

    $label_style   =   $params->get('label_style');
    if (!empty($label_style)) {
        style::render_typography('#'.$element->id.' .label', $label_style, null, $element->is_root);
    }

    $expired_style =   $params->get('expired_style');
    if (!empty($expired_style)) {
        style::render_typography('#'.$element->id.' .countdown-expired', $expired_style, null, $element->is_root);
    }

    $label_margin                =   $params->get('label_margin', '');
    if (!empty($label_margin)) {
        $margin = \json_decode($label_margin, false);
        foreach ($margin as $device => $props) {
            $element->style->child('.label')->add_style(style::spacing_value($props, "margin"), $device);
        }
    }

    $counter_width        =   $params->get('counter_width', '');
    if (!empty($counter_width)) {
        $element->style->child('.counter-wrap')->add_css('width', $counter_width . 'px');
    }

    $counter_height        =   $params->get('counter_height', '');
    if (!empty($counter_height)) {
        $element->style->child('.counter-wrap')->add_css('height', $counter_height . 'px');
    }

    $counter_border        =   json_decode($params->get('counter_border', ''), true);
    if (!empty($counter_border)) {
        style::add_border_style('#'. $element->id . ' .counter-wrap', $counter_border);
    }

    $counter_bg_color   = style::get_color($params->get('counter_bg_color', ''));
    $element->style->child('.counter-wrap')->add_css('background-color', $counter_bg_color['light']);
    $element->style_dark->child('.counter-wrap')->add_css('background-color', $counter_bg_color['dark']);
}
