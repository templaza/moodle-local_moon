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
 * Element form: hover_motion_gallery.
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
 * Moon element: hover_motion_gallery (ported from Astroid).
 */
class moon_element_hover_motion_gallery extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'hover_motion_gallery',
            'title' => 'Hover Motion Gallery',
            'description' => 'Hover Motion Gallery',
            'icon' => 'as-icon as-icon-select',
            'category' => 'media',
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
        $this->add_field('rows', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'quote_rows',
            'description' => 'hover_motion_gallery_rows_desc',
            'attributes' => [
                'min' => 2,
                'max' => 10,
                'step' => 1,
                'postfix' => 'rows',
                'responsive' => false,
            ],
            'default' => '5',
        ]);
        $this->add_field('height', [
            'group' => 'widget_styles',
            'type' => 'text',
            'label' => 'media_height',
            'attributes' => [
                'hint' => '80vh',
            ],
        ]);
        $this->add_field('angle', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'angle',
            'description' => 'image_angle_desc',
            'attributes' => [
                'min' => -60,
                'max' => 60,
                'step' => 1,
                'postfix' => 'deg',
                'responsive' => false,
            ],
            'default' => '-5',
        ]);
        $this->add_field('gap', [
            'group' => 'widget_styles',
            'type' => 'range',
            'label' => 'gutter',
            'description' => 'image_gutter_desc',
            'attributes' => [
                'min' => 0,
                'max' => 10,
                'step' => 0.1,
                'postfix' => 'rem',
                'responsive' => false,
            ],
            'default' => '1',
        ]);
        $this->add_field('gallery_overlay_gradient', [
            'group' => 'widget_styles',
            'type' => 'gradient',
            'label' => 'bg_gredient',
            'description' => 'contact_desc',
        ]);
        $this->add_field('view_detail', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'view_detail',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('enable_shuffle', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'enable_shuffle_items',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
        ]);
        $this->add_field('item_border_radius', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'border_radius',
            'options' => [
                '' => 'none',
                'rounded' => 'rounded',
                'rounded-circle' => 'circle',
                'rounded-pill' => 'pill',
            ],
            'default' => '',
        ]);
        $this->add_field('rounded_size', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'rounded_size',
            'options' => [
                '1' => 'X-Small',
                '2' => 'Small',
                '3' => 'Medium',
                '4' => 'Large',
                '5' => 'X-Large',
            ],
            'default' => '3',
            'conditions' => '[item_border_radius]==\'rounded\'',
        ]);
    }
}
