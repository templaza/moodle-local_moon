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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/blog/renderer.php');

/**
 * Blog renderer of the themes that use the theme kit: theme_<name>_core_blog_renderer extends this class.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class blog_renderer extends \local_moon\output\blog_renderer {
    /**
     * Card of the blog list. Moon removes the HTML tags of the text for the excerpt; a space after each paragraph keeps
     * the last word of one and the first word of the next apart.
     *
     * @param blog_entry $entry
     * @return string
     */
    protected function render_blog_card(\blog_entry $entry) {
        $summary = $entry->summary;
        $entry->summary = preg_replace('~</(?:p|div|li|h[1-6]|blockquote|figcaption|td)>|<br\s*/?>~i', '$0 ', (string) $summary);
        $card = parent::render_blog_card($entry);
        $entry->summary = $summary;
        return $card;
    }
}
