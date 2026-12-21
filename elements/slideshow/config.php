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
 * Element form: slideshow.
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
 * Moon element: slideshow (ported from Astroid).
 */
class moon_element_slideshow extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'slideshow',
            'title' => 'Slideshow',
            'description' => 'Define different styles for Slideshow',
            'icon' => 'as-icon as-icon-presentation',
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
        $this->add_field('slideshow_options', [
            'type' => 'group',
            'label' => 'slideshow',
        ]);
        $this->add_field('overlay_options', [
            'type' => 'group',
            'label' => 'overlay_options',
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
        $slides_form = new form('subform', [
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
                        'meta' => [
                            'type' => 'text',
                            'label' => 'meta',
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
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('slides', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'slides',
            'attributes' => [
                'form' => $slides_form->render_json('subform'),
            ],
        ]);
        $this->add_field('slider_height', [
            'group' => 'slideshow_options',
            'type' => 'range',
            'label' => 'height',
            'attributes' => [
                'min' => 1,
                'max' => 1200,
                'step' => 1,
                'postfix' => 'vh|px',
                'responsive' => true,
            ],
            'default' => '80',
        ]);
        $this->add_field('min_height', [
            'group' => 'slideshow_options',
            'type' => 'range',
            'label' => 'min_height',
            'attributes' => [
                'min' => 1,
                'max' => 1200,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '600',
        ]);
        $this->add_field('effect_type', [
            'group' => 'slideshow_options',
            'type' => 'list',
            'label' => 'effect_type',
            'options' => [
                '' => 'effect_type_carousel',
                'carousel-fade' => 'effect_type_fade',
            ],
            'default' => '',
        ]);
        $this->add_field('autoplay', [
            'group' => 'slideshow_options',
            'type' => 'radio',
            'label' => 'autoplay',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('interval', [
            'group' => 'slideshow_options',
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
            'conditions' => '[autoplay]==1',
        ]);
        $this->add_field('controls', [
            'group' => 'slideshow_options',
            'type' => 'radio',
            'label' => 'controls',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('indicators', [
            'group' => 'slideshow_options',
            'type' => 'radio',
            'label' => 'indicators',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('slide_border_radius', [
            'group' => 'slideshow_options',
            'type' => 'list',
            'label' => 'border_radius',
            'options' => [
                '' => 'rounded',
                '0' => 'square',
                'circle' => 'circle',
                'pill' => 'pill',
            ],
            'default' => '',
        ]);
        $this->add_field('slide_rounded_size', [
            'group' => 'slideshow_options',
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
            'conditions' => '[slide_border_radius]==\'\'',
        ]);
        $this->add_field('box_shadow', [
            'group' => 'slideshow_options',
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
        $this->add_field('box_shadow_hover', [
            'group' => 'slideshow_options',
            'type' => 'list',
            'label' => 'box_shadow_hover',
            'options' => [
                '' => 'default',
                'shadow-hover-none' => 'shadow_none',
                'shadow-hover-sm' => 'shadow_small',
                'shadow-hover' => 'shadow_regular',
                'shadow-hover-lg' => 'shadow_large',
            ],
            'default' => '',
        ]);
        $this->add_field('overlay_max_width', [
            'group' => 'overlay_options',
            'type' => 'list',
            'label' => 'max_width',
            'description' => 'max_width_desc',
            'options' => [
                '' => 'inherit',
                'xxsmall' => 'xxs',
                'xsmall' => 'xs',
                'small' => 'sm',
                'medium' => 'md',
                'large' => 'lg',
                'xlarge' => 'xl',
                'xxlarge' => 'xxl',
            ],
            'default' => '',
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
        $this->add_field('overlay_text_color', [
            'group' => 'overlay_options',
            'type' => 'list',
            'label' => 'overlay_text_color',
            'options' => [
                '' => 'inherit',
                'as-light' => 'hero_variant_light',
                'as-dark' => 'color_mode_dark',
            ],
            'default' => '',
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
            'default' => 'color',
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
                'none' => 'none',
                '' => 'default',
                'small' => 'small',
                'large' => 'large',
                'custom' => 'custom',
            ],
            'default' => '',
        ]);
        $this->add_field('overlay_custom_padding', [
            'group' => 'overlay_options',
            'type' => 'spacing',
            'label' => 'padding',
            'conditions' => '[overlay_padding]==\'custom\'',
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
        $this->add_field('meta_heading_margin', [
            'group' => 'meta_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('meta_position', [
            'group' => 'meta_options',
            'type' => 'list',
            'label' => 'meta_position',
            'options' => [
                'before' => 'before_title',
                'after' => 'after_title',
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
            ],
            'default' => 'primary',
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
            'label' => 'global_styles',
            'options' => [
                '' => 'Default',
                'btn-lg' => 'Large',
                'btn-sm' => 'Small',
            ],
            'default' => '',
        ]);
        $this->add_field('btn_border_radius', [
            'group' => 'readmore_options',
            'type' => 'list',
            'label' => 'border_radius',
            'options' => [
                '' => 'Rounded',
                'rounded-0' => 'Square',
                'rounded-pill' => 'Circle',
            ],
            'default' => '',
        ]);
    }
}
