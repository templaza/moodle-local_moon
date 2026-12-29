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
 * The theme kit output of the Moon element blog_recent: picture, date and tag, title, excerpt and "Read more" button.
 *
 * Moon loads theme/<name>/elements/<type>/render.php before its own file, so the element keeps its settings
 * form in the layout builder. Only published entries are listed (site entries for logged-in users,
 * public entries for guests).
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG, $DB, $OUTPUT;

// The same rules as Moodle's blog page: "Blog visibility" and the permission to view blogs.
$loggedin = isloggedin() && !isguestuser();
if (
    empty($CFG->enableblogs)
    || $CFG->bloglevel < BLOG_SITE_LEVEL
    || ($CFG->bloglevel < BLOG_GLOBAL_LEVEL && !$loggedin)
    || !has_capability('moodle/blog:view', \context_system::instance())
) {
    // A block that holds only a heading and this list is not shown without entries (scss/theme-kit/_widgets.scss).
    echo '<span class="tk-noposts" hidden></span>';
    return;
}

$limit = max(1, (int) $this->params->get('blog_limit', 3));
$words = max(1, (int) $this->params->get('content_limit', 16));
$since = time() - (int) $this->params->get('blog_since', 155520000);
$states = $loggedin ? ['site', 'public'] : ['public'];
[$insql, $params] = $DB->get_in_or_equal($states, SQL_PARAMS_NAMED);
$entries = $DB->get_records_select(
    'post',
    "module = :module AND created >= :since AND publishstate $insql",
    $params + ['module' => 'blog', 'since' => $since],
    'created DESC, id DESC',
    'id, subject, summary, summaryformat, created',
    0,
    $limit
);

$handler = new \local_moon\library\blocks\blog_handler();
$context = \context_system::instance();
$posts = [];
foreach ($entries as $entry) {
    $tags = \core_tag_tag::get_item_tags_array('core', 'post', $entry->id, \core_tag_tag::BOTH_STANDARD_AND_NOT, 0, false);
    $summary = format_text($entry->summary, $entry->summaryformat, ['context' => $context]);
    $text = preg_split('/\s+/', \local_moon\kit\plain_text::from_html($summary), -1, PREG_SPLIT_NO_EMPTY);
    $posts[] = [
        'url' => (new \moodle_url('/blog/index.php', ['entryid' => $entry->id]))->out(false),
        'title' => format_string($entry->subject, true, ['context' => $context]),
        'image' => $handler->moon_get_blog_image_url($entry->id),
        'date' => trim(preg_replace('/\s+/', ' ', userdate($entry->created, get_string('strftimedate', 'langconfig')))),
        'tag' => reset($tags) ?: '',
        'excerpt' => implode(' ', array_slice($text, 0, $words)) . (count($text) > $words ? '…' : ''),
    ];
}
if ($posts) {
    echo $OUTPUT->render_from_template('local_moon/kit/blog_recent', ['posts' => $posts]);
} else {
    echo '<span class="tk-noposts" hidden></span>';
}
