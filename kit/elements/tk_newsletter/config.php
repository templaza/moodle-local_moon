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
 * Moon element tk_newsletter: options.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class moon_element_tk_newsletter extends \local_moon\kit\widget {
    /** @var string Element type. */
    const TYPE = 'tk_newsletter';

    /** @var string Icon in the layout builder. */
    const ICON = 'fa-solid fa-envelope-open-text';

    /**
     * Options of the element.
     *
     * @return array
     */
    protected function options(): array {
        return [
            'tk_hint' => self::text('kit_email_hint'),
            'tk_button' => self::text('kit_button'),
            'tk_success' => self::text('kit_success'),
            'tk_note' => self::text('kit_note'),
        ];
    }
}
