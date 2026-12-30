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
 * Element output: accordion slider.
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

$items = new sub_form($params->get('acs_items', ''));
$data  = $items->get_data();
$total = count($data);
if (!$total) {
    return false;
}

$esc = static fn($value) => s((string) $value);
$safe_url = static fn($url) => preg_match('#^\s*(javascript|data|vbscript):#i', (string) $url) ? '' : trim((string) $url);

$height     = max(300, (int) $params->get('acs_height', 640));
$visible    = min($total, max(2, (int) $params->get('acs_visible', 3)));
$open_width  = min(90, max(30, (float) $params->get('acs_open_width', 62)));
$gap        = max(0, (int) $params->get('acs_gap', 16));
$start      = min($total, max(1, (int) $params->get('acs_start', 1))) - 1;
$trigger    = $params->get('acs_trigger', 'click') === 'hover' ? 'hover' : 'click';
$speed      = max(0, (int) $params->get('acs_speed', 700));
$autoplay   = (int) $params->get('acs_autoplay', 0);
$interval   = max(2, (int) $params->get('acs_interval', 6));
$navigation = (int) $params->get('acs_navigation', 1);
$numbering  = (int) $params->get('acs_numbering', 1);
$dim        = min(100, max(0, (float) $params->get('acs_dim', 45)));
$radius     = max(0, (int) $params->get('acs_radius', 0));

$allowed_tags = ['h2', 'h3', 'h4', 'h5', 'h6', 'div'];
$title_tag    = $params->get('acs_title_html_element', 'h3');
$title_tag    = in_array($title_tag, $allowed_tags, true) ? $title_tag : 'h3';

$button_styles = ['primary', 'secondary', 'light', 'dark', 'outline-primary', 'outline-light', 'link'];
$button_style  = $params->get('acs_button_style', '');
$button_class  = in_array($button_style, $button_styles, true) ? 'btn btn-' . $button_style : 'as-acs-btn-default';
$button_icon   = trim((string) $params->get('acs_button_icon', ''));
$arrow_svg     = '<svg class="as-acs-arrow" viewBox="0 0 16 16" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true"><path d="M4 12 12 4M5.5 4H12v6.5"/></svg>';

$classes = ['as-accordion-slider'];
if ($total === 1) {
    $classes[] = 'as-acs-single';
}

echo '<div class="' . implode(' ', $classes) . '" data-as-acs-trigger="' . $trigger . '" data-as-acs-visible="' . $visible . '" data-as-acs-autoplay="' . ($autoplay ? $interval * 1000 : 0) . '">';
echo '<div class="as-acs-viewport">';
echo '<div class="as-acs-track"' . ($start > $visible - 1 ? ' style="--as-acs-first:' . ($start - $visible + 1) . '"' : '') . '>';

