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
 * Element form: before / after.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: before / after (ported from Astroid).
 */
class moon_element_before_after extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'before_after',
            'title' => 'before_after_widget',
            'description' => 'before_after_widget_desc',
            'icon' => 'as-icon as-icon-picture',
            'category' => 'media',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('ba_options', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('ba_before', [
            'group' => 'general',
            'type' => 'media',
            'label' => 'before_after_before',
            'attributes' => [
                'media' => 'images',
            ],
        ]);
        $this->add_field('ba_before_label', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'before_after_before_text',
            'default' => 'Before',
        ]);
        $this->add_field('ba_after', [
            'group' => 'general',
            'type' => 'media',
            'label' => 'before_after_after',
            'attributes' => [
                'media' => 'images',
            ],
        ]);
        $this->add_field('ba_after_label', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'before_after_after_text',
            'default' => 'After',
        ]);
        $this->add_field('ba_alt', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'before_after_alt',
            'description' => 'before_after_alt_desc',
        ]);
        $this->add_field('ba_direction', [
            'group' => 'ba_options',
            'type' => 'list',
            'label' => 'before_after_direction',
            'options' => [
                'horizontal' => 'before_after_horizontal',
                'vertical' => 'before_after_vertical',
            ],
            'default' => 'horizontal',
        ]);
        $this->add_field('ba_ratio', [
            'group' => 'ba_options',
            'type' => 'list',
            'label' => 'before_after_ratio',
            'options' => [
                '16/9' => '16:9',
                '16/10' => '16:10',
                '4/3' => '4:3',
                '1/1' => '1:1',
                '3/4' => '3:4',
                '21/9' => '21:9',
            ],
            'default' => '16/10',
        ]);
        $this->add_field('ba_start', [
            'group' => 'ba_options',
            'type' => 'range',
            'label' => 'before_after_start',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '50',
        ]);
        $this->add_field('ba_radius', [
            'group' => 'ba_options',
            'type' => 'range',
            'label' => 'border_radius',
            'attributes' => [
                'min' => 0,
                'max' => 60,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '0',
        ]);
        $this->add_field('ba_handle_color', [
            'group' => 'ba_options',
            'type' => 'color',
            'label' => 'before_after_handle_color',
        ]);
    }
}
