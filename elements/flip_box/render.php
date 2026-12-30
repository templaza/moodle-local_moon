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
 * Flip Box widget (ported from Astroid).
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\style;
use local_moon\library\helper\sub_form;

$params = $this->params;
$element = $this;
$items = (new sub_form($params->get('fb_items', '')))->get_data();
if (!count($items)) {
    return false;
}

$esc = static fn($value) => s((string) $value);
$row_class = '';
foreach (['xxl' => '', 'xl' => '', 'lg' => 3, 'md' => 1, 'sm' => 1, 'xs' => 1] as $key => $default) {
    $column = (int) $params->get($key . '_column', $default);
    if ($key !== 'xs') {
        $row_gutter = $params->get('row_gutter_' . $key, '');
        $column_gutter = $params->get('column_gutter_' . $key, '');
        $row_class .= $column ? ' row-cols-' . $key . '-' . $column : '';
        $row_class .= is_numeric($row_gutter) ? ' gy-' . $key . '-' . (int) $row_gutter : '';
        $row_class .= is_numeric($column_gutter) ? ' gx-' . $key . '-' . (int) $column_gutter : '';
    } else {
        $row_class .= $column ? ' row-cols-' . $column : '';
        $row_class .= ' gy-' . (int) $params->get('row_gutter', 3) . ' gx-' . (int) $params->get('column_gutter', 3);
    }
}

$option = static function ($name, array $allowed) use ($params) {
    $value = (string) $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$title_tag = $option('fb_title_tag', ['h4', 'h2', 'h3', 'h5', 'h6', 'div']);
$button = $option('fb_button', ['light', 'primary', 'secondary', 'dark', 'link']);

echo '<div class="as-flip as-flip--' . $option('fb_effect', ['horizontal', 'vertical', 'fade']) . ' as-flip--'
    . $option('fb_align', ['center', 'start']) . '"><div class="row' . $row_class . '">';
foreach ($items as $item) {
    $title = trim((string) $item->params->get('fbi_title', ''));
    $text = trim((string) $item->params->get('fbi_text', ''));
    $icon = trim((string) $item->params->get('fbi_icon', ''));
    $image = trim((string) $item->params->get('fbi_image', ''));
    $back_title = trim((string) $item->params->get('fbi_back_title', ''));
    $back_text = trim((string) $item->params->get('fbi_back_text', ''));
    $link = trim((string) $item->params->get('fbi_link', ''));
    // A link that runs a script is no link. Browsers skip spaces and control characters inside the scheme.
    if (preg_match('#^(javascript|data|vbscript):#i', preg_replace('/[\x00-\x20]+/', '', $link))) {
        $link = '';
    }
    $link_title = trim((string) $item->params->get('fbi_link_title', ''));
    $has_button = $link !== '' && $link_title !== '';

    // The box turns on hover and on focus. A box with a button gets the focus through the button.
    $name = $title !== '' ? $title : $back_title;
    echo '<div class="col"><div class="as-flip__box"' . ($has_button ? '' : ' tabindex="0" role="group" aria-label="'
        . $esc(format_string($name, true, ['escape' => false])) . '"') . '><div class="as-flip__inner">';
    echo '<div class="as-flip__face as-flip__front' . ($image !== '' ? ' as-flip__face--image' : '') . '">';
    if ($image !== '') {
        echo '<img class="as-flip__image" src="' . $esc($image) . '" alt="" loading="lazy">';
    }
    if ($icon !== '') {
        echo '<i class="as-flip__icon ' . $esc($icon) . '" aria-hidden="true"></i>';
    }
    if ($title !== '') {
        echo '<' . $title_tag . ' class="as-flip__title">' . format_string($title) . '</' . $title_tag . '>';
    }
    if ($text !== '') {
        echo '<div class="as-flip__text">' . nl2br($esc($text)) . '</div>';
    }
    echo '</div><div class="as-flip__face as-flip__back">';
    if ($back_title !== '') {
        echo '<div class="as-flip__title h4">' . format_string($back_title) . '</div>';
    }
    if ($back_text !== '') {
        echo '<div class="as-flip__text">' . format_text($back_text, FORMAT_HTML) . '</div>';
    }
    if ($has_button) {
        $blank = $item->params->get('fbi_link_target', '') === '_blank';
        echo '<a class="as-flip__button btn btn-' . $button . '" href="' . $esc($link) . '"'
            . ($blank ? ' target="_blank" rel="noopener"' : '') . '>' . format_string($link_title) . '</a>';
    }
    echo '</div></div></div></div>';
}
echo '</div></div>';

$flip = $element->style->child('.as-flip');
$flip_dark = $element->style_dark->child('.as-flip');
$sizes = [
    'fb_height' => ['--as-flip-height', 280],
    'fb_radius' => ['--as-flip-radius', 12],
    'fb_icon_size' => ['--as-flip-icon-size', 48],
];
foreach ($sizes as $name => [$property, $default]) {
    $flip->add_css($property, max(0, (int) $params->get($name, $default)) . 'px');
}
foreach (['front_bg', 'front_color', 'back_bg', 'back_color'] as $name) {
    $color = style::get_color($params->get('fb_' . $name, ''));
    $flip->add_css('--as-flip-' . str_replace('_', '-', $name), $color['light']);
    $flip_dark->add_css('--as-flip-' . str_replace('_', '-', $name), $color['dark']);
}
foreach (['fb_title_font' => '.as-flip__title', 'fb_text_font' => '.as-flip__text'] as $name => $selector) {
    $font_style = $params->get($name);
    if (!empty($font_style)) {
        style::render_typography('#' . $element->id . ' ' . $selector, $font_style, null, $element->is_root);
    }
}
