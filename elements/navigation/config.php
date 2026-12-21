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
 * Element form: navigation.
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
 * Moon element: navigation (ported from Astroid).
 */
class moon_element_navigation extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'navigation',
            'title' => 'Navigation',
            'description' => 'Define different styles for navigation',
            'icon' => 'as-icon as-icon-menu',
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
        $this->add_field('misc_options', [
            'type' => 'group',
            'label' => 'misc_options',
        ]);
        $this->add_field('color_options', [
            'type' => 'group',
            'label' => 'color_options',
        ]);
        $this->add_field('bgcolor_options', [
            'type' => 'group',
            'label' => 'bg_color_options',
        ]);
        $this->add_field('column_options', [
            'type' => 'group',
            'label' => 'column_options',
        ]);
        $this->add_field('spacing_options', [
            'type' => 'group',
            'label' => 'spacing_settings',
        ]);
        $menu_items_form = new form('subform', [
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
                            'description' => 'nav_link_desc',
                            'attributes' => [
                                'hint' => 'https://astroidframe.work/',
                            ],
                        ],
                        'show_title' => [
                            'type' => 'radio',
                            'label' => 'show_title',
                            'description' => 'show_title_desc',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '1',
                        ],
                        'active' => [
                            'type' => 'radio',
                            'label' => 'color_active',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                        ],
                        'icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                        ],
                        'target' => [
                            'type' => 'list',
                            'label' => 'link_target',
                            'options' => [
                                '' => 'Default',
                                '_blank' => 'New Window',
                                '_parent' => 'Parent Frame',
                                '_top' => 'Full body of the window',
                            ],
                            'default' => '',
                        ],
                        'rel' => [
                            'type' => 'text',
                            'label' => 'rel_attribute',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('menu_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'menu_items',
            'attributes' => [
                'form' => $menu_items_form->render_json('subform'),
            ],
        ]);
        $this->add_field('list_style', [
            'group' => 'misc_options',
            'type' => 'list',
            'label' => 'list_style',
            'options' => [
                '' => 'navigation',
                'flex-column' => 'nav_list',
            ],
            'default' => '',
        ]);
        $this->add_field('font_style', [
            'group' => 'misc_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('color_settings', [
            'group' => 'color_options',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                'color' => 'color',
                'hover' => 'color_hover',
                'active' => 'color_active',
            ],
            'default' => 'color',
        ]);
        $this->add_field('color', [
            'group' => 'color_options',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[color_settings]==\'color\'',
        ]);
        $this->add_field('color_hover', [
            'group' => 'color_options',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[color_settings]==\'hover\'',
        ]);
        $this->add_field('color_active', [
            'group' => 'color_options',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[color_settings]==\'active\'',
        ]);
        $this->add_field('bgcolor', [
            'group' => 'color_options',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[color_settings]==\'color\'',
        ]);
        $this->add_field('bgcolor_hover', [
            'group' => 'color_options',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[color_settings]==\'hover\'',
        ]);
        $this->add_field('bgcolor_active', [
            'group' => 'color_options',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[color_settings]==\'active\'',
        ]);
        $this->add_field('item_margin', [
            'group' => 'spacing_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('item_padding', [
            'group' => 'spacing_options',
            'type' => 'spacing',
            'label' => 'padding',
        ]);
        $this->add_field('nav_column_responsive', [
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
        $this->add_field('nav_column_xxl', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'xxl_column',
            'options' => [
                '' => 'inherit',
                '1-2' => '1/2',
                '1-3' => '1/3',
                '1-4' => '1/4',
                '1-5' => '1/5',
                '1-6' => '1/6',
            ],
            'default' => '',
            'conditions' => '[nav_column_responsive]==\'xxl\'',
        ]);
        $this->add_field('nav_column_xl', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'xl_column',
            'options' => [
                '' => 'inherit',
                '1-2' => '1/2',
                '1-3' => '1/3',
                '1-4' => '1/4',
                '1-5' => '1/5',
                '1-6' => '1/6',
            ],
            'default' => '',
            'conditions' => '[nav_column_responsive]==\'xl\'',
        ]);
        $this->add_field('nav_column_lg', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'lg_column',
            'options' => [
                '' => 'inherit',
                '1-2' => '1/2',
                '1-3' => '1/3',
                '1-4' => '1/4',
                '1-5' => '1/5',
                '1-6' => '1/6',
            ],
            'default' => '',
            'conditions' => '[nav_column_responsive]==\'lg\'',
        ]);
        $this->add_field('nav_column_md', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'md_column',
            'options' => [
                '' => 'inherit',
                '1-2' => '1/2',
                '1-3' => '1/3',
                '1-4' => '1/4',
                '1-5' => '1/5',
                '1-6' => '1/6',
            ],
            'default' => '',
            'conditions' => '[nav_column_responsive]==\'md\'',
        ]);
        $this->add_field('nav_column_sm', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'sm_column',
            'options' => [
                '' => 'inherit',
                '1-2' => '1/2',
                '1-3' => '1/3',
                '1-4' => '1/4',
                '1-5' => '1/5',
                '1-6' => '1/6',
            ],
            'default' => '',
            'conditions' => '[nav_column_responsive]==\'sm\'',
        ]);
        $this->add_field('nav_column_xs', [
            'group' => 'column_options',
            'type' => 'list',
            'label' => 'xs_column',
            'options' => [
                '' => 'inherit',
                '1-2' => '1/2',
                '1-3' => '1/3',
                '1-4' => '1/4',
                '1-5' => '1/5',
                '1-6' => '1/6',
            ],
            'default' => '',
            'conditions' => '[nav_column_responsive]==\'xs\'',
        ]);
    }
}
