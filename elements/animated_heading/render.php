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
 * Element output: animated_heading.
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

$before = trim((string) $params->get('ah_before', ''));
$after  = trim((string) $params->get('ah_after', ''));
$words  = preg_split('/\r\n|\r|\n/', (string) $params->get('ah_words', ''));
$words  = array_values(array_filter(array_map('trim', $words), 'strlen'));

if ($before === '' && $after === '' && !count($words)) {
    return;
}

$allowedTags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p'];
$tag         = $params->get('ah_html_element', 'h2');
$tag         = in_array($tag, $allowedTags, true) ? $tag : 'h2';

$effects   = ['typewriter', 'slide', 'fade', 'blur'];
$effect    = $params->get('ah_effect', 'typewriter');
$effect    = in_array($effect, $effects, true) ? $effect : 'typewriter';
$delay     = max(500, (int) $params->get('ah_delay', 2500));
$typeSpeed = max(10, (int) $params->get('ah_type_speed', 70));
$cursor    = (int) $params->get('ah_cursor', 1);
$loop      = (int) $params->get('ah_loop', 1);
$newLine   = (int) $params->get('ah_new_line', 0);
$highlight = $params->get('ah_highlight', '');
$highlight = in_array($highlight, ['underline', 'marker'], true) ? $highlight : '';

$esc = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$classes = ['as-animated-heading', 'as-ah-effect-' . $effect];
if ($effect === 'typewriter' && $cursor) {
    $classes[] = 'as-ah-has-cursor';
}
if ($highlight !== '') {
    $classes[] = 'as-ah-highlight-' . $highlight;
}

// Plain sentence for screen readers and search engines: the animated part is hidden from them.
$srText = trim(implode(' ', array_filter([$before, $words[0] ?? '', $after], 'strlen')));

echo '<' . $tag . ' class="' . implode(' ', $classes) . '" data-as-ah-effect="' . $esc($effect) . '" data-as-ah-delay="' . $delay . '" data-as-ah-speed="' . $typeSpeed . '" data-as-ah-loop="' . $loop . '">';
echo '<span class="visually-hidden">' . $esc($srText) . '</span>';
echo '<span class="as-ah-inner" aria-hidden="true">';
if ($before !== '') {
    echo '<span class="as-ah-before">' . $esc($before) . '</span>' . ($newLine ? '<br>' : ' ');
}
if (count($words)) {
    echo '<span class="as-ah-words">';
    foreach ($words as $index => $word) {
        echo '<span class="as-ah-word' . ($index === 0 ? ' is-active' : '') . '" data-as-ah-text="' . $esc($word) . '">' . $esc($word) . '</span>';
    }
    echo '</span>';
}
if ($after !== '') {
    echo ' <span class="as-ah-after">' . $esc($after) . '</span>';
}
echo '</span>';
echo '</' . $tag . '>';

$document = framework::get_document();
$document->load_widget_asset('animated_heading', ['animated_heading/style.css'], ['animated_heading/script.js']);

$style      = $element->style;
$style_dark = $element->style_dark;

$font_style = $params->get('ah_font_style', null);
if (!empty($font_style)) {
    style::render_typography('#' . $element->id . ' .as-animated-heading', $font_style, null, $element->is_root);
}
$heading_margin = $params->get('ah_heading_margin', '');
if (!empty($heading_margin)) {
    style::set_spacing_style($style->child('.as-animated-heading'), $heading_margin, 'margin');
}

$words_font_style = $params->get('ah_words_font_style', null);
if (!empty($words_font_style)) {
    style::render_typography('#' . $element->id . ' .as-ah-words', $words_font_style, null, $element->is_root);
}

if ($params->get('ah_words_color_type', 'color') === 'gradient') {
    $gradient = style::get_gradient_value($params->get('ah_words_gradient', ''));
    if ($gradient !== '') {
        $style->child('.as-ah-word')->add_css('background-image', $gradient);
        $style->child('.as-ah-word')->add_css('-webkit-background-clip', 'text');
        $style->child('.as-ah-word')->add_css('background-clip', 'text');
        $style->child('.as-ah-word')->add_css('-webkit-text-fill-color', 'transparent');
        $style->child('.as-ah-word')->add_css('color', 'transparent');
    }
} else {
    $words_color = style::get_color($params->get('ah_words_color', ''));
    $style->child('.as-ah-words')->add_css('color', $words_color['light']);
    $style_dark->child('.as-ah-words')->add_css('color', $words_color['dark']);
}

if ($highlight !== '') {
    $highlight_color = style::get_color($params->get('ah_highlight_color', ''));
    $style->child('.as-ah-words')->add_css('--as-ah-highlight', $highlight_color['light']);
    $style_dark->child('.as-ah-words')->add_css('--as-ah-highlight', $highlight_color['dark']);
}
