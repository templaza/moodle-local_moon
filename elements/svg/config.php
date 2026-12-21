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
 * Element form: svg.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: svg (ported from Astroid).
 */
class moon_element_svg extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'svg',
            'title' => 'SVG',
            'description' => 'Define different styles for SVG',
            'icon' => 'as-icon as-icon-vector',
            'category' => 'media',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('svg', [
            'group' => 'general',
            'type' => 'media',
            'label' => 'select_svg',
            'description' => 'select_svg_desc',
            'attributes' => [
                'media' => 'images',
            ],
        ]);
        $this->add_field('svg_width', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'svg_width',
            'description' => 'svg_width_desc',
            'attributes' => [
                'min' => 10,
                'max' => 1000,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => true,
            ],
            'default' => '160',
        ]);
        $this->add_field('svg_height', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'svg_height',
            'description' => 'svg_height_desc',
            'attributes' => [
                'min' => 10,
                'max' => 1000,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => true,
            ],
            'default' => '160',
        ]);
        $this->add_field('svg_color', [
            'group' => 'general',
            'type' => 'color',
            'label' => 'svg_color',
            'description' => 'svg_color_desc',
        ]);
    }
}
