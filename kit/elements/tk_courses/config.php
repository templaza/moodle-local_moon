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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Moon element tk_courses: options.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class moon_element_tk_courses extends \local_moon\kit\widget {
    /** @var string Element type. */
    const TYPE = 'tk_courses';

    /** @var string Icon in the layout builder. */
    const ICON = 'fa-solid fa-graduation-cap';

    /**
     * Options of the element.
     *
     * @return array
     */
    protected function options(): array {
        return [
            'tk_limit' => self::text('kit_limit', '6'),
            'tk_sort' => self::choice('kit_sort', ['first' => 'kit_sort_first', 'latest' => 'kit_sort_latest'], 'first'),
            'tk_categories' => self::text('kit_only_categories'),
            'tk_tabs' => ['label' => 'kit_tabs', 'items' => [
                'title' => self::text('kit_title'),
                'categories' => self::text('kit_tab_categories'),
            ]],
            'tk_button' => self::text('kit_button'),
            'tk_button_url' => self::text('kit_url'),
        ];
    }
}
