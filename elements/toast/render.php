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
 * Element output: toast.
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
use local_moon\library\helper\video;

$params = $this->params;
$element = $this;

$always_display = $params->get('always_display', 0);
$document = framework::get_document();
// Closed toasts stay hidden for a day (cookie set by the close button below).
if (!$always_display && !empty($_COOKIE['moon_toast_' . $element->id])) {
    return;
}
$toast_position = $params->get('toast_position', '');
$toast_maxwidth = $params->get('toast_maxwidth', '500');
$toast_padding  = $params->get('toast_padding', '');
$toast_background = $params->get('toast_background', '');

$title          = format_string($params->get('heading', ''));
$html_element   = $params->get('html_element', 'h5');
$font_style     = $params->get('heading_font_style');

$meta           = format_string($params->get('meta', ''));
$meta_font_style    = $params->get('meta_font_style');
$meta_html_element  = $params->get('meta_html_element', 'div');

$content        = video::get_video_from_content(format_text($params->get('content', ''), FORMAT_HTML));
$content_font_style= $params->get('content_font_style');

$style = $element->style;

$position = '';
if (!empty($toast_position)) {
    $position = ' position-fixed ' . $toast_position;
}
echo !empty($toast_position) ? '<div class="toast-container' . $position . ' p-lg-5 p-md-3">' : '';
echo '<div id="astroid-toast-' . $element->id . '" class="toast fade show' . ($toast_background ? ' ' . $toast_background : '') . '" role="alert" aria-live="assertive" aria-atomic="true">';
if (!empty($title)) {
    echo '<div class="toast-header">';
    echo '<'.$html_element.' class="astroid-content-heading me-auto my-2">'. $title . '</'.$html_element.'>';
    if (!empty($meta)) {
        echo '<'.$meta_html_element.' class="astroid-content-meta">'. $meta . '</'.$meta_html_element.'>';
    }
    echo '<button type="button" class="btn-close close" data-moon-toast-close aria-label="' . get_string('closebuttontitle') . '"></button>';
    echo '</div>';
}
if (!empty($content)) {
    echo '<div class="toast-body">';
    echo '<div class="astroid-content-text">'. $content . '</div>';

    $buttons     = new sub_form($params->get('buttons', ''));
    if (count($buttons->get_data())) {
        $button_group   =   intval($params->get('button_group', 0));
        $gutter         =   $params->get('gutter', 'lg');
        $border_radius  =   $params->get('btn_border_radius', '');
        $bd_radius      =   $border_radius ? ' ' . $border_radius : '';
        $button_size    =   $params->get('button_size', '');

        $button_size    =   $button_size ? ' '. $button_size : '';

        // Item Padding
        if (trim($button_size) == 'custom') {
            $item_padding   =   $params->get('btn_padding', '');
            if (!empty($item_padding)) {
                style::set_spacing_style($element->style->child('.btn'), $item_padding);
            }
            $button_font_style =   $params->get('button_font_style');
            if (!empty($button_font_style)) {
                style::render_typography('#'.$element->id.' .btn', $button_font_style, null, $element->is_root);
            }
        }

        echo '<div class="'.($button_group ? 'btn-group' : 'as-gutter-' . $gutter).'" role="group">';
        foreach ($buttons->get_data() as $key => $button) {
            if ($button_group && $border_radius === 'rounded-pill') {
                if ($key === 0) {
                    $bd_radius = ' rounded-start-pill';
                } elseif ($key === count($buttons->get_data()) - 1) {
                    $bd_radius = ' rounded-end-pill';
                } else {
                    $bd_radius = '';
                }
            }
            $title = format_string($button->params->get('title', ''));
            if ($button->params->get('icon', '')) {
                $title      =   $button->params->get('icon_position', '') === 'first' ? '<i class="'.s($button->params->get('icon', '')).' me-2"></i>' . $title : $title . '<i class="'.s($button->params->get('icon', '')).' ms-2"></i>';
            }
            $btn_element_size = $button_size;
            if ($button->params->get('button_size', '')) {
                $btn_element_size = ' ' . $button->params->get('button_size', '');
                // Item Padding
                if (trim($button->params->get('button_size', '')) == 'custom') {
                    $item_padding   =   $button->params->get('btn_padding', '');
                    if (!empty($item_padding)) {
                        style::set_spacing_style($element->style->child('#btn-'.$button->id), $item_padding);
                    }
                }
            }

            // Button Custom Style
            $button_style   =   $button->params->get('button_style', '');
            if ($button_style === 'custom') {
                $color          =   style::get_color($button->params->get('color', ''));
                $color_hover    =   style::get_color($button->params->get('color_hover', ''));
                $bgcolor        =   style::get_color($button->params->get('bgcolor', ''));
                $bgcolor_hover  =   style::get_color($button->params->get('bgcolor_hover', ''));

                // Color style
                $element->style->child('#btn-'.$button->id)->add_css('color', $color['light']);
                $element->style_dark->child('#btn-'.$button->id)->add_css('color', $color['dark']);
                $element->style->child('#btn-'.$button->id)->hover()->add_css('color', $color_hover['light']);
                $element->style_dark->child('#btn-'.$button->id)->hover()->add_css('color', $color_hover['dark']);

                if (intval($button->params->get('button_outline', ''))) {
                    // Background color style
                    $element->style->child('#btn-'.$button->id)->add_css('border-color', $bgcolor['light']);
                    $element->style_dark->child('#btn-'.$button->id)->add_css('border-color', $bgcolor['dark']);
                    $element->style->child('#btn-'.$button->id)->hover()->add_css('border-color', $bgcolor_hover['light']);
                    $element->style_dark->child('#btn-'.$button->id)->hover()->add_css('border-color', $bgcolor_hover['dark']);
                } else {
                    // Background color style
                    $element->style->child('#btn-'.$button->id)->add_css('background-color', $bgcolor['light']);
                    $element->style_dark->child('#btn-'.$button->id)->add_css('background-color', $bgcolor['dark']);
                    $element->style->child('#btn-'.$button->id)->hover()->add_css('background-color', $bgcolor_hover['light']);
                    $element->style_dark->child('#btn-'.$button->id)->hover()->add_css('background-color', $bgcolor_hover['dark']);
                }
            }

            $link_target    =   !empty($button->params->get('link_target', '')) ? ' target="'.s($button->params->get('link_target', '')).'"' : '';
            $button_class   =   $button_style !== 'text' ? 'btn btn-' . (intval($button->params->get('button_outline', '')) ? 'outline-' : '') . $button_style . $btn_element_size. $bd_radius : 'as-btn-text text-uppercase text-reset';
            $btn_title      =   $button_style == 'text' ? '<small>'. $title . '</small>' : $title;
            $button_attributes  = new sub_form($button->params->get('button_attributes', ''));
            $btn_attrs = '';
            foreach ($button_attributes->get_data() as $attr) {
                $name = trim((string) $attr->params->get('attribute', ''));
                $value = (string) $attr->params->get('value', '');

                if ($name === '' || preg_match('/^on/i', $name)) {
                    continue;
                }

                // Keep only valid attribute name characters (incl. data-* / aria-*)
                $name = preg_replace('/[^a-zA-Z0-9_:\-\.]/', '', $name);
                if ($name === '') {
                    continue;
                }

                $btn_attrs .= ' ' . $name . '="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"';
            }
            echo '<a id="btn-'.$button->id.'" href="' .s($button->params->get('link', '')). '" class="' .$button_class . '"'.$link_target.$btn_attrs.'>'.$btn_title.'</a>';
            $btn_font_style =   $button->params->get('btn_font_style');
            if (!empty($btn_font_style)) {
                style::render_typography('#'.$element->id.' #btn-' . $button->id , $btn_font_style, null, $element->is_root);
            }
        }
        echo '</div>';
    }

    echo '</div>'; // end toast-body
}
echo '</div>';
echo !empty($toast_position) ? '</div>' : '';

