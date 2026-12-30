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
 * Element output: lottie.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\framework;

$params = $this->params;
$element = $this;

$option = static function ($name, array $allowed) use ($params) {
    $value = (string) $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$esc = static fn($value) => s((string) $value);
$safe_url = static fn($url) => preg_match('#^\s*(javascript|data|vbscript):#i', (string) $url) ? '' : trim((string) $url);
// People who manage Moon get a hint when the widget has nothing to play.
$editing = has_capability('local/moon:manage', \context_system::instance());

$file = $safe_url($params->get('lt_file', ''));
if ($file === '' || !preg_match('#\.json($|\?)#i', $file)) {
    if ($editing) {
        echo '<div class="alert alert-info mb-0">' . $esc(get_string('lottie_hint', 'local_moon')) . '</div>';
    }
    return false;
}
if (!preg_match('#^(https?:)?//#i', $file)) {
    $file = (new \moodle_url('/' . ltrim($file, '/')))->out(false);
}

framework::get_document()->load_widget_asset('lottie', ['lottie/style.css'], ['lottie/script.js']);

$trigger = $option('lt_trigger', ['view', 'hover', 'click', 'scroll']);
$loop    = (int) $params->get('lt_loop', 1) === 1 && $trigger !== 'scroll';
$alt     = trim((string) $params->get('lt_alt', ''));
$link    = $trigger !== 'click' ? $safe_url($params->get('lt_link', '')) : '';
// The player is only loaded when an animation comes near the visible part of the page.
$config  = [
    'file'    => $file,
    'player'  => (new \moodle_url('/local/moon/assets/widgets/lottie/lottie_light.min.js', ['v' => '5.13.0']))->out(false),
    'trigger' => $trigger,
    'loop'    => $loop,
    'speed'   => max(0.1, min(3, (float) $params->get('lt_speed', 1))),
];
$stage = '<span class="as-lt-stage"' . ($alt !== '' ? ' role="img" aria-label="' . $esc($alt) . '"' : ' aria-hidden="true"') . '></span>';

echo '<div class="as-lottie as-lt-' . $option('lt_align', ['center', 'start', 'end']) . '" data-as-lottie="' . $esc(json_encode($config)) . '">';
if ($trigger === 'click') {
    echo '<button type="button" class="as-lt-body"' . ($alt === '' ? ' aria-label="' . $esc(get_string('lottie_play', 'local_moon')) . '"' : '') . '>' . $stage . '</button>';
} elseif ($link !== '') {
    echo '<a class="as-lt-body" href="' . $esc($link) . '"' . ($alt === '' ? ' aria-label="' . $esc($link) . '"' : '') . '>' . $stage . '</a>';
} else {
    echo '<div class="as-lt-body">' . $stage . '</div>';
}
if ($trigger === 'view' && (int) $params->get('lt_control', 0)) {
    echo '<button type="button" class="as-lt-control" data-pause="' . $esc(get_string('lottie_pause', 'local_moon')) . '" data-play="' . $esc(get_string('lottie_play', 'local_moon')) . '" aria-label="' . $esc(get_string('lottie_play', 'local_moon')) . '" hidden></button>';
}
echo '</div>';
$element->style->child('.as-lottie')->add_css('--as-lt-width', max(20, min(1600, (int) $params->get('lt_width', 400))) . 'px');
