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
 * Element form: uk_grid.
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
 * Moon element: uk_grid (ported from Astroid).
 */
class moon_element_uk_grid extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'uk_grid',
            'title' => 'UK Grid',
            'description' => 'Define different styles for Grid',
            'icon' => 'as-icon as-icon-profile',
            'category' => 'uikit',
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
        $this->add_field('card_options', [
            'type' => 'group',
            'label' => 'card_options',
        ]);
        $this->add_field('icon_options', [
            'type' => 'group',
            'label' => 'icon_options',
        ]);
        $this->add_field('image_options', [
            'type' => 'group',
            'label' => 'image_options',
        ]);
        $this->add_field('slider_options', [
            'type' => 'group',
            'label' => 'slider_options',
        ]);
        $this->add_field('title_options', [
            'type' => 'group',
            'label' => 'title_options',
        ]);
        $this->add_field('meta_options', [
            'type' => 'group',
            'label' => 'meta_options',
        ]);
        $this->add_field('content_options', [
            'type' => 'group',
            'label' => 'content_options',
        ]);
        $this->add_field('readmore_options', [
            'type' => 'group',
            'label' => 'readmore_options',
        ]);
        $grids_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'type' => [
                            'type' => 'list',
                            'label' => 'media_type',
                            'options' => [
                                '' => 'none',
                                'icon' => 'icon',
                                'image' => 'image',
                            ],
                            'default' => '',
                        ],
                        'icon_type' => [
                            'type' => 'list',
                            'label' => 'icon_type',
                            'options' => [
                                'fontawesome' => 'fontawesome',
                                'astroid' => 'astroid_icons',
                                'custom' => 'custom',
                            ],
                            'default' => 'fontawesome',
                            'conditions' => '[type]==\'icon\'',
                        ],
                        'fa_icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                            'conditions' => '[type]==\'icon\' AND [icon_type]==\'fontawesome\'',
                        ],
                        'as_icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                            'conditions' => '[type]==\'icon\' AND [icon_type]==\'astroid\'',
                        ],
                        'custom_icon' => [
                            'type' => 'text',
                            'label' => 'custom_icon_class',
                            'conditions' => '[type]==\'icon\' AND [icon_type]==\'custom\'',
                        ],
                        'image' => [
                            'type' => 'media',
                            'label' => 'select_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                            'conditions' => '[type]==\'image\'',
                        ],
                        'title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'meta' => [
                            'type' => 'text',
                            'label' => 'meta',
                        ],
                        'filter_labels' => [
                            'type' => 'text',
                            'label' => 'content_filter_labels',
                            'description' => 'content_filter_labels_desc',
                        ],
                        'description' => [
                            'type' => 'editor',
                            'label' => 'description',
                        ],
                        'link' => [
                            'type' => 'text',
                            'label' => 'link',
                            'attributes' => [
                                'hint' => 'https://astroidframe.work',
                            ],
                        ],
                        'link_title' => [
                            'type' => 'text',
                            'label' => 'link_text',
                            'attributes' => [
                                'hint' => 'View More',
                            ],
                            'conditions' => '[link]!=\'\'',
                        ],
                        'link_target' => [
                            'type' => 'list',
                            'label' => 'link_target',
                            'options' => [
                                '' => 'Default',
                                '_blank' => 'New Window',
                                '_parent' => 'Parent Frame',
                                '_top' => 'Full body of the window',
                            ],
                            'default' => '',
                            'conditions' => '[link]!=\'\'',
                        ],
                        'enable_background_image' => [
                            'type' => 'radio',
                            'label' => 'enable_background_image',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                        ],
                        'background_image' => [
                            'type' => 'media',
                            'label' => 'background_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                            'conditions' => '[enable_background_image]==1',
                        ],
                        'background_repeat' => [
                            'type' => 'list',
                            'label' => 'background_repeat',
                            'options' => [
                                '' => 'inherit',
                                'no-repeat' => 'no_repeat',
                                'repeat-x' => 'background_repeat_horizontally',
                                'repeat-y' => 'background_repeat_vertical',
                            ],
                            'conditions' => '[enable_background_image]==1',
                        ],
                        'background_size' => [
                            'type' => 'list',
                            'label' => 'background_size',
                            'options' => [
                                '' => 'inherit',
                                'cover' => 'cover',
                                'contain' => 'contain',
                            ],
                            'conditions' => '[enable_background_image]==1',
                        ],
                        'background_attchment' => [
                            'type' => 'list',
                            'label' => 'background_attchment',
                            'options' => [
                                '' => 'inherit',
                                'scroll' => 'scroll',
                                'fixed' => 'fixed',
                            ],
                            'conditions' => '[enable_background_image]==1',
                        ],
                        'background_position' => [
                            'type' => 'list',
                            'label' => 'background_position',
                            'options' => [
                                '' => 'inherit',
                                'left top' => 'left_top',
                                'left center' => 'left_center',
                                'left bottom' => 'left_bottom',
                                'right top' => 'right_top',
                                'right center' => 'right_center',
                                'right bottom' => 'right_bottom',
                                'center top' => 'center_top',
                                'center center' => 'background_position_center_center',
                                'center bottom' => 'center_bottom',
                            ],
                            'conditions' => '[enable_background_image]==1',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('grids', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'grids',
            'attributes' => [
                'form' => $grids_form->render_json('subform'),
            ],
        ]);
        $this->add_field('column_responsive', [
            'group' => 'grid_options',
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
            'group' => 'grid_options',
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
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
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
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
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
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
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
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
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
                '2' => 'feature_layout_grid2',
                '3' => 'feature_layout_grid3',
                '4' => 'feature_layout_grid4',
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
        $this->add_field('use_masonry', [
            'group' => 'grid_options',
            'type' => 'radio',
            'label' => 'use_masonry',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('card_style', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'card_style',
            'options' => [
                '' => 'Default',
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'success' => 'Success',
                'danger' => 'Danger',
                'warning' => 'Warning',
                'info' => 'Info',
                'light' => 'Light',
                'dark' => 'Dark',
                'none' => 'None',
                'custom' => 'custom',
            ],
            'default' => '',
        ]);
        $this->add_field('text_color', [
            'group' => 'card_options',
            'type' => 'color',
            'label' => 'text_color',
            'conditions' => '[card_style]==\'custom\'',
        ]);
        $this->add_field('bg_color', [
            'group' => 'card_options',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[card_style]==\'custom\'',
        ]);
        $this->add_field('card_border', [
            'group' => 'card_options',
            'type' => 'border',
            'label' => 'border',
            'conditions' => '[card_style]==\'custom\'',
        ]);
        $this->add_field('card_size', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'card_size',
            'options' => [
                'none' => 'none',
                '' => 'default',
                'small' => 'small',
                'large' => 'large',
                'custom' => 'custom',
            ],
            'default' => '',
        ]);
        $this->add_field('card_padding', [
            'group' => 'card_options',
            'type' => 'spacing',
            'label' => 'padding',
            'conditions' => '[card_size]==\'custom\'',
        ]);
        $this->add_field('card_border_radius', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'card_border_radius',
            'options' => [
                '' => 'rounded',
                '0' => 'square',
                'circle' => 'circle',
                'pill' => 'pill',
            ],
            'default' => '',
        ]);
        $this->add_field('card_rounded_size', [
            'group' => 'card_options',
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
            'conditions' => '[card_border_radius]==\'\'',
        ]);
        $this->add_field('media_position', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'media_position',
            'options' => [
                'top' => 'top',
                'left' => 'left',
                'bottom' => 'bottom',
                'right' => 'right',
                'inside' => 'inside',
                'cover' => 'cover',
            ],
            'default' => 'inside',
        ]);
        $this->add_field('content_position', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'article_overlay_content_position',
            'options' => [
                'uk-position-top' => 'top_center',
                'uk-position-center' => 'center_center',
                'uk-position-bottom' => 'bottom_center',
            ],
            'default' => '',
            'conditions' => '[media_position]==\'cover\'',
        ]);
        $this->add_field('media_hover_transition', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'hover_transition',
            'options' => [
                'uk-transition-fade' => 'header_menu_animation_option_fade',
                'uk-transition-scale-up' => 'scale_up',
                'uk-transition-scale-down' => 'scale_down',
                'uk-transition-slide-top' => 'slide_top',
                'uk-transition-slide-bottom' => 'slide_bottom',
                'uk-transition-slide-left' => 'slide_left',
                'uk-transition-slide-right' => 'slide_right',
                'uk-transition-slide-top-small' => 'slide_top_small',
                'uk-transition-slide-bottom-small' => 'slide_bottom_small',
                'uk-transition-slide-left-small' => 'slide_left_small',
                'uk-transition-slide-right-small' => 'slide_right_small',
                'uk-transition-slide-top-medium' => 'slide_top_medium',
                'uk-transition-slide-bottom-medium' => 'slide_bottom_medium',
                'uk-transition-slide-left-medium' => 'slide_left_medium',
                'uk-transition-slide-right-medium' => 'slide_right_medium',
            ],
            'default' => '',
            'conditions' => '[media_position]==\'cover\'',
        ]);
        $this->add_field('media_margin', [
            'group' => 'card_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('media_column_responsive', [
            'group' => 'card_options',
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
            'conditions' => '[media_position]==\'left\' OR [media_position]==\'right\'',
        ]);
        $this->add_field('xxl_column_media', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'xxl_column_image_width',
            'options' => [
                '' => 'inherit',
                '12' => '1/1',
                '6' => '1/2',
                '4' => '1/3',
                '8' => '2/3',
                '3' => '1/4',
                '9' => '3/4',
                '2' => '1/6',
                '5' => '5/12',
                '7' => '7/12',
                '1' => '1/12',
                'auto' => 'auto',
            ],
            'default' => '',
            'conditions' => '[media_column_responsive]==\'xxl\' AND ([media_position]==\'left\' OR [media_position]==\'right\')',
        ]);
        $this->add_field('xl_column_media', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'xl_column_image_width',
            'options' => [
                '' => 'inherit',
                '12' => '1/1',
                '6' => '1/2',
                '4' => '1/3',
                '8' => '2/3',
                '3' => '1/4',
                '9' => '3/4',
                '2' => '1/6',
                '5' => '5/12',
                '7' => '7/12',
                '1' => '1/12',
                'auto' => 'auto',
            ],
            'default' => '',
            'conditions' => '[media_column_responsive]==\'xl\' AND ([media_position]==\'left\' OR [media_position]==\'right\')',
        ]);
        $this->add_field('lg_column_media', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'lg_column_image_width',
            'options' => [
                '' => 'inherit',
                '12' => '1/1',
                '6' => '1/2',
                '4' => '1/3',
                '8' => '2/3',
                '3' => '1/4',
                '9' => '3/4',
                '2' => '1/6',
                '5' => '5/12',
                '7' => '7/12',
                '1' => '1/12',
                'auto' => 'auto',
            ],
            'default' => '4',
            'conditions' => '[media_column_responsive]==\'lg\' AND ([media_position]==\'left\' OR [media_position]==\'right\')',
        ]);
        $this->add_field('md_column_media', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'md_column_image_width',
            'options' => [
                '' => 'inherit',
                '12' => '1/1',
                '6' => '1/2',
                '4' => '1/3',
                '8' => '2/3',
                '3' => '1/4',
                '9' => '3/4',
                '2' => '1/6',
                '5' => '5/12',
                '7' => '7/12',
                '1' => '1/12',
                'auto' => 'auto',
            ],
            'default' => '12',
            'conditions' => '[media_column_responsive]==\'md\' AND ([media_position]==\'left\' OR [media_position]==\'right\')',
        ]);
        $this->add_field('sm_column_media', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'sm_column_image_width',
            'options' => [
                '' => 'inherit',
                '12' => '1/1',
                '6' => '1/2',
                '4' => '1/3',
                '8' => '2/3',
                '3' => '1/4',
                '9' => '3/4',
                '2' => '1/6',
                '5' => '5/12',
                '7' => '7/12',
                '1' => '1/12',
                'auto' => 'auto',
            ],
            'default' => '12',
            'conditions' => '[media_column_responsive]==\'sm\' AND ([media_position]==\'left\' OR [media_position]==\'right\')',
        ]);
        $this->add_field('xs_column_media', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'xs_column_image_width',
            'options' => [
                '' => 'inherit',
                '12' => '1/1',
                '6' => '1/2',
                '4' => '1/3',
                '8' => '2/3',
                '3' => '1/4',
                '9' => '3/4',
                '2' => '1/6',
                '5' => '5/12',
                '7' => '7/12',
                '1' => '1/12',
                'auto' => 'auto',
            ],
            'default' => '12',
            'conditions' => '[media_column_responsive]==\'xs\' AND ([media_position]==\'left\' OR [media_position]==\'right\')',
        ]);
        $this->add_field('vertical_middle', [
            'group' => 'card_options',
            'type' => 'radio',
            'label' => 'vertical_middle',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[media_position]==\'left\' OR [media_position]==\'right\'',
        ]);
        $this->add_field('enable_grid_match', [
            'group' => 'card_options',
            'type' => 'radio',
            'label' => 'enable_grid_match',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('card_hover_transition', [
            'group' => 'card_options',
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
        $this->add_field('card_box_shadow', [
            'group' => 'card_options',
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
        $this->add_field('card_box_shadow_hover', [
            'group' => 'card_options',
            'type' => 'list',
            'label' => 'box_shadow_hover',
            'options' => [
                '' => 'default',
                'shadow-hover-none' => 'shadow_none',
                'shadow-hover-sm' => 'shadow_small',
                'shadow-hover' => 'shadow_regular',
                'shadow-hover-lg' => 'shadow_large',
                'shadow-hover-popout' => 'shadow_popup',
            ],
            'default' => '',
        ]);
        $this->add_field('icon_size', [
            'group' => 'icon_options',
            'type' => 'range',
            'label' => 'icon_size',
            'attributes' => [
                'min' => 1,
                'max' => 300,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '60',
        ]);
        $this->add_field('icon_color', [
            'group' => 'icon_options',
            'type' => 'color',
            'label' => 'color',
        ]);
        $this->add_field('icon_color_hover', [
            'group' => 'icon_options',
            'type' => 'color',
            'label' => 'color_hover',
        ]);
        $this->add_field('enable_icon_link', [
            'group' => 'icon_options',
            'type' => 'radio',
            'label' => 'enable_icon_link',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('layout', [
            'group' => 'image_options',
            'type' => 'list',
            'label' => 'choose_layout',
            'options' => [
                'classic' => 'layout_classic',
                'overlay' => 'layout_img_overlay',
            ],
            'default' => 'classic',
        ]);
        $this->add_field('image_width', [
            'group' => 'image_options',
            'type' => 'range',
            'label' => 'width',
            'attributes' => [
                'min' => 1,
                'max' => 2000,
                'step' => 1,
                'postfix' => 'px|%',
                'responsive' => true,
            ],
        ]);
        $this->add_field('image_height', [
            'group' => 'image_options',
            'type' => 'range',
            'label' => 'height',
            'attributes' => [
                'min' => 1,
                'max' => 2000,
                'step' => 1,
                'postfix' => 'px|%',
                'responsive' => true,
            ],
        ]);
        $this->add_field('image_fullwidth', [
            'group' => 'image_options',
            'type' => 'radio',
            'label' => 'image_fullwidth',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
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
                'max' => 600,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '200',
            'conditions' => '[enable_image_cover]==1',
        ]);
        $this->add_field('overlay_type', [
            'group' => 'image_options',
            'type' => 'radio',
            'label' => 'overlay_color',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                '' => 'none',
                'color' => 'color',
                'gradient' => 'overlay_gradient',
            ],
            'default' => 'color',
            'conditions' => '[enable_image_cover]==1',
        ]);
        $this->add_field('overlay_color', [
            'group' => 'image_options',
            'type' => 'color',
            'label' => 'overlay_color',
            'conditions' => '[enable_image_cover]==1 AND [overlay_type]==\'color\'',
        ]);
        $this->add_field('overlay_gradient', [
            'group' => 'image_options',
            'type' => 'gradient',
            'label' => 'overlay_gradient',
            'conditions' => '[enable_image_cover]==1 AND [overlay_type]==\'gradient\'',
        ]);
        $this->add_field('image_border_radius', [
            'group' => 'image_options',
            'type' => 'list',
            'label' => 'border_radius',
            'options' => [
                'rounded' => 'rounded',
                '0' => 'square',
                'circle' => 'circle',
                'pill' => 'pill',
                'custom' => 'custom',
            ],
            'default' => '0',
        ]);
        $this->add_field('image_radius', [
            'group' => 'image_options',
            'type' => 'spacing',
            'label' => 'border_radius',
            'conditions' => '[image_border_radius]==\'custom\'',
        ]);
        $this->add_field('image_rounded_size', [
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
            'conditions' => '[image_border_radius]==\'rounded\'',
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
        $this->add_field('hover_transition', [
            'group' => 'image_options',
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
        ]);
        $this->add_field('title_font_style', [
            'group' => 'title_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('title_heading_margin', [
            'group' => 'title_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('meta_font_style', [
            'group' => 'meta_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('meta_heading_bg', [
            'group' => 'meta_options',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('meta_heading_margin', [
            'group' => 'meta_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('meta_heading_padding', [
            'group' => 'meta_options',
            'type' => 'spacing',
            'label' => 'padding',
        ]);
        $this->add_field('meta_heading_radius', [
            'group' => 'meta_options',
            'type' => 'spacing',
            'label' => 'border_radius',
        ]);
        $this->add_field('meta_position', [
            'group' => 'meta_options',
            'type' => 'list',
            'label' => 'meta_position',
            'options' => [
                'before' => 'before_title',
                'after' => 'after_title',
                'uk-position-top-left' => 'top_left',
                'uk-position-top-center' => 'top_center',
                'uk-position-top-right' => 'top_right',
                'uk-position-center-left' => 'center_left',
                'uk-position-center' => 'center_center',
                'uk-position-center-right' => 'center_right',
                'uk-position-bottom-left' => 'bottom_left',
                'uk-position-bottom-center' => 'bottom_center',
                'uk-position-bottom-right' => 'bottom_right',
            ],
            'default' => 'before',
        ]);
        $this->add_field('content_font_style', [
            'group' => 'content_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('button_style', [
            'group' => 'readmore_options',
            'type' => 'list',
            'label' => 'global_styles',
            'options' => [
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'success' => 'Success',
                'danger' => 'Danger',
                'warning' => 'Warning',
                'info' => 'Info',
                'light' => 'Light',
                'dark' => 'Dark',
                'link' => 'Link',
                'text' => 'Text',
                'custom' => 'custom',
            ],
            'default' => 'primary',
        ]);
        $this->add_field('button_color', [
            'group' => 'readmore_options',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[button_style]==\'custom\'',
        ]);
        $this->add_field('button_bg_color', [
            'group' => 'readmore_options',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[button_style]==\'custom\'',
        ]);
        $this->add_field('button_color_hover', [
            'group' => 'readmore_options',
            'type' => 'color',
            'label' => 'color_hover',
            'conditions' => '[button_style]==\'custom\'',
        ]);
        $this->add_field('button_bg_color_hover', [
            'group' => 'readmore_options',
            'type' => 'color',
            'label' => 'background_color_hover',
            'conditions' => '[button_style]==\'custom\'',
        ]);
        $this->add_field('button_outline', [
            'group' => 'readmore_options',
            'type' => 'radio',
            'label' => 'button_outline',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('button_size', [
            'group' => 'readmore_options',
            'type' => 'list',
            'label' => 'button_size',
            'options' => [
                '' => 'Default',
                'btn-lg' => 'Large',
                'btn-sm' => 'Small',
            ],
            'default' => '',
        ]);
        $this->add_field('button_padding', [
            'group' => 'readmore_options',
            'type' => 'spacing',
            'label' => 'padding',
        ]);
        $this->add_field('btn_border_radius', [
            'group' => 'readmore_options',
            'type' => 'list',
            'label' => 'border_radius',
            'options' => [
                '' => 'Rounded',
                'rounded-0' => 'Square',
                'rounded-pill' => 'Circle',
                'custom' => 'Custom',
            ],
            'default' => '',
        ]);
        $this->add_field('button_custom_radius', [
            'group' => 'readmore_options',
            'type' => 'spacing',
            'label' => 'border_radius',
            'conditions' => '[btn_border_radius]==\'custom\'',
        ]);
        $this->add_field('button_margin_top', [
            'group' => 'readmore_options',
            'type' => 'list',
            'label' => 'button_margin_top',
            'options' => [
                '' => 'none',
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5',
            ],
            'default' => '',
        ]);
        $this->add_field('button_custom_margin', [
            'group' => 'readmore_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
    }
}
