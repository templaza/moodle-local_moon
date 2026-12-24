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
 * Element form: codepen.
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
 * Moon element: codepen (ported from Astroid).
 */
class moon_element_codepen extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'codepen',
            'title' => 'CodePen',
            'description' => 'CodePen',
            'icon' => 'fa-brands fa-codepen',
            'category' => 'advanced,utility',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('code_selector', [
            'group' => 'general',
            'type' => 'radio',
            'attributes' => [
                'width' => 'full',
            ],
            'options' => [
                'html' => 'codepen_html',
                'css' => 'codepen_css',
                'js' => 'codepen_js',
            ],
            'default' => 'html',
        ]);
        $this->add_field('custom_html', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'codepen_custom_html',
            'description' => 'codepen_custom_html',
            'attributes' => [
                'code' => 'html',
            ],
            'conditions' => '[code_selector]==\'html\'',
        ]);
        $this->add_field('custom_css', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'codepen_custom_css',
            'description' => 'codepen_custom_css',
            'attributes' => [
                'code' => 'css',
            ],
            'conditions' => '[code_selector]==\'css\'',
        ]);
        $this->add_field('custom_js', [
            'group' => 'general',
            'type' => 'textarea',
            'label' => 'codepen_custom_js',
            'description' => 'codepen_custom_js',
            'attributes' => [
                'code' => 'javascript',
            ],
            'conditions' => '[code_selector]==\'js\'',
        ]);
        $this->add_field('astroid_libs', [
            'group' => 'general',
            'type' => 'multiselect',
            'label' => 'libraries',
            'description' => 'libraries_desc',
            'attributes' => [
                'hint' => 'gsap, uikit...',
            ],
            'options' => [
                'gsap' => 'gsap',
                'gsap.Flip' => 'GSAP.Flip',
                'gsap.ScrollTrigger' => 'GSAP.ScrollTrigger',
                'uikit' => 'UI Kit',
                'fancybox' => 'Lightbox',
                'masonry' => 'Masonry',
                'imagesloaded' => 'Images Loaded',
                'lenis' => 'Lenis',
                'counter' => 'Counter',
            ],
            'default' => '[]',
            'conditions' => '[code_selector]==\'js\'',
        ]);
        $external_js_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'url' => [
                            'type' => 'text',
                            'label' => 'codepen_external_js_url',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('external_js', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'codepen_external_js',
            'attributes' => [
                'form' => $external_js_form->render_json('subform'),
            ],
            'conditions' => '[code_selector]==\'js\'',
        ]);
        $external_css_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'url' => [
                            'type' => 'text',
                            'label' => 'codepen_external_css_url',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('external_css', [
            'group' => 'general',
            'type' => 'subform',
            'label' => 'codepen_external_css',
            'attributes' => [
                'form' => $external_css_form->render_json('subform'),
            ],
            'conditions' => '[code_selector]==\'css\'',
        ]);
        $this->set_field_set('general-settings');
        $this->add_field('url', [
            'type' => 'text',
            'label' => 'codepen_external_js_url',
        ]);
        $attributes_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'attribute' => [
                            'type' => 'text',
                            'label' => 'attribute',
                        ],
                        'value' => [
                            'type' => 'text',
                            'label' => 'value',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('attributes', [
            'type' => 'subform',
            'label' => 'attribute',
            'attributes' => [
                'form' => $attributes_form->render_json('subform'),
            ],
        ]);
        $this->set_field_set('general-settings');
        $this->add_field('attribute', [
            'type' => 'text',
            'label' => 'attribute',
        ]);
        $this->add_field('value', [
            'type' => 'text',
            'label' => 'value',
        ]);
        $this->set_field_set('general-settings');
        $this->add_field('url', [
            'type' => 'text',
            'label' => 'codepen_external_css_url',
        ]);
        $attributes_form = new form('subform', [
            'formsource' => [
                'general-settings' => [
                    'label' => 'general',
                    'fields' => [
                        'attribute' => [
                            'type' => 'text',
                            'label' => 'attribute',
                        ],
                        'value' => [
                            'type' => 'text',
                            'label' => 'value',
                        ],
                    ],
                ],
            ],
            'formtype' => 'string',
        ]);
        $this->add_field('attributes', [
            'type' => 'subform',
            'label' => 'attribute',
            'attributes' => [
                'form' => $attributes_form->render_json('subform'),
            ],
        ]);
        $this->set_field_set('general-settings');
        $this->add_field('attribute', [
            'type' => 'text',
            'label' => 'attribute',
        ]);
        $this->add_field('value', [
            'type' => 'text',
            'label' => 'value',
        ]);
    }
}
