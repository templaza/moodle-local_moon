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
 * Element form: content filter.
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
 * Moon element: content filter (ported from Astroid).
 */
class moon_element_content_filter extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'content_filter',
            'title' => 'content_filter_widget',
            'description' => 'content_filter_widget_desc',
            'icon' => 'as-icon as-icon-funnel',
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
        $this->add_field('cf_style_group', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('cf_by', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'content_filter_by',
            'description' => 'content_filter_by_desc',
            'options' => [
                'tags' => 'content_filter_by_tags',
                'category' => 'content_filter_by_category',
                'none' => 'content_filter_by_none',
            ],
            'default' => 'tags',
        ]);
        $this->add_field('cf_all', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'content_filter_all',
            'description' => 'content_filter_all_desc',
            'conditions' => '[cf_by]!=\'none\'',
        ]);
        $this->add_field('cf_count', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'content_filter_count',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[cf_by]!=\'none\'',
        ]);
        $this->add_field('cf_search', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'content_filter_search',
            'description' => 'content_filter_search_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('cf_target', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'content_filter_target',
            'description' => 'content_filter_target_desc',
        ]);
        $this->add_field('cf_style', [
            'group' => 'cf_style_group',
            'type' => 'list',
            'label' => 'global_styles',
            'options' => [
                'pills' => 'content_filter_style_pills',
                'underline' => 'underline',
            ],
            'default' => 'pills',
        ]);
        $this->add_field('cf_align', [
            'group' => 'cf_style_group',
            'type' => 'list',
            'label' => 'alignment',
            'options' => [
                'start' => 'start_label',
                'center' => 'center',
                'end' => 'end_label',
            ],
            'default' => 'start',
        ]);
        $this->add_field('cf_font', [
            'group' => 'cf_style_group',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('cf_active_bg', [
            'group' => 'cf_style_group',
            'type' => 'color',
            'label' => 'content_filter_active_bg',
        ]);
        $this->add_field('cf_active_color', [
            'group' => 'cf_style_group',
            'type' => 'color',
            'label' => 'content_filter_active_color',
        ]);
    }
}
