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
 * Moon element section_heading: definition and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: section heading.
 */
class moon_element_section_heading extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'section_heading',
            'title' => 'Section heading',
            'description' => 'Label, heading with a gradient phrase, text and buttons, fading in on scroll',
            'icon' => 'fa-solid fa-heading',
            'category' => 'typography',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('fx_heading_options', ['type' => 'group', 'label' => 'fx_heading_options']);
        $this->add_field('fx_eyebrow', [
            'group' => 'fx_heading_options',
            'type' => 'text',
            'label' => 'fx_eyebrow',
        ]);
        $this->add_field('fx_title', [
            'group' => 'fx_heading_options',
            'type' => 'text',
            'label' => 'title',
        ]);
        $this->add_field('fx_highlight', [
            'group' => 'fx_heading_options',
            'type' => 'text',
            'label' => 'fx_highlight',
            'description' => 'fx_highlight_desc',
        ]);
        $this->add_field('fx_text', [
            'group' => 'fx_heading_options',
            'type' => 'textarea',
            'label' => 'fx_text',
        ]);
        $this->add_field('fx_tag', [
            'group' => 'fx_heading_options',
            'type' => 'list',
            'label' => 'fx_tag',
            'default' => 'h2',
            'options' => [
                'h1' => 'H1',
                'h2' => 'H2',
                'h3' => 'H3',
            ],
        ]);
        $this->add_field('fx_align', [
            'group' => 'fx_heading_options',
            'type' => 'list',
            'label' => 'fx_align',
            'default' => 'center',
            'options' => [
                'center' => 'fx_align_center',
                'start' => 'fx_align_start',
                'split' => 'fx_align_split',
            ],
        ]);
        $this->add_field('fx_tone', [
            'group' => 'fx_heading_options',
            'type' => 'list',
            'label' => 'fx_tone',
            'default' => 'auto',
            'options' => [
                'auto' => 'fx_tone_auto',
                'light' => 'fx_tone_light',
            ],
        ]);
        $this->add_field('fx_heading_buttons', ['type' => 'group', 'label' => 'fx_buttons']);
        $this->add_field('fx_primary_text', [
            'group' => 'fx_heading_buttons',
            'type' => 'text',
            'label' => 'fx_primary_text',
        ]);
        $this->add_field('fx_primary_url', [
            'group' => 'fx_heading_buttons',
            'type' => 'text',
            'label' => 'fx_primary_url',
            'attributes' => [
                'hint' => '/course/index.php',
            ],
        ]);
        $this->add_field('fx_secondary_text', [
            'group' => 'fx_heading_buttons',
            'type' => 'text',
            'label' => 'fx_secondary_text',
        ]);
        $this->add_field('fx_secondary_url', [
            'group' => 'fx_heading_buttons',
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
