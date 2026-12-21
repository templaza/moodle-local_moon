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
 * Element form: image_motion_cursor.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;
use local_moon\library\helper\form;

/**
 * Moon element: image_motion_cursor (ported from Astroid).
 */
class moon_element_image_motion_cursor extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'image_motion_cursor',
            'title' => 'Image Motion Cursor',
            'description' => 'Image Motion Cursor',
            'icon' => 'as-icon as-icon-media',
            'category' => 'utility',
            'element_type' => 'widget',
        ]);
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
        $images_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'title' => [
                            'type' => 'text',
                            'label' => 'title',
                        ],
                        'image' => [
                            'type' => 'media',
                            'label' => 'select_image',
                            'attributes' => [
                                'media' => 'images',
                            ],
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('images', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'images',
            'attributes' => [
                'form' => $images_form->render_json('subform'),
            ],
        ]);
        $this->add_field('img_exclude_effect', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'image_motion_cursor_exclude_effect',
            'description' => 'image_motion_cursor_exclude_effect_desc',
            'attributes' => [
                'hint' => 'astroid-sidebar-menu,astroid-nav',
            ],
            'default' => '',
        ]);
        $this->add_field('img_item_width', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'width',
            'attributes' => [
                'min' => 50,
                'max' => 300,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '190',
        ]);
        $this->add_field('img_aspect_ratio', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'youtube_aspect_ratio',
            'attributes' => [
                'min' => 0.1,
                'max' => 5,
                'step' => 0.1,
                'postfix' => 'custom',
                'responsive' => false,
            ],
            'default' => '1.1',
        ]);
        $this->add_field('img_border_radius', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'border_radius',
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => 'px',
                'responsive' => false,
            ],
            'default' => '7',
        ]);
    }
}
