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

namespace local_moon\kit;

/**
 * Formatted text as one line without markup, for summaries on cards and banners.
 *
 * html_to_text() is made for mails: it writes bold words and headings in capitals.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
class plain_text {
    /**
     * The words of a formatted text.
     *
     * @param string $html Text that went through format_text().
     * @return string Not escaped.
     */
    public static function from_html(string $html): string {
        // Paragraphs, lines and list items are separate words.
        $html = preg_replace('~<(?:br|/?(?:p|div|li|ul|ol|h[1-6]|tr|td|th|blockquote|pre))\b[^>]*>~i', ' $0', $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
