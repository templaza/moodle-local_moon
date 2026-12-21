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
 * Element form: countdown.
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
 * Moon element: countdown (ported from Astroid).
 */
class moon_element_countdown extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'countdown',
            'title' => 'Countdown',
            'description' => 'Countdown',
            'icon' => 'as-icon as-icon-timer',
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
        $this->add_field('numbers_options', [
            'type' => 'group',
            'label' => 'countdown_numbers_options',
            'description' => 'countdown_numbers_options_desc',
        ]);
        $this->add_field('label_options', [
            'type' => 'group',
            'label' => 'countdown_label_options',
            'description' => 'countdown_label_options_desc',
        ]);
        $this->add_field('countdown_options', [
            'type' => 'group',
            'label' => 'countdown_options',
            'description' => 'countdown_options_desc',
        ]);
        $this->add_field('expired_options', [
            'type' => 'group',
            'label' => 'countdown_expired_options',
            'description' => 'countdown_expired_options_desc',
        ]);
        $this->add_field('countdown_date', [
            'group' => 'general',
            'type' => 'calendar',
            'label' => 'miscell_coming_countdown_date',
            'description' => 'miscell_coming_countdown_date_desc',
            'attributes' => [
                'format' => '%Y-%m-%d %H:%M:%S',
                'showtime' => 1,
                'timeformat' => 24,
                'todaybutton' => 1,
                'weeknumbers' => 1,
                'filltable' => 1,
                'singleheader' => 0,
            ],
            'default' => '2030/09/18 00:15',
        ]);
        $this->add_field('finish_text', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'countdown_finish_text',
            'description' => 'countdown_finish_text_desc',
            'default' => 'The countdown event has ended',
        ]);
        $this->add_field('display_mode', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'display',
            'options' => [
                '' => 'display_inline',
                'd-block' => 'display_block',
            ],
            'default' => '',
        ]);
        $this->add_field('number_style', [
            'group' => 'numbers_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('label_style', [
            'group' => 'label_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('label_margin', [
            'group' => 'label_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('counter_bg_color', [
            'group' => 'countdown_options',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('counter_width', [
            'group' => 'countdown_options',
            'type' => 'range',
            'label' => 'width',
            'attributes' => [
                'min' => 30,
                'max' => 500,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '',
        ]);
        $this->add_field('counter_height', [
            'group' => 'countdown_options',
            'type' => 'range',
            'label' => 'height',
            'attributes' => [
                'min' => 30,
                'max' => 500,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '',
        ]);
        $this->add_field('counter_border', [
            'group' => 'countdown_options',
            'type' => 'border',
            'label' => 'border',
        ]);
        $this->add_field('counter_border_radius', [
            'group' => 'countdown_options',
            'type' => 'list',
            'label' => 'border_radius',
            'options' => [
                'rounded' => 'rounded',
                '0' => 'square',
                'circle' => 'circle',
                'pill' => 'pill',
            ],
            'default' => '0',
        ]);
        $this->add_field('counter_rounded_size', [
            'group' => 'countdown_options',
            'type' => 'list',
            'label' => 'rounded_size',
            'options' => [
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[counter_border_radius]==\'rounded\'',
        ]);
        $this->add_field('expired_style', [
            'group' => 'expired_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
