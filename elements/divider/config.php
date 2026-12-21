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
 * Element form: divider.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: divider (ported from Astroid).
 */
class moon_element_divider extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'divider',
            'title' => 'Divider',
            'description' => 'Define different styles for Divider',
            'icon' => 'as-icon as-icon-page-break',
            'category' => 'utility',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('border_width', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'width',
            'attributes' => [
                'min' => 1,
                'max' => 300,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '1',
        ]);
        $this->add_field('type', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'type',
            'options' => [
                '' => 'Horizontal',
                'vertical' => 'Vertical',
            ],
            'default' => '',
        ]);
        $this->add_field('height_divider', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'height',
            'attributes' => [
                'min' => 10,
                'max' => 1000,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '60',
            'conditions' => '[type]==\'vertical\'',
        ]);
        $this->add_field('style', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'global_styles',
            'options' => [
                'solid' => 'Solid',
                'dashed' => 'Dashed',
                'dotted' => 'Dotted',
            ],
            'default' => 'solid',
        ]);
        $this->add_field('color', [
            'group' => 'general',
            'type' => 'color',
            'label' => 'color',
        ]);
    }
}
