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
 * Element form: flip box.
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
 * Moon element: flip box (ported from Astroid).
 */
class moon_element_flip_box extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'flip_box',
            'title' => 'flip_box_widget',
            'description' => 'flip_box_widget_desc',
            'icon' => 'fa-solid fa-clone',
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
        $this->add_field('grid_options', [
            'type' => 'group',
            'label' => 'grid_options',
        ]);
        $this->add_field('widget_styles', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('title_options', [
            'type' => 'group',
            'label' => 'title_options',
        ]);
        $this->add_field('content_options', [
            'type' => 'group',
            'label' => 'content_options',
        ]);
        $fbitemsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'fbi_title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'fbi_text' => [
                            'type' => 'textarea',
                            'label' => 'flip_box_front_text',
                        ],
                        'fbi_icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                        ],
                        'fbi_image' => [
                            'type' => 'media',
                            'label' => 'flip_box_image',
                            'description' => 'flip_box_image_desc',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'fbi_back_title' => [
                            'type' => 'text',
                            'label' => 'flip_box_back_title',
                        ],
                        'fbi_back_text' => [
                            'type' => 'editor',
                            'label' => 'flip_box_back_text',
                        ],
                        'fbi_link' => [
                            'type' => 'text',
                            'label' => 'link',
                        ],
                        'fbi_link_title' => [
                            'type' => 'text',
                            'label' => 'link_text',
                            'conditions' => '[fbi_link]!=\'\'',
                        ],
                        'fbi_link_target' => [
                            'type' => 'list',
                            'label' => 'link_target',
                            'options' => [
                                '' => 'Default',
                                '_blank' => 'New Window',
                            ],
                            'default' => '',
                            'conditions' => '[fbi_link]!=\'\'',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('fb_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'flip_box_items',
            'attributes' => [
                'form' => $fbitemsform->render_json('subform'),
            ],
        ]);
        $this->add_field('column_responsive', [
            'group' => 'grid_options',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                'xxl' => 'xxl_icon',
                'xl' => 'xl_icon',
                'lg' => 'lg_icon',
                'md' => 'md_icon',
                'sm' => 'sm_icon',
                'xs' => 'xs_icon',
            ],
            'default' => 'lg',
        ]);
        $this->add_field('xxl_column', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'xxl_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'two_columns',
                '3' => 'three_columns',
                '4' => 'four_columns',
                '5' => 'five_columns',
                '6' => 'six_columns',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xxl\'',
        ]);
        $this->add_field('xl_column', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'xl_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'two_columns',
                '3' => 'three_columns',
                '4' => 'four_columns',
                '5' => 'five_columns',
                '6' => 'six_columns',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xl\'',
        ]);
        $this->add_field('lg_column', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'lg_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'two_columns',
                '3' => 'three_columns',
                '4' => 'four_columns',
                '5' => 'five_columns',
                '6' => 'six_columns',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'lg\'',
        ]);
        $this->add_field('md_column', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'md_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'two_columns',
                '3' => 'three_columns',
                '4' => 'four_columns',
                '5' => 'five_columns',
                '6' => 'six_columns',
            ],
            'default' => '1',
            'conditions' => '[column_responsive]==\'md\'',
        ]);
        $this->add_field('sm_column', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'sm_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'two_columns',
                '3' => 'three_columns',
                '4' => 'four_columns',
                '5' => 'five_columns',
                '6' => 'six_columns',
            ],
            'default' => '1',
            'conditions' => '[column_responsive]==\'sm\'',
        ]);
        $this->add_field('xs_column', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'xs_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'two_columns',
                '3' => 'three_columns',
                '4' => 'four_columns',
                '5' => 'five_columns',
                '6' => 'six_columns',
            ],
            'default' => '1',
            'conditions' => '[column_responsive]==\'xs\'',
        ]);
        $this->add_field('row_gutter_xxl', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'row_gutter_xxl',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xxl\'',
        ]);
        $this->add_field('row_gutter_xl', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'row_gutter_xl',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xl\'',
        ]);
        $this->add_field('row_gutter_lg', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'row_gutter_lg',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '4',
            'conditions' => '[column_responsive]==\'lg\'',
        ]);
        $this->add_field('row_gutter_md', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'row_gutter_md',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'md\'',
        ]);
        $this->add_field('row_gutter_sm', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'row_gutter_sm',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'sm\'',
        ]);
        $this->add_field('row_gutter', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'row_gutter',
            'options' => [
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'xs\'',
        ]);
        $this->add_field('column_gutter_xxl', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'column_gutter_xxl',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xxl\'',
        ]);
        $this->add_field('column_gutter_xl', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'column_gutter_xl',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xl\'',
        ]);
        $this->add_field('column_gutter_lg', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'column_gutter_lg',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '4',
            'conditions' => '[column_responsive]==\'lg\'',
        ]);
        $this->add_field('column_gutter_md', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'column_gutter_md',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'md\'',
        ]);
        $this->add_field('column_gutter_sm', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'column_gutter_sm',
            'options' => [
                '' => 'inherit',
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'sm\'',
        ]);
        $this->add_field('column_gutter', [
            'group' => 'grid_options',
            'type' => 'list',
            'label' => 'column_gutter',
            'options' => [
                '0' => 'Collapse',
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'xs\'',
        ]);
        $this->add_field('fb_effect', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'flip_box_effect',
            'options' => [
                'horizontal' => 'flip_box_effect_horizontal',
                'vertical' => 'flip_box_effect_vertical',
                'fade' => 'effect_type_fade',
            ],
            'default' => 'horizontal',
        ]);
        $this->add_field('fb_height', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'flip_box_height',
            'description' => 'flip_box_height_desc',
            'attributes' => [
                'min' => 100,
                'max' => 800,
                'step' => 10,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '280',
        ]);
        $this->add_field('fb_align', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'alignment',
            'options' => [
                'start' => 'start_label',
                'center' => 'center',
            ],
            'default' => 'center',
        ]);
        $this->add_field('fb_radius', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'flip_box_radius',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '12',
        ]);
        $this->add_field('fb_icon_size', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'icon_size',
            'attributes' => [
                'min' => 16,
                'max' => 160,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '48',
        ]);
        $this->add_field('fb_button', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'flip_box_button',
            'options' => [
                'light' => 'Light',
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'dark' => 'Dark',
                'link' => 'Link',
            ],
            'default' => 'light',
        ]);
        $this->add_field('fb_front_bg', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'flip_box_front_bg',
        ]);
        $this->add_field('fb_front_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'flip_box_front_color',
        ]);
        $this->add_field('fb_back_bg', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'flip_box_back_bg',
        ]);
        $this->add_field('fb_back_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'flip_box_back_color',
        ]);
        $this->add_field('fb_title_tag', [
            'group' => 'title_options',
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
            'default' => 'h4',
        ]);
        $this->add_field('fb_title_font', [
            'group' => 'title_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('fb_text_font', [
            'group' => 'content_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
