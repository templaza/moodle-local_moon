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
 * Moon element pricing_plans: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: pricing plans.
 */
class moon_element_pricing_plans extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'pricing_plans',
            'title' => 'Pricing plans',
            'description' => 'Heading and plan cards with price, features and a highlighted popular plan',
            'icon' => 'fa-solid fa-tags',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('pricing_options', ['type' => 'group', 'label' => 'pricing_options']);
        $this->add_field('pricing_published', [
            'group' => 'pricing_options',
            'type' => 'radio',
            'label' => 'pricing_published',
            'default' => '1',
            'attributes' => ['role' => 'switch'],
        ]);
        $this->add_field('pricing_label', [
            'group' => 'pricing_options',
            'type' => 'text',
            'label' => 'pricing_label',
            'default' => '',
        ]);
        $this->add_field('pricing_title', [
            'group' => 'pricing_options',
            'type' => 'text',
            'label' => 'pricing_title',
            'default' => '',
        ]);
        $this->add_field('pricing_text', [
            'group' => 'pricing_options',
            'type' => 'textarea',
            'label' => 'pricing_text',
            'default' => '',
        ]);
        $this->add_field('pricing_button', [
            'group' => 'pricing_options',
            'type' => 'text',
            'label' => 'pricing_button',
            'default' => '',
        ]);
        $this->add_field('pricing_features_title', [
            'group' => 'pricing_options',
            'type' => 'text',
            'label' => 'pricing_features_title',
            'default' => '',
        ]);
        $this->add_field('pricing_popular_label', [
            'group' => 'pricing_options',
            'type' => 'text',
            'label' => 'pricing_popular_label',
            'default' => '',
        ]);
        $this->add_items_field('pricing_items', 'pricing_options', 'pricing_items', [
            'name' => ['type' => 'text', 'label' => 'pricing_item_name'],
            'price' => ['type' => 'text', 'label' => 'pricing_item_price'],
            'period' => ['type' => 'text', 'label' => 'pricing_item_period'],
            'intro' => ['type' => 'text', 'label' => 'pricing_item_intro'],
            'features' => ['type' => 'textarea', 'label' => 'pricing_item_features'],
            'popular' => ['type' => 'radio', 'label' => 'pricing_item_popular', 'attributes' => ['role' => 'switch'],
                'default' => '0'],
        ]);
        $this->add_field('pricing_shape', ['group' => 'pricing_options', 'type' => 'media', 'label' => 'pricing_shape']);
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
