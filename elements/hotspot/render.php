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
 * Element output: hotspot.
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

$image = (string) $params->get('hs_image', '');
if ($image === '') {
    return false;
}

$esc = static fn($value) => s((string) $value);
$safe_url = static fn($url) => preg_match('#^\s*(javascript|data|vbscript):#i', (string) $url) ? '' : trim((string) $url);
$items     = (new sub_form($params->get('hs_items', '')))->get_data();
$number    = $params->get('hs_marker_type', 'plus') === 'number';
$title_tag = $params->get('hs_title_tag', 'h5');
$title_tag = in_array($title_tag, ['h2', 'h3', 'h4', 'h5', 'h6', 'div'], true) ? $title_tag : 'h5';

framework::get_document()->load_widget_asset('hotspot', ['hotspot/style.css'], ['hotspot/script.js']);

echo '<div class="as-hotspot' . ((int) $params->get('hs_pulse', 1) ? ' as-hs-pulse' : '') . '">';
// The markers are placed on the picture only: on a phone the open card stands below it.
$cards = '';
echo '<div class="as-hs-stage"><img class="as-hs-image" src="' . $esc($image) . '" alt="' . $esc($params->get('hs_alt', '')) . '" loading="lazy" decoding="async">';
foreach ($items as $index => $item) {
    $x     = max(0, min(100, (float) $item->params->get('hsi_x', 50)));
    $y     = max(0, min(100, (float) $item->params->get('hsi_y', 50)));
    $title = trim((string) $item->params->get('hsi_title', ''));
    $photo = (string) $item->params->get('hsi_image', '');
    $text  = (string) $item->params->get('hsi_text', '');
    $link  = $safe_url($item->params->get('hsi_link', ''));
    $id    = $element->id . '-hotspot-' . $index;
    // The card opens to the side of the picture that has more room.
    $side  = ($x > 50 ? ' as-hs-left' : '') . ($y > 50 ? ' as-hs-up' : '');

    echo '<button type="button" class="as-hs-marker" style="left:' . $x . '%;top:' . $y . '%" aria-expanded="false" aria-controls="' . $esc($id) . '"'
        . ' aria-label="' . $esc($title !== '' ? $title : get_string('hotspot_marker', 'local_moon', $index + 1)) . '">'
        . '<span aria-hidden="true">' . ($number ? $index + 1 : '<i class="fa-solid fa-plus"></i>') . '</span></button>';
    $cards .= '<div class="as-hs-card' . $side . '" id="' . $esc($id) . '" style="--as-hs-x:' . $x . '%;--as-hs-y:' . $y . '%" hidden>';
    $cards .= '<button type="button" class="btn-close as-hs-close" aria-label="' . $esc(get_string('closebuttontitle')) . '"></button>';
    if ($photo !== '') {
        $cards .= '<img src="' . $esc($photo) . '" alt="" loading="lazy" decoding="async">';
    }
    if ($title !== '') {
        $cards .= '<' . $title_tag . ' class="as-hs-title">' . format_string($title) . '</' . $title_tag . '>';
    }
    if (trim($text) !== '') {
        $cards .= '<div class="as-hs-text">' . format_text($text, FORMAT_HTML) . '</div>';
    }
    if ($link !== '') {
        $cards .= '<a class="as-hs-link" href="' . $esc($link) . '">' . $esc(trim((string) $item->params->get('hsi_link_text', '')) ?: get_string('hotspot_more', 'local_moon')) . '</a>';
    }
    $cards .= '</div>';
}
echo '</div>' . $cards . '</div>';

$root      = $element->style->child('.as-hotspot');
$root_dark = $element->style_dark->child('.as-hotspot');
$root->add_css('--as-hs-size', max(24, (int) $params->get('hs_marker_size', 36)) . 'px');
$root->add_css('--as-hs-width', max(160, (int) $params->get('hs_card_width', 280)) . 'px');
foreach (['hs_marker_bg' => '--as-hs-marker-bg', 'hs_marker_color' => '--as-hs-marker-color', 'hs_card_bg' => '--as-hs-card-bg', 'hs_card_color' => '--as-hs-card-color'] as $name => $property) {
    $color = style::get_color($params->get($name, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}
foreach (['hs_title_font' => '.as-hs-title', 'hs_text_font' => '.as-hs-text'] as $name => $selector) {
    $font_style = $params->get($name, null);
    if (!empty($font_style)) {
        style::render_typography('#' . $element->id . ' ' . $selector, $font_style, null, $element->is_root);
    }
}
