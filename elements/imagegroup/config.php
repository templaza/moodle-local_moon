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
 * Element form: imagegroup.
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
 * Moon element: imagegroup (ported from Astroid).
 */
class moon_element_imagegroup extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'imagegroup',
            'title' => 'Image Group',
            'description' => 'Display image group with different styles',
            'icon' => 'as-icon as-icon-pictures',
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
        $this->add_field('column_options', [
            'type' => 'group',
            'label' => 'column_options',
        ]);
        $this->add_field('slider_options', [
            'type' => 'group',
            'label' => 'slider_options',
        ]);
        $this->add_field('widget_styles', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('title_options', [
            'type' => 'group',
            'label' => 'title_options',
        ]);
        $images_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'image' => [
                            'type' => 'media',
                            'label' => 'select_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'use_link' => [
                            'type' => 'radio',
                            'label' => 'use_link',
                            'description' => 'image_use_link_desc',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                        ],
                        'link' => [
                            'type' => 'text',
                            'label' => 'link',
                            'description' => 'image_link_desc',
                            'attributes' => [
                                'hint' => 'https://astroidframe.work/',
                            ],
                            'conditions' => '[use_link]==1',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('images', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'images',
            'attributes' => [
                'form' => $images_form->render_json('subform'),
            ],
        ]);
        $this->add_field('column_responsive', [
            'group' => 'column_options',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                'xxl' => 'contact_desc',
                'xl' => 'contact_desc',
                'lg' => 'contact_desc',
                'md' => 'contact_desc',
                'sm' => 'contact_desc',
                'xs' => 'contact_desc',
            ],
            'default' => 'lg',
        ]);
        $this->add_field('xxl_column', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'xxl_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
                '5' => 'five_columns',
                '6' => 'six_columns',
                'auto' => 'auto_columns',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xxl\'',
        ]);
        $this->add_field('xl_column', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'xl_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
                '5' => 'five_columns',
                '6' => 'six_columns',
                'auto' => 'auto_columns',
            ],
            'default' => '',
            'conditions' => '[column_responsive]==\'xl\'',
        ]);
        $this->add_field('lg_column', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'lg_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
                '5' => 'five_columns',
                '6' => 'six_columns',
                'auto' => 'auto_columns',
            ],
            'default' => '3',
            'conditions' => '[column_responsive]==\'lg\'',
        ]);
        $this->add_field('md_column', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'md_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
                '5' => 'five_columns',
                '6' => 'six_columns',
                'auto' => 'auto_columns',
            ],
            'default' => '1',
            'conditions' => '[column_responsive]==\'md\'',
        ]);
        $this->add_field('sm_column', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'sm_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
                '5' => 'five_columns',
                '6' => 'six_columns',
                'auto' => 'auto_columns',
            ],
            'default' => '1',
            'conditions' => '[column_responsive]==\'sm\'',
        ]);
        $this->add_field('xs_column', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'xs_column',
            'options' => [
                '' => 'inherit',
                '1' => 'one_column',
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
                '5' => 'five_columns',
                '6' => 'six_columns',
                'auto' => 'auto_columns',
            ],
            'default' => '1',
            'conditions' => '[column_responsive]==\'xs\'',
        ]);
        $this->add_field('row_gutter_xxl', [
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
            'group' => 'column_options',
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
        $this->add_field('enable_column_alignment', [
            'group' => 'column_options',
            'type' => 'radio',
            'label' => 'column_alignment',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('column_alignment', [
            'group' => 'column_options',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                '' => 'top',
                'align-items-center' => 'middle_icon',
                'align-items-end' => 'bottom',
            ],
            'default' => '',
            'conditions' => '[enable_column_alignment]==1',
        ]);
        $this->add_field('enable_slider', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'articles_enable_slider',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('slider_autoplay', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'autoplay',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[enable_slider]==1',
        ]);
        $this->add_field('interval', [
            'group' => 'slider_options',
            'type' => 'range',
            'label' => 'interval',
            'attributes' => [
                'min' => 1,
                'max' => 10,
                'step' => 1,
                'postfix' => 'seconds',
                'responsive' => false,
            ],
            'default' => '3',
            'conditions' => '[enable_slider]==1 AND [slider_autoplay]==1',
        ]);
        $this->add_field('slider_nav', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'navigation',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[enable_slider]==1',
        ]);
        $this->add_field('slider_dotnav', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'dot_navigation',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[enable_slider]==1',
        ]);
        $this->add_field('text_color_mode', [
            'group' => 'slider_options',
            'type' => 'list',
            'label' => 'text_color_mode',
            'options' => [
                '' => 'inherit',
                'as-light' => 'hero_variant_light',
                'as-dark' => 'color_mode_dark',
            ],
            'default' => '',
            'conditions' => '[enable_slider]==1',
        ]);
        $this->add_field('use_masonry', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'use_masonry',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[enable_slider]==0',
        ]);
        $this->add_field('use_lightbox', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'view_in_lightbox',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('enable_image_cover', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'enable_image_cover',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('min_height', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'min_height',
            'attributes' => [
                'min' => 1,
                'max' => 1000,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '200',
            'conditions' => '[enable_image_cover]==1',
        ]);
        $this->add_field('height', [
            'group' => 'widget_styles',
            'type' => 'text',
            'label' => 'media_height',
            'conditions' => '[enable_image_cover]==1',
        ]);
        $this->add_field('img_border_radius', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'border_radius',
            'options' => [
                '' => 'none',
                'rounded' => 'rounded',
                'rounded-circle' => 'circle',
                'rounded-pill' => 'pill',
            ],
            'default' => '',
        ]);
        $this->add_field('rounded_size', [
            'group' => 'widget_styles',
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
            'conditions' => '[img_border_radius]==\'rounded\'',
        ]);
        $this->add_field('box_shadow', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'box_shadow',
            'options' => [
                '' => 'default',
                'shadow-none' => 'shadow_none',
                'shadow-sm' => 'shadow_small',
                'shadow' => 'shadow_regular',
                'shadow-lg' => 'shadow_large',
            ],
            'default' => '',
        ]);
        $this->add_field('hover_effect', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'hover_effect',
            'options' => [
                '' => 'default',
                'light-up' => 'light_up',
                'flash' => 'effect_flash',
                'unveil' => 'effect_unveil',
            ],
            'default' => '',
        ]);
        $this->add_field('overlay_type', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                '' => 'none',
                'color' => 'color',
                'gradient' => 'gradient',
            ],
            'default' => '',
            'conditions' => '[hover_effect]==\'\'',
        ]);
        $this->add_field('overlay_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'overlay_color',
            'conditions' => '[hover_effect]==\'\' AND [overlay_type]==\'color\'',
        ]);
        $this->add_field('overlay_gradient', [
            'group' => 'widget_styles',
            'type' => 'gradient',
            'label' => 'overlay_gradient',
            'conditions' => '[hover_effect]==\'\' AND [overlay_type]==\'gradient\'',
        ]);
        $this->add_field('hover_transition', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'hover_transition',
            'options' => [
                '' => 'default',
                'scale-up' => 'scale_up',
                'scale-down' => 'scale_down',
                'bob' => 'bob',
                'pulse' => 'pulse',
                'pulse-grow' => 'pulse_grow',
                'pulse-shrink' => 'pulse_shrink',
                'push' => 'push',
                'pop' => 'pop',
                'bounce-in' => 'bounce_in',
                'bounce-out' => 'bounce_out',
                'rotate' => 'rotate',
                'grow-rotate' => 'grow_rotate',
                'float' => 'float',
                'sink' => 'sink',
                'hang' => 'hang',
                'skew' => 'skew',
                'skew-forward' => 'skew_forward',
                'skew-backward' => 'skew_backward',
                'wobble-vertical' => 'wobble_vertical',
                'wobble-horizontal' => 'wobble_horizontal',
                'wobble-to-bottom-right' => 'wobble_to_bottom_right',
                'wobble-to-top-right' => 'wobble_to_top_right',
                'wobble-top' => 'wobble_top',
                'wobble-bottom' => 'wobble_bottom',
                'wobble-skew' => 'wobble_skew',
                'buzz' => 'buzz',
                'buzz-out' => 'buzz_out',
            ],
            'default' => '',
        ]);
        $this->add_field('display_title', [
            'group' => 'title_options',
            'type' => 'radio',
            'label' => 'display_title',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('title_html_element', [
            'group' => 'title_options',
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
            'default' => 'h3',
            'conditions' => '[display_title]==1',
        ]);
        $this->add_field('title_font_style', [
            'group' => 'title_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
            'conditions' => '[display_title]==1',
        ]);
    }
}
