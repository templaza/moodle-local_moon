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
 * Element form: Search.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: search (ported from Astroid).
 */
class moon_element_search extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'search',
            'title' => 'search_widget',
            'description' => 'search_widget_desc',
            'icon' => 'fa-solid fa-magnifying-glass',
            'category' => 'system',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('widget_styles', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('search_layout', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'feature_layout',
            'options' => [
                'field' => 'search_layout_field',
                'overlay' => 'search_layout_overlay',
            ],
            'default' => 'field',
        ]);
        $this->add_field('search_source', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'search_source',
            'description' => 'search_source_desc',
            'options' => [
                'courses' => 'search_source_courses',
                'global' => 'search_source_global',
            ],
            'default' => 'courses',
        ]);
        $this->add_field('search_placeholder', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'search_placeholder',
            'description' => 'search_placeholder_desc',
        ]);
        $this->add_field('search_button', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'show_button',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[search_layout]==\'field\'',
        ]);
        $this->add_field('search_size', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'search_size',
            'options' => [
                '' => 'default',
                'sm' => 'sm',
                'lg' => 'lg',
            ],
            'default' => '',
        ]);
        $this->add_field('search_button_style', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'button_style',
            'options' => [
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'success' => 'Success',
                'danger' => 'Danger',
                'warning' => 'Warning',
                'info' => 'Info',
                'light' => 'Light',
                'dark' => 'Dark',
            ],
            'default' => 'primary',
            'conditions' => '[search_layout]==\'field\' AND [search_button]==1',
        ]);
        $this->add_field('search_icon_size', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'icon_size',
            'attributes' => [
                'min' => 10,
                'max' => 60,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '20',
            'conditions' => '[search_layout]==\'overlay\'',
        ]);
        $this->add_field('search_icon_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'icon_color',
            'conditions' => '[search_layout]==\'overlay\'',
        ]);
    }
}
