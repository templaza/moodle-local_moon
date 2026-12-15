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
 * Moon element logo_strip: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: title + grid of up to 6 partner logos, each logo can have a link
 */
class moon_element_logo_strip extends moon_element {
    public function __construct() {
        parent::__construct([
            'name' => 'logo_strip',
            'title' => 'Logo strip',
            'description' => 'Title and a row of up to 6 logos (partners, clients), each with an optional link',
            'icon' => 'fa-solid fa-handshake',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('partners_options', [
            'type'  => 'group',
            'label' => 'partners_options',
        ]);

        $this->add_field('partners_title', [
            'group' => 'partners_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'partners_title_field',
        ]);
        $this->add_field('partner_logo_1', [
            'group' => 'partners_options',
            'type'  => 'media',
            'label' => 'partner_logo_1',
        ]);
        $this->add_field('partner_link_1', [
            'group' => 'partners_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'partner_link_1',
        ]);
        $this->add_field('partner_logo_2', [
            'group' => 'partners_options',
            'type'  => 'media',
            'label' => 'partner_logo_2',
        ]);
        $this->add_field('partner_link_2', [
            'group' => 'partners_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'partner_link_2',
        ]);
        $this->add_field('partner_logo_3', [
            'group' => 'partners_options',
            'type'  => 'media',
            'label' => 'partner_logo_3',
        ]);
        $this->add_field('partner_link_3', [
            'group' => 'partners_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'partner_link_3',
        ]);
        $this->add_field('partner_logo_4', [
            'group' => 'partners_options',
            'type'  => 'media',
            'label' => 'partner_logo_4',
        ]);
        $this->add_field('partner_link_4', [
            'group' => 'partners_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'partner_link_4',
        ]);
        $this->add_field('partner_logo_5', [
            'group' => 'partners_options',
            'type'  => 'media',
            'label' => 'partner_logo_5',
        ]);
        $this->add_field('partner_link_5', [
            'group' => 'partners_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'partner_link_5',
        ]);
        $this->add_field('partner_logo_6', [
            'group' => 'partners_options',
            'type'  => 'media',
            'label' => 'partner_logo_6',
        ]);
        $this->add_field('partner_link_6', [
            'group' => 'partners_options',
            'type'  => 'text',
            'default' => '',
            'label' => 'partner_link_6',
        ]);
    }
}
