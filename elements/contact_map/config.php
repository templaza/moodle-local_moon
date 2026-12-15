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
 * Moon element contact_map: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: full-width grey Google map with a purple pin, in the site language
 */
class moon_element_contact_map extends moon_element {
    public function __construct() {
        parent::__construct([
            'name' => 'contact_map',
            'title' => 'Contact map',
            'description' => 'Full-width grey Google map with a pin, in the site language',
            'icon' => 'fa-solid fa-map-location-dot',
            'category' => 'Contact',
            'element_type' => 'widget',
        ]);
    }

    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('map_options_ul', [
            'type'  => 'group',
            'label' => 'map_options_ul',
        ]);

        $this->add_field('map_location', [
            'group' => 'map_options_ul',
            'type'  => 'text',
            'default' => '',
            'label' => 'map_location_field',
        ]);
        $this->add_field('map_coords', [
            'group' => 'map_options_ul',
            'type'  => 'text',
            'default' => '',
            'label' => 'map_coords_field',
        ]);
        $this->add_field('map_zoom', [
            'group' => 'map_options_ul',
            'type'  => 'text',
            'default' => '17',
            'label' => 'map_zoom_field',
        ]);
    }
}
