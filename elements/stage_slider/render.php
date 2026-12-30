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
 * Element output: stage slider.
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

$items = new sub_form($params->get('sts_items', ''));
$data  = array_values($items->get_data());
$total = count($data);
if (!$total) {
    return false;
}

$esc = static fn($value) => s((string) $value);
$safe_url = static fn($url) => preg_match('#^\s*(javascript|data|vbscript):#i', (string) $url) ? '' : trim((string) $url);

$height    = max(360, (int) $params->get('sts_height', 760));
$fit_screen = (int) $params->get('sts_fit_screen', 1);
$offset    = max(0, (int) $params->get('sts_offset', 80));
// Every closed panel keeps at least 5% of the width, so its label stays readable.
$open_width = min(90, max(40, (float) $params->get('sts_open_width', 76)));
$open_width = $total > 1 ? min($open_width, max(40, 100 - 5 * ($total - 1))) : 100;
$gap       = max(0, (int) $params->get('sts_gap', 0));
$radius    = max(0, (int) $params->get('sts_radius', 0));
$start     = min($total, max(1, (int) $params->get('sts_start', 1))) - 1;
$label_top  = $params->get('sts_label_position', 'bottom') === 'top';
$numbering = (int) $params->get('sts_numbering', 0);
$trigger   = $params->get('sts_trigger', 'click') === 'hover' ? 'hover' : 'click';
$speed     = max(0, (int) $params->get('sts_speed', 900));
$zoom      = (int) $params->get('sts_zoom', 1);
$autoplay  = $total > 1 ? (int) $params->get('sts_autoplay', 0) : 0;
$interval  = max(3, (int) $params->get('sts_interval', 7));
$progress  = $autoplay && (int) $params->get('sts_progress', 1);
$dim       = min(90, max(0, (float) $params->get('sts_dim', 40)));
$shade     = min(100, max(0, (float) $params->get('sts_shade', 75)));
$heading   = trim((string) $params->get('sts_heading', ''));
$heading_h1 = $heading !== '' && (int) $params->get('sts_heading_h1', 0);

$allowed_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div'];
$title_tag    = $params->get('sts_title_html_element', 'h2');
$title_tag    = in_array($title_tag, $allowed_tags, true) ? $title_tag : 'h2';

$button_styles = ['primary', 'secondary', 'light', 'dark', 'outline-primary', 'outline-light', 'link'];
$button_style  = $params->get('sts_button_style', '');
$button_class  = in_array($button_style, $button_styles, true) ? 'btn btn-' . $button_style : 'btn as-sts-btn-default';
$button_icon   = trim((string) $params->get('sts_button_icon', ''));

$focus_map = ['center' => '50% 50%', 'top' => '50% 0%', 'bottom' => '50% 100%', 'left' => '0% 50%', 'right' => '100% 50%'];

$classes = ['as-stage-slider', 'as-sts-label-' . ($label_top ? 'top' : 'bottom')];
if ($total === 1) {
    $classes[] = 'as-sts-single';
}
if ($zoom) {
    $classes[] = 'as-sts-zoom';
}
if ($fit_screen) {
    $classes[] = 'as-sts-fit';
}
if ($autoplay) {
    $classes[] = 'as-sts-autoplay';
}

$attributes = ' class="' . implode(' ', $classes) . '" data-as-sts-trigger="' . $trigger . '" data-as-sts-autoplay="' . ($autoplay ? $interval * 1000 : 0) . '"';
if ($heading !== '') {
    $attributes .= ' role="group" aria-label="' . $esc($heading) . '"';
}

echo '<div' . $attributes . '>';
if ($heading_h1) {
    echo '<h1 class="visually-hidden sr-only">' . $esc($heading) . '</h1>';
}
echo '<div class="as-sts-stage">';

