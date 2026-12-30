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
 * Table widget (ported from Astroid).
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\style;

$params = $this->params;
$element = $this;
$data = trim((string) $params->get('table_data', ''), "\r\n");
if (trim($data) === '') {
    return false;
}

// Cells copied from a spreadsheet are separated by tabs. In CSV the first line tells the separator.
$line = strtok($data, "\r\n");
$separator = ',';
$most = 0;
foreach (["\t", ';', '|', ','] as $candidate) {
    if (substr_count($line, $candidate) > $most) {
        $most = substr_count($line, $candidate);
        $separator = $candidate;
        if ($candidate === "\t") {
            break;
        }
    }
}
$rows = [];
$width = 0;
$stream = fopen('php://temp', 'r+');
fwrite($stream, $data);
rewind($stream);
while (($cells = fgetcsv($stream, null, $separator, '"', '')) !== false) {
    if ($cells === [null]) {
        continue;
    }
    $rows[] = array_map(static fn($cell) => trim((string) $cell), $cells);
    $width = max($width, count($cells));
}
fclose($stream);
if (!$rows) {
    return false;
}

// Simple HTML is kept, cleaned by Moodle and cut down to tags that fit in a cell. Without tags a "<" is only a character.
$allowed = '<a><b><br><code><del><em><i><img><small><span><strong><sub><sup><u>';
$html = static fn($value) => preg_match('~<[a-z/]~i', $value)
    ? strip_tags(format_text($value, FORMAT_HTML), $allowed)
    : nl2br(s($value));
$plain = static fn($value) => trim(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

$stack = $params->get('table_mobile', 'scroll') === 'stack';
$caption = trim((string) $params->get('table_caption', ''));
$head_column = (int) $params->get('table_head_column', 0) === 1;
$highlight = (int) $params->get('table_highlight', 0);
$align = (string) $params->get('table_align', 'start');
$head = (int) $params->get('table_head_row', 1) === 1 && count($rows) > 1 ? array_shift($rows) : [];

$class = 'as-table table mb-0';
$border = (string) $params->get('table_border', 'rows');
if ($border === 'all') {
    $class .= ' table-bordered';
} else if ($border === 'none') {
    $class .= ' table-borderless';
}
$class .= (int) $params->get('table_striped', 0) ? ' table-striped' : '';
$class .= (int) $params->get('table_hover', 0) ? ' table-hover' : '';
$class .= (int) $params->get('table_compact', 0) ? ' table-sm' : '';
$class .= in_array($align, ['center', 'end'], true) ? ' as-table--' . $align : '';
$class .= $stack ? ' as-table--stack' : '';

// A table that is shown as blocks is no table for a screen reader any more, unless its roles are told.
$role = static fn($name) => $stack ? ' role="' . $name . '"' : '';
$cell_class = static fn($index) => $index + 1 === $highlight ? ' class="is-highlighted"' : '';

if (!$stack) {
    // Focusable, so that a wide table can be scrolled with the keyboard.
    echo '<div class="table-responsive" tabindex="0"'
        . ($caption !== '' ? ' role="region" aria-label="' . s($caption) . '"' : '') . '>';
}
echo '<table class="' . $class . '"' . $role('table') . '>';
if ($caption !== '') {
    echo '<caption>' . format_string($caption) . '</caption>';
}
if ($head) {
    echo '<thead' . $role('rowgroup') . '><tr' . $role('row') . '>';
    for ($i = 0; $i < $width; $i++) {
        echo '<th scope="col"' . $role('columnheader') . $cell_class($i) . '>' . $html($head[$i] ?? '') . '</th>';
    }
    echo '</tr></thead>';
}
echo '<tbody' . $role('rowgroup') . '>';
foreach ($rows as $row) {
    echo '<tr' . $role('row') . '>';
    for ($i = 0; $i < $width; $i++) {
        $label = $stack && ($head[$i] ?? '') !== '' ? ' data-label="' . s($plain($head[$i])) . '"' : '';
        if ($i === 0 && $head_column) {
            echo '<th scope="row"' . $role('rowheader') . $cell_class($i) . $label . '>' . $html($row[$i] ?? '') . '</th>';
        } else {
            echo '<td' . $role('cell') . $cell_class($i) . $label . '>' . $html($row[$i] ?? '') . '</td>';
        }
    }
    echo '</tr>';
}
echo '</tbody></table>';
if (!$stack) {
    echo '</div>';
}

$head_font_style = $params->get('head_font_style');
if (!empty($head_font_style)) {
    style::render_typography('#' . $element->id . ' .as-table th', $head_font_style, null, $element->is_root);
}
$content_font_style = $params->get('content_font_style');
if (!empty($content_font_style)) {
    style::render_typography('#' . $element->id . ' .as-table td', $content_font_style, null, $element->is_root);
}
$head_bgcolor = style::get_color($params->get('head_bgcolor', ''));
$element->style->child('.as-table thead')->add_css('--as-table-head-bg', $head_bgcolor['light']);
$element->style_dark->child('.as-table thead')->add_css('--as-table-head-bg', $head_bgcolor['dark']);
$highlight_color = style::get_color($params->get('table_highlight_color', ''));
$element->style->child('.as-table')->add_css('--ast-highlight', $highlight_color['light']);
$element->style_dark->child('.as-table')->add_css('--ast-highlight', $highlight_color['dark']);
