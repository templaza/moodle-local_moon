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
 * Tabs widget (ported from Astroid).
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\element\layout;
use local_moon\library\framework;
use local_moon\library\helper\style;
use local_moon\library\helper\sub_form;

$params = $this->params;
$element = $this;
$tabs = (new sub_form($params->get('tabs', '')))->get_data();
if (!count($tabs)) {
    return false;
}
framework::get_document()->load_widget_asset('tabs', [], ['tabs.js']);

$option = static function ($name, array $allowed) use ($params) {
    $value = (string) $params->get($name, $allowed[0]);
    return in_array($value, $allowed, true) ? $value : $allowed[0];
};
$esc = static fn($value) => s((string) $value);
$tabs_style = $option('tabs_style', ['tabs', 'pills', 'underline']);
$position = $option('tabs_position', ['top', 'start', 'end']);
$align = $position === 'top' ? $option('tabs_align', ['start', 'center', 'end', 'fill']) : 'start';
$mobile = $option('tabs_mobile', ['scroll', 'accordion']);
$icon_position = $option('tabs_icon_position', ['start', 'top']);
$vertical = $position !== 'top';

// A sub layout that holds these tabs again would never end.
static $open_sublayouts = [];

$nav = '';
$panels = '';
foreach (array_values($tabs) as $key => $tab) {
    $id = $element->id . '-' . $key;
    $active = $key === 0;
    $icon = trim((string) $tab->params->get('icon', ''));
    $label = ($icon !== '' ? '<i class="as-tabs__icon ' . $esc($icon) . '" aria-hidden="true"></i>' : '')
        . '<span class="as-tabs__title">' . format_string((string) $tab->params->get('title', '')) . '</span>';

    $content = '';
    if ($tab->params->get('content_type', 'text') === 'sublayout') {
        $source = (string) $tab->params->get('sublayout', '');
        if ($source !== '' && !isset($open_sublayouts[$source])) {
            $open_sublayouts[$source] = true;
            $content = layout::render_sublayout($source, 'layouts', [], 'sublayout');
            unset($open_sublayouts[$source]);
        }
    } else {
        $content = format_text((string) $tab->params->get('content', ''), FORMAT_HTML);
    }

    $nav .= '<button type="button" class="nav-link' . ($active ? ' active' : '') . '" id="tab-' . $id . '" role="tab"'
        . ' aria-controls="tabpanel-' . $id . '" aria-selected="' . ($active ? 'true' : 'false') . '"'
        . ($active ? '' : ' tabindex="-1"') . '>' . $label . '</button>';

    if ($mobile === 'accordion') {
        $panels .= '<button type="button" class="as-tabs__toggle" aria-controls="tabpanel-' . $id . '" aria-expanded="'
            . ($active ? 'true' : 'false') . '">' . $label . '</button>';
    }
    $panels .= '<div class="tab-pane' . ($active ? ' active' : '') . '" id="tabpanel-' . $id . '" role="tabpanel"'
        . ' aria-labelledby="tab-' . $id . '" tabindex="0">' . $content . '</div>';
}

echo '<div class="as-tabs as-tabs--' . $tabs_style . ' as-tabs--' . $position . ' as-tabs--align-' . $align
    . ' as-tabs--mobile-' . $mobile . ' as-tabs--icon-' . $icon_position . '">';
echo '<div class="as-tabs__nav nav nav-' . $tabs_style . '" role="tablist"'
    . ($vertical ? ' aria-orientation="vertical"' : '') . '>' . $nav . '</div>';
echo '<div class="as-tabs__content tab-content">' . $panels . '</div>';
echo '</div>';

$root = $element->style->child('.as-tabs');
$root->add_css('--ast-gap', (int) $params->get('tabs_gap', 24) . 'px');
if ($vertical) {
    $root->add_css('--ast-nav-width', max(10, min(60, (int) $params->get('tabs_nav_width', 25))) . '%');
}

// Colours of the tabs, and of the headings they turn into on a phone.
$states = [
    '' => ['.nav-link', '.as-tabs__toggle'],
    '_hover' => ['.nav-link:hover', '.as-tabs__toggle:hover'],
    '_active' => ['.nav-link.active', '.as-tabs__toggle[aria-expanded=true]'],
];
foreach ($states as $state => $selectors) {
    $color = style::get_color($params->get('color' . $state, ''));
    $bgcolor = style::get_color($params->get('bgcolor' . $state, ''));
    foreach ($selectors as $selector) {
        $element->style->child($selector)->add_css('color', $color['light']);
        $element->style_dark->child($selector)->add_css('color', $color['dark']);
        $element->style->child($selector)->add_css('background-color', $bgcolor['light']);
        $element->style_dark->child($selector)->add_css('background-color', $bgcolor['dark']);
    }
}

$title_font_style = $params->get('title_font_style');
if (!empty($title_font_style)) {
    style::render_typography('#' . $element->id . ' .nav-link, #' . $element->id . ' .as-tabs__toggle', $title_font_style,
        null, $element->is_root);
}
$title_padding = $params->get('title_padding', '');
if (!empty($title_padding)) {
    style::set_spacing_style($element->style->child('.nav-link'), $title_padding);
    style::set_spacing_style($element->style->child('.as-tabs__toggle'), $title_padding);
}
$title_radius = $params->get('title_radius', '');
if (!empty($title_radius)) {
    style::set_spacing_style($element->style->child('.nav-link'), $title_radius, 'radius');
}

$content_font_style = $params->get('content_font_style');
if (!empty($content_font_style)) {
    style::render_typography('#' . $element->id . ' .tab-pane', $content_font_style, null, $element->is_root);
}
$content_padding = $params->get('content_padding', '');
if (!empty($content_padding)) {
    style::set_spacing_style($element->style->child('.tab-pane'), $content_padding);
}
$bgcolor_content = style::get_color($params->get('bgcolor_content', ''));
$element->style->child('.tab-pane')->add_css('background-color', $bgcolor_content['light']);
$element->style_dark->child('.tab-pane')->add_css('background-color', $bgcolor_content['dark']);
