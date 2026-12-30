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
 * Element form: stage slider.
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
 * Moon element: stage slider (ported from Astroid).
 */
class moon_element_stage_slider extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'stage_slider',
            'title' => 'stage_slider_widget',
            'description' => 'stage_slider_widget_desc',
            'icon' => 'fa-solid fa-panorama',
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
        $this->add_field('sts_layout_options', [
            'type' => 'group',
            'label' => 'feature_layout',
        ]);
        $this->add_field('sts_behavior_options', [
            'type' => 'group',
            'label' => 'stage_slider_behavior',
        ]);
        $this->add_field('sts_stage_options', [
            'type' => 'group',
            'label' => 'stage_slider_stage_style',
        ]);
        $this->add_field('sts_text_options', [
            'type' => 'group',
            'label' => 'stage_slider_text_style',
        ]);
        $this->add_field('sts_button_options', [
            'type' => 'group',
            'label' => 'stage_slider_button_style',
        ]);
        $stsitemsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'sts_title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'sts_label' => [
                            'type' => 'text',
                            'label' => 'stage_slider_tab_label',
                            'description' => 'stage_slider_tab_label_desc',
                        ],
                        'sts_meta' => [
                            'type' => 'text',
                            'label' => 'meta',
                            'description' => 'stage_slider_meta_desc',
                        ],
                        'sts_image' => [
                            'type' => 'media',
                            'label' => 'select_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'sts_alt' => [
                            'type' => 'text',
                            'label' => 'stage_slider_alt',
                            'description' => 'stage_slider_alt_desc',
                        ],
                        'sts_focus' => [
                            'type' => 'list',
                            'label' => 'stage_slider_focus',
                            'description' => 'stage_slider_focus_desc',
                            'options' => [
                                'center' => 'center',
                                'top' => 'top',
                                'bottom' => 'bottom',
                                'left' => 'left',
                                'right' => 'right',
                            ],
                            'default' => 'center',
                        ],
                        'sts_description' => [
                            'type' => 'editor',
                            'label' => 'description',
                        ],
                        'sts_facts' => [
                            'type' => 'textarea',
                            'label' => 'stage_slider_facts',
                            'description' => 'stage_slider_facts_desc',
                            'attributes' => [
                                'hint' => 'From | €96',
                            ],
                        ],
                        'sts_link' => [
                            'type' => 'text',
                            'label' => 'link',
                            'attributes' => [
                                'hint' => 'https://',
                            ],
                        ],
                        'sts_link_title' => [
                            'type' => 'text',
                            'label' => 'link_text',
                            'attributes' => [
                                'hint' => 'View More',
                            ],
                            'conditions' => '[sts_link]!=\'\'',
                        ],
                        'sts_link_new_tab' => [
                            'type' => 'radio',
                            'label' => 'stage_slider_marquee_new_tab',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                            'conditions' => '[sts_link]!=\'\'',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('sts_heading', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'stage_slider_heading',
            'description' => 'stage_slider_heading_desc',
        ]);
        $this->add_field('sts_heading_h1', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'stage_slider_heading_h1',
            'description' => 'stage_slider_heading_h1_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[sts_heading]!=\'\'',
        ]);
        $this->add_field('sts_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'stage_slider_items',
            'attributes' => [
                'form' => $stsitemsform->render_json('subform'),
            ],
        ]);
        $this->add_field('sts_height', [
            'group' => 'sts_layout_options',
            'type' => 'range',
            'label' => 'height',
            'description' => 'stage_slider_height_desc',
            'attributes' => [
                'min' => 360,
                'max' => 1200,
                'step' => 10,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '760',
        ]);
        $this->add_field('sts_fit_screen', [
            'group' => 'sts_layout_options',
            'type' => 'radio',
            'label' => 'stage_slider_fit_screen',
            'description' => 'stage_slider_fit_screen_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('sts_offset', [
            'group' => 'sts_layout_options',
            'type' => 'range',
            'label' => 'stage_slider_offset',
            'description' => 'stage_slider_offset_desc',
            'attributes' => [
                'min' => 0,
                'max' => 300,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '80',
            'conditions' => '[sts_fit_screen]==1',
        ]);
        $this->add_field('sts_open_width', [
            'group' => 'sts_layout_options',
            'type' => 'range',
            'label' => 'stage_slider_open_width',
            'description' => 'stage_slider_open_width_desc',
            'attributes' => [
                'min' => 40,
                'max' => 90,
                'step' => 1,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '76',
        ]);
        $this->add_field('sts_gap', [
            'group' => 'sts_layout_options',
            'type' => 'range',
            'label' => 'stage_slider_marquee_gap',
            'attributes' => [
                'min' => 0,
                'max' => 40,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '0',
        ]);
        $this->add_field('sts_radius', [
            'group' => 'sts_layout_options',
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
        $this->add_field('sts_start', [
            'group' => 'sts_layout_options',
            'type' => 'range',
            'label' => 'stage_slider_start',
            'description' => 'stage_slider_start_desc',
            'attributes' => [
                'min' => 1,
                'max' => 12,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '1',
        ]);
        $this->add_field('sts_label_position', [
            'group' => 'sts_layout_options',
            'type' => 'radio',
            'label' => 'stage_slider_label_position',
            'description' => 'stage_slider_label_position_desc',
            'options' => [
                'top' => 'top',
                'bottom' => 'bottom',
            ],
            'default' => 'bottom',
        ]);
        $this->add_field('sts_numbering', [
            'group' => 'sts_layout_options',
            'type' => 'radio',
            'label' => 'stage_slider_numbering',
            'description' => 'stage_slider_numbering_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('sts_trigger', [
            'group' => 'sts_behavior_options',
            'type' => 'radio',
            'label' => 'stage_slider_trigger',
            'description' => 'stage_slider_trigger_desc',
            'options' => [
                'click' => 'stage_slider_trigger_click',
                'hover' => 'stage_slider_trigger_hover',
            ],
            'default' => 'click',
        ]);
        $this->add_field('sts_speed', [
            'group' => 'sts_behavior_options',
            'type' => 'range',
            'label' => 'animation_duration',
            'attributes' => [
                'min' => 200,
                'max' => 2000,
                'step' => 50,
                'postfix' => 'ms',
                'responsive' => false,
            ],
            'default' => '900',
        ]);
        $this->add_field('sts_zoom', [
            'group' => 'sts_behavior_options',
            'type' => 'radio',
            'label' => 'stage_slider_zoom',
            'description' => 'stage_slider_zoom_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('sts_autoplay', [
            'group' => 'sts_behavior_options',
            'type' => 'radio',
            'label' => 'autoplay',
            'description' => 'stage_slider_autoplay_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('sts_interval', [
            'group' => 'sts_behavior_options',
            'type' => 'range',
            'label' => 'interval',
            'attributes' => [
                'min' => 3,
                'max' => 20,
                'step' => 1,
                'postfix' => 'seconds',
                'responsive' => false,
            ],
            'default' => '7',
            'conditions' => '[sts_autoplay]==1',
        ]);
        $this->add_field('sts_progress', [
            'group' => 'sts_behavior_options',
            'type' => 'radio',
            'label' => 'stage_slider_progress',
            'description' => 'stage_slider_progress_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[sts_autoplay]==1',
        ]);
        $this->add_field('sts_bg', [
            'group' => 'sts_stage_options',
            'type' => 'color',
            'label' => 'background_color',
            'description' => 'stage_slider_bg_desc',
        ]);
        $this->add_field('sts_color', [
            'group' => 'sts_stage_options',
            'type' => 'color',
            'label' => 'stage_slider_text_color',
        ]);
        $this->add_field('sts_accent', [
            'group' => 'sts_stage_options',
            'type' => 'color',
            'label' => 'stage_slider_accent_color',
            'description' => 'stage_slider_accent_color_desc',
        ]);
        $this->add_field('sts_overlay_color', [
            'group' => 'sts_stage_options',
            'type' => 'color',
            'label' => 'overlay_color',
            'description' => 'stage_slider_overlay_desc',
        ]);
        $this->add_field('sts_dim', [
            'group' => 'sts_stage_options',
            'type' => 'range',
            'label' => 'stage_slider_dim',
            'description' => 'stage_slider_dim_desc',
            'attributes' => [
                'min' => 0,
                'max' => 90,
                'step' => 5,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '40',
        ]);
        $this->add_field('sts_shade', [
            'group' => 'sts_stage_options',
            'type' => 'range',
            'label' => 'stage_slider_shade',
            'description' => 'stage_slider_shade_desc',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 5,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '75',
        ]);
        $this->add_field('sts_title_html_element', [
            'group' => 'sts_text_options',
            'type' => 'list',
            'label' => 'html_element',
            'options' => [
                'h1' => 'h1',
                'h2' => 'h2',
                'h3' => 'h3',
                'h4' => 'h4',
                'h5' => 'h5',
                'h6' => 'h6',
                'div' => 'div',
            ],
            'default' => 'h2',
        ]);
        $this->add_field('sts_title_font_style', [
            'group' => 'sts_text_options',
            'type' => 'typography',
            'label' => 'stage_slider_title_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('sts_content_font_style', [
            'group' => 'sts_text_options',
            'type' => 'typography',
            'label' => 'stage_slider_content_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('sts_label_font_style', [
            'group' => 'sts_text_options',
            'type' => 'typography',
            'label' => 'stage_slider_label_font',
            'description' => 'stage_slider_label_font_desc',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('sts_figure_font_style', [
            'group' => 'sts_text_options',
            'type' => 'typography',
            'label' => 'stage_slider_figure_font',
            'description' => 'stage_slider_figure_font_desc',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('sts_button_style', [
            'group' => 'sts_button_options',
            'type' => 'list',
            'label' => 'stage_slider_button_style',
            'options' => [
                '' => 'stage_slider_button_default',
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
        $this->add_field('sts_button_icon', [
            'group' => 'sts_button_options',
            'type' => 'icons',
            'label' => 'icon',
        ]);
    }
}
