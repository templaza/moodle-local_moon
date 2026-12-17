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
 * Moon element feature_cards: definition and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: feature cards.
 */
class moon_element_feature_cards extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'feature_cards',
            'title' => 'Feature cards',
            'description' => 'Cards with a gradient icon, title, text and link; a spotlight follows the pointer and the cards lift on hover',
            'icon' => 'fa-solid fa-table-cells-large',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('feature_options', ['type' => 'group', 'label' => 'feature_options']);
        $this->add_field('feature_layout', [
            'group' => 'feature_options',
            'type' => 'list',
            'label' => 'feature_layout',
            'default' => 'bento',
            'options' => [
                'bento' => 'feature_layout_bento',
                'grid2' => 'feature_layout_grid2',
                'grid3' => 'feature_layout_grid3',
                'grid4' => 'feature_layout_grid4',
            ],
        ]);
        $this->add_items_field('feature_items', 'feature_options', 'fx_items', [
            'icon' => [
                'type' => 'icons',
                'label' => 'icon',
            ],
            'title' => [
                'type' => 'text',
                'label' => 'title',
            ],
            'text' => [
                'type' => 'textarea',
                'label' => 'fx_text',
            ],
            'link' => [
                'type' => 'text',
                'label' => 'link',
            ],
            'link_text' => [
                'type' => 'text',
                'label' => 'fx_link_text',
            ],
            'accent' => [
                'type' => 'list',
                'label' => 'fx_accent',
                'default' => '',
                'options' => [
                    '' => 'fx_accent_auto',
                    'brand' => 'fx_accent_brand',
                    'violet' => 'fx_accent_violet',
                    'pink' => 'fx_accent_pink',
                    'amber' => 'fx_accent_amber',
                    'teal' => 'fx_accent_teal',
                    'green' => 'fx_accent_green',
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
