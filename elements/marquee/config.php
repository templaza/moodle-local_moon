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
 * Element form: marquee.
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
 * Moon element: marquee (ported from Astroid).
 */
class moon_element_marquee extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'marquee',
            'title' => 'Marquee',
            'description' => 'An endless scrolling band of text, icons or logos.',
            'icon' => 'fa-solid fa-arrows-left-right',
            'category' => 'media,utility',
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
        $this->add_field('mq_motion_options', [
            'type' => 'group',
            'label' => 'marquee_motion',
        ]);
        $this->add_field('mq_item_options', [
            'type' => 'group',
            'label' => 'marquee_item_style',
        ]);
        $mq_items_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'mq_text' => [
                            'type' => 'text',
                            'label' => 'stats_item_text',
                        ],
                        'mq_media' => [
                            'type' => 'list',
                            'label' => 'media_type',
                            'options' => [
                                '' => 'none',
                                'icon' => 'icon',
                                'image' => 'image',
                            ],
                            'default' => '',
                        ],
                        'mq_icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                            'conditions' => '[mq_media]==\'icon\'',
                        ],
                        'mq_image' => [
                            'type' => 'media',
                            'label' => 'select_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                            'conditions' => '[mq_media]==\'image\'',
                        ],
                        'mq_link' => [
                            'type' => 'text',
                            'label' => 'link',
                            'attributes' => [
                                'hint' => 'https://',
                            ],
                        ],
                        'mq_link_new_tab' => [
                            'type' => 'radio',
                            'label' => 'marquee_new_tab',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                            'conditions' => '[mq_link]!=\'\'',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('mq_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'stats_items',
            'attributes' => [
                'form' => $mq_items_form->render_json('subform'),
            ],
        ]);
        $this->add_field('mq_speed', [
            'group' => 'mq_motion_options',
            'type' => 'range',
            'label' => 'marquee_speed',
            'description' => 'marquee_speed_desc',
            'attributes' => [
                'min' => 5,
                'max' => 200,
                'step' => 1,
                'postfix' => 's',
                'responsive' => false,
            ],
            'default' => '40',
        ]);
        $this->add_field('mq_direction', [
            'group' => 'mq_motion_options',
            'type' => 'radio',
            'label' => 'marquee_direction',
            'options' => [
                'left' => 'left',
                'right' => 'right',
            ],
            'default' => 'left',
        ]);
        $this->add_field('mq_pause_hover', [
            'group' => 'mq_motion_options',
            'type' => 'radio',
            'label' => 'marquee_pause_hover',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('mq_fade_edges', [
            'group' => 'mq_motion_options',
            'type' => 'radio',
            'label' => 'marquee_fade_edges',
            'description' => 'marquee_fade_edges_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('mq_rotate', [
            'group' => 'mq_motion_options',
            'type' => 'range',
            'label' => 'rotate',
            'description' => 'marquee_rotate_desc',
            'attributes' => [
                'min' => -10,
                'max' => 10,
                'step' => 0.5,
                'postfix' => 'deg',
                'responsive' => false,
            ],
            'default' => '0',
        ]);
        $this->add_field('mq_gap', [
            'group' => 'mq_item_options',
            'type' => 'range',
            'label' => 'marquee_gap',
            'attributes' => [
                'min' => 0,
                'max' => 200,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '48',
        ]);
        $this->add_field('mq_separator', [
            'group' => 'mq_item_options',
            'type' => 'icons',
            'label' => 'marquee_separator',
            'description' => 'marquee_separator_desc',
        ]);
        $this->add_field('mq_font_style', [
            'group' => 'mq_item_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('mq_item_color', [
            'group' => 'mq_item_options',
            'type' => 'color',
            'label' => 'color',
        ]);
        $this->add_field('mq_item_color_hover', [
            'group' => 'mq_item_options',
            'type' => 'color',
            'label' => 'color_hover',
        ]);
        $this->add_field('mq_icon_size', [
            'group' => 'mq_item_options',
            'type' => 'range',
            'label' => 'icon_size',
            'attributes' => [
                'min' => 8,
                'max' => 200,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '24',
        ]);
        $this->add_field('mq_image_height', [
            'group' => 'mq_item_options',
            'type' => 'range',
            'label' => 'image_height',
            'attributes' => [
                'min' => 10,
                'max' => 300,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '40',
        ]);
        $this->add_field('mq_grayscale', [
            'group' => 'mq_item_options',
            'type' => 'radio',
            'label' => 'marquee_grayscale',
            'description' => 'marquee_grayscale_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
    }
}
