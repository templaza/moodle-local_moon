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
 * Moon element featured_courses: form and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;
use local_moon\library\blocks\course_handler;

/**
 * Moon element: featured courses grid with the Moon Kit course card (local_moon/course_card),
 * real price and lesson count.
 */
class moon_element_featured_courses extends moon_element {
    public function __construct() {
        parent::__construct([
            'name' => 'featured_courses',
            'title' => 'Featured courses',
            'description' => 'Course cards (Moon Kit course card) from the chosen categories',
            'icon' => 'fa-solid fa-book-open',
            'category' => 'Course',
            'element_type' => 'widget',
        ]);
    }

    public function set_fields(): void {
        $handler = new course_handler();
        $this->set_field_set('general-settings');

        $this->add_field('featured_options', [
            'type'  => 'group',
            'label' => 'featured_options',
        ]);
        $this->add_field('course_source', [
            'group'   => 'featured_options',
            'type'    => 'list',
            'label'   => 'featured_source',
            'default' => 'category',
            'options' => [
                'category' => 'featured_source_category',
                'latest'   => 'featured_source_latest',
            ],
        ]);
        $this->add_field('course_category', [
            'group'   => 'featured_options',
            'conditions' => "[course_source]=='category'",
            'type'    => 'multiselect',
            'label'   => 'choose_category',
            'default' => ['1', '2'],
            'options' => $handler->moon_course_all_category(),
        ]);
        $this->add_field('course_limit', [
            'group'   => 'featured_options',
            'type'    => 'text',
            'default' => '6',
            'label'   => 'course_limit',
        ]);
    }
}
