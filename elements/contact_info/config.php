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
 * Moon element contact_info: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: label, title, description and Email / Phone / Address (Contact page, left column)
 */
class moon_element_contact_info extends moon_element {
    public function __construct() {
        parent::__construct([
            'name' => 'contact_info',
            'title' => 'Contact info',
            'description' => 'Label, title, description and Email / Phone / Address',
            'icon' => 'fa-solid fa-address-card',
            'category' => 'Contact',
            'element_type' => 'widget',
        ]);
    }

    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('contact_options', [
            'type'  => 'group',
            'label' => 'contact_options',
        ]);

        $this->add_field('contact_label', [
            'group' => 'contact_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'contact_label_field',
        ]);
        $this->add_field('contact_title', [
            'group' => 'contact_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'contact_title_field',
        ]);
        $this->add_field('contact_desc', [
            'group' => 'contact_options',
            'type'  => 'textarea',
            'default' => '',
            'label' => 'contact_desc_field',
        ]);
        $this->add_field('contact_email', [
            'group' => 'contact_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'contact_email_field',
        ]);
        $this->add_field('contact_phone', [
            'group' => 'contact_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'contact_phone_field',
        ]);
        $this->add_field('contact_address', [
            'group' => 'contact_options',
            'type'  => 'textarea',
            'default' => '',
            'label' => 'contact_address_field',
        ]);
    }
}
