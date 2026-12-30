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
 * Search widget (ported from Astroid): a search field for the courses or for the global search of Moodle.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\framework;
use local_moon\library\helper\style;

global $CFG;

$params = $this->params;
$element = $this;
$esc = static fn($value) => s((string) $value);
$overlay = $params->get('search_layout', 'field') === 'overlay';
$size = (string) $params->get('search_size', '');
$size = in_array($size, ['sm', 'lg'], true) ? $size : '';
$button_style = (string) $params->get('search_button_style', 'primary');
$styles = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];
$button_style = in_array($button_style, $styles, true) ? $button_style : 'primary';
// Moodle 4.x has Bootstrap 4, where a button in an input group needs a wrapper.
$bs5 = !isset($CFG->branch) || (int) $CFG->branch >= 500;
$id = 'search-' . $element->id;

// The global search only when the site has it and this visitor may use it. It asks for a login, so the courses
// are searched for everybody else.
$global = $params->get('search_source', 'courses') === 'global'
    && \core_search\manager::is_global_search_enabled()
    && isloggedin()
    && has_capability('moodle/search:query', \context_system::instance());
$action = new \moodle_url($global ? '/search/index.php' : '/course/search.php');
$field = $global ? 'q' : 'search';
$placeholder = trim((string) $params->get('search_placeholder', ''));
$placeholder = $placeholder !== ''
    ? format_string($placeholder, true, ['escape' => false])
    : get_string($global ? 'search' : 'searchcourses');

$button = '';
if ($overlay || (int) $params->get('search_button', 1) === 1) {
    $button = '<button type="submit" class="btn btn-' . $button_style . '" aria-label="' . $esc(get_string('search')) . '">'
        . '<i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>';
    if (!$bs5) {
        $button = '<div class="input-group-append">' . $button . '</div>';
    }
}
$form = '<form class="as-search__form" action="' . $esc($action->out(false)) . '" method="get" role="search">'
    . '<label class="visually-hidden sr-only" for="' . $id . '">' . $esc($placeholder) . '</label>'
    . '<div class="input-group' . ($size !== '' ? ' input-group-' . $size : '') . '">'
    . '<input type="search" name="' . $field . '" id="' . $id . '" class="form-control" placeholder="' . $esc($placeholder)
    . '" autocomplete="off" required>' . $button . '</div></form>';

echo '<div class="as-search">';
if ($overlay) {
    framework::get_document()->load_widget_asset('search', [], ['search.js']);
    echo '<button type="button" class="as-search__open" aria-haspopup="dialog" aria-label="' . $esc($placeholder) . '">'
        . '<i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>';
    echo '<dialog class="as-search__dialog" aria-label="' . $esc($placeholder) . '">'
        . '<button type="button" class="as-search__close" aria-label="' . $esc(get_string('closebuttontitle')) . '">'
        . '<i class="fa-solid fa-xmark" aria-hidden="true"></i></button>' . $form . '</dialog>';
} else {
    echo $form;
}
echo '</div>';

if ($overlay) {
    $element->style->child('.as-search__open')->add_css('font-size', (int) $params->get('search_icon_size', 20) . 'px');
    $icon_color = style::get_color($params->get('search_icon_color', ''));
    $element->style->child('.as-search__open')->add_css('color', $icon_color['light']);
    $element->style_dark->child('.as-search__open')->add_css('color', $icon_color['dark']);
}
