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
 * Moon element tk_bento: options.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class moon_element_tk_bento extends \local_moon\kit\widget {
    /** @var string Element type. */
    const TYPE = 'tk_bento';

    /** @var string Icon in the layout builder. */
    const ICON = 'fa-solid fa-border-all';

    /**
     * Options of the element.
     *
     * @return array
     */
    protected function options(): array {
        return [
            'tk_items' => ['label' => 'kit_tiles', 'items' => [
                'title' => self::text('kit_title'),
                'text' => self::text('kit_text', '', 'textarea'),
                'value' => self::text('kit_value'),
                'icon' => ['type' => 'icons', 'label' => 'kit_icon'],
                'image' => ['type' => 'media', 'label' => 'kit_image'],
                'image_alt' => self::text('kit_image_alt'),
                'image_fit' => self::choice(
                    'kit_image_fit',
                    ['cover' => 'kit_image_cover', 'cutout' => 'kit_image_cutout'],
                    'cover'
                ),
                'lines' => self::text('kit_lines', '', 'textarea'),
                'progress' => self::text('kit_progress'),
                'bars' => self::text('kit_bars'),
                'link' => self::text('kit_button'),
                'url' => self::text('kit_url'),
                'tone' => self::tone(),
            ]],
        ];
    }
}
