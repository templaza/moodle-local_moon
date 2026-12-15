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
 * Moon element stats_band: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: statistics band.
 */
class moon_element_stats_band extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'stats_band',
            'title' => 'Statistics band',
            'description' => 'Up to any number of figures with an icon, label and text, or real figures from Moodle',
            'icon' => 'fa-solid fa-chart-simple',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('stats_options', ['type' => 'group', 'label' => 'stats_options']);
        $this->add_field('stats_source', [
            'group' => 'stats_options',
            'type' => 'list',
            'label' => 'stats_source',
            'default' => 'custom',
            'options' => ['custom' => 'stats_source_custom',
            'moodle' => 'stats_source_moodle'],
        ]);
        $this->add_items_field('stats_items', 'stats_options', 'stats_items', [
            'icon' => ['type' => 'icons', 'label' => 'stats_item_icon'],
            'value' => ['type' => 'text', 'label' => 'stats_item_value'],
            'label' => ['type' => 'text', 'label' => 'stats_item_label'],
            'text' => ['type' => 'textarea', 'label' => 'stats_item_text'],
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
