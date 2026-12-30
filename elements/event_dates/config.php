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
 * Element form: events.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;
use local_moon\library\helper\form;
use local_moon\library\helper\font;

/**
 * Moon element: events (ported from Astroid).
 */
class moon_element_event_dates extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'event_dates',
            'title' => 'event_dates_widget',
            'description' => 'event_dates_widget_desc',
            'icon' => 'as-icon as-icon-calendar-check',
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
        $this->add_field('ev_style', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $evitemsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'evi_title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'evi_start' => [
                            'type' => 'calendar',
                            'label' => 'start_label',
                            'description' => 'event_dates_item_start_desc',
                            'attributes' => [
                                'format' => '%Y-%m-%d %H:%M:%S',
                                'showtime' => 1,
                                'timeformat' => 24,
                                'todaybutton' => 1,
                                'weeknumbers' => 1,
                                'filltable' => 1,
                                'singleheader' => 0,
                            ],
                        ],
                        'evi_end' => [
                            'type' => 'calendar',
                            'label' => 'end_label',
                            'description' => 'event_dates_item_end_desc',
                            'attributes' => [
                                'format' => '%Y-%m-%d %H:%M:%S',
                                'showtime' => 1,
                                'timeformat' => 24,
                                'todaybutton' => 1,
                                'weeknumbers' => 1,
                                'filltable' => 1,
                                'singleheader' => 0,
                            ],
                        ],
                        'evi_place' => [
                            'type' => 'text',
                            'label' => 'event_dates_item_place',
                        ],
                        'evi_text' => [
                            'type' => 'textarea',
                            'label' => 'text',
                        ],
                        'evi_image' => [
                            'type' => 'media',
                            'label' => 'image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'evi_price' => [
                            'type' => 'text',
                            'label' => 'price',
                            'attributes' => [
                                'hint' => '$45',
                            ],
                        ],
                        'evi_left' => [
                            'type' => 'text',
                            'label' => 'event_dates_item_left',
                            'description' => 'event_dates_item_left_desc',
                        ],
                        'evi_button' => [
                            'type' => 'text',
                            'label' => 'event_dates_item_button',
                        ],
                        'evi_link' => [
                            'type' => 'text',
                            'label' => 'link',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('ev_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'event_dates_items',
            'attributes' => [
                'form' => $evitemsform->render_json('subform'),
            ],
        ]);
        $this->add_field('ev_past', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'event_dates_past',
            'options' => [
                'hide' => 'event_dates_past_hide',
                'show' => 'event_dates_past_show',
            ],
            'default' => 'hide',
        ]);
        $this->add_field('ev_limit', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'event_dates_limit',
            'description' => 'event_dates_limit_desc',
            'attributes' => [
                'min' => 0,
                'max' => 50,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '0',
        ]);
        $this->add_field('ev_empty', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'event_dates_empty',
            'description' => 'event_dates_empty_desc',
        ]);
        $this->add_field('ev_few', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'event_dates_few',
            'description' => 'event_dates_few_desc',
            'attributes' => [
                'min' => 0,
                'max' => 50,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '5',
        ]);
        $this->add_field('ev_calendar', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'event_dates_calendar',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('ev_schema', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'event_dates_schema',
            'description' => 'event_dates_schema_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('ev_layout', [
            'group' => 'ev_style',
            'type' => 'list',
            'label' => 'feature_layout',
            'options' => [
                'list' => 'event_dates_layout_list',
                'cards' => 'feature_options',
            ],
            'default' => 'list',
        ]);
        $this->add_field('ev_months', [
            'group' => 'ev_style',
            'type' => 'radio',
            'label' => 'event_dates_months',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[ev_layout]==\'list\'',
        ]);
        $this->add_field('ev_time', [
            'group' => 'ev_style',
            'type' => 'list',
            'label' => 'event_dates_time',
            'options' => [
                '24' => '18:30',
                '12' => '6:30 PM',
            ],
            'default' => '24',
        ]);
        $this->add_field('ev_title_tag', [
            'group' => 'ev_style',
            'type' => 'list',
            'label' => 'html_element',
            'options' => [
                'h2' => 'h2',
                'h3' => 'h3',
                'h4' => 'h4',
                'h5' => 'h5',
                'h6' => 'h6',
                'div' => 'div',
            ],
            'default' => 'h3',
        ]);
        $this->add_field('ev_button_style', [
            'group' => 'ev_style',
            'type' => 'list',
            'label' => 'event_dates_button_style',
            'options' => [
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'success' => 'Success',
                'light' => 'Light',
                'dark' => 'Dark',
                'outline-primary' => 'Outline Primary',
                'outline-secondary' => 'Outline Secondary',
                'link' => 'Link',
            ],
            'default' => 'primary',
        ]);
        $this->add_field('ev_accent', [
            'group' => 'ev_style',
            'type' => 'color',
            'label' => 'event_dates_accent',
        ]);
        $this->add_field('ev_title_font', [
            'group' => 'ev_style',
            'type' => 'typography',
            'label' => 'event_dates_title_font',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
