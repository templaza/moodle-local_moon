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
 * Element output: steps.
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
$items = (new sub_form($params->get('st_items', '')))->get_data();
if (!count($items)) {
    return false;
}

$document = framework::get_document();
$option = static function ($name, array $allowed) use ($params) {
    $value = $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$titletag = $option('st_title_tag', ['h4', 'h2', 'h3', 'h5', 'h6', 'div']);
$start = trim((string) $params->get('st_start', '1'));
$start = is_numeric($start) ? (int) $start : 1;
$layout = $option('st_layout', ['horizontal', 'vertical', 'alternate']);
$line = (int) $params->get('st_line', 1) === 1;
// The line can fill while the visitor scrolls past the steps (steps.js). Without the script every step looks reached.
$progress = $line && (int) $params->get('st_progress', 0) === 1;
$class = 'as-steps as-steps--' . $layout . ' as-steps--' . $option('st_marker', ['solid', 'outline', 'plain']);
$class .= $layout === 'horizontal' && $params->get('st_align', 'start') === 'center' ? ' as-steps--center' : '';
$class .= $line ? ' as-steps--line' : '';
$class .= $progress ? ' as-steps--progress' : '';
if ($progress) {
    $document->load_widget_asset('steps', [], ['steps.js']);
}

// Safari does not announce a list without markers as a list, so the role is written out.
echo '<ol class="' . $class . '" role="list"' . ($start !== 1 ? ' start="' . $start . '"' : '') . '>';
foreach ($items as $index => $item) {
    $title = trim((string) $item->params->get('sti_title', ''));
    $text = trim((string) $item->params->get('sti_text', ''));
    $icon = trim((string) $item->params->get('sti_icon', ''));
    $image = trim((string) $item->params->get('sti_image', ''));
    $label = trim((string) $item->params->get('sti_label', ''));
    $number = $start + $index;
    $hidden = '<span class="visually-hidden sr-only">' . $number . '</span>';

    echo '<li class="as-steps__item"><div class="as-steps__marker' . ($image !== '' ? ' as-steps__marker--image' : '') . '">';
    if ($image !== '') {
        echo '<img src="' . s($image) . '" alt="" loading="lazy">' . $hidden;
    } else if ($icon !== '') {
        if (str_contains($icon, 'as-icon')) {
            $document->load_as_icon();
        }
        echo '<i class="' . s($icon) . '" aria-hidden="true"></i>' . $hidden;
    } else {
        echo $number;
    }
    echo '</div><div class="as-steps__body">';
    if ($label !== '') {
        echo '<div class="as-steps__label">' . s($label) . '</div>';
    }
    if ($title !== '') {
        echo '<' . $titletag . ' class="as-steps__title">' . format_string($title) . '</' . $titletag . '>';
    }
    if ($text !== '') {
        echo '<div class="as-steps__text">' . format_text($text, FORMAT_HTML) . '</div>';
    }
    echo '</div></li>';
}
echo '</ol>';

$steps = $element->style->child('.as-steps');
$stepsdark = $element->style_dark->child('.as-steps');
$steps->add_css('--as-steps-size', max(24, min(120, (int) $params->get('st_size', 48))) . 'px');
$colors = [
    'st_color' => '--as-steps-color',
    'st_number_color' => '--as-steps-number-color',
    'st_line_color' => '--as-steps-line-color',
];
foreach ($colors as $name => $property) {
    $color = style::get_color($params->get($name, ''));
    $steps->add_css($property, $color['light']);
    $stepsdark->add_css($property, $color['dark']);
}
$fonts = [
    'st_title_font' => '.as-steps__title',
    'st_label_font' => '.as-steps__label',
    'st_text_font' => '.as-steps__text',
];
foreach ($fonts as $name => $selector) {
    $fontstyle = $params->get($name);
    if (!empty($fontstyle)) {
        style::render_typography('#' . $element->id . ' ' . $selector, $fontstyle, null, $element->is_root);
    }
}
