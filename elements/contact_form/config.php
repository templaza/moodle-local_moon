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
 * Contact Form element: first/last name, email, phone, message. Messages go to the
 * site support contact (Site administration > Server > Support contact).
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;
use local_moon\library\helper\moon_element;
class moon_element_contact_form extends moon_element {
    public function __construct()
    {
        parent::__construct([
            'name' => 'contact_form',
            'title' => 'Contact Form',
            'description' => 'Contact form that emails the site support contact',
            'icon' => 'as-icon as-icon-envelope',
            'category' => 'utility',
            'element_type' => 'widget'
        ]);
    }
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('contactform_options', [
            'type'  => 'group',
            'label' => 'contactform_options',
        ]);

        $this->add_field('show_phone', [
            'group'      => 'contactform_options',
            'type'       => 'radio',
            'attributes' => ['role' => 'switch'],
            'default'    => '1',
            'label'      => 'contactform_show_phone',
        ]);

        $this->add_field('phone_required', [
            'group'      => 'contactform_options',
            'conditions' => "[show_phone]=='1'",
            'type'       => 'radio',
            'attributes' => ['role' => 'switch'],
            'default'    => '1',
            'label'      => 'contactform_phone_required',
        ]);

        $this->add_field('message_placeholder', [
            'group'   => 'contactform_options',
            'type'    => 'text',
            'default' => 'Enter a question, feedback or suggestions...',
            'label'   => 'contactform_message_placeholder',
        ]);

        $this->add_field('button_text', [
            'group'   => 'contactform_options',
            'type'    => 'text',
            'default' => 'Submit',
            'label'   => 'contactform_button_text',
        ]);

        $this->add_field('success_message', [
            'group'   => 'contactform_options',
            'type'    => 'textarea',
            'default' => '',
            'label'   => 'contactform_success_message',
            'description' => 'contactform_success_message_desc',
        ]);

        $this->add_field('card_style', [
            'group'      => 'contactform_options',
            'type'       => 'radio',
            'attributes' => ['role' => 'switch'],
            'default'    => '1',
            'label'      => 'contactform_card_style',
        ]);
    }
}
