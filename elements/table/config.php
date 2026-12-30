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
 * Element form: Table.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;
use local_moon\library\helper\font;

/**
 * Moon element: table (ported from Astroid).
 */
class moon_element_table extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'table',
            'title' => 'table_widget',
            'description' => 'table_widget_desc',
            'icon' => 'fa-solid fa-table',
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
        $this->add_field('head_options', [
            'type' => 'group',
            'label' => 'table_head_options',
        ]);
        $this->add_field('content_options', [
            'type' => 'group',
            'label' => 'content_options',
        ]);
        $this->add_field('table_data', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'table_data',
            'description' => 'table_data_desc',
            'attributes' => [
                'rows' => 12,
            ],
        ]);
        $this->add_field('table_caption', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'table_caption',
            'description' => 'table_caption_desc',
        ]);
        $this->add_field('table_head_row', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'table_head_row',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('table_head_column', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'table_head_column',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('table_mobile', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'table_mobile',
            'description' => 'table_mobile_desc',
            'options' => [
                'scroll' => 'table_mobile_scroll',
                'stack' => 'table_mobile_stack',
            ],
            'default' => 'scroll',
        ]);
        $this->add_field('table_border', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'table_lines',
            'options' => [
                'rows' => 'table_lines_rows',
                'all' => 'table_lines_all',
                'none' => 'none',
            ],
            'default' => 'rows',
        ]);
        $this->add_field('table_striped', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'table_striped',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('table_hover', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'table_hover',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('table_compact', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'table_compact',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('table_align', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'table_align',
            'description' => 'table_align_desc',
            'options' => [
                'start' => 'start_label',
                'center' => 'center',
                'end' => 'end_label',
            ],
            'default' => 'start',
        ]);
        $this->add_field('table_highlight', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'table_highlight',
            'description' => 'table_highlight_desc',
            'attributes' => [
                'min' => 0,
                'max' => 20,
                'step' => 1,
                'postfix' => '',
                'responsive' => false,
            ],
            'default' => '0',
        ]);
        $this->add_field('table_highlight_color', [
            'group' => 'widget_styles',
            'type' => 'color',
            'label' => 'table_highlight_color',
            'conditions' => '[table_highlight]>0',
        ]);
        $this->add_field('head_font_style', [
            'group' => 'head_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('head_bgcolor', [
            'group' => 'head_options',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('content_font_style', [
            'group' => 'content_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
    }
}