$document->add_script_declaration('(function(){var t=document.getElementById("astroid-toast-' . $element->id . '");'
    . 'if(!t){return;}t.querySelectorAll("[data-moon-toast-close]").forEach(function(b){b.addEventListener("click",function(){'
    . 't.classList.remove("show");t.classList.add("d-none");'
    . ($always_display ? '' : 'document.cookie="moon_toast_' . $element->id . '=1; max-age=86400; path=/; SameSite=Lax";')
    . '});});})();');

if (!empty($toast_maxwidth)) {
    $style->child('.toast')->add_css('--bs-toast-max-width', $toast_maxwidth . 'px');
}

if (!empty($toast_padding)) {
    $toast_padding = \json_decode($toast_padding, true);
    $style->child('.toast')->add_responsive_css('--bs-toast-padding-x', $toast_padding, $toast_padding['postfix']);
}

if (!empty($font_style)) {
    style::render_typography('#'.$element->id.' .astroid-content-heading', $font_style, null, $element->is_root);
}
if (!empty($meta_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-content-meta', $meta_font_style, null, $element->is_root);
}

if (!empty($content_font_style)) {
    style::render_typography('#'.$element->id.' .astroid-content-text', $content_font_style, null, $element->is_root);
    style::render_typography('#'.$element->id.' .astroid-content-text *', $content_font_style, null, $element->is_root);
}
