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

use moodle_page;

/**
 * Links that Moodle prints below the page ("Get the mobile app", "Data retention summary"): they belong to the last line of the
 * footer, which the element tk_copyright draws. The login pages have no footer, there they stand below the form.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
class footer_links {
    /** Place for more items in the list of the copyright line (templates/kit/copyright.mustache). */
    private const ITEMS = '<!--tk-footer-items-->';

    /** The same place when the line has no list yet. */
    private const NOLIST = '<!--tk-footer-list-->';

    /** @var string[] Links for the login page, printed by {@see core_renderer::footer()}. */
    private static $login = [];

    /**
     * Move the links into the footer.
     *
     * A page without the copyright line, such as the pages of a theme with a footer of its own, stays as it is.
     *
     * @param string $html Page made by the layout.
     * @param moodle_page $page
     * @return string
     */
    public static function place(string $html, moodle_page $page): string {
        global $OUTPUT;

        $mark = str_contains($html, self::ITEMS) ? self::ITEMS : (str_contains($html, self::NOLIST) ? self::NOLIST : '');
        $login = $mark === '' && $page->pagelayout === 'login' && $OUTPUT instanceof core_renderer;
        if ($mark === '' && !$login) {
            return $html;
        }
        $pattern = '~<div(?:\s+class="tool_dataprivacy")?>\s*('
            . '<a\b[^>]*\bhref="[^"]*/admin/tool/dataprivacy/summary\.php[^"]*"[^>]*>[^<]*</a>'
            . '|<a\b[^>]*\bclass="mobilelink"[^>]*>[^<]*</a>)\s*</div>~';
        if (!preg_match_all($pattern, $html, $found)) {
            return $html;
        }
        $html = str_replace($found[0], '', $html);
        if ($login) {
            self::$login = $found[1];
            return $html;
        }
        $items = '<li>' . implode('</li><li>', $found[1]) . '</li>';
        return str_replace($mark, $mark === self::ITEMS ? $items : '<ul>' . $items . '</ul>', $html);
    }

    /**
     * The links below the form of a login page.
     *
     * @return string HTML, empty on every other page.
     */
    public static function login(): string {
        $links = self::$login;
        self::$login = [];
        return $links ? \html_writer::div(implode(' ', $links), 'tk-login__links') : '';
    }
}
