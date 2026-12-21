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
 * Element form: toast.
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
 * Moon element: toast (ported from Astroid).
 */
class moon_element_toast extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'toast',
            'title' => 'Toast',
            'description' => 'Define different styles for Toast',
            'icon' => 'as-icon as-icon-license2',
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
        $this->add_field('heading_options', [
            'type' => 'group',
            'label' => 'heading_options',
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
        $this->add_field('toast_position', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'position',
            'description' => 'toast_position_description',
            'options' => [
                '' => 'static_toast',
                'top-0 start-0' => 'top_left',
                'top-0 start-50 translate-middle-x' => 'top_center',
                'top-0 end-0' => 'top_right',
                'top-50 start-0 translate-middle-y' => 'center_left',
                'top-50 start-50 translate-middle' => 'center_center',
                'top-50 end-0 translate-middle-y' => 'center_right',
                'bottom-0 start-0' => 'bottom_left',
                'bottom-0 start-50 translate-middle-x' => 'bottom_center',
                'bottom-0 end-0' => 'bottom_right',
            ],
            'default' => '',
        ]);
        $this->add_field('toast_background', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'background_and_color',
            'options' => [
                '' => 'inherit',
                'text-bg-primary' => 'primary',
                'text-bg-secondary' => 'secondary',
                'text-bg-success' => 'success',
                'text-bg-danger' => 'danger',
                'text-bg-warning' => 'warning',
                'text-bg-info' => 'info',
                'text-bg-light' => 'hero_variant_light',
                'text-bg-dark' => 'color_mode_dark',
            ],
            'default' => '',
        ]);
        $this->add_field('toast_maxwidth', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'max_width',
            'description' => 'max_width_desc',
            'attributes' => [
                'min' => 300,
                'max' => 1500,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '500',
        ]);
        $this->add_field('toast_padding', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'padding',
            'description' => 'toast_padding_description',
            'attributes' => [
                'min' => 10,
                'max' => 80,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => true,
            ],
            'default' => '30',
        ]);
        $this->add_field('always_display', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'always_display',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('heading', [
            'group' => 'heading_options',
            'type' => 'text',
            'label' => 'heading',
            'description' => 'heading_desc',
        ]);
        $this->add_field('html_element', [
            'group' => 'heading_options',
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
            'default' => 'h5',
            'conditions' => '[heading]!==\'\'',
        ]);
        $this->add_field('heading_font_style', [
            'group' => 'heading_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
            'conditions' => '[heading]!==\'\'',
        ]);
        $this->add_field('meta', [
            'group' => 'meta_options',
            'type' => 'text',
            'label' => 'meta',
        ]);
        $this->add_field('meta_html_element', [
            'group' => 'meta_options',
            'type' => 'list',
            'label' => 'html_element',
            'options' => [
                'div' => 'div',
                'small' => 'small',
                'del' => 'del',
                'ins' => 'ins',
                'strong' => 'strong',
                'em' => 'em',
            ],
            'default' => 'div',
            'conditions' => '[meta]!==\'\'',
        ]);
        $this->add_field('meta_font_style', [
            'group' => 'meta_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
            'conditions' => '[meta]!==\'\'',
        ]);
        $this->add_field('content', [
            'group' => 'content_options',
            'type' => 'editor',
            'label' => 'content',
        ]);
        $this->add_field('content_divider', [
            'group' => 'content_options',
            'type' => 'divider',
        ]);
        $this->add_field('content_font_style', [
            'group' => 'content_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
            'conditions' => '[content]!==\'\'',
        ]);
        $buttons_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'link' => [
                            'type' => 'text',
                            'label' => 'link',
                            'description' => 'button_link_desc',
                            'attributes' => [
                                'hint' => 'https://astroidframe.work/',
                            ],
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
                        'icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                        ],
                        'icon_position' => [
                            'type' => 'list',
                            'label' => 'icon_position',
                            'options' => [
                                'first' => 'before_title',
                                'last' => 'after_title',
                            ],
                            'default' => 'first',
                            'conditions' => '[icon]!=\'\'',
                        ],
                        'button_style' => [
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
                                'custom' => 'Custom',
                            ],
                            'default' => 'primary',
                        ],
                        'color_settings' => [
                            'type' => 'radio',
                            'attributes' => [
                                'width' => 'full',
                            ],
                            'options' => [
                                'color' => 'color',
                                'hover' => 'color_hover',
                            ],
                            'default' => 'color',
                            'conditions' => '[button_style]==\'custom\'',
                        ],
                        'color' => [
                            'type' => 'color',
                            'label' => 'color',
                            'conditions' => '[button_style]==\'custom\' AND [color_settings]==\'color\'',
                        ],
                        'color_hover' => [
                            'type' => 'color',
                            'label' => 'color',
                            'conditions' => '[button_style]==\'custom\' AND [color_settings]==\'hover\'',
                        ],
                        'bgcolor' => [
                            'type' => 'color',
                            'label' => 'background_color',
                            'conditions' => '[button_style]==\'custom\' AND [color_settings]==\'color\'',
                        ],
                        'bgcolor_hover' => [
                            'type' => 'color',
                            'label' => 'background_color',
                            'conditions' => '[button_style]==\'custom\' AND [color_settings]==\'hover\'',
                        ],
                        'button_outline' => [
                            'type' => 'radio',
                            'label' => 'button_outline',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                        ],
                        'button_size' => [
                            'type' => 'list',
                            'label' => 'button_size',
                            'options' => [
                                '' => 'Default',
                                'btn-lg' => 'Large',
                                'btn-sm' => 'Small',
                                'custom' => 'Custom',
                            ],
                            'default' => '',
                        ],
                        'btn_padding' => [
                            'type' => 'spacing',
                            'label' => 'padding',
                            'conditions' => '[button_size]==\'custom\'',
                        ],
                        'btn_font_style' => [
                            'type' => 'typography',
                            'label' => 'font_styles',
                            'attributes' => self::typography_attributes(),
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('buttons', [
            'group' => 'readmore_options',
            'type' => 'subform',
            'label' => 'buttons',
            'attributes' => [
                'form' => $buttons_form->render_json('subform'),
            ],
        ]);
        $this->add_field('button_group', [
            'group' => 'readmore_options',
            'type' => 'radio',
            'label' => 'button_group',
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
                'custom' => 'Custom',
            ],
            'default' => '',
        ]);
        $this->add_field('button_font_style', [
            'group' => 'readmore_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
            'conditions' => '[button_size]==\'custom\'',
        ]);
        $this->add_field('btn_padding', [
            'group' => 'readmore_options',
            'type' => 'spacing',
            'label' => 'padding',
            'conditions' => '[button_size]==\'custom\'',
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
        $this->add_field('gutter', [
            'group' => 'readmore_options',
            'type' => 'list',
            'label' => 'gutter',
            'options' => [
                'sm' => 'sm',
                'md' => 'md',
                'lg' => 'lg',
                'xl' => 'xl',
                'xxl' => 'xxl',
            ],
            'default' => 'lg',
            'conditions' => '[button_group]==0',
        ]);
    }
}
