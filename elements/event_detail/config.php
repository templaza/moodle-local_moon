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
 * Moon element event_detail: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: detail of one site event, used on the /local/moon/event.php page.
 */
class moon_element_event_detail extends moon_element {
    public function __construct() {
        parent::__construct([
            'name' => 'event_detail',
            'title' => 'Events – Event detail',
            'description' => 'main content card of the event (event layout, left column)',
            'icon' => 'fa-solid fa-calendar-days',
            'category' => 'Events',
            'element_type' => 'widget',
        ]);
    }

    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('events_options', [
            'type'  => 'group',
            'label' => 'events_options',
        ]);

        $this->add_field('events_button_text', [
            'group'   => 'events_options',
            'type'    => 'text',
            'default' => '',
            'label'   => 'events_button_text',
        ]);

        $this->add_field('events_default_image', [
            'group' => 'events_options',
            'type'  => 'media',
            'label' => 'events_default_image',
        ]);
    }
}
