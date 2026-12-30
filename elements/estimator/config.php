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
 * Element form: estimator.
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
 * Moon element: estimator (ported from Astroid).
 */
class moon_element_estimator extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'estimator',
            'title' => 'estimator_widget',
            'description' => 'estimator_widget_desc',
            'icon' => 'as-icon as-icon-calculator',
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
        $this->add_field('es_result', [
            'type' => 'group',
            'label' => 'estimator_result_options',
        ]);
        $this->add_field('es_button_group', [
            'type' => 'group',
            'label' => 'readmore_options',
        ]);
        $this->add_field('es_style', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $esitemsform = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'esi_type' => [
                            'type' => 'list',
                            'label' => 'type',
                            'options' => [
                                'range' => 'estimator_type_range',
                                'number' => 'estimator_type_number',
                                'select' => 'estimator_type_select',
                                'radio' => 'estimator_type_radio',
                                'checkbox' => 'estimator_type_checkbox',
                            ],
                            'default' => 'range',
                        ],
                        'esi_label' => [
                            'type' => 'text',
                            'label' => 'estimator_item',
                        ],
                        'esi_name' => [
                            'type' => 'text',
                            'label' => 'estimator_item_name',
                            'description' => 'estimator_item_name_desc',
                        ],
                        'esi_help' => [
                            'type' => 'text',
                            'label' => 'estimator_item_help',
                        ],
                        'esi_min' => [
                            'type' => 'text',
                            'label' => 'estimator_item_min',
                            'default' => '0',
                            'conditions' => '[esi_type]==\'range\' || [esi_type]==\'number\'',
                        ],
                        'esi_max' => [
                            'type' => 'text',
                            'label' => 'estimator_item_max',
                            'default' => '10',
                            'conditions' => '[esi_type]==\'range\' || [esi_type]==\'number\'',
                        ],
                        'esi_step' => [
                            'type' => 'text',
                            'label' => 'estimator_item_step',
                            'default' => '1',
                            'conditions' => '[esi_type]==\'range\' || [esi_type]==\'number\'',
                        ],
                        'esi_default' => [
                            'type' => 'text',
                            'label' => 'estimator_item_default',
                            'default' => '1',
                            'conditions' => '[esi_type]==\'range\' || [esi_type]==\'number\'',
                        ],
                        'esi_unit' => [
                            'type' => 'text',
                            'label' => 'estimator_item_unit',
                            'description' => 'estimator_item_unit_desc',
                            'conditions' => '[esi_type]==\'range\' || [esi_type]==\'number\'',
                        ],
                        'esi_options' => [
                            'type' => 'textarea',
                            'label' => 'estimator_item_options',
                            'description' => 'estimator_item_options_desc',
                            'conditions' => '[esi_type]==\'select\' || [esi_type]==\'radio\'',
                        ],
                        'esi_amount' => [
                            'type' => 'text',
                            'label' => 'estimator_item_amount',
                            'description' => 'estimator_item_amount_desc',
                            'default' => '0',
                            'conditions' => '[esi_type]!=\'select\' AND [esi_type]!=\'radio\'',
                        ],
                        'esi_checked' => [
                            'type' => 'radio',
                            'label' => 'estimator_item_checked',
                            'attributes' => [
                                'role' => 'switch',
                            ],
                            'default' => '0',
                            'conditions' => '[esi_type]==\'checkbox\'',
                        ],
                        'esi_effect' => [
                            'type' => 'list',
                            'label' => 'estimator_item_effect',
                            'description' => 'estimator_item_effect_desc',
                            'options' => [
                                'add' => 'estimator_effect_add',
                                'percent' => 'estimator_effect_percent',
                            ],
                            'default' => 'add',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('es_heading', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'heading',
        ]);
        $this->add_field('es_text', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'text',
        ]);
        $this->add_field('es_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'estimator_items',
            'attributes' => [
                'form' => $esitemsform->render_json('subform'),
            ],
        ]);
        $this->add_field('es_result_label', [
            'group' => 'es_result',
            'type' => 'text',
            'label' => 'estimator_result',
            'default' => 'Estimated price',
        ]);
        $this->add_field('es_mode', [
            'group' => 'es_result',
            'type' => 'list',
            'label' => 'estimator_mode',
            'options' => [
                'sum' => 'estimator_mode_sum',
                'formula' => 'estimator_mode_formula',
            ],
            'default' => 'sum',
        ]);
        $this->add_field('es_base', [
            'group' => 'es_result',
            'type' => 'text',
            'label' => 'estimator_base',
            'description' => 'estimator_base_desc',
            'default' => '0',
            'conditions' => '[es_mode]==\'sum\'',
        ]);
        $this->add_field('es_formula', [
            'group' => 'es_result',
            'type' => 'textarea',
            'label' => 'estimator_formula',
            'description' => 'estimator_formula_desc',
            'conditions' => '[es_mode]==\'formula\'',
        ]);
        $this->add_field('es_prefix', [
            'group' => 'es_result',
            'type' => 'text',
            'label' => 'estimator_prefix',
            'default' => '$',
        ]);
        $this->add_field('es_suffix', [
            'group' => 'es_result',
            'type' => 'text',
            'label' => 'estimator_suffix',
        ]);
        $this->add_field('es_decimals', [
            'group' => 'es_result',
            'type' => 'range',
            'label' => 'estimator_decimals',
            'attributes' => [
                'min' => 0,
                'max' => 2,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '0',
        ]);
        $this->add_field('es_breakdown', [
            'group' => 'es_result',
            'type' => 'radio',
            'label' => 'estimator_breakdown',
            'description' => 'estimator_breakdown_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[es_mode]==\'sum\'',
        ]);
        $this->add_field('es_note', [
            'group' => 'es_result',
            'type' => 'textarea',
            'label' => 'estimator_note',
            'description' => 'estimator_note_desc',
        ]);
        $this->add_field('es_button', [
            'group' => 'es_button_group',
            'type' => 'text',
            'label' => 'estimator_button',
        ]);
        $this->add_field('es_button_link', [
            'group' => 'es_button_group',
            'type' => 'text',
            'label' => 'link',
        ]);
        $this->add_field('es_button_style', [
            'group' => 'es_button_group',
            'type' => 'list',
            'label' => 'estimator_button_style',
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
        $this->add_field('es_layout', [
            'group' => 'es_style',
            'type' => 'list',
            'label' => 'estimator_layout',
            'options' => [
                'beside' => 'estimator_layout_beside',
                'below' => 'estimator_layout_below',
            ],
            'default' => 'beside',
        ]);
        $this->add_field('es_heading_tag', [
            'group' => 'es_style',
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
            'default' => 'h3',
        ]);
        $this->add_field('es_heading_font', [
            'group' => 'es_style',
            'type' => 'typography',
            'label' => 'estimator_heading_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('es_total_font', [
            'group' => 'es_style',
            'type' => 'typography',
            'label' => 'estimator_total_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('es_result_bg', [
            'group' => 'es_style',
            'type' => 'color',
            'label' => 'estimator_result_bg',
        ]);
        $this->add_field('es_result_color', [
            'group' => 'es_style',
            'type' => 'color',
            'label' => 'estimator_result_color',
        ]);
    }
}
