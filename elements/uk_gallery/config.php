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
 * Element form: uk_gallery.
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
 * Moon element: uk_gallery (ported from Astroid).
 */
class moon_element_uk_gallery extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'uk_gallery',
            'title' => 'UK Gallery',
            'description' => 'UK Gallery',
            'icon' => 'as-icon as-icon-dice',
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
        $this->add_field('title_options', [
            'type' => 'group',
            'label' => 'title_options',
        ]);
        $this->add_field('image_options', [
            'type' => 'group',
            'label' => 'image_options',
        ]);
        $this->add_field('overlay_options', [
            'type' => 'group',
            'label' => 'overlay_options',
        ]);
        $galleries_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'image' => [
                            'type' => 'media',
                            'label' => 'select_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('galleries', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'gallery',
            'attributes' => [
                'form' => $galleries_form->render_json('subform'),
            ],
        ]);
        $this->add_field('masonry', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'use_masonry',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('gallery_column', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'gallery_columns',
            'options' => [
                'col-lg-12' => 'one_column',
                'col-lg-6' => 'feature_layout_grid2',
                'col-lg-4' => 'feature_layout_grid3',
                'col-lg-3' => 'feature_layout_grid4',
                'col-lg-2' => 'six_columns',
            ],
            'default' => 'col-lg-4',
        ]);
        $this->add_field('column_padding', [
            'group' => 'general',
            'type' => 'spacing',
            'label' => 'padding',
        ]);
        $this->add_field('row_margin', [
            'group' => 'general',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('thumbnail_hover', [
            'group' => 'image_options',
            'type' => 'radio',
            'label' => 'thumbnail_hover',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('thumbnail_hover_transition', [
            'group' => 'image_options',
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
            'conditions' => '[thumbnail_hover]==\'1\'',
        ]);
        $this->add_field('image_lightbox', [
            'group' => 'image_options',
            'type' => 'radio',
            'label' => 'gallery_light_box',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('image_radius', [
            'group' => 'image_options',
            'type' => 'spacing',
            'label' => 'border_radius',
        ]);
        $this->add_field('overlay_padding', [
            'group' => 'overlay_options',
            'type' => 'spacing',
            'label' => 'padding',
        ]);
        $this->add_field('overlay_bg_color', [
            'group' => 'overlay_options',
            'type' => 'color',
            'label' => 'background_color',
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
    }
}
