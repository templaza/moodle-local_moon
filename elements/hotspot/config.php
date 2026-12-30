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
 * Element form: hotspot.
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
 * Moon element: hotspot (ported from Astroid).
 */
class moon_element_hotspot extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'hotspot',
            'title' => 'hotspot_widget',
            'description' => 'hotspot_widget_desc',
            'icon' => 'as-icon as-icon-map-marker',
            'category' => 'media',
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
        $this->add_field('hs_marker', [
            'type' => 'group',
            'label' => 'hotspot_marker_options',
        ]);
        $this->add_field('hs_card', [
            'type' => 'group',
            'label' => 'card_options',
        ]);
        $hsitemsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'hsi_title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'hsi_x' => [
                            'type' => 'range',
                            'label' => 'hotspot_x',
                            'description' => 'hotspot_x_desc',
                            'attributes' => [
                                'min' => 0,
                                'max' => 100,
                                'step' => 0.5,
                                'postfix' => '%',
                                'responsive' => false,
                            ],
                            'default' => '50',
                        ],
                        'hsi_y' => [
                            'type' => 'range',
                            'label' => 'hotspot_y',
                            'description' => 'hotspot_y_desc',
                            'attributes' => [
                                'min' => 0,
                                'max' => 100,
                                'step' => 0.5,
                                'postfix' => '%',
                                'responsive' => false,
                            ],
                            'default' => '50',
                        ],
                        'hsi_image' => [
                            'type' => 'media',
                            'label' => 'hotspot_item_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'hsi_text' => [
                            'type' => 'editor',
                            'label' => 'description',
                        ],
                        'hsi_link' => [
                            'type' => 'text',
                            'label' => 'link',
                        ],
                        'hsi_link_text' => [
                            'type' => 'text',
                            'label' => 'link_text',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('hs_image', [
            'group' => 'general',
            'type' => 'media',
            'label' => 'image',
            'attributes' => [
                'media' => 'images',
            ],
        ]);
        $this->add_field('hs_alt', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'hotspot_alt',
        ]);
        $this->add_field('hs_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'markers_label',
            'attributes' => [
                'form' => $hsitemsform->render_json('subform'),
            ],
        ]);
        $this->add_field('hs_marker_type', [
            'group' => 'hs_marker',
            'type' => 'list',
            'label' => 'hotspot_marker_type',
            'options' => [
                'plus' => 'hotspot_marker_plus',
                'number' => 'number',
            ],
            'default' => 'plus',
        ]);
        $this->add_field('hs_marker_size', [
            'group' => 'hs_marker',
            'type' => 'range',
            'label' => 'hotspot_marker_size',
            'attributes' => [
                'min' => 24,
                'max' => 80,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '36',
        ]);
        $this->add_field('hs_pulse', [
            'group' => 'hs_marker',
            'type' => 'radio',
            'label' => 'pulse',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('hs_marker_bg', [
            'group' => 'hs_marker',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('hs_marker_color', [
            'group' => 'hs_marker',
            'type' => 'color',
            'label' => 'color',
        ]);
        $this->add_field('hs_card_width', [
            'group' => 'hs_card',
            'type' => 'range',
            'label' => 'width',
            'attributes' => [
                'min' => 160,
                'max' => 480,
                'step' => 10,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '280',
        ]);
        $this->add_field('hs_title_tag', [
            'group' => 'hs_card',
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
            'default' => 'h5',
        ]);
        $this->add_field('hs_title_font', [
            'group' => 'hs_card',
            'type' => 'typography',
            'label' => 'hotspot_title_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('hs_text_font', [
            'group' => 'hs_card',
            'type' => 'typography',
            'label' => 'hotspot_text_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('hs_card_bg', [
            'group' => 'hs_card',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('hs_card_color', [
            'group' => 'hs_card',
            'type' => 'color',
            'label' => 'color',
        ]);
    }
}
