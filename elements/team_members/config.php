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
 * Moon element team_members: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: team members (instructors) with pictures, roles and social links.
 */
class moon_element_team_members extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'team_members',
            'title' => 'Team members',
            'description' => 'Heading and member cards (picture, social links, name, role, rating), or the site teachers',
            'icon' => 'fa-solid fa-people-group',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('team_options', ['type' => 'group', 'label' => 'team_options']);
        $this->add_field('team_label', ['group' => 'team_options', 'type' => 'text', 'label' => 'team_label', 'default' => '']);
        $this->add_field('team_title', ['group' => 'team_options', 'type' => 'text', 'label' => 'team_title', 'default' => '']);
        $this->add_field('team_source', [
            'group' => 'team_options',
            'type' => 'list',
            'label' => 'team_source',
            'default' => 'custom',
            'options' => ['custom' => 'team_source_custom',
            'moodle' => 'team_source_moodle'],
        ]);
        $this->add_field('team_limit', ['group' => 'team_options', 'type' => 'text', 'label' => 'team_limit', 'default' => '4']);
        $this->add_items_field('team_items', 'team_options', 'team_items', [
            'name' => ['type' => 'text', 'label' => 'team_item_name'],
            'role' => ['type' => 'text', 'label' => 'team_item_role'],
            'image' => ['type' => 'media', 'label' => 'team_item_image'],
            'rating' => ['type' => 'text', 'label' => 'team_item_rating'],
            'facebook' => ['type' => 'text', 'label' => 'team_item_facebook'],
            'x' => ['type' => 'text', 'label' => 'team_item_x'],
            'linkedin' => ['type' => 'text', 'label' => 'team_item_linkedin'],
            'youtube' => ['type' => 'text', 'label' => 'team_item_youtube'],
        ]);
        $this->add_field('team_shape_1', ['group' => 'team_options', 'type' => 'media', 'label' => 'team_shape_1']);
        $this->add_field('team_shape_2', ['group' => 'team_options', 'type' => 'media', 'label' => 'team_shape_2']);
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
