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
 * Element output: finder.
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

$option = static function ($name, array $allowed) use ($params) {
    $value = (string) $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$esc = static fn($value) => s((string) $value);
$safe_url = static fn($url) => preg_match('#^\s*(javascript|data|vbscript):#i', (string) $url) ? '' : trim((string) $url);

// Answers: one "Label | result, other result:2" per line. The number is the weight, 1 without one.
$questions = [];
foreach ((new sub_form($params->get('fd_questions', '')))->get_data() as $item) {
    $answers = [];
    foreach (preg_split('/\r\n|\r|\n/', (string) $item->params->get('fdq_answers', '')) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if ($parts[0] === '') {
            continue;
        }
        $points = [];
        foreach (array_filter(array_map('trim', explode(',', $parts[1] ?? '')), 'strlen') as $name) {
            $weight = 1;
            if (preg_match('/^(.+?)\s*:\s*(\d+(?:\.\d+)?)$/', $name, $match)) {
                [, $name, $weight] = $match;
            }
            $points[strtolower($name)] = (float) $weight;
        }
        $answers[] = [$parts[0], $points];
    }
    if ($answers) {
        $questions[] = [trim((string) $item->params->get('fdq_text', '')), trim((string) $item->params->get('fdq_help', '')), (int) $item->params->get('fdq_multiple', 0) === 1, $answers];
    }
}
$results = (new sub_form($params->get('fd_results', '')))->get_data();
if (!count($questions) || !count($results)) {
    // Only a manager of the layouts is told what is missing.
    if (has_capability('local/moon:manage', \context_system::instance())) {
        echo '<div class="alert alert-info mb-0">' . $esc(get_string('finder_hint', 'local_moon')) . '</div>';
    }
    return false;
}

framework::get_document()->load_widget_asset('finder', ['finder/style.css'], ['finder/script.js']);

$heading     = trim((string) $params->get('fd_heading', ''));
$tag         = $option('fd_heading_tag', ['h2', 'h3', 'h4', 'h5', 'h6', 'div']);
$sub_tag     = ['h2' => 'h3', 'h3' => 'h4', 'h4' => 'h5', 'h5' => 'h6', 'h6' => 'div', 'div' => 'div'][$tag];
$text        = trim((string) $params->get('fd_text', ''));
$button_cl   = preg_replace('/[^a-z-]/', '', (string) $params->get('fd_button_style', 'primary'));
$total       = count($questions);
$config      = ['show' => max(1, min(3, (int) $params->get('fd_show', 1))), 'progress' => get_string('finder_progress_count', 'local_moon', ['current' => '%1$s', 'total' => '%2$s']), 'next' => get_string('finder_next', 'local_moon'), 'finish' => get_string('finder_finish', 'local_moon')];

echo '<div class="as-finder as-fd-columns-' . $option('fd_columns', ['2', '1', '3']) . '" data-as-finder="' . $esc(json_encode($config)) . '">';
if ($heading !== '') {
    echo '<' . $tag . ' class="as-fd-heading">' . format_string($heading) . '</' . $tag . '>';
}
if ($text !== '') {
    echo '<p class="as-fd-text">' . nl2br($esc($text)) . '</p>';
}
echo '<form class="as-fd-form">';
if ((int) $params->get('fd_progress', 1)) {
    echo '<div class="as-fd-progress"><span class="as-fd-count">' . $esc(get_string('finder_progress_count', 'local_moon', ['current' => 1, 'total' => $total])) . '</span><span class="as-fd-bar" aria-hidden="true"><span style="width:' . round(100 / $total) . '%"></span></span></div>';
}
foreach ($questions as $index => [$question, $help, $multiple, $answers]) {
    $id = $element->id . '-fd-' . $index;
    echo '<fieldset class="as-fd-question"' . ($help !== '' ? ' aria-describedby="' . $id . '-help"' : '') . ($index ? ' hidden' : '') . '><legend tabindex="-1">' . $esc($question) . '</legend>';
    if ($help !== '') {
        echo '<p class="as-fd-help" id="' . $id . '-help">' . $esc($help) . '</p>';
    }
    echo '<div class="as-fd-answers">';
    foreach ($answers as [$label, $points]) {
        echo '<label class="as-fd-answer"><input type="' . ($multiple ? 'checkbox' : 'radio') . '" class="form-check-input" name="' . $id . '" data-points="' . $esc(json_encode((object) $points)) . '"><span>' . $esc($label) . '</span></label>';
    }
    echo '</div></fieldset>';
}
echo '<div class="as-fd-buttons"><button type="button" class="btn btn-link as-fd-back" hidden>' . $esc(get_string('finder_back', 'local_moon')) . '</button>'
    . '<button type="submit" class="btn btn-' . $button_cl . ' as-fd-next" disabled>' . $esc($total > 1 ? $config['next'] : $config['finish']) . '</button></div>';
echo '</form>';

echo '<div class="as-fd-result" hidden>';
echo '<' . $sub_tag . ' class="as-fd-result-heading" tabindex="-1">' . $esc($params->get('fd_result_heading', '')) . '</' . $sub_tag . '>';
echo '<div class="as-fd-cards">';
foreach ($results as $item) {
    $title  = trim((string) $item->params->get('fdr_title', ''));
    $image  = trim((string) $item->params->get('fdr_image', ''));
    $body   = trim((string) $item->params->get('fdr_text', ''));
    $button = trim((string) $item->params->get('fdr_button', ''));
    $link   = $safe_url($item->params->get('fdr_link', ''));
    echo '<div class="as-fd-card" data-name="' . $esc(strtolower(trim((string) $item->params->get('fdr_name', '')))) . '">';
    if ($image !== '') {
        echo '<img src="' . $esc($image) . '" alt="" loading="lazy" decoding="async">';
    }
    echo '<div class="as-fd-card-body"><div class="as-fd-card-title h4">' . $esc($title) . '</div>';
    if ($body !== '') {
        echo '<div class="as-fd-card-text">' . format_text($body, FORMAT_HTML) . '</div>';
    }
    if ($button !== '' && $link !== '') {
        echo '<a class="btn btn-' . $button_cl . '" href="' . $esc($link) . '">' . $esc($button) . '</a>';
    }
    echo '</div></div>';
}
echo '</div><button type="button" class="btn btn-link as-fd-restart">' . $esc(get_string('finder_restart', 'local_moon')) . '</button></div>';
echo '</div>';

$root      = $element->style->child('.as-finder');
$root_dark = $element->style_dark->child('.as-finder');
foreach (['fd_accent' => '--as-fd-accent', 'fd_bg' => 'background-color', 'fd_color' => 'color'] as $name => $property) {
    $color = style::get_color($params->get($name, ''));
    $root->add_css($property, $color['light']);
    $root_dark->add_css($property, $color['dark']);
}
foreach (['fd_heading_font' => '.as-fd-heading', 'fd_question_font' => '.as-fd-question legend'] as $name => $selector) {
    $font_style = $params->get($name, null);
    if (!empty($font_style)) {
        style::render_typography('#' . $element->id . ' ' . $selector, $font_style, null, $element->is_root);
    }
}
