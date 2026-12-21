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
 * Element form: image_carousel.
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
 * Moon element: image_carousel (ported from Astroid).
 */
class moon_element_image_carousel extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'image_carousel',
            'title' => 'Image Carousel',
            'description' => 'Show images in a carousel that slides',
            'icon' => 'as-icon as-icon-wall2',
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
        $this->add_field('image_options', [
            'type' => 'group',
            'label' => 'image_options',
        ]);
        $this->add_field('overlay_options', [
            'type' => 'group',
            'label' => 'overlay_options',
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
            'label' => 'slides_to_show',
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
            'label' => 'slides_to_show',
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
            'label' => 'slides_to_show',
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
            'label' => 'slides_to_show',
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
            'label' => 'slides_to_show',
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
            'label' => 'slides_to_show',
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
        $this->add_field('xxl_slidesPerGroup', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'slides_per_group',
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
        $this->add_field('xl_slidesPerGroup', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'slides_per_group',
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
        $this->add_field('lg_slidesPerGroup', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'slides_per_group',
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
        $this->add_field('md_slidesPerGroup', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'slides_per_group',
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
        $this->add_field('sm_slidesPerGroup', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'slides_per_group',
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
        $this->add_field('xs_slidesPerGroup', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'slides_per_group',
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
        $this->add_field('gutter_xxl', [
            'group' => 'column_options',
            'type' => 'range',
            'label' => 'row_gutter_xxl',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '10',
            'conditions' => '[column_responsive]==\'xxl\'',
        ]);
        $this->add_field('gutter_xl', [
            'group' => 'column_options',
            'type' => 'range',
            'label' => 'row_gutter_xl',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '10',
            'conditions' => '[column_responsive]==\'xl\'',
        ]);
        $this->add_field('gutter_lg', [
            'group' => 'column_options',
            'type' => 'range',
            'label' => 'row_gutter_lg',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '10',
            'conditions' => '[column_responsive]==\'lg\'',
        ]);
        $this->add_field('gutter_md', [
            'group' => 'column_options',
            'type' => 'range',
            'label' => 'row_gutter_md',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '10',
            'conditions' => '[column_responsive]==\'md\'',
        ]);
        $this->add_field('gutter_sm', [
            'group' => 'column_options',
            'type' => 'range',
            'label' => 'row_gutter_sm',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '10',
            'conditions' => '[column_responsive]==\'sm\'',
        ]);
        $this->add_field('gutter_xs', [
            'group' => 'column_options',
            'type' => 'range',
            'label' => 'row_gutter_xs',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '10',
            'conditions' => '[column_responsive]==\'xs\'',
        ]);
        $this->add_field('column_alignment', [
            'group' => 'column_options',
            'type' => 'radio',
            'label' => 'column_alignment',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                '' => 'top',
                'align-items-center' => 'middle_icon',
                'align-items-end' => 'bottom',
            ],
            'default' => '',
        ]);
        $this->add_field('slider_autoplay', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'autoplay',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('interval', [
            'group' => 'slider_options',
            'type' => 'range',
            'label' => 'interval',
            'attributes' => [
                'min' => 0,
                'max' => 10,
                'step' => 1,
                'postfix' => 'seconds',
                'responsive' => false,
            ],
            'default' => '3',
            'conditions' => '[slider_autoplay]==1',
        ]);
        $this->add_field('speed', [
            'group' => 'slider_options',
            'type' => 'range',
            'label' => 'speed',
            'attributes' => [
                'min' => 0,
                'max' => 10,
                'step' => 0.5,
                'postfix' => 'seconds',
                'responsive' => false,
            ],
            'default' => '1',
        ]);
        $this->add_field('freemode', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'freemode',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('slider_visible', [
            'group' => 'slider_options',
            'type' => 'list',
            'label' => 'slider_visible',
            'options' => [
                '' => 'inherit',
                'slider_visible_left' => 'visible_left',
                'slider_visible_right' => 'visible_right',
                'slider_visible_all' => 'visible_all',
            ],
            'default' => '',
        ]);
        $this->add_field('loop', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'loop',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('slider_nav', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'navigation',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('slider_nav_height', [
            'group' => 'slider_options',
            'type' => 'range',
            'label' => 'height',
            'attributes' => [
                'min' => 1,
                'max' => 300,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => true,
            ],
            'default' => '50',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('slider_nav_width', [
            'group' => 'slider_options',
            'type' => 'range',
            'label' => 'width',
            'attributes' => [
                'min' => 1,
                'max' => 300,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => true,
            ],
            'default' => '50',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('slider_nav_border', [
            'group' => 'slider_options',
            'type' => 'border',
            'label' => 'border',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('slider_nav_radius', [
            'group' => 'slider_options',
            'type' => 'spacing',
            'label' => 'border_radius',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('nav_icon_size', [
            'group' => 'slider_options',
            'type' => 'range',
            'label' => 'icon_size',
            'attributes' => [
                'min' => 1,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('next_margin', [
            'group' => 'slider_options',
            'type' => 'spacing',
            'label' => 'next_margin',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('preview_margin', [
            'group' => 'slider_options',
            'type' => 'spacing',
            'label' => 'preview_margin',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('nav_color', [
            'group' => 'slider_options',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('nav_bg_color', [
            'group' => 'slider_options',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('nav_color_hover', [
            'group' => 'slider_options',
            'type' => 'color',
            'label' => 'color_hover',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('nav_bg_color_hover', [
            'group' => 'slider_options',
            'type' => 'color',
            'label' => 'background_color_hover',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('slider_nav_border_hover', [
            'group' => 'slider_options',
            'type' => 'border',
            'label' => 'border_hover',
            'conditions' => '[slider_nav]==1',
        ]);
        $this->add_field('slider_dotnav', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'dot_navigation',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('slider_scrollbar', [
            'group' => 'slider_options',
            'type' => 'radio',
            'label' => 'slide_scrollbar',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('direction', [
            'group' => 'slider_options',
            'type' => 'list',
            'label' => 'swiper_direction',
            'options' => [
                '' => 'inherit',
                'ltr' => 'direction_ltr',
                'rtl' => 'direction_rtl',
            ],
            'default' => '',
        ]);
        $this->add_field('enable_image_cover', [
            'group' => 'image_options',
            'type' => 'radio',
            'label' => 'enable_image_cover',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('min_height', [
            'group' => 'image_options',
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
            'group' => 'image_options',
            'type' => 'text',
            'label' => 'media_height',
            'conditions' => '[enable_image_cover]==1',
        ]);
        $this->add_field('btn_border_radius', [
            'group' => 'image_options',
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
            'group' => 'image_options',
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
            'conditions' => '[btn_border_radius]==\'rounded\'',
        ]);
        $this->add_field('box_shadow', [
            'group' => 'image_options',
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
            'group' => 'image_options',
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
        $this->add_field('enable_title', [
            'group' => 'title_options',
            'type' => 'radio',
            'label' => 'show_title',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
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
            'conditions' => '[enable_title]==1',
        ]);
        $this->add_field('title_font_style', [
            'group' => 'title_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
            'conditions' => '[enable_title]==1',
        ]);
        $this->add_field('overlay_position', [
            'group' => 'overlay_options',
            'type' => 'list',
            'label' => 'overlay_position',
            'options' => [
                'justify-content-start align-items-start' => 'top_left',
                'justify-content-center align-items-start' => 'top_center',
                'justify-content-end align-items-start' => 'top_right',
                'justify-content-start align-items-center' => 'center_left',
                'justify-content-center align-items-center' => 'center_center',
                'justify-content-end align-items-center' => 'center_right',
                'justify-content-start align-items-end' => 'bottom_left',
                'justify-content-center align-items-end' => 'bottom_center',
                'justify-content-end align-items-end' => 'bottom_right',
            ],
            'default' => 'justify-content-center align-items-center',
        ]);
        $this->add_field('overlay_type', [
            'group' => 'overlay_options',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                '' => 'none',
                'color' => 'color',
                'background-color' => 'gradient',
            ],
            'default' => '',
        ]);
        $this->add_field('overlay_color', [
            'group' => 'overlay_options',
            'type' => 'color',
            'label' => 'overlay_color',
            'conditions' => '[overlay_type]==\'color\'',
        ]);
        $this->add_field('overlay_gradient', [
            'group' => 'overlay_options',
            'type' => 'gradient',
            'label' => 'overlay_gradient',
            'conditions' => '[overlay_type]==\'background-color\'',
        ]);
        $this->add_field('overlay_padding', [
            'group' => 'overlay_options',
            'type' => 'list',
            'label' => 'overlay_padding',
            'options' => [
                '0' => 'none',
                '1' => 'small',
                '2' => 'medium',
                '3' => 'large',
                '4' => 'extra_large',
                '5' => 'extra_extra_large',
                'custom' => 'custom',
            ],
            'default' => '3',
        ]);
        $this->add_field('overlay_custom_padding', [
            'group' => 'overlay_options',
            'type' => 'spacing',
            'label' => 'padding',
            'conditions' => '[overlay_padding]==\'custom\'',
        ]);
    }
}
