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
 * Element form: steps.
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
 * Moon element: steps (ported from Astroid).
 */
class moon_element_steps extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'steps',
            'title' => 'steps_widget',
            'description' => 'steps_widget_desc',
            'icon' => 'fa-solid fa-list-ol',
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
        $itemsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'sti_label' => [
                            'type' => 'text',
                            'label' => 'steps_item_label',
                            'description' => 'steps_item_label_desc',
                        ],
                        'sti_title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'sti_text' => [
                            'type' => 'editor',
                            'label' => 'description',
                        ],
                        'sti_icon' => [
                            'type' => 'icons',
                            'label' => 'icon',
                            'description' => 'steps_icon_desc',
                        ],
                        'sti_image' => [
                            'type' => 'media',
                            'label' => 'image',
                            'description' => 'steps_item_image_desc',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('st_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'steps_items',
            'attributes' => [
                'form' => $itemsform->render_json('subform'),
            ],
        ]);
        $this->add_field('st_layout', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'steps_layout',
            'options' => [
                'horizontal' => 'steps_layout_horizontal',
                'vertical' => 'steps_layout_vertical',
                'alternate' => 'steps_layout_alternate',
            ],
            'default' => 'horizontal',
        ]);
        $this->add_field('st_align', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'alignment',
            'options' => [
                'start' => 'steps_align_start',
                'center' => 'center',
            ],
            'default' => 'start',
            'conditions' => '[st_layout]==\'horizontal\'',
        ]);
        $this->add_field('st_marker', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'steps_marker',
            'options' => [
                'solid' => 'steps_marker_solid',
                'outline' => 'steps_marker_outline',
                'plain' => 'steps_marker_plain',
            ],
            'default' => 'solid',
        ]);
        $this->add_field('st_size', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'steps_size',
            'attributes' => [
                'min' => 24,
                'max' => 120,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '48',
        ]);
        $this->add_field('st_start', [
            'group' => 'widget_styles',
            'type' => 'text',
            'label' => 'steps_start',
            'description' => 'steps_start_desc',
            'default' => '1',
        ]);
        $this->add_field('st_line', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'steps_line',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('st_progress', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'steps_progress',
            'description' => 'steps_progress_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[st_line]==1',
        ]);
        $this->add_field('st_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'steps_color',
        ]);
        $this->add_field('st_number_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'steps_number_color',
        ]);
        $this->add_field('st_line_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'steps_line_color',
            'conditions' => '[st_line]==1',
        ]);
        $this->add_field('st_title_tag', [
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
        $this->add_field('st_title_font', [
            'group' => 'title_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('st_label_font', [
            'group' => 'title_options',
            'type' => 'typography',
            'label' => 'steps_label_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('st_text_font', [
            'group' => 'content_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
