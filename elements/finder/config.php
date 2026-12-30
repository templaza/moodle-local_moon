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
 * Element form: finder.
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
 * Moon element: finder (ported from Astroid).
 */
class moon_element_finder extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'finder',
            'title' => 'finder_widget',
            'description' => 'finder_widget_desc',
            'icon' => 'as-icon as-icon-question-circle',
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
        $this->add_field('fd_style', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $fdquestionsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'fdq_text' => [
                            'type' => 'text',
                            'label' => 'finder_question',
                        ],
                        'fdq_help' => [
                            'type' => 'text',
                            'label' => 'finder_question_help',
                        ],
                        'fdq_multiple' => [
                            'type' => 'radio',
                            'label' => 'finder_question_multiple',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                        ],
                        'fdq_answers' => [
                            'type' => 'textarea',
                            'label' => 'finder_question_answers',
                            'description' => 'finder_question_answers_desc',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $fdresultsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'fdr_name' => [
                            'type' => 'text',
                            'label' => 'finder_result_name',
                            'description' => 'finder_result_name_desc',
                        ],
                        'fdr_title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'fdr_text' => [
                            'type' => 'editor',
                            'label' => 'text',
                        ],
                        'fdr_image' => [
                            'type' => 'media',
                            'label' => 'image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                        'fdr_button' => [
                            'type' => 'text',
                            'label' => 'finder_result_button',
                        ],
                        'fdr_link' => [
                            'type' => 'text',
                            'label' => 'link',
                            'description' => 'finder_result_link_desc',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('fd_heading', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'heading',
            'default' => 'Find what fits you',
        ]);
        $this->add_field('fd_text', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'text',
        ]);
        $this->add_field('fd_questions', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'finder_questions',
            'attributes' => [
                'form' => $fdquestionsform->render_json('subform'),
            ],
        ]);
        $this->add_field('fd_results', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'finder_results',
            'attributes' => [
                'form' => $fdresultsform->render_json('subform'),
            ],
        ]);
        $this->add_field('fd_result_heading', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'finder_result_heading',
            'default' => 'Our suggestion for you',
        ]);
        $this->add_field('fd_show', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'finder_show',
            'attributes' => [
                'min' => 1,
                'max' => 3,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '1',
        ]);
        $this->add_field('fd_progress', [
            'group' => 'fd_style',
            'type' => 'radio',
            'label' => 'finder_progress',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('fd_columns', [
            'group' => 'fd_style',
            'type' => 'list',
            'label' => 'finder_columns',
            'options' => [
                '1' => '1',
                '2' => '2',
                '3' => '3',
            ],
            'default' => '2',
        ]);
        $this->add_field('fd_heading_tag', [
            'group' => 'fd_style',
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
            'default' => 'h2',
        ]);
        $this->add_field('fd_button_style', [
            'group' => 'fd_style',
            'type' => 'list',
            'label' => 'finder_button_style',
            'options' => [
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'success' => 'Success',
                'light' => 'Light',
                'dark' => 'Dark',
                'outline-primary' => 'Outline Primary',
                'outline-secondary' => 'Outline Secondary',
                'link' => 'Link',
            ],
            'default' => 'primary',
        ]);
        $this->add_field('fd_accent', [
            'group' => 'fd_style',
            'type' => 'color',
            'label' => 'finder_accent',
        ]);
        $this->add_field('fd_bg', [
            'group' => 'fd_style',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('fd_color', [
            'group' => 'fd_style',
            'type' => 'color',
            'label' => 'finder_color',
        ]);
        $this->add_field('fd_heading_font', [
            'group' => 'fd_style',
            'type' => 'typography',
            'label' => 'finder_heading_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('fd_question_font', [
            'group' => 'fd_style',
            'type' => 'typography',
            'label' => 'finder_question_font',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
