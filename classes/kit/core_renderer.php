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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_moon\kit;

/**
 * Core renderer of the themes that use the theme kit: theme_<name>\output\core_renderer extends this class.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /**
     * Full page header (Moon element full_header); it prints the header actions of the page itself.
     *
     * @return string
     */
    public function full_header() {
        page::$actionsshown = true;
        return parent::full_header();
    }

    /**
     * Header actions of the page (forum search, bulk editing, reset page...). Moodle prints them in its own page
     * header, which the Moon layouts replace with a banner.
     *
     * @return string HTML, empty when the page has none or another element of the layout printed them.
     */
    public function page_actions(): string {
        $actions = page::$actionsshown ? [] : $this->page->get_header_actions();
        $actions[] = $this->page_heading_button();
        $actions = array_filter($actions, fn($html) => trim((string) $html) !== '');
        if (!$actions) {
            return '';
        }
        $items = array_map(fn($html) => \html_writer::div($html, 'tk-page-actions__item'), $actions);
        return \html_writer::div(implode('', $items), 'tk-page-actions d-print-none');
    }

    /**
     * Page header. Moodle prints no title on the page "Forgotten password". A profile keeps the picture and the buttons "Message" and
     * "Add to contacts", which Moodle prints in the header that the banner replaces. The home page in edit mode tells an administrator
     * when a course list of Moodle repeats the courses of the theme.
     *
     * @return string
     */
    public function header() {
        global $USER;
        $header = parent::header();
        if ($this->page->pagetype === 'user-profile' && !page::$actionsshown) {
            $user = \core_user::get_user(optional_param('id', 0, PARAM_INT) ?: $USER->id);
            if ($user && !isguestuser($user)) {
                $header .= $this->context_header([
                    'heading' => fullname($user),
                    'user' => $user,
                    'usercontext' => \context_user::instance($user->id),
                ], 2);
            }
        }
        // The home page in edit mode: the list of courses that Moodle adds repeats the blocks of the theme.
        if ($this->page->pagetype === 'site-index' && $this->page->user_is_editing()) {
            $header .= course_lists::note($this->page->theme->name);
        }
        if ($this->page->pagetype === 'login-forgot_password') {
            $header .= \html_writer::tag('h1', get_string('passwordforgotten'), ['class' => 'tk-login__title']);
        }
        return $header;
    }

    /**
     * Page footer. Below the forms of "Forgotten password": a link back to the login page. The login pages have no footer,
     * so the links that Moodle prints below the page stand here.
     *
     * @return string
     */
    public function footer() {
        $back = '';
        if ($this->page->pagetype === 'login-forgot_password') {
            $back = \html_writer::div(
                \html_writer::link(get_login_url(), get_string('kit_backtologin', 'local_moon')),
                'tk-login__back'
            );
        }
        return $back . footer_links::login() . parent::footer();
    }
}
