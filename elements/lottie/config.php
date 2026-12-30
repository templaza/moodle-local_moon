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
 * Element form: lottie.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: lottie (ported from Astroid).
 */
class moon_element_lottie extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'lottie',
            'title' => 'lottie_widget',
            'description' => 'lottie_widget_desc',
            'icon' => 'as-icon as-icon-film-play',
            'category' => 'media',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('lt_style', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('lt_file', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'lottie_file',
            'description' => 'lottie_file_desc',
            'attributes' => [
                'hint' => 'https://example.com/animation.json',
            ],
        ]);
        $this->add_field('lt_alt', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'description',
            'description' => 'lottie_alt_desc',
        ]);
        $this->add_field('lt_trigger', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'lottie_trigger',
            'options' => [
                'view' => 'lottie_trigger_view',
                'hover' => 'lottie_trigger_hover',
                'click' => 'lottie_trigger_click',
                'scroll' => 'lottie_trigger_scroll',
            ],
            'default' => 'view',
        ]);
        $this->add_field('lt_loop', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'repeat',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[lt_trigger]!=\'scroll\'',
        ]);
        $this->add_field('lt_control', [
            'group' => 'general',
            'type' => 'radio',
            'label' => 'lottie_control',
            'description' => 'lottie_control_desc',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[lt_trigger]==\'view\'',
        ]);
        $this->add_field('lt_speed', [
            'group' => 'general',
            'type' => 'range',
            'label' => 'speed',
            'attributes' => [
                'min' => 0.1,
                'max' => 3,
                'step' => 0.1,
                'postfix' => 'x',
                'responsive' => false,
            ],
            'default' => '1',
            'conditions' => '[lt_trigger]!=\'scroll\'',
        ]);
        $this->add_field('lt_link', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'link',
            'conditions' => '[lt_trigger]!=\'click\'',
        ]);
        $this->add_field('lt_width', [
            'group' => 'lt_style',
            'type' => 'range',
            'label' => 'lottie_width',
            'attributes' => [
                'min' => 20,
                'max' => 1600,
                'step' => 10,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '400',
        ]);
        $this->add_field('lt_align', [
            'group' => 'lt_style',
            'type' => 'list',
            'label' => 'alignment',
            'options' => [
                'center' => 'center',
                'start' => 'start_label',
                'end' => 'end_label',
            ],
            'default' => 'center',
        ]);
    }
}