foreach ($data as $index => $item) {
    $title       = trim((string) $item->params->get('acs_title', ''));
    $meta        = trim((string) $item->params->get('acs_meta', ''));
    $subtitle    = trim((string) $item->params->get('acs_subtitle', ''));
    $label       = trim((string) $item->params->get('acs_label', ''));
    $status      = trim((string) $item->params->get('acs_status', ''));
    $image       = (string) $item->params->get('acs_image', '');
    $description = (string) $item->params->get('acs_description', '');
    $link        = $safe_url($item->params->get('acs_link', ''));
    $link_title   = trim((string) $item->params->get('acs_link_title', ''));
    $blank       = (int) $item->params->get('acs_link_new_tab', 0);

    // Stats: one "Label | Value" per line.
    $stats = [];
    foreach (preg_split('/\r\n|\r|\n/', (string) $item->params->get('acs_stats', '')) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if ($parts[0] === '' && ($parts[1] ?? '') === '') {
            continue;
        }
        $stats[] = $parts;
    }

    $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
    if ($numbering) {
        $label = $label !== '' ? $label . ' / ' . $number : $number;
    }

    $active   = $index === $start;
    $uid      = $element->id . '-' . $index;
    $toggle_id = 'as-acs-toggle-' . $uid;
    $body_id   = 'as-acs-body-' . $uid;
    $has_body  = trim(strip_tags($description, '<img><iframe><video>')) !== '' || count($stats) || $link !== '';

    echo '<div class="as-acs-panel' . ($active ? ' is-active' : '') . '">';

    echo '<div class="as-acs-media" aria-hidden="true">';
    if ($image !== '') {
        echo '<img src="' . $esc($image) . '" alt="" loading="' . ($active ? 'eager' : 'lazy') . '" decoding="async">';
    }
    echo '</div>';

    echo '<div class="as-acs-bar">';
    echo '<button type="button" class="as-acs-toggle" id="' . $esc($toggle_id) . '" aria-expanded="' . ($active ? 'true' : 'false') . '"' . ($has_body ? ' aria-controls="' . $esc($body_id) . '"' : '') . '>';
    echo '<span class="as-acs-label">' . $esc($label) . '</span>';
    if ($status !== '') {
        echo '<span class="as-acs-status">' . $esc($status) . '</span>';
    }
    if ($title !== '') {
        echo '<span class="visually-hidden sr-only">' . $esc($title) . '</span>';
    }
    echo '<span class="as-acs-sign" aria-hidden="true"></span>';
    echo '</button>';
    echo '</div>';

    echo '<div class="as-acs-caption">';
    if ($meta !== '') {
        echo '<div class="as-acs-meta">' . $esc($meta) . '</div>';
    }
    if ($title !== '') {
        echo '<' . $title_tag . ' class="as-acs-title">' . format_string($title) . '</' . $title_tag . '>';
    }
    if ($subtitle !== '') {
        echo '<div class="as-acs-subtitle">' . $esc($subtitle) . '</div>';
    }
    echo '</div>';

    if ($has_body) {
        echo '<div class="as-acs-body" id="' . $esc($body_id) . '" role="region" aria-labelledby="' . $esc($toggle_id) . '"' . ($active ? '' : ' inert') . '>';
        echo '<div class="as-acs-body-clip"><div class="as-acs-body-inner">';
        if (trim($description) !== '') {
            echo '<div class="as-acs-description">' . format_text($description, FORMAT_HTML) . '</div>';
        }
        if (count($stats) || $link !== '') {
            echo '<div class="as-acs-footer">';
            if (count($stats)) {
                echo '<dl class="as-acs-stats">';
                foreach ($stats as $stat) {
                    echo '<div class="as-acs-stat"><dt>' . $esc($stat[0]) . '</dt><dd>' . $esc($stat[1] ?? '') . '</dd></div>';
                }
                echo '</dl>';
            }
            if ($link !== '') {
                $link_text = $link_title !== '' ? $link_title : get_string('accordion_slider_view_more', 'local_moon');
                echo '<a class="as-acs-button ' . $button_class . '" href="' . $esc($link) . '"' . ($blank ? ' target="_blank" rel="noopener"' : '') . '>';
                echo '<span>' . $esc($link_text) . '</span>';
                echo $button_icon !== '' ? '<i class="' . $esc($button_icon) . '" aria-hidden="true"></i>' : $arrow_svg;
                echo '</a>';
            }
            echo '</div>';
        }
        echo '</div></div>';
        echo '</div>';
    }

    echo '</div>';
}

echo '</div>';
echo '</div>';

if ($navigation && $total > 1) {
    $chevron = '<svg viewBox="0 0 16 16" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true"><path d="M6 3l5 5-5 5"/></svg>';
    echo '<div class="as-acs-nav">';
    echo '<button type="button" class="as-acs-prev" aria-label="' . $esc(get_string('previous')) . '">' . $chevron . '</button>';
    echo '<span class="as-acs-counter" aria-hidden="true"><span class="as-acs-current">' . str_pad((string) ($start + 1), 2, '0', STR_PAD_LEFT) . '</span> / ' . str_pad((string) $total, 2, '0', STR_PAD_LEFT) . '</span>';
    echo '<button type="button" class="as-acs-next" aria-label="' . $esc(get_string('next')) . '">' . $chevron . '</button>';
    echo '</div>';
}
echo '</div>';

framework::get_document()->load_widget_asset('accordion_slider', ['accordion_slider/style.css'], ['accordion_slider/script.js']);

$style      = $element->style;
$style_dark = $element->style_dark;
$root       = $style->child('.as-accordion-slider');
$root_dark  = $style_dark->child('.as-accordion-slider');

$root->add_css('--as-acs-height', $height . 'px');
$root->add_css('--as-acs-visible', $visible);
$root->add_css('--as-acs-open', round($open_width / 100, 4));
$root->add_css('--as-acs-gap', $gap . 'px');
$root->add_css('--as-acs-speed', $speed . 'ms');
$root->add_css('--as-acs-dim', number_format($dim / 100, 2, '.', ''));
$root->add_css('--as-acs-radius', $radius . 'px');

foreach (['acs_panel_bg' => '--as-acs-bg', 'acs_panel_color' => '--as-acs-color', 'acs_line_color' => '--as-acs-line', 'acs_overlay_color' => '--as-acs-overlay'] as $field => $property) {
    $color = style::get_color($params->get($field, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}

foreach (['acs_title_font_style' => '.as-acs-title', 'acs_label_font_style' => '.as-acs-toggle, .as-acs-meta, .as-acs-subtitle, .as-acs-stat, .as-acs-counter', 'acs_content_font_style' => '.as-acs-description'] as $field => $selector) {
    $font_style = $params->get($field, null);
    if (!empty($font_style)) {
        $selector = implode(', ', array_map(static fn($part) => '#' . $element->id . ' ' . trim($part), explode(',', $selector)));
        style::render_typography($selector, $font_style, null, $element->is_root);
    }
}
