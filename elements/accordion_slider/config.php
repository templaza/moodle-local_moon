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
 * Element form: accordion slider.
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
 * Moon element: accordion slider (ported from Astroid).
 */
class moon_element_accordion_slider extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'accordion_slider',
            'title' => 'accordion_slider_widget',
            'description' => 'accordion_slider_widget_desc',
            'icon' => 'fa-solid fa-table-columns',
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
        $this->add_field('acs_layout_options', [
            'type' => 'group',
            'label' => 'feature_layout',
        ]);
        $this->add_field('acs_behavior_options', [
            'type' => 'group',
            'label' => 'accordion_slider_behavior',
        ]);
        $this->add_field('acs_panel_options', [
            'type' => 'group',
            'label' => 'accordion_slider_panel_style',
        ]);
        $this->add_field('acs_text_options', [
            'type' => 'group',
            'label' => 'accordion_slider_text_style',
        ]);
        $this->add_field('acs_button_options', [
            'type' => 'group',
            'label' => 'accordion_slider_button_style',
        ]);
        $acsitemsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'acs_title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'acs_meta' => [
                            'type' => 'text',
                            'label' => 'meta',
                            'description' => 'accordion_slider_meta_desc',
                        ],
                        'acs_subtitle' => [
                            'type' => 'text',
                            'label' => 'accordion_slider_subtitle',
                            'description' => 'accordion_slider_subtitle_desc',
                        ],
                        'acs_label' => [
                            'type' => 'text',
                            'label' => 'accordion_slider_bar_label',
                            'description' => 'accordion_slider_bar_label_desc',
                        ],
                        'acs_status' => [
                            'type' => 'text',
                            'label' => 'accordion_slider_status',
                            'description' => 'accordion_slider_status_desc',
                        ],
                        'acs_image' => [
                            'type' => 'media',
                            'label' => 'select_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'acs_description' => [
                            'type' => 'editor',
                            'label' => 'description',
                        ],
                        'acs_stats' => [
                            'type' => 'textarea',
                            'label' => 'accordion_slider_stats',
                            'description' => 'accordion_slider_stats_desc',
                            'attributes' => [
                                'hint' => 'Forest age | 410 y',
                            ],
                        ],
                        'acs_link' => [
                            'type' => 'text',
                            'label' => 'link',
                            'attributes' => [
                                'hint' => 'https://',
                            ],
                        ],
                        'acs_link_title' => [
                            'type' => 'text',
                            'label' => 'link_text',
                            'attributes' => [
                                'hint' => 'View More',
                            ],
                            'conditions' => '[acs_link]!=\'\'',
                        ],
                        'acs_link_new_tab' => [
                            'type' => 'radio',
                            'label' => 'accordion_slider_marquee_new_tab',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                            'conditions' => '[acs_link]!=\'\'',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('acs_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'accordion_slider_items',
            'attributes' => [
                'form' => $acsitemsform->render_json('subform'),
            ],
        ]);
        $this->add_field('acs_height', [
            'group' => 'acs_layout_options',
            'type' => 'range',
            'label' => 'height',
            'description' => 'accordion_slider_height_desc',
            'attributes' => [
                'min' => 300,
                'max' => 1200,
                'step' => 10,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '640',
        ]);
        $this->add_field('acs_visible', [
            'group' => 'acs_layout_options',
            'type' => 'range',
            'label' => 'accordion_slider_visible',
            'description' => 'accordion_slider_visible_desc',
            'attributes' => [
                'min' => 2,
                'max' => 8,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '3',
        ]);
        $this->add_field('acs_open_width', [
            'group' => 'acs_layout_options',
            'type' => 'range',
            'label' => 'accordion_slider_open_width',
            'description' => 'accordion_slider_open_width_desc',
            'attributes' => [
                'min' => 30,
                'max' => 90,
                'step' => 1,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '62',
        ]);
        $this->add_field('acs_gap', [
            'group' => 'acs_layout_options',
            'type' => 'range',
            'label' => 'accordion_slider_marquee_gap',
            'attributes' => [
                'min' => 0,
                'max' => 60,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '16',
        ]);
        $this->add_field('acs_start', [
            'group' => 'acs_layout_options',
            'type' => 'range',
            'label' => 'accordion_slider_start',
            'description' => 'accordion_slider_start_desc',
            'attributes' => [
                'min' => 1,
                'max' => 20,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '1',
        ]);
        $this->add_field('acs_trigger', [
            'group' => 'acs_behavior_options',
            'type' => 'radio',
            'label' => 'accordion_slider_trigger',
            'options' => [
                'click' => 'accordion_slider_trigger_click',
                'hover' => 'accordion_slider_trigger_hover',
            ],
            'default' => 'click',
        ]);
        $this->add_field('acs_speed', [
            'group' => 'acs_behavior_options',
            'type' => 'range',
            'label' => 'animation_duration',
            'attributes' => [
                'min' => 200,
                'max' => 2000,
                'step' => 50,
                'postfix' => 'ms',
                'responsive' => false,
            ],
            'default' => '700',
        ]);
        $this->add_field('acs_autoplay', [
            'group' => 'acs_behavior_options',
            'type' => 'radio',
            'label' => 'autoplay',
            'description' => 'accordion_slider_autoplay_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('acs_interval', [
            'group' => 'acs_behavior_options',
            'type' => 'range',
            'label' => 'interval',
            'attributes' => [
                'min' => 2,
                'max' => 20,
                'step' => 1,
                'postfix' => 'seconds',
                'responsive' => false,
            ],
            'default' => '6',
            'conditions' => '[acs_autoplay]==1',
        ]);
        $this->add_field('acs_navigation', [
            'group' => 'acs_behavior_options',
            'type' => 'radio',
            'label' => 'navigation',
            'description' => 'accordion_slider_navigation_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('acs_numbering', [
            'group' => 'acs_behavior_options',
            'type' => 'radio',
            'label' => 'accordion_slider_numbering',
            'description' => 'accordion_slider_numbering_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('acs_panel_bg', [
            'group' => 'acs_panel_options',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('acs_panel_color', [
            'group' => 'acs_panel_options',
            'type' => 'color',
            'label' => 'accordion_slider_text_color',
        ]);
        $this->add_field('acs_line_color', [
            'group' => 'acs_panel_options',
            'type' => 'color',
            'label' => 'accordion_slider_line_color',
        ]);
        $this->add_field('acs_overlay_color', [
            'group' => 'acs_panel_options',
            'type' => 'color',
            'label' => 'overlay_color',
            'description' => 'accordion_slider_overlay_desc',
        ]);
        $this->add_field('acs_dim', [
            'group' => 'acs_panel_options',
            'type' => 'range',
            'label' => 'accordion_slider_dim',
            'description' => 'accordion_slider_dim_desc',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 5,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '45',
        ]);
        $this->add_field('acs_radius', [
            'group' => 'acs_panel_options',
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
        $this->add_field('acs_title_html_element', [
            'group' => 'acs_text_options',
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
        $this->add_field('acs_title_font_style', [
            'group' => 'acs_text_options',
            'type' => 'typography',
            'label' => 'accordion_slider_title_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('acs_label_font_style', [
            'group' => 'acs_text_options',
            'type' => 'typography',
            'label' => 'accordion_slider_label_font',
            'description' => 'accordion_slider_label_font_desc',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('acs_content_font_style', [
            'group' => 'acs_text_options',
            'type' => 'typography',
            'label' => 'accordion_slider_content_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('acs_button_style', [
            'group' => 'acs_button_options',
            'type' => 'list',
            'label' => 'accordion_slider_button_style',
            'options' => [
                '' => 'accordion_slider_button_outline_pill',
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'light' => 'Light',
                'dark' => 'Dark',
                'outline-primary' => 'Outline Primary',
                'outline-light' => 'Outline Light',
                'link' => 'Link',
            ],
            'default' => '',
        ]);
        $this->add_field('acs_button_icon', [
            'group' => 'acs_button_options',
            'type' => 'icons',
            'label' => 'icon',
        ]);
    }
}
