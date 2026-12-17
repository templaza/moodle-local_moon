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
 * Moon element faq: definition and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: faq.
 */
class moon_element_faq extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'faq',
            'title' => 'FAQ',
            'description' => 'Questions that open and close smoothly (works without JavaScript)',
            'icon' => 'fa-solid fa-circle-question',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('faq_options', ['type' => 'group', 'label' => 'faq_options']);
        $this->add_field('faq_single', [
            'group' => 'faq_options',
            'type' => 'radio',
            'label' => 'faq_single',
            'default' => 1,
            'attributes' => [
                'role' => 'switch',
            ],
        ]);
        $this->add_field('faq_first_open', [
            'group' => 'faq_options',
            'type' => 'radio',
            'label' => 'faq_first_open',
            'default' => 1,
            'attributes' => [
                'role' => 'switch',
            ],
        ]);
        $this->add_items_field('faq_items', 'faq_options', 'fx_items', [
            'question' => [
                'type' => 'text',
                'label' => 'faq_question',
            ],
            'answer' => [
                'type' => 'editor',
                'label' => 'faq_answer',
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