foreach ($data as $index => $item) {
    $title       = trim((string) $item->params->get('sts_title', ''));
    $label       = trim((string) $item->params->get('sts_label', ''));
    $meta        = trim((string) $item->params->get('sts_meta', ''));
    $image       = (string) $item->params->get('sts_image', '');
    $alt         = trim((string) $item->params->get('sts_alt', ''));
    $focus       = (string) $item->params->get('sts_focus', 'center');
    $description = (string) $item->params->get('sts_description', '');
    $link        = $safe_url($item->params->get('sts_link', ''));
    $link_title   = trim((string) $item->params->get('sts_link_title', ''));
    $blank       = (int) $item->params->get('sts_link_new_tab', 0);

    // Facts: one "Label | Value" per line.
    $facts = [];
    foreach (preg_split('/\r\n|\r|\n/', (string) $item->params->get('sts_facts', '')) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if ($parts[0] === '' && ($parts[1] ?? '') === '') {
            continue;
        }
        $facts[] = $parts;
    }

    $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
    if ($label === '') {
        $label = $title !== '' ? $title : $number;
    }

    $active = $index === $start;
    $uid    = $element->id . '-' . $index;
    $tab_id  = 'as-sts-tab-' . $uid;
    $body_id = 'as-sts-body-' . $uid;

    echo '<div class="as-sts-panel' . ($active ? ' is-active' : '') . '">';

    echo '<div class="as-sts-media">';
    if ($image !== '') {
        echo '<img src="' . $esc($image) . '" alt="' . $esc($alt) . '"' . ($active ? ' fetchpriority="high"' : ' loading="lazy"') . ' decoding="async"' . (isset($focus_map[$focus]) && $focus !== 'center' ? ' style="object-position:' . $focus_map[$focus] . '"' : '') . '>';
    }
    echo '</div>';

    echo '<button type="button" class="as-sts-tab" id="' . $esc($tab_id) . '" aria-expanded="' . ($active ? 'true' : 'false') . '" aria-controls="' . $esc($body_id) . '">';
    echo '<span class="as-sts-tab-inner">';
    if ($numbering) {
        echo '<span class="as-sts-number" aria-hidden="true">' . $number . '</span>';
    }
    echo '<span class="as-sts-tab-label">' . $esc($label) . '</span>';
    echo '</span>';
    echo '</button>';

    echo '<div class="as-sts-body" id="' . $esc($body_id) . '" role="region" aria-labelledby="' . $esc($tab_id) . '"' . ($active ? '' : ' inert') . '>';
    echo '<div class="as-sts-content">';
    if ($meta !== '') {
        echo '<div class="as-sts-meta">' . $esc($meta) . '</div>';
    }
    if ($title !== '') {
        echo '<' . $title_tag . ' class="as-sts-title">' . format_string($title) . '</' . $title_tag . '>';
    }
    if (trim(strip_tags($description, '<img><iframe><video>')) !== '') {
        echo '<div class="as-sts-description">' . format_text($description, FORMAT_HTML) . '</div>';
    }
    if ($link !== '') {
        $link_text = $link_title !== '' ? $link_title : get_string('stage_slider_view_more', 'local_moon');
        echo '<a class="as-sts-button ' . $button_class . '" href="' . $esc($link) . '"' . ($blank ? ' target="_blank" rel="noopener"' : '') . '>';
        echo '<span>' . $esc($link_text) . '</span>';
        if ($button_icon !== '') {
            echo '<i class="' . $esc($button_icon) . '" aria-hidden="true"></i>';
        }
        echo '</a>';
    }
    echo '</div>';
    if (count($facts)) {
        echo '<dl class="as-sts-facts">';
        foreach ($facts as $fact) {
            echo '<div class="as-sts-fact"><dt>' . $esc($fact[0]) . '</dt><dd>' . $esc($fact[1] ?? '') . '</dd></div>';
        }
        echo '</dl>';
    }
    echo '</div>';

    if ($progress) {
        echo '<span class="as-sts-progress" aria-hidden="true"></span>';
    }

    echo '</div>';
}

echo '</div>';

if ($autoplay) {
    $pause_icon = '<svg class="as-sts-icon-pause" viewBox="0 0 16 16" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M4 3h3v10H4zM9 3h3v10H9z"/></svg>';
    $play_icon  = '<svg class="as-sts-icon-play" viewBox="0 0 16 16" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M5 3l8 5-8 5z"/></svg>';
    echo '<button type="button" class="as-sts-pause" aria-pressed="false" aria-label="' . $esc(get_string('stage_slider_pause', 'local_moon')) . '">' . $pause_icon . $play_icon . '</button>';
}
echo '</div>';

framework::get_document()->load_widget_asset('stage_slider', ['stage_slider/style.css'], ['stage_slider/script.js']);

$style      = $element->style;
$style_dark = $element->style_dark;
$root       = $style->child('.as-stage-slider');
$root_dark  = $style_dark->child('.as-stage-slider');

// Small screens: one row of tabs up to five panels, two rows above that.
$root->add_css('--as-sts-count', $total);
$root->add_css('--as-sts-cols', $total > 5 ? (int) ceil($total / 2) : $total);
$root->add_css('--as-sts-height', $height . 'px');
$root->add_css('--as-sts-offset', $offset . 'px');
$root->add_css('--as-sts-open', round($open_width / 100, 4));
$root->add_css('--as-sts-gap', $gap . 'px');
$root->add_css('--as-sts-radius', $radius . 'px');
$root->add_css('--as-sts-speed', $speed . 'ms');
$root->add_css('--as-sts-interval', $interval . 's');
$root->add_css('--as-sts-dim', number_format($dim / 100, 2, '.', ''));
$root->add_css('--as-sts-shade', number_format($shade / 100, 2, '.', ''));

foreach (['sts_bg' => '--as-sts-bg', 'sts_color' => '--as-sts-color', 'sts_accent' => '--as-sts-accent', 'sts_overlay_color' => '--as-sts-overlay'] as $field => $property) {
    $color = style::get_color($params->get($field, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}

foreach (['sts_title_font_style' => '.as-sts-title', 'sts_content_font_style' => '.as-sts-description', 'sts_label_font_style' => '.as-sts-tab, .as-sts-meta, .as-sts-fact dt', 'sts_figure_font_style' => '.as-sts-fact dd'] as $field => $selector) {
    $font_style = $params->get($field, null);
    if (!empty($font_style)) {
        $selector = implode(', ', array_map(static fn($part) => '#' . $element->id . ' ' . trim($part), explode(',', $selector)));
        style::render_typography($selector, $font_style, null, $element->is_root);
    }
}
