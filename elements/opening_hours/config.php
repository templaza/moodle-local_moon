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
 * Element form: opening hours.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;
use local_moon\library\helper\font;

/**
 * Moon element: opening hours (ported from Astroid).
 */
class moon_element_opening_hours extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'opening_hours',
            'title' => 'opening_hours_widget',
            'description' => 'opening_hours_widget_desc',
            'icon' => 'fa-regular fa-clock',
            'category' => 'utility',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Typography field options shared by every font style field.
     *
     * @return array
     */
    protected static function typography_attributes(): array {
        return [
            'options' => [
                'colorpicker' => true,
                'stylepicker' => true,
                'fontpicker' => true,
                'sizepicker' => true,
                'letterspacingpicker' => true,
                'lineheightpicker' => true,
                'weightpicker' => true,
                'transformpicker' => true,
                'columns' => 1,
                'preview' => false,
                'collapse' => true,
                'system_fonts' => font::get_system_fonts(),
                'text_transform_options' => font::text_transform(),
                'lang' => font::font_properties(),
            ],
            'lang' => font::font_properties(),
            'value' => font::$get_default_font_value,
        ];
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('oh_options', [
            'type' => 'group',
            'label' => 'opening_hours_options',
        ]);
        $this->add_field('oh_styles', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        // The names of the days come from Moodle itself, so they follow the language of the site.
        $days = [
            'mon' => 'monday',
            'tue' => 'tuesday',
            'wed' => 'wednesday',
            'thu' => 'thursday',
            'fri' => 'friday',
            'sat' => 'saturday',
            'sun' => 'sunday',
        ];
        foreach ($days as $key => $day) {
            $field = [
                'group' => 'general',
                'type' => 'text',
                'label' => get_string($day, 'calendar'),
            ];
            if ($key === 'mon') {
                $field['description'] = 'opening_hours_day_desc';
            }
            if ($key !== 'sun') {
                $field['attributes'] = ['hint' => $key === 'sat' ? '10:00-14:00' : '09:00-12:30, 14:00-18:00'];
            }
            $this->add_field('oh_' . $key, $field);
        }
        $this->add_field('oh_special', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'opening_hours_special',
            'description' => 'opening_hours_special_desc',
            'attributes' => [
                'hint' => '2027-12-24 | 09:00-13:00 | Christmas Eve',
            ],
        ]);
        $this->add_field('oh_status', [
            'group' => 'oh_options',
            'type' => 'radio',
            'label' => 'opening_hours_status',
            'description' => 'opening_hours_status_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('oh_today', [
            'group' => 'oh_options',
            'type' => 'radio',
            'label' => 'opening_hours_today',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('oh_group', [
            'group' => 'oh_options',
            'type' => 'radio',
            'label' => 'opening_hours_group',
            'description' => 'opening_hours_group_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('oh_first', [
            'group' => 'oh_options',
            'type' => 'list',
            'label' => 'opening_hours_first',
            'options' => [
                'monday' => get_string('monday', 'calendar'),
                'sunday' => get_string('sunday', 'calendar'),
            ],
            'default' => 'monday',
        ]);
        $this->add_field('oh_time', [
            'group' => 'oh_options',
            'type' => 'list',
            'label' => 'opening_hours_time',
            'options' => [
                '24' => 'opening_hours_time_24',
                '12' => 'opening_hours_time_12',
            ],
            'default' => '24',
        ]);
        $this->add_field('oh_closed', [
            'group' => 'oh_options',
            'type' => 'text',
            'label' => 'opening_hours_closed_text',
            'description' => 'opening_hours_closed_text_desc',
        ]);
        $this->add_field('oh_divider', [
            'group' => 'oh_styles',
            'type' => 'radio',
            'label' => 'opening_hours_divider',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('oh_open_color', [
            'group' => 'oh_styles',
            'type' => 'color',
            'label' => 'opening_hours_open_color',
            'conditions' => '[oh_status]==1',
        ]);
        $this->add_field('oh_closed_color', [
            'group' => 'oh_styles',
            'type' => 'color',
            'label' => 'opening_hours_closed_color',
            'conditions' => '[oh_status]==1',
        ]);
        $this->add_field('oh_today_bg', [
            'group' => 'oh_styles',
            'type' => 'color',
            'label' => 'opening_hours_today_bg',
            'conditions' => '[oh_today]==1',
        ]);
        $this->add_field('oh_status_font', [
            'group' => 'oh_styles',
            'type' => 'typography',
            'label' => 'opening_hours_status_font',
            'attributes' => self::typography_attributes(),
            'conditions' => '[oh_status]==1',
        ]);
        $this->add_field('oh_day_font', [
            'group' => 'oh_styles',
            'type' => 'typography',
            'label' => 'opening_hours_day_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('oh_time_font', [
            'group' => 'oh_styles',
            'type' => 'typography',
            'label' => 'opening_hours_time_font',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
