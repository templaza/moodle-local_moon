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

namespace local_moon\kit;

use local_moon\output\kit_strings;

/**
 * Sidebar of the blog entry page: author, latest posts and topics, everything from the blog of the site.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class blog_sidebar {
    /** Number of latest posts. */
    const LATEST = 4;

    /** Number of topics. */
    const TOPICS = 10;

    /** Number of newest entries that the topics come from. */
    const RECENT = 50;

    /** @var array|null Newest entries that the current user may see. */
    protected static ?array $recent = null;

    /**
     * Newest entries that the current user may see (blog_listing leaves out drafts and entries of a closed blog).
     *
     * @return \stdClass[] By id, newest first.
     */
    protected static function recent(): array {
        global $CFG;
        if (self::$recent === null) {
            require_once($CFG->dirroot . '/blog/locallib.php');
            self::$recent = [];
            foreach ((new \blog_listing([]))->get_entries(0, self::RECENT) as $record) {
                self::$recent[(int) $record->id] = $record;
            }
        }
        return self::$recent;
    }

    /**
     * Latest posts of the sidebar, without the entry of the page.
     *
     * @param int $entryid
     * @return \stdClass[] By id.
     */
    public static function latest(int $entryid): array {
        return array_slice(array_diff_key(self::recent(), [$entryid => true]), 0, self::LATEST, true);
    }

    /**
     * Data of the template local_moon/kit/blog_sidebar.
     *
     * @param \blog_entry $entry The entry of the page, after prepare_render().
     * @return array
     */
    public static function context(\blog_entry $entry): array {
        global $OUTPUT;
        $latest = [];
        foreach (self::latest((int) $entry->id) as $record) {
            $latest[] = self::post($record);
        }
        $topics = self::topics();
        $user = \core_user::get_user($entry->userid);
        $name = fullname($user, has_capability('moodle/site:viewfullnames', \context_system::instance()));
        return [
            'label' => kit_strings::get('kit_blog_sidebar'),
            'author' => [
                'title' => kit_strings::get('kit_blog_author'),
                'name' => $name,
                'picture' => $OUTPUT->user_picture($user, ['size' => 100, 'link' => false, 'alttext' => false,
                    'class' => 'tk-blogside__avatar']),
                'bio' => self::bio($user),
                'url' => (new \moodle_url('/blog/index.php', ['userid' => $user->id]))->out(false),
                'more' => kit_strings::get('kit_blog_byauthor', $name),
            ],
            'latesttitle' => kit_strings::get('kit_blog_latest'),
            'latest' => $latest,
            'haslatest' => (bool) $latest,
            'topicstitle' => kit_strings::get('kit_blog_topics'),
            'topics' => $topics,
            'hastopics' => (bool) $topics,
        ];
    }

    /**
     * One of the latest posts.
     *
     * @param \stdClass $record
     * @return array
     */
    protected static function post(\stdClass $record): array {
        $image = '';
        $files = get_file_storage()->get_area_files(SYSCONTEXTID, 'blog', 'attachment', $record->id, 'filename', false);
        foreach ($files as $file) {
            if ($file->is_valid_image()) {
                $image = \moodle_url::make_pluginfile_url(
                    SYSCONTEXTID,
                    'blog',
                    'attachment',
                    $record->id,
                    '/',
                    $file->get_filename()
                )->out(false);
                break;
            }
        }
        return [
            'title' => format_string($record->subject),
            'url' => (new \moodle_url('/blog/index.php', ['entryid' => $record->id]))->out(false),
            'image' => $image,
            'date' => trim(preg_replace('/\s+/', ' ', userdate($record->created, '%B %e, %Y'))),
            'datetime' => date('c', $record->created),
        ];
    }

    /**
     * Tags of the newest entries, the most used first.
     *
     * @return array
     */
    protected static function topics(): array {
        $entries = array_keys(self::recent());
        if (!$entries || !\core_tag_tag::is_enabled('core', 'post')) {
            return [];
        }
        $topics = [];
        foreach (\core_tag_tag::get_items_tags('core', 'post', $entries) as $tags) {
            foreach ($tags as $tag) {
                $topics[$tag->id] ??= ['name' => $tag->get_display_name(), 'url' => $tag->get_view_url()->out(false), 'count' => 0];
                $topics[$tag->id]['count']++;
            }
        }
        usort($topics, fn($a, $b) => $b['count'] <=> $a['count'] ?: strcmp($a['name'], $b['name']));
        return array_slice($topics, 0, self::TOPICS);
    }

    /**
     * Short text about the author.
     *
     * @param \stdClass $user
     * @return string Empty when the site does not show the profile of its teachers to everybody (setting "teacherbio").
     */
    protected static function bio(\stdClass $user): string {
        if (!get_config('local_moon', 'teacherbio') || trim((string) $user->description) === '') {
            return '';
        }
        $text = format_text($user->description, $user->descriptionformat, ['context' => \context_system::instance()]);
        return shorten_text(trim(html_to_text($text, 0, false)), 160);
    }
}
