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
 * Element form: Tabs.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\element\layout;
use local_moon\library\helper\moon_element;
use local_moon\library\helper\form;
use local_moon\library\helper\font;

/**
 * Moon element: tabs (ported from Astroid).
 */
class moon_element_tabs extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'tabs',
            'title' => 'tabs_widget',
            'description' => 'tabs_widget_desc',
            'icon' => 'fa-solid fa-folder-open',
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
        // The sub layouts of the theme.
        $sublayouts = ['' => 'popup_select_sublayout'];
        foreach (layout::get_datalayouts('', 'layouts') as $sublayout) {
            if (!empty($sublayout['name'])) {
                $sublayouts[$sublayout['name']] = $sublayout['title'] ?? $sublayout['name'];
            }
        }
        $tabsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                        ],
                        'content_type' => [
                            'type' => 'list',
                            'label' => 'tabs_content_type',
                            'options' => [
                                'text' => 'text',
                                'sublayout' => 'tabs_content_type_sublayout',
                            ],
                            'default' => 'text',
                        ],
                        'content' => [
                            'type' => 'editor',
                            'label' => 'content',
                            'conditions' => '[content_type]!=\'sublayout\'',
                        ],
                        'sublayout' => [
                            'type' => 'list',
                            'label' => 'tabs_content_type_sublayout',
                            'description' => 'tabs_sublayout_desc',
                            'options' => $sublayouts,
                            'default' => '',
                            'conditions' => '[content_type]==\'sublayout\'',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('tabs', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'tabs_items',
            'attributes' => [
                'form' => $tabsform->render_json('subform'),
            ],
        ]);
        $this->add_field('tabs_style', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'global_styles',
            'options' => [
                'tabs' => 'tabs_style_tabs',
                'pills' => 'tabs_style_pills',
                'underline' => 'underline',
            ],
            'default' => 'tabs',
        ]);
        $this->add_field('tabs_position', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'tabs_position',
            'options' => [
                'top' => 'tabs_position_top',
                'start' => 'tabs_position_start',
                'end' => 'tabs_position_end',
            ],
            'default' => 'top',
        ]);
        $this->add_field('tabs_nav_width', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'tabs_nav_width',
            'attributes' => [
                'min' => 10,
                'max' => 60,
                'step' => 1,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '25',
            'conditions' => '[tabs_position]!=\'top\'',
        ]);
        $this->add_field('tabs_align', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'alignment',
            'options' => [
                'start' => 'start_label',
                'center' => 'center',
                'end' => 'end_label',
                'fill' => 'tabs_align_fill',
            ],
            'default' => 'start',
            'conditions' => '[tabs_position]==\'top\'',
        ]);
        $this->add_field('tabs_mobile', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'tabs_mobile',
            'description' => 'tabs_mobile_desc',
            'options' => [
                'scroll' => 'tabs_mobile_scroll',
                'accordion' => 'tabs_mobile_accordion',
            ],
            'default' => 'scroll',
        ]);
        $this->add_field('tabs_gap', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'tabs_gap',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '24',
        ]);
        $this->add_field('color_settings', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                'color' => 'color',
                'hover' => 'color_hover',
                'active' => 'tabs_color_active',
            ],
            'default' => 'color',
        ]);
        $this->add_field('color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[color_settings]==\'color\'',
        ]);
        $this->add_field('color_hover', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[color_settings]==\'hover\'',
        ]);
        $this->add_field('color_active', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[color_settings]==\'active\'',
        ]);
        $this->add_field('bgcolor', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[color_settings]==\'color\'',
        ]);
        $this->add_field('bgcolor_hover', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[color_settings]==\'hover\'',
        ]);
        $this->add_field('bgcolor_active', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'background_color',
            'conditions' => '[color_settings]==\'active\'',
        ]);
        $this->add_field('title_font_style', [
            'group' => 'title_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('title_padding', [
            'group' => 'title_options',
            'type' => 'spacing',
            'label' => 'padding',
        ]);
        $this->add_field('title_radius', [
            'group' => 'title_options',
            'type' => 'spacing',
            'label' => 'border_radius',
        ]);
        $this->add_field('tabs_icon_position', [
            'group' => 'title_options',
            'type' => 'list',
            'label' => 'icon_position',
            'options' => [
                'start' => 'tabs_icon_position_start',
                'top' => 'tabs_icon_position_top',
            ],
            'default' => 'start',
        ]);
        $this->add_field('content_font_style', [
            'group' => 'content_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('content_padding', [
            'group' => 'content_options',
            'type' => 'spacing',
            'label' => 'padding',
        ]);
        $this->add_field('bgcolor_content', [
            'group' => 'content_options',
            'type' => 'color',
            'label' => 'background_color',
        ]);
    }
}
