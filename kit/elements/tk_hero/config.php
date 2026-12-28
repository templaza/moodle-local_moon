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
 * Moon element tk_hero: options.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class moon_element_tk_hero extends \local_moon\kit\widget {
    /** @var string Element type. */
    const TYPE = 'tk_hero';

    /** @var string Icon in the layout builder. */
    const ICON = 'fa-solid fa-star';

    /**
     * Options of the element.
     *
     * @return array
     */
    protected function options(): array {
        return [
            'tk_eyebrow' => self::text('fx_eyebrow'),
            'tk_title' => self::text('kit_title_lines'),
            'tk_highlight' => self::text('kit_highlight'),
            'tk_text' => self::text('kit_text', '', 'textarea'),
            'tk_buttons' => ['label' => 'kit_buttons', 'items' => [
                'text' => self::text('kit_text'),
                'url' => self::text('kit_url'),
                'icon' => ['type' => 'icons', 'label' => 'kit_icon'],
                'style' => self::choice('kit_style', ['primary' => 'kit_style_primary', 'plain' => 'kit_style_plain'], 'primary'),
            ]],
            'tk_search' => self::toggle('kit_search', 0),
            'tk_search_hint' => self::text('kit_search_hint'),
            'tk_image' => ['type' => 'media', 'label' => 'kit_image'],
            'tk_image_alt' => self::text('kit_image_alt'),
            ...\local_moon\kit\photo::fields(),
            'tk_faces' => ['label' => 'kit_faces', 'items' => ['image' => ['type' => 'media', 'label' => 'kit_image']]],
            'tk_stars' => self::text('kit_stars'),
            'tk_proof' => self::text('kit_proof'),
            'tk_cards' => ['label' => 'kit_cards', 'items' => [
                'icon' => ['type' => 'icons', 'label' => 'kit_icon'],
                'image' => ['type' => 'media', 'label' => 'kit_image'],
                'title' => self::text('kit_title'),
                'text' => self::text('kit_text'),
                'url' => self::text('kit_url'),
            ]],
        ];
    }
}
