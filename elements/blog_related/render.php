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
 * Moon element blog_related: output.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

global $CFG, $OUTPUT, $PAGE;

// BE11: only on a blog entry page (/blog/index.php?entryid=…).
$entryid = $PAGE->pagetype === 'blog-index' ? optional_param('entryid', 0, PARAM_INT) : 0;
$limit = max(0, min(6, (int) $this->params->get('blog_related', 3)));
if ($entryid && $limit && !empty($CFG->enableblogs)) {
    require_once($CFG->dirroot . '/blog/locallib.php');

    // blog_listing only returns the entries the current user may see (drafts, site-only and public entries).
    $listing = new blog_listing([]);
    $blogrenderer = $PAGE->get_renderer('blog');
    $cards = '';
    $count = 0;
    // A theme with a sidebar already shows some of the entries there.
    $skip = method_exists($blogrenderer, 'sidebar_entries') ? $blogrenderer->sidebar_entries($entryid) : [];
    $skip[] = $entryid;
    foreach ($listing->get_entries(0, $limit + count($skip)) as $record) {
        if (in_array((int) $record->id, $skip, true) || $count >= $limit) {
            continue;
        }
        $entry = new blog_entry(null, $record);
        $entry->prepare_render();
        // Not the current entry, so render_blog_entry() returns the list card (BL1–BL5).
        $cards .= $blogrenderer->render($entry);
        $count++;
    }
    if ($count) {
        echo $OUTPUT->render_from_template('local_moon/blog_related', [
            'cards' => $cards,
            'listurl' => (new moodle_url('/blog/index.php'))->out(false),
            'strings' => [
                'label' => \local_moon\output\kit_strings::get('blog_related_label'),
                'title' => \local_moon\output\kit_strings::get('blog_related_title'),
                'viewall' => \local_moon\output\kit_strings::get('blog_related_viewall'),
            ],
        ]);
    }
}
