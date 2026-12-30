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
 * Element form: popup.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\element\layout;
use local_moon\library\helper\moon_element;
use local_moon\library\helper\font;

/**
 * Moon element: popup (ported from Astroid).
 */
class moon_element_popup extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'popup',
            'title' => 'popup_widget',
            'description' => 'popup_widget_desc',
            'icon' => 'as-icon as-icon-window',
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
        $this->add_field('pu_trigger', [
            'type' => 'group',
            'label' => 'popup_trigger_options',
        ]);
        $this->add_field('pu_show', [
            'type' => 'group',
            'label' => 'popup_show_options',
        ]);
        $this->add_field('pu_style', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('pu_title', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'popup_title',
            'description' => 'popup_title_desc',
        ]);
        $this->add_field('pu_show_title', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'show_title',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('pu_image', [
            'group' => 'general',
            'type' => 'media',
            'label' => 'image',
            'attributes' => [
                'media' => 'images',
            ],
        ]);
        $this->add_field('pu_content_type', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'popup_content_type',
            'options' => [
                'text' => 'text',
                'sublayout' => 'popup_content_sublayout',
            ],
            'default' => 'text',
        ]);
        $this->add_field('pu_text', [
            'group' => 'general',
            'type' => 'editor',
            'label' => 'content',
            'conditions' => '[pu_content_type]==\'text\'',
        ]);
        // The sub layouts of the theme.
        $sublayouts = ['' => 'popup_select_sublayout'];
        foreach (layout::get_datalayouts('', 'layouts') as $sublayout) {
            if (!empty($sublayout['name'])) {
                $sublayouts[$sublayout['name']] = $sublayout['title'] ?? $sublayout['name'];
            }
        }
        $this->add_field('pu_sublayout', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'popup_content_sublayout',
            'description' => 'popup_sublayout_desc',
            'options' => $sublayouts,
            'default' => '',
            'conditions' => '[pu_content_type]==\'sublayout\'',
        ]);
        $this->add_field('pu_open', [
            'group' => 'pu_trigger',
            'type' => 'list',
            'label' => 'popup_open',
            'options' => [
                'click' => 'popup_open_click',
                'time' => 'popup_open_time',
                'scroll' => 'popup_open_scroll',
                'exit' => 'popup_open_exit',
            ],
            'default' => 'click',
        ]);
        $this->add_field('pu_name', [
            'group' => 'pu_trigger',
            'type' => 'text',
            'label' => 'popup_name',
            'description' => 'popup_name_desc',
        ]);
        $this->add_field('pu_button', [
            'group' => 'pu_trigger',
            'type' => 'text',
            'label' => 'popup_button',
            'description' => 'popup_button_desc',
            'default' => 'Open',
            'conditions' => '[pu_open]==\'click\'',
        ]);
        $this->add_field('pu_button_style', [
            'group' => 'pu_trigger',
            'type' => 'list',
            'label' => 'popup_button_style',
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
            'conditions' => '[pu_open]==\'click\'',
        ]);
        $this->add_field('pu_delay', [
            'group' => 'pu_trigger',
            'type' => 'range',
            'label' => 'popup_delay',
            'attributes' => [
                'min' => 0,
                'max' => 120,
                'step' => 1,
                'postfix' => 's',
                'responsive' => false,
            ],
            'default' => '5',
            'conditions' => '[pu_open]==\'time\'',
        ]);
        $this->add_field('pu_scroll', [
            'group' => 'pu_trigger',
            'type' => 'range',
            'label' => 'popup_scroll',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 5,
                'postfix' => '%',
                'responsive' => false,
            ],
            'default' => '50',
            'conditions' => '[pu_open]==\'scroll\'',
        ]);
        $this->add_field('pu_repeat', [
            'group' => 'pu_show',
            'type' => 'list',
            'label' => 'popup_repeat',
            'description' => 'popup_repeat_desc',
            'options' => [
                'days' => 'popup_repeat_days',
                'session' => 'popup_repeat_session',
                'always' => 'popup_repeat_always',
            ],
            'default' => 'days',
            'conditions' => '[pu_open]!=\'click\'',
        ]);
        $this->add_field('pu_days', [
            'group' => 'pu_show',
            'type' => 'range',
            'label' => 'popup_days',
            'attributes' => [
                'min' => 1,
                'max' => 365,
                'step' => 1,
                'responsive' => false,
                'postfix' => '',
            ],
            'default' => '7',
            'conditions' => '[pu_open]!=\'click\' AND [pu_repeat]==\'days\'',
        ]);
        $this->add_field('pu_from', [
            'group' => 'pu_show',
            'type' => 'calendar',
            'label' => 'popup_from',
            'description' => 'popup_from_desc',
            'attributes' => [
                'format' => '%Y-%m-%d %H:%M:%S',
                'showtime' => 1,
                'timeformat' => 24,
                'todaybutton' => 1,
                'weeknumbers' => 1,
                'filltable' => 1,
                'singleheader' => 0,
            ],
        ]);
        $this->add_field('pu_until', [
            'group' => 'pu_show',
            'type' => 'calendar',
            'label' => 'popup_until',
            'description' => 'popup_until_desc',
            'attributes' => [
                'format' => '%Y-%m-%d %H:%M:%S',
                'showtime' => 1,
                'timeformat' => 24,
                'todaybutton' => 1,
                'weeknumbers' => 1,
                'filltable' => 1,
                'singleheader' => 0,
            ],
        ]);
        $this->add_field('pu_position', [
            'group' => 'pu_style',
            'type' => 'list',
            'label' => 'position',
            'description' => 'popup_position_desc',
            'options' => [
                'center' => 'center',
                'full' => 'popup_position_full',
                'start' => 'popup_position_start',
                'end' => 'popup_position_end',
                'bottom' => 'popup_position_bottom',
            ],
            'default' => 'center',
        ]);
        $this->add_field('pu_width', [
            'group' => 'pu_style',
            'type' => 'range',
            'label' => 'width',
            'attributes' => [
                'min' => 240,
                'max' => 1400,
                'step' => 10,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '600',
            'conditions' => '[pu_position]!=\'full\' AND [pu_position]!=\'bottom\'',
        ]);
        $this->add_field('pu_image_position', [
            'group' => 'pu_style',
            'type' => 'list',
            'label' => 'popup_image_position',
            'options' => [
                'top' => 'popup_image_top',
                'side' => 'popup_image_side',
            ],
            'default' => 'top',
        ]);
        $this->add_field('pu_padding', [
            'group' => 'pu_style',
            'type' => 'range',
            'label' => 'padding',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '32',
        ]);
        $this->add_field('pu_radius', [
            'group' => 'pu_style',
            'type' => 'range',
            'label' => 'border_radius',
            'attributes' => [
                'min' => 0,
                'max' => 60,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '8',
        ]);
        $this->add_field('pu_title_tag', [
            'group' => 'pu_style',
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
        $this->add_field('pu_title_font', [
            'group' => 'pu_style',
            'type' => 'typography',
            'label' => 'popup_title_font',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('pu_bg', [
            'group' => 'pu_style',
            'type' => 'color',
            'label' => 'background_color',
        ]);
        $this->add_field('pu_color', [
            'group' => 'pu_style',
            'type' => 'color',
            'label' => 'color',
        ]);
        $this->add_field('pu_backdrop', [
            'group' => 'pu_style',
            'type' => 'color',
            'label' => 'popup_backdrop',
        ]);
    }
}
