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
 * Element form: animated_heading.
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
 * Moon element: animated_heading (ported from Astroid).
 */
class moon_element_animated_heading extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'animated_heading',
            'title' => 'Animated Heading',
            'description' => 'A heading with rotating words: typewriter, slide, fade or blur.',
            'icon' => 'fa-solid fa-i-cursor',
            'category' => 'typography',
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
        $this->add_field('ah_animation_options', [
            'type' => 'group',
            'label' => 'animation',
        ]);
        $this->add_field('ah_style_options', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('ah_words_options', [
            'type' => 'group',
            'label' => 'animated_heading_words_style',
        ]);
        $this->add_field('ah_before', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'animated_heading_before',
            'description' => 'animated_heading_before_desc',
            'attributes' => [
                'hint' => 'Build a portfolio that',
            ],
        ]);
        $this->add_field('ah_words', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'animated_heading_words',
            'description' => 'animated_heading_words_desc',
            'attributes' => [
                'hint' => 'wins clients
tells your story
loads fast',
            ],
        ]);
        $this->add_field('ah_after', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'animated_heading_after',
            'description' => 'animated_heading_after_desc',
        ]);
        $this->add_field('ah_new_line', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'animated_heading_new_line',
            'description' => 'animated_heading_new_line_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('ah_effect', [
            'group' => 'ah_animation_options',
            'type' => 'list',
            'label' => 'animated_heading_effect',
            'options' => [
                'typewriter' => 'animated_heading_effect_typewriter',
                'slide' => 'animated_heading_effect_slide',
                'fade' => 'animated_heading_effect_fade',
                'blur' => 'animated_heading_effect_blur',
            ],
            'default' => 'typewriter',
        ]);
        $this->add_field('ah_delay', [
            'group' => 'ah_animation_options',
            'type' => 'range',
            'label' => 'animated_heading_delay',
            'description' => 'animated_heading_delay_desc',
            'attributes' => [
                'min' => 500,
                'max' => 10000,
                'step' => 100,
                'postfix' => 'ms',
                'responsive' => false,
            ],
            'default' => '2500',
        ]);
        $this->add_field('ah_type_speed', [
            'group' => 'ah_animation_options',
            'type' => 'range',
            'label' => 'animated_heading_type_speed',
            'description' => 'animated_heading_type_speed_desc',
            'attributes' => [
                'min' => 10,
                'max' => 300,
                'step' => 5,
                'postfix' => 'ms',
                'responsive' => false,
            ],
            'default' => '70',
            'conditions' => '[ah_effect]==\'typewriter\'',
        ]);
        $this->add_field('ah_cursor', [
            'group' => 'ah_animation_options',
            'type' => 'radio',
            'label' => 'animated_heading_cursor',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[ah_effect]==\'typewriter\'',
        ]);
        $this->add_field('ah_loop', [
            'group' => 'ah_animation_options',
            'type' => 'radio',
            'label' => 'animation_loop',
            'description' => 'animated_heading_loop_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('ah_html_element', [
            'group' => 'ah_style_options',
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
                'p' => 'p',
            ],
            'default' => 'h2',
        ]);
        $this->add_field('ah_font_style', [
            'group' => 'ah_style_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('ah_heading_margin', [
            'group' => 'ah_style_options',
            'type' => 'spacing',
            'label' => 'margin',
        ]);
        $this->add_field('ah_words_color_type', [
            'group' => 'ah_words_options',
            'type' => 'radio',
            'label' => 'animated_heading_words_color_type',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                'color' => 'color',
                'gradient' => 'gradient',
            ],
            'default' => 'color',
        ]);
        $this->add_field('ah_words_color', [
            'group' => 'ah_words_options',
            'type' => 'color',
            'label' => 'color',
            'conditions' => '[ah_words_color_type]==\'color\'',
        ]);
        $this->add_field('ah_words_gradient', [
            'group' => 'ah_words_options',
            'type' => 'gradient',
            'label' => 'gradient',
            'conditions' => '[ah_words_color_type]==\'gradient\'',
        ]);
        $this->add_field('ah_words_font_style', [
            'group' => 'ah_words_options',
            'type' => 'typography',
            'label' => 'font_styles',
            'attributes' => self::typography_attributes(),
        ]);
        $this->add_field('ah_highlight', [
            'group' => 'ah_words_options',
            'type' => 'list',
            'label' => 'highlight',
            'options' => [
                '' => 'none',
                'underline' => 'underline',
                'marker' => 'animated_heading_highlight_marker',
            ],
            'default' => '',
        ]);
        $this->add_field('ah_highlight_color', [
            'group' => 'ah_words_options',
            'type' => 'color',
            'label' => 'animated_heading_highlight_color',
            'conditions' => '[ah_highlight]!=\'\'',
        ]);
    }
}
