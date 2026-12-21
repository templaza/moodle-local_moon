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
 * Element output: marquee.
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

$items = new sub_form($params->get('mq_items', ''));
$data  = $items->get_data();
if (!count($data)) {
    return;
}

$esc = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$safeUrl = static function ($url) {
    $url = trim((string) $url);
    if ($url === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $url)) {
        return '';
    }
    return $url;
};

$speed     = max(5, (float) $params->get('mq_speed', 40));
$direction = $params->get('mq_direction', 'left') === 'right' ? 'right' : 'left';
$pause     = (int) $params->get('mq_pause_hover', 1);
$fade      = (int) $params->get('mq_fade_edges', 1);
$rotate    = (float) $params->get('mq_rotate', 0);
$gap       = max(0, (int) $params->get('mq_gap', 48));
$separator = (string) $params->get('mq_separator', '');
$grayscale = (int) $params->get('mq_grayscale', 0);

// Build one set of items.
$set = [];
foreach ($data as $item) {
    $text  = trim((string) $item->params->get('mq_text', ''));
    $media = $item->params->get('mq_media', '');
    $icon  = (string) $item->params->get('mq_icon', '');
    $image = (string) $item->params->get('mq_image', '');
    $link  = $safeUrl($item->params->get('mq_link', ''));
    $blank = (int) $item->params->get('mq_link_new_tab', 0);

    $inner = '';
    if ($media === 'icon' && $icon !== '') {
        $inner .= '<i class="as-mq-icon ' . $esc($icon) . '" aria-hidden="true"></i>';
    } elseif ($media === 'image' && $image !== '') {
        $inner .= '<img class="as-mq-image" src="' . $esc(($image)) . '" alt="' . $esc($text) . '" loading="lazy">';
    }
    if ($text !== '' && !($media === 'image' && $image !== '')) {
        $inner .= '<span class="as-mq-text">' . $esc($text) . '</span>';
    }
    if ($inner === '') {
        continue;
    }
    if ($link !== '') {
        $inner = '<a class="as-mq-link" href="' . $esc($link) . '"' . ($blank ? ' target="_blank" rel="noopener"' : '') . '>' . $inner . '</a>';
    }
    $set[] = '<li class="as-mq-item">' . $inner . '</li>';
    if ($separator !== '') {
        $set[] = '<li class="as-mq-sep" aria-hidden="true"><i class="' . $esc($separator) . '"></i></li>';
    }
}
if (!count($set)) {
    return;
}

// Repeat short lists so one group is wider than most screens, then render the group twice for a seamless loop.
$repeat = (int) max(1, ceil(12 / count($set)));
$group  = implode('', array_merge(...array_fill(0, $repeat, $set)));

$classes = ['as-marquee', 'as-mq-' . $direction];
if ($pause) {
    $classes[] = 'as-mq-pause';
}
if ($fade) {
    $classes[] = 'as-mq-fade';
}
if ($grayscale) {
    $classes[] = 'as-mq-grayscale';
}

echo '<div class="' . implode(' ', $classes) . '">';
echo '<div class="as-mq-track">';
echo '<ul class="as-mq-group list-unstyled">' . $group . '</ul>';
echo '<ul class="as-mq-group list-unstyled" aria-hidden="true" inert>' . $group . '</ul>';
echo '</div>';
echo '</div>';

$document = framework::get_document();
$document->load_widget_asset('marquee', ['marquee/style.css']);

$style      = $element->style;
$style_dark = $element->style_dark;

$style->child('.as-marquee')->add_css('--as-mq-duration', ($speed * $repeat) . 's');
$style->child('.as-marquee')->add_css('--as-mq-gap', $gap . 'px');
$style->child('.as-marquee')->add_css('--as-mq-icon-size', ((int) $params->get('mq_icon_size', 24)) . 'px');
$style->child('.as-marquee')->add_css('--as-mq-image-height', ((int) $params->get('mq_image_height', 40)) . 'px');
if ($rotate != 0) {
    $style->child('.as-marquee')->add_css('transform', 'rotate(' . $rotate . 'deg)');
}

$font_style = $params->get('mq_font_style', null);
if (!empty($font_style)) {
    style::render_typography('#' . $element->id . ' .as-mq-item', $font_style, null, $element->is_root);
}

$color = style::get_color($params->get('mq_item_color', ''));
$style->child('.as-mq-item, .as-mq-sep, .as-mq-link')->add_css('color', $color['light']);
$style_dark->child('.as-mq-item, .as-mq-sep, .as-mq-link')->add_css('color', $color['dark']);

$color_hover = style::get_color($params->get('mq_item_color_hover', ''));
$style->child('.as-mq-link:hover')->add_css('color', $color_hover['light']);
$style_dark->child('.as-mq-link:hover')->add_css('color', $color_hover['dark']);
