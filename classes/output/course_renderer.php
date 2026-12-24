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

use coursecat_helper;
use core_course_category;
use html_writer;
use moodle_url;

/**
 * Moon Kit course renderer, to be extended by a Moon theme:
 *
 *     namespace theme_xxx\output\core;
 *     class course_renderer extends \local_moon\output\course_renderer {
 *     }
 *
 * - Courses in the course list are drawn with the Moon Kit course card (local_moon/course_card).
 * - Category bars show the number of courses and open with their courses already shown.
 * - Once a category is chosen (/course/index.php?categoryid=N) its courses are shown as a flat,
 *   paginated card list.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class course_renderer extends \core_course_renderer {
    /**
     * A course of the course list, drawn with the Moon Kit course card.
     *
     * @param coursecat_helper $chelper Display options.
     * @param \stdClass|\core_course_list_element $course The course.
     * @param string $additionalclasses Extra classes for the wrapper.
     * @return string
     */
    protected function coursecat_coursebox(coursecat_helper $chelper, $course, $additionalclasses = '') {
        if ($chelper->get_show_courses() <= self::COURSECAT_SHOW_COURSES_COUNT) {
            return '';
        }
        $card = course_card::export($course);
        $classes = trim('coursebox moon-coursebox col-xl-4 col-md-6 clearfix ' . $additionalclasses);

        return html_writer::div($this->render_from_template('local_moon/course_card', $card), $classes, [
            'data-courseid' => $course->id,
            'data-type' => self::COURSECAT_TYPE_COURSE,
        ]);
    }

    /**
     * Category bars of the course list show how many courses they hold, e.g. "Design 3".
     *
     * @param coursecat_helper $chelper Display options.
     * @param core_course_category $coursecat The category.
     * @param int $depth Depth of the category in the tree.
     * @return string
     */
    protected function coursecat_category(coursecat_helper $chelper, $coursecat, $depth) {
        $content = parent::coursecat_category($chelper, $coursecat, $depth);
        $count = $coursecat->get_courses_count();
        if (!$count || strpos($content, 'class="numberofcourse"') !== false) {
            return $content;
        }
        $label = html_writer::span(get_string('numberofcourses') . ': ', 'visually-hidden');
        $badge = html_writer::span($label . $count, 'moon-catcount', ['title' => get_string('numberofcourses')]);
        // Insert the badge at the end of the category name heading (the first h3/h4 of the block).
        return preg_replace('~(<h[34] class="categoryname[^"]*">.*?)(</h[34]>)~s', '$1' . $badge . '$2', $content, 1);
    }

    /**
     * The category bars open with their course cards already shown (core only loads them on click), so
     * visitors see the courses straight away and can still collapse a group. Deeper sub-categories keep
     * loading on demand.
     *
     * @param coursecat_helper $chelper Display options.
     * @param core_course_category $coursecat Top category of the tree.
     * @return string
     */
    protected function coursecat_tree(coursecat_helper $chelper, $coursecat) {
        if ($chelper->get_subcat_depth() == 1) {
            $chelper->set_subcat_depth(2);
            // Core hides the courses of a category list that has no courses of its own ("nodisplay");
            // show them inside each category, with "View all courses" when a category has more than one page.
            $options = $chelper->get_courses_display_options();
            if (!empty($options['nodisplay'])) {
                unset($options['nodisplay'], $options['viewmoretext']);
                $options['viewmoreurl'] = new moodle_url('/course/index.php');
                $chelper->set_courses_display_options($options);
            }
        }
        return parent::coursecat_tree($chelper, $coursecat);
    }

    /**
     * Content of a category: on /course/index.php?categoryid=N the flat card list, otherwise core.
     *
     * @param coursecat_helper $chelper Display options.
     * @param core_course_category $coursecat The category.
     * @param int $depth Depth of the category in the tree.
     * @return string
     */
    protected function coursecat_category_content(coursecat_helper $chelper, $coursecat, $depth) {
        if (self::is_category_course_list()) {
            return $this->category_course_list();
        }
        return parent::coursecat_category_content($chelper, $coursecat, $depth);
    }

    /**
     * Whether this request shows the courses of one chosen category (/course/index.php?categoryid=N).
     * /course/ and /course/index.php without a category show the grouped category list.
     *
     * @return bool
     */
    public static function is_category_course_list(): bool {
        global $SCRIPT;

        return $SCRIPT === '/course/index.php' && optional_param('categoryid', 0, PARAM_INT) > 0;
    }

    /**
     * Flat, paginated card list of the courses of the chosen category (and its sub-categories).
     *
     * @return string
     */
    protected function category_course_list(): string {
        global $CFG;

        $chelper = new coursecat_helper();
        $chelper->set_show_courses(255)->set_courses_display_options(['recursive' => true]);
        $chelper->set_attributes(['class' => 'frontpage-course-list-all']);
        $perpage = max(1, (int) $CFG->coursesperpage);
        $catid = optional_param('categoryid', 0, PARAM_INT);
        $page = max(1, optional_param('page', 1, PARAM_INT));

        $coursecat = core_course_category::get($catid, IGNORE_MISSING, true);
        $courses = $coursecat ? $coursecat->get_courses($chelper->get_courses_display_options()) : [];

        $pagination = '';
        $numcourses = count($courses);
        if ($numcourses > $perpage) {
            $pages = (int) ceil($numcourses / $perpage);
            $pagination = $this->category_pagination($catid, $perpage, $page, $pages);
            $courses = array_slice($courses, ($page - 1) * $perpage, $perpage, true);
        }

        $content = '';
        foreach ($courses as $course) {
            $content .= $this->coursecat_coursebox($chelper, $course);
        }
        return '<div class="card-deck me-0 row g-4">' . $content . '</div>' . $pagination;
    }

    /**
     * Pagination of the flat course list (same markup as Moodle's paging bar).
     *
     * @param int $catid Category id.
     * @param int $perpage Courses per page.
     * @param int $page Current page, from 1.
     * @param int $pages Number of pages.
     * @return string
     */
    protected function category_pagination(int $catid, int $perpage, int $page, int $pages): string {
        $url = function(int $number) use ($catid, $perpage): string {
            return (new moodle_url('/course/index.php', [
                'categoryid' => $catid, 'browse' => 'courses', 'perpage' => $perpage, 'page' => $number,
            ]))->out();
        };
        $items = '';
        if ($page > 1) {
            $items .= '<li class="page-item" data-page-number="' . ($page - 1) . '">'
                . '<a href="' . $url($page - 1) . '" class="page-link" aria-label="' . s(get_string('previouspage')) . '">'
                . '<span aria-hidden="true"><i class="fa fa-angle-left" aria-hidden="true"></i></span>'
                . '<span class="sr-only">' . get_string('previouspage') . '</span></a></li>';
        }
        for ($i = 1; $i <= $pages; $i++) {
            if ($i === $page) {
                $items .= '<li class="page-item active" data-page-number="' . $i . '">'
                    . '<a href="#" class="page-link" aria-current="page">' . $i . '</a></li>';
            } else {
                $items .= '<li class="page-item" data-page-number="' . $i . '">'
                    . '<a href="' . $url($i) . '" class="page-link">' . $i . '</a></li>';
            }
        }
        if ($page < $pages) {
            $items .= '<li class="page-item" data-page-number="' . ($page + 1) . '">'
                . '<a href="' . $url($page + 1) . '" class="page-link" aria-label="' . s(get_string('nextpage')) . '">'
                . '<span aria-hidden="true"><i class="fa fa-angle-right" aria-hidden="true"></i></span>'
                . '<span class="sr-only">' . get_string('nextpage') . '</span></a></li>';
        }
        return '<nav aria-label="' . s(get_string('page')) . '" class="pagination pagination-centered justify-content-center">'
            . '<ul class="mt-1 pagination " data-page-size="' . $perpage . '">' . $items . '</ul></nav>';
    }
}
