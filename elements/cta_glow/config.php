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
 * Moon element cta_glow: definition and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: call to action – glow.
 */
class moon_element_cta_glow extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'cta_glow',
            'title' => 'Call to action – Glow',
            'description' => 'Dark banner with a moving gradient border, glowing orbs, heading, check points and buttons',
            'icon' => 'fa-solid fa-bullhorn',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('cta_options', ['type' => 'group', 'label' => 'cta_options']);
        $this->add_field('cta_eyebrow', [
            'group' => 'cta_options',
            'type' => 'text',
            'label' => 'fx_eyebrow',
        ]);
        $this->add_field('cta_title', [
            'group' => 'cta_options',
            'type' => 'text',
            'label' => 'title',
        ]);
        $this->add_field('cta_highlight', [
            'group' => 'cta_options',
            'type' => 'text',
            'label' => 'fx_highlight',
            'description' => 'fx_highlight_desc',
        ]);
        $this->add_field('cta_text', [
            'group' => 'cta_options',
            'type' => 'textarea',
            'label' => 'fx_text',
        ]);
        $this->add_field('cta_points', [
            'group' => 'cta_options',
            'type' => 'textarea',
            'label' => 'cta_points',
            'description' => 'cta_points_desc',
        ]);
        $this->add_field('cta_buttons', ['type' => 'group', 'label' => 'fx_buttons']);
        $this->add_field('cta_primary_text', [
            'group' => 'cta_buttons',
            'type' => 'text',
            'label' => 'fx_primary_text',
        ]);
        $this->add_field('cta_primary_url', [
            'group' => 'cta_buttons',
            'type' => 'text',
            'label' => 'fx_primary_url',
            'attributes' => [
                'hint' => '/course/index.php',
            ],
        ]);
        $this->add_field('cta_secondary_text', [
            'group' => 'cta_buttons',
            'type' => 'text',
            'label' => 'fx_secondary_text',
        ]);
        $this->add_field('cta_secondary_url', [
            'group' => 'cta_buttons',
            'type' => 'text',
            'label' => 'fx_secondary_url',
            'attributes' => [
                'hint' => '/course/index.php',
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
