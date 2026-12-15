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

namespace local_moon\output;

use context_system;
use local_moon\library\helper\sub_form;
use moodle_url;
use user_picture;

/**
 * Template data for the Moon Kit content blocks: statistics band, team members and pricing plans
 * (elements stats_band, team_members, pricing_plans). Content comes from the element options; the templates
 * escape all text.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class content_blocks {
    /**
     * Absolute URL for an image chosen in a media field ("/..." paths are relative to the site).
     *
     * @param string $value
     * @return string
     */
    public static function media_url(string $value): string {
        global $CFG;
        $value = trim($value);
        if ($value !== '' && $value[0] === '/' && strpos($value, '//') !== 0) {
            return $CFG->wwwroot . $value;
        }
        return $value;
    }

    /**
     * Items of a repeatable (subform) field.
     *
     * @param mixed $params Element parameters (registry).
     * @param string $name Field name.
     * @return array List of item registries.
     */
    protected static function items($params, string $name): array {
        $raw = $params->get($name, '');
        if (!is_string($raw)) {
            $raw = json_encode($raw);
        }
        return array_map(fn($item) => $item->params, (new sub_form($raw))->get_data());
    }

    /**
     * Whether the current user may see unpublished blocks (site administrators).
     *
     * @return bool
     */
    protected static function can_preview(): bool {
        return has_capability('moodle/site:config', context_system::instance());
    }

    /**
     * Teachers: users with a teacher role in at least one visible course, most courses first.
     *
     * @param int $limit
     * @return array [records (id, coursecount), total number of teachers]
     */
    public static function get_teachers(int $limit = 4): array {
        global $DB;
        [$rolesql, $params] = $DB->get_in_or_equal(['editingteacher', 'teacher'], SQL_PARAMS_NAMED, 'trole');
        $params += ['ctxlevel' => CONTEXT_COURSE, 'siteid' => SITEID];
        $from = "FROM {role_assignments} ra
                 JOIN {role} r ON r.id = ra.roleid AND r.shortname $rolesql
                 JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = :ctxlevel
                 JOIN {course} c ON c.id = ctx.instanceid AND c.visible = 1 AND c.id <> :siteid
                 JOIN {user} u ON u.id = ra.userid AND u.deleted = 0 AND u.suspended = 0";
        $records = $DB->get_records_sql(
            "SELECT u.id, COUNT(DISTINCT c.id) AS coursecount $from GROUP BY u.id ORDER BY coursecount DESC, u.id ASC",
            $params, 0, $limit);
        $total = (int) $DB->count_records_sql("SELECT COUNT(DISTINCT u.id) $from", $params);
        return [$records, $total];
    }

    /**
     * Statistics band: the items of the element, or real figures from Moodle (courses, categories, teachers).
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function stats_context($params): ?array {
        global $DB;
        if ($params->get('stats_source', 'custom') === 'moodle') {
            $courses = $DB->count_records_select('course', 'visible = 1 AND id <> :siteid', ['siteid' => SITEID]);
            $categories = $DB->count_records('course_categories', ['visible' => 1]);
            [, $teachers] = self::get_teachers(1);
            $stats = [
                ['icon' => 'fa-solid fa-book-open', 'value' => $courses,
                    'label' => kit_strings::get('stat_courses'), 'text' => kit_strings::get('stat_courses_text')],
                ['icon' => 'fa-solid fa-layer-group', 'value' => $categories,
                    'label' => kit_strings::get('stat_categories'), 'text' => kit_strings::get('stat_categories_text')],
                ['icon' => 'fa-solid fa-chalkboard-user', 'value' => $teachers,
                    'label' => kit_strings::get('stat_teachers'), 'text' => kit_strings::get('stat_teachers_text')],
            ];
            return ['stats' => $stats];
        }
        $stats = [];
        foreach (self::items($params, 'stats_items') as $item) {
            $stats[] = [
                'icon' => (string) $item->get('icon', ''),
                'value' => trim((string) $item->get('value', '')),
                'label' => trim((string) $item->get('label', '')),
                'text' => trim((string) $item->get('text', '')),
            ];
        }
        return $stats ? ['stats' => $stats] : null;
    }

    /**
     * Team members: the members of the element, or the teachers of the site.
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function team_context($params): ?array {
        $context = [
            'label' => trim((string) $params->get('team_label', '')),
            'title' => trim((string) $params->get('team_title', '')),
            'shapestar' => self::media_url((string) $params->get('team_shape_1', '')),
            'shapetriangle' => self::media_url((string) $params->get('team_shape_2', '')),
        ];
        if ($params->get('team_source', 'custom') === 'moodle') {
            $items = self::moodle_members(max(1, min(12, (int) $params->get('team_limit', 4))));
            $context['viewprofile'] = kit_strings::get('team_viewprofile');
        } else {
            $items = [];
            $networks = ['facebook' => ['fa-brands fa-facebook-f', 'Facebook'], 'x' => ['fa-brands fa-x-twitter', 'X'],
                'linkedin' => ['fa-brands fa-linkedin-in', 'LinkedIn'], 'youtube' => ['fa-brands fa-youtube', 'YouTube']];
            foreach (self::items($params, 'team_items') as $item) {
                $socials = [];
                foreach ($networks as $key => [$icon, $label]) {
                    $url = trim((string) $item->get($key, ''));
                    if ($url !== '') {
                        $socials[] = ['icon' => $icon, 'label' => $label, 'url' => $url];
                    }
                }
                $picture = self::media_url((string) $item->get('image', ''));
                $rating = trim((string) $item->get('rating', ''));
                $items[] = [
                    'name' => trim((string) $item->get('name', '')),
                    'subtitle' => trim((string) $item->get('role', '')),
                    'haspicture' => $picture !== '',
                    'picture' => $picture,
                    'rating' => $rating,
                    'stars' => $rating !== '' ? [1, 2, 3, 4, 5] : [],
                    'socials' => $socials,
                ];
            }
        }
        if (!$items) {
            return null;
        }
        $context['items'] = $items;
        return $context;
    }

    /**
     * Teachers of the site as team members.
     *
     * @param int $limit
     * @return array
     */
    protected static function moodle_members(int $limit): array {
        global $DB, $PAGE;
        [$records, ] = self::get_teachers($limit);
        if (!$records) {
            return [];
        }
        $fields = \core_user\fields::for_userpic()->including('department', 'institution');
        $users = $DB->get_records_list('user', 'id', array_keys($records), '',
            implode(',', array_unique(array_merge(['id'], $fields->get_required_fields()))));
        $canviewprofile = isloggedin() && !isguestuser();
        $items = [];
        foreach ($records as $id => $rec) {
            if (empty($users[$id])) {
                continue;
            }
            $user = $users[$id];
            $picture = new user_picture($user);
            $picture->size = 512;
            $courses = (int) $rec->coursecount;
            $items[] = [
                'name' => fullname($user),
                'subtitle' => trim($user->department ?? '') ?: trim($user->institution ?? ''),
                'haspicture' => !empty($user->picture),
                'picture' => $picture->get_url($PAGE)->out(false),
                'initials' => \core_text::strtoupper(
                    \core_text::substr($user->firstname ?? '', 0, 1) . \core_text::substr($user->lastname ?? '', 0, 1)),
                'courses' => kit_strings::get($courses === 1 ? 'team_course' : 'team_courses', $courses),
                'profileurl' => $canviewprofile ? (new moodle_url('/user/profile.php', ['id' => $id]))->out(false) : '',
            ];
        }
        return $items;
    }

    /**
     * Pricing plans. While "Published" is off only site administrators see the block, with a note.
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function pricing_context($params): ?array {
        $published = (int) $params->get('pricing_published', 1) === 1;
        if (!$published && !self::can_preview()) {
            return null;
        }
        $button = trim((string) $params->get('pricing_button', ''));
        $featurestitle = trim((string) $params->get('pricing_features_title', ''));
        $popularlabel = trim((string) $params->get('pricing_popular_label', ''));
        $plans = [];
        foreach (self::items($params, 'pricing_items') as $item) {
            $features = [];
            foreach (preg_split('/\R/u', (string) $item->get('features', '')) as $feature) {
                if (trim($feature) !== '') {
                    $features[] = ['text' => trim($feature)];
                }
            }
            $plans[] = [
                'name' => trim((string) $item->get('name', '')),
                'price' => trim((string) $item->get('price', '')),
                'period' => trim((string) $item->get('period', '')),
                'popular' => (int) $item->get('popular', 0) === 1,
                'popularlabel' => $popularlabel,
                'button' => $button,
                'featurestitle' => $featurestitle,
                'featuresintro' => trim((string) $item->get('intro', '')),
                'features' => $features,
            ];
        }
        if (!$plans) {
            return null;
        }
        $title = (string) $params->get('pricing_title', '');
        return [
            'label' => trim((string) $params->get('pricing_label', '')),
            'title' => str_replace('|', ' ', $title),
            'titlelines' => array_values(array_filter(array_map('trim', explode('|', $title)), 'strlen')),
            'text' => trim((string) $params->get('pricing_text', '')),
            'plans' => $plans,
            'shapetriangle' => self::media_url((string) $params->get('pricing_shape', '')),
            'preview' => !$published,
            'previewnote' => kit_strings::get('pricing_preview_note'),
        ];
    }
}
