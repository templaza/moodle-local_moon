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

use core_course_category;
use core_course_list_element;
use local_moon\output\course_card;
use local_moon\output\kit_strings;
use moodle_url;

/**
 * The Courses page as one list with filters (templates/kit/catalogue.mustache). Every choice is part of the address, so the
 * page works without JavaScript and a filtered list can be linked. Within a group a course needs one of the chosen values,
 * between the groups it needs all of them.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class catalogue {
    /** @var int Courses on one page, unless the site sets "Courses per page" to something else than Moodle does (20). */
    const PERPAGE = 12;

    /** @var string[] Names of the filters, also their names in the address. */
    const FILTERS = ['subject', 'level', 'price', 'teacher', 'topic'];

    /** @var array Chosen values by filter. */
    protected $chosen = [];

    /** @var string Search words. */
    protected $search;

    /** @var string Order: "new" or "az". */
    protected $sort;

    /** @var int Page number, from 1. */
    protected $page;

    /** @var core_course_category|null Category of the address (/course/index.php?categoryid=N). */
    protected $category;

    /** @var array Rows of the courses this person may see. */
    protected $rows;

    /** @var array Options by filter: escaped name, number of courses and ids of the courses, by value. */
    protected $options = [];

    /**
     * Read the choices of the address.
     *
     * @param core_course_category|null $category The chosen category, shown as a chosen subject.
     */
    public function __construct(?core_course_category $category = null) {
        $this->category = $category && $category->id ? $category : null;
        $this->search = trim(\core_text::substr(optional_param('q', '', PARAM_TEXT), 0, 100));
        $this->sort = optional_param('sort', 'new', PARAM_ALPHA) === 'az' ? 'az' : 'new';
        $this->page = max(1, optional_param('page', 1, PARAM_INT));
        $this->rows = course_index::visible();
        foreach (self::FILTERS as $filter) {
            $this->options[$filter] = $this->{$filter . '_options'}();
            $type = $filter === 'price' ? PARAM_ALPHA : PARAM_INT;
            // People also write addresses by hand: "?level=1" means the same as "?level[]=1".
            $values = is_array($_GET[$filter] ?? null) ? optional_param_array($filter, [], $type)
                : (array) optional_param($filter, null, $type);
            // Only values that exist: a hidden category or an unknown teacher gives nothing away.
            $this->chosen[$filter] = array_values(array_intersect(array_unique($values), array_keys($this->options[$filter])));
        }
        if ($this->category && !$this->chosen['subject']) {
            $this->chosen['subject'] = [(int) $this->category->id];
        }
    }

    /**
     * Data of the page.
     *
     * @return array
     */
    public function export(): array {
        global $CFG;
        $ids = $this->sorted($this->found());
        $total = count($ids);
        $perpage = (int) $CFG->coursesperpage;
        $perpage = $perpage > 0 && $perpage !== 20 ? $perpage : self::PERPAGE;
        $pages = max(1, (int) ceil($total / $perpage));
        $page = min($this->page, $pages);
        $first = ($page - 1) * $perpage;
        $cards = $this->cards(array_slice($ids, $first, $perpage));
        $chips = $this->chips();
        $groups = $this->groups();
        if (!$total) {
            $found = get_string('catalogue_none', 'local_moon');
        } else if ($pages > 1) {
            $range = ['from' => $first + 1, 'to' => $first + count($cards), 'total' => $total];
            $found = get_string('catalogue_range', 'local_moon', $range);
        } else {
            $found = self::count_label($total);
        }
        return [
            'action' => (new moodle_url('/course/index.php'))->out(false),
            'groups' => $groups,
            'isplain' => !$groups,
            'search' => $this->search,
            'sorts' => [
                ['value' => 'new', 'name' => get_string('catalogue_sort_new', 'local_moon'), 'selected' => $this->sort === 'new'],
                ['value' => 'az', 'name' => get_string('catalogue_sort_az', 'local_moon'), 'selected' => $this->sort === 'az'],
            ],
            'found' => $found,
            'show' => $total ? get_string('catalogue_show', 'local_moon', self::count_label($total)) : $found,
            'chips' => $chips,
            'haschips' => (bool) $chips,
            'chipcount' => count($chips),
            'clearurl' => $this->url(['q' => '', 'page' => 1] + array_fill_keys(self::FILTERS, []))->out(false),
            'cards' => $cards,
            'hascards' => (bool) $cards,
            'emptytitle' => kit_strings::get('catalogue_empty'),
            'pages' => $this->pages($page, $pages),
            'haspages' => $pages > 1,
            'nexturl' => $page < $pages ? $this->url(['page' => $page + 1])->out(false) : '',
        ];
    }

    /**
     * "1 course" or "17 courses".
     *
     * @param int $count
     * @return string
     */
    protected static function count_label(int $count): string {
        return get_string($count === 1 ? 'catalogue_course' : 'catalogue_courses', 'local_moon', $count);
    }

    /**
     * Address of the list with some choices replaced.
     *
     * @param array $changes Values by name of the parameter.
     * @return moodle_url
     */
    protected function url(array $changes): moodle_url {
        $state = $changes + $this->chosen + ['q' => $this->search, 'sort' => $this->sort, 'page' => 1];
        $params = [];
        foreach (self::FILTERS as $filter) {
            foreach (array_values($state[$filter]) as $index => $value) {
                $params[$filter . '[' . $index . ']'] = $value;
            }
        }
        if ($state['q'] !== '') {
            $params['q'] = $state['q'];
        }
        if ($state['sort'] !== 'new') {
            $params['sort'] = $state['sort'];
        }
        if ($state['page'] > 1) {
            $params['page'] = $state['page'];
        }
        return new moodle_url('/course/index.php', $params);
    }

    /**
     * Ids of the courses that fit the choices.
     *
     * @return int[]
     */
    protected function found(): array {
        global $DB;
        $ids = array_keys($this->rows);
        foreach (self::FILTERS as $filter) {
            if ($this->chosen[$filter]) {
                $fits = [];
                foreach ($this->chosen[$filter] as $value) {
                    // An empty category can be chosen by its address; it has no option.
                    $fits += $this->options[$filter][$value]['ids'] ?? [];
                }
                $ids = array_values(array_filter($ids, fn($id) => isset($fits[$id])));
            }
        }
        if (!$ids || $this->search === '') {
            return $ids;
        }
        $where = [];
        $params = [];
        foreach (preg_split('/\s+/u', $this->search) as $n => $word) {
            $like = [];
            foreach (['fullname', 'shortname', 'summary'] as $column) {
                $like[] = $DB->sql_like($column, ":{$column}{$n}", false, false);
                $params[$column . $n] = '%' . $DB->sql_like_escape($word) . '%';
            }
            $where[] = '(' . implode(' OR ', $like) . ')';
        }
        $matches = $DB->get_fieldset_select('course', 'id', implode(' AND ', $where), $params);
        return array_values(array_intersect($ids, $matches));
    }

    /**
     * Course ids in the chosen order.
     *
     * @param int[] $ids
     * @return int[]
     */
    protected function sorted(array $ids): array {
        global $DB;
        if ($this->sort === 'new') {
            usort($ids, fn($a, $b) => [$this->rows[$b]['updated'], $b] <=> [$this->rows[$a]['updated'], $a]);
            return $ids;
        }
        $wanted = array_flip($ids);
        $names = [];
        foreach ($DB->get_records_menu('course', null, 'id', 'id, fullname') as $id => $name) {
            if (isset($wanted[$id])) {
                // The name in the language of the visitor.
                $names[$id] = format_string($name, true, ['context' => \context_course::instance($id)]);
            }
        }
        \core_collator::asort($names, \core_collator::SORT_NATURAL);
        return array_keys($names);
    }

    /**
     * Cards of the courses of one page.
     *
     * @param int[] $ids
     * @return array
     */
    public static function cards(array $ids): array {
        global $DB;
        if (!$ids) {
            return [];
        }
        course_fields::load($ids);
        $courses = $DB->get_records_list('course', 'id', $ids);
        core_course_category::preload_course_contacts($courses);
        $cards = [];
        foreach ($ids as $id) {
            if (isset($courses[$id])) {
                $cards[] = course_card::export(new core_course_list_element($courses[$id]));
            }
        }
        return $cards;
    }

    /**
     * The chosen values, each with the address of the list without it.
     *
     * @return array
     */
    protected function chips(): array {
        $chips = [];
        foreach (self::FILTERS as $filter) {
            foreach ($this->chosen[$filter] as $value) {
                $rest = array_values(array_diff($this->chosen[$filter], [$value]));
                $name = $this->options[$filter][$value]['name'] ?? $this->category->get_formatted_name();
                $chips[] = ['name' => $name, 'url' => $this->url([$filter => $rest])->out(false)];
            }
        }
        if ($this->search !== '') {
            $chips[] = ['name' => '“' . s($this->search) . '”', 'url' => $this->url(['q' => ''])->out(false)];
        }
        return $chips;
    }

    /**
     * The groups of the filter form. A group with less than two values has nothing to choose.
     *
     * @return array
     */
    protected function groups(): array {
        $groups = [];
        foreach (self::FILTERS as $filter) {
            $values = [];
            foreach ($this->options[$filter] as $value => $option) {
                $values[] = ['value' => $value, 'name' => $option['name'], 'count' => count($option['ids']),
                    'checked' => in_array($value, $this->chosen[$filter])];
            }
            if (count($values) < 2 && !$this->chosen[$filter]) {
                continue;
            }
            $groups[] = [
                'key' => $filter,
                'title' => get_string('catalogue_' . $filter, 'local_moon'),
                'values' => $values,
                'all' => count($values) > 8 ? get_string('catalogue_all', 'local_moon', count($values)) : '',
            ];
        }
        return $groups;
    }

    /**
     * Links to the pages of the list: the first and the last page and those around the current one.
     *
     * @param int $current
     * @param int $pages
     * @return array
     */
    protected function pages(int $current, int $pages): array {
        $links = [];
        $last = 0;
        for ($i = 1; $i <= $pages; $i++) {
            if ($i === 1 || $i === $pages || abs($i - $current) <= 1) {
                $links[] = ['number' => $i, 'current' => $i === $current, 'gap' => $i > $last + 1,
                    'url' => $this->url(['page' => $i])->out(false)];
                $last = $i;
            }
        }
        return $links;
    }

    /**
     * Categories with the courses in them and in their subcategories, in the order of the site.
     *
     * @return array
     */
    protected function subject_options(): array {
        $options = [];
        $ids = [];
        foreach ($this->rows as $id => $row) {
            $ids[$row['category']][$id] = $id;
        }
        // Names with the parents, for example "Languages / French", in the order of the category tree.
        foreach (core_course_category::make_categories_list('', 0, ' / ') as $categoryid => $name) {
            $category = core_course_category::get($categoryid, IGNORE_MISSING);
            if (!$category) {
                continue;
            }
            $inside = $ids[$categoryid] ?? [];
            foreach ($category->get_all_children_ids() as $child) {
                $inside += $ids[$child] ?? [];
            }
            if ($inside) {
                $options[(int) $categoryid] = ['name' => $name, 'ids' => $inside];
            }
        }
        return $options;
    }

    /**
     * Options of the custom field "level", in the order of the field.
     *
     * @return array
     */
    protected function level_options(): array {
        $options = [];
        foreach (course_fields::options('level') as $value => $name) {
            $ids = array_keys(array_filter($this->rows, fn($row) => $row['level'] === $value));
            if ($ids) {
                $options[$value] = ['name' => $name, 'ids' => array_combine($ids, $ids)];
            }
        }
        return $options;
    }

    /**
     * Free and paid courses; a course that nobody can join by themselves is neither.
     *
     * @return array
     */
    protected function price_options(): array {
        $options = [];
        foreach (['free' => true, 'paid' => false] as $value => $free) {
            $ids = array_keys(array_filter($this->rows, fn($row) => $row['free'] === $free));
            if ($ids) {
                $options[$value] = ['name' => get_string('catalogue_' . $value, 'local_moon'), 'ids' => array_combine($ids, $ids)];
            }
        }
        return $options;
    }

    /**
     * Course contacts by name.
     *
     * @return array
     */
    protected function teacher_options(): array {
        global $DB;
        $ids = $this->grouped('teachers');
        $fields = 'id, ' . implode(', ', \core_user\fields::get_name_fields());
        $names = [];
        $viewfullnames = has_capability('moodle/site:viewfullnames', \context_system::instance());
        foreach (array_chunk(array_keys($ids), 1000) as $some) {
            foreach ($DB->get_records_list('user', 'id', $some, '', $fields) as $user) {
                $names[$user->id] = fullname($user, $viewfullnames);
            }
        }
        \core_collator::asort($names, \core_collator::SORT_NATURAL);
        $options = [];
        foreach ($names as $id => $name) {
            $options[$id] = ['name' => s($name), 'ids' => $ids[$id]];
        }
        return $options;
    }

    /**
     * Course tags, the most used ones first.
     *
     * @return array
     */
    protected function topic_options(): array {
        $ids = $this->grouped('topics');
        $options = [];
        if ($ids) {
            foreach (\core_tag_tag::get_bulk(array_keys($ids), 'id, name, rawname') as $tag) {
                $options[(int) $tag->id] = ['name' => $tag->get_display_name(), 'ids' => $ids[$tag->id]];
            }
        }
        uasort($options, fn($a, $b) => [count($b['ids']), $a['name']] <=> [count($a['ids']), $b['name']]);
        return $options;
    }

    /**
     * Course ids by the values of a column that holds several ids.
     *
     * @param string $column
     * @return array
     */
    protected function grouped(string $column): array {
        $ids = [];
        foreach ($this->rows as $id => $row) {
            foreach ($row[$column] as $value) {
                $ids[$value][$id] = $id;
            }
        }
        return $ids;
    }
}
