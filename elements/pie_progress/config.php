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
 * Element form: pie_progress.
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
 * Moon element: pie_progress (ported from Astroid).
 */
class moon_element_pie_progress extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'pie_progress',
            'title' => 'Pie Progress',
            'description' => 'Define different styles for Pie Progress',
            'icon' => 'as-icon as-icon-pie-chart',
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
        $this->add_field('grid_options', [
            'type' => 'group',
            'label' => 'grid_options',
        ]);
        $this->add_field('title_options', [
            'type' => 'group',
            'label' => 'title_options',
        ]);
        $this->add_field('content_options', [
            'type' => 'group',
            'label' => 'content_options',
        ]);
        $pie_items_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'percent' => [
                            'type' => 'range',
                            'label' => 'percent',
                            'description' => 'pie_progress_percent_desc',
                            'attributes' => [
                                'min' => 0,
                                'max' => 100,
                                'step' => 1,
                                'postfix' => '%',
                                'responsive' => false,
                            ],
                            'default' => '75',
                        ],
                        'duration' => [
                            'type' => 'range',
                            'label' => 'duration',
                            'description' => 'pie_progress_duration_desc',
                            'attributes' => [
                                'min' => 200,
                                'max' => 5000,
                                'step' => 1,
                                'postfix' => 'ms',
                                'responsive' => false,
                            ],
                            'default' => '1200',
                        ],
                        'title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'description' => [
                            'type' => 'editor',
                            'label' => 'description',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('pie_items', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'pie_progress_items',
            'attributes' => [
                'form' => $pie_items_form->render_json('subform'),
            ],
        ]);
        $this->add_field('chart_size', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'pie_progress_chart_size',
            'description' => 'pie_progress_chart_size_desc',
            'attributes' => [
                'min' => 50,
                'max' => 1000,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => true,
            ],
            'default' => '160',
        ]);
        $this->add_field('chart_label_size', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'pie_progress_chart_label_size',
            'description' => 'pie_progress_chart_label_size_desc',
            'attributes' => [
                'min' => 50,
                'max' => 1000,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => true,
            ],
            'default' => '100',
        ]);
        $this->add_field('chart_bg_color', [
            'group' => 'general',
            'type' => 'color',
            'label' => 'pie_progress_chart_background_color',
            'description' => 'pie_progress_chart_background_color_desc',
        ]);
        $this->add_field('chart_fill_color', [
            'group' => 'general',
            'type' => 'color',
            'label' => 'pie_progress_chart_fill_color',
            'description' => 'pie_progress_chart_fill_color_desc',
        ]);
        $this->add_field('chart_done_color', [
            'group' => 'general',
            'type' => 'color',
            'label' => 'pie_progress_chart_done_color',
            'description' => 'pie_progress_chart_done_color_desc',
        ]);
        $this->add_field('chart_label_bg_color', [
            'group' => 'general',
            'type' => 'color',
            'label' => 'pie_progress_chart_label_bg_color',
            'description' => 'pie_progress_chart_label_bg_color_desc',
        ]);
        $this->add_field('chart_label_text_color', [
            'group' => 'general',
            'type' => 'color',
            'label' => 'pie_progress_chart_label_color',
            'description' => 'pie_progress_chart_label_color_desc',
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
        $this->add_field('content_font_style', [
            'group' => 'content_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
