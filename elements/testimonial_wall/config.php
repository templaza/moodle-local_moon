<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Moon element testimonial_wall: definition and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: testimonial wall.
 */
class moon_element_testimonial_wall extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'testimonial_wall',
            'title' => 'Testimonial wall',
            'description' => 'One or two rows of quote cards that scroll slowly in opposite directions and stop on hover',
            'icon' => 'fa-solid fa-comments',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('quote_options', ['type' => 'group', 'label' => 'quote_options']);
        $this->add_field('quote_rows', [
            'group' => 'quote_options',
            'type' => 'list',
            'label' => 'quote_rows',
            'default' => '2',
            'options' => [
                '1' => 'quote_rows_1',
                '2' => 'quote_rows_2',
            ],
        ]);
        $this->add_field('quote_speed', [
            'group' => 'quote_options',
            'type' => 'range',
            'label' => 'quote_speed',
            'description' => 'quote_speed_desc',
            'default' => 45,
            'attributes' => [
                'min' => 15,
                'max' => 160,
                'step' => 5,
                'postfix' => 's',
            ],
        ]);
        $this->add_items_field('quote_items', 'quote_options', 'fx_items', [
            'quote' => [
                'type' => 'textarea',
                'label' => 'quote_text',
            ],
            'name' => [
                'type' => 'text',
                'label' => 'quote_name',
            ],
            'role' => [
                'type' => 'text',
                'label' => 'quote_role',
            ],
            'avatar' => [
                'type' => 'media',
                'label' => 'quote_avatar',
                'attributes' => [
                    'media' => 'images',
                ],
            ],
            'rating' => [
                'type' => 'list',
                'label' => 'quote_rating',
                'default' => '5',
                'options' => [
                    '5' => '5',
                    '4' => '4',
                    '3' => '3',
                    '0' => 'quote_rating_none',
                ],
            ],
        ]);
    }

    /**
     * Repeatable item field (one form per item).
     *
     * @param string $name Field name.
     * @param string $group Group of the field.
     * @param string $label Label string.
     * @param array $fields Fields of one item.
     */
    protected function add_items_field(string $name, string $group, string $label, array $fields): void {
        $repeater = new form('subform', ['formsource' => ['general-settings' => ['label' => 'general', 'fields' => $fields]],
            'formtype' => 'string']);
        $this->add_field($name, [
            'group' => $group,
            'type' => 'subform',
            'label' => $label,
            'attributes' => ['form' => $repeater->render_json('subform')],
        ]);
    }
}
