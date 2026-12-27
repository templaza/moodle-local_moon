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
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

/*
* BLOG HANDLER
*/
namespace local_moon\library\blocks;

defined('MOODLE_INTERNAL') || die();

use context_user;
use moodle_url;

class blog_handler {

    /**
     * Whether the current user may read the blog entries of other users.
     *
     * The same rules as Moodle's blog page: blogs are enabled, the "Blog visibility" setting and the
     * permission to view blogs.
     *
     * @return bool
     */
    public static function can_view_blogs(): bool {
        global $CFG;
        if (empty($CFG->enableblogs) || $CFG->bloglevel < BLOG_SITE_LEVEL) {
            return false;
        }
        if ($CFG->bloglevel < BLOG_GLOBAL_LEVEL && (!isloggedin() || isguestuser())) {
            return false;
        }
        return has_capability('moodle/blog:view', \context_system::instance());
    }

    /**
     * Publish states of the blog entries that the current user may see.
     *
     * @return string[]
     */
    public static function visible_states(): array {
        return isloggedin() && !isguestuser() ? ['site', 'public'] : ['public'];
    }

    /**
     * Newest published blog entries that the current user may see.
     *
     * @param int $since Only the entries created after this time.
     * @param int $limit Number of entries, 0 for all of them.
     * @return \stdClass[] By id, newest first.
     */
    public static function recent_entries(int $since, int $limit): array {
        global $DB;
        if (!self::can_view_blogs()) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal(self::visible_states(), SQL_PARAMS_NAMED);
        return $DB->get_records_sql(
            "SELECT p.id, p.userid, p.subject, p.summary, p.created
               FROM {post} p
               JOIN {user} u ON u.id = p.userid AND u.deleted = 0
              WHERE p.module IN ('blog', 'blog_external')
                    AND p.created >= :since
                    AND p.publishstate $insql
           ORDER BY p.created DESC, p.id DESC",
            $params + ['since' => $since],
            0,
            max(0, $limit)
        );
    }

    function moon_get_blog_image_url(int $blogid): ?string {
        global $DB;
        $context = \context_system::instance();
        $fs = get_file_storage();

        $files = $fs->get_area_files(
            $context->id,
            'blog',
            'attachment',
            $blogid,
            'filename',
            false
        );

        if (empty($files)) {
            return null;
        }

        foreach ($files as $file) {
            if ($file->is_valid_image()) {
                return moodle_url::make_pluginfile_url(
                    $file->get_contextid(),
                    $file->get_component(),
                    $file->get_filearea(),
                    $file->get_itemid(),
                    $file->get_filepath(),
                    $file->get_filename()
                )->out(false);
            }
        }

        return null;

    }
    function moon_get_blog_comment_count(int $blogid): ?int {
        global $DB;

        if ($blogid <= 0) {
            return null;
        }

        $sql = "SELECT COUNT(*)
            FROM {comments}
            WHERE commentarea = :area
              AND itemid = :itemid";

        $params = [
            'area'   => 'blog_post',
            'itemid' => $blogid
        ];

        try {
            return (int)$DB->count_records_sql($sql, $params);
        } catch (Exception $e) {
            return null;
        }
    }

}

