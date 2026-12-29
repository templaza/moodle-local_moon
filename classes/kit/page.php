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

use local_moon\library\features;
use local_moon\library\helper\utilities;
use local_moon\library\motion;
use moodle_page;
use stdClass;

/**
 * Page set-up of the themes that use the theme kit; a theme calls {@see self::init()} from its page_init function.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page {
    /** @var bool An element of the layout already printed the header actions of the page. */
    public static $actionsshown = false;

    /** @var string[] Pages of the theme (/local/moon/page.php?id=…) with their own breadcrumb: string by id. */
    const PAGES = [
        'about' => 'kit_page_about', 'events' => 'kit_page_events', 'contact' => 'kit_page_contact',
        'pricing' => 'kit_page_pricing', 'instructors' => 'kit_page_instructors', 'faq' => 'kit_page_faq',
    ];

    /** @var array Groups that appear one after another: selector, delay, columns, only on wide screens. */
    const MOTION = [
        'home' => [
            ['.tk-card', 80, 3, true], ['.tk-cat', 60, 4, true], ['.tk-tile', 80, 0], ['.moon-member', 80, 4, true],
            ['.testimonial-item', 80, 3, true], ['.tk-post', 80, 3, true],
        ],
        'about' => [
            ['.moon-stat', 100, 0], ['.moon-team .moon-block-head', 0, 0], ['.moon-member', 100, 0],
            ['.moon-pricing .moon-block-head', 0, 0], ['.moon-plan', 100, 0], ['#tk-testimonials .testimonial-item', 100, 3, true],
        ],
    ];

    /** @var string[] Pages of an activity whose last breadcrumb is the name of something: a discussion, a chapter. */
    const NAMED = ['mod-forum-discuss', 'mod-forum-post', 'mod-book-view'];

    /**
     * Title of the banner on pages whose last breadcrumb says what one does there ("View", "Edit") and not where one is.
     *
     * @param moodle_page $page
     * @return string empty: the last breadcrumb is the title
     */
    public static function banner_title(moodle_page $page): string {
        if ($page->pagetype === 'user-files') {
            return get_string('privatefiles');
        }
        return $page->cm && !in_array($page->pagetype, self::NAMED, true)
            ? format_string($page->cm->name, true, ['context' => $page->context]) : '';
    }

    /**
     * Breadcrumb of the banner: inside an activity, and wherever the path is so long that its middle is left out, it starts at the course
     * like in Boost. The menu of the site leads to the dashboard.
     *
     * @param moodle_page $page
     * @param stdClass[] $items text and action of each level
     * @return stdClass[]
     */
    public static function banner_trail(moodle_page $page, array $items): array {
        if ($page->pagetype === 'user-files' && $items) {
            // Moodle ends this path with the heading of its menu.
            $items[array_key_last($items)] = (object) ['text' => self::banner_title($page), 'action' => null];
        }
        if ($page->course->id == SITEID || (!$page->cm && count($items) <= 4)) {
            return $items;
        }
        $course = new \moodle_url('/course/view.php', ['id' => $page->course->id]);
        foreach ($items as $index => $item) {
            if ($index < count($items) - 1 && $item->action instanceof \moodle_url && $item->action->compare($course, URL_MATCH_EXACT)) {
                return array_slice($items, $index);
            }
        }
        return $items;
    }

    /**
     * Everything the kit does for a page.
     *
     * @param moodle_page $page
     * @param string $theme Theme name.
     */
    public static function init(moodle_page $page, string $theme): void {
        // First page after the installation: main menu and, on a new site, front page and demo content.
        if (get_config('theme_' . $theme, 'setuppending')) {
            demo\setup::finish($theme);
        }
        // Guests keep Moodle's "Log in" label, the same words as on the login page.
        features::page_init($page, array_diff(features::ALL, [features::SIGNIN_LABEL]));
        if (course_details::is_page($page)) {
            // Like Moodle's enrolment page: the menu of the course belongs to the pages inside the course.
            $page->set_secondary_navigation(false);
        }
        self::pages($page);
        self::meta_description($page);
        self::mobile_menu($page);
        self::mobile_language($page);
        self::mobile_editmode($page);
        self::home_highlight($page);
        self::body_classes($page);
    }

    /**
     * Hook callback after_config: finish the setup of a new site before the page decides where to send the visitor
     * (Moodle 5.3 sends visitors of a new site to the login page).
     *
     * @param string $theme Theme name.
     */
    public static function after_config(string $theme): void {
        global $CFG;
        // No database tables to read yet while Moodle installs, and no setup while it upgrades.
        if (!during_initial_install() && empty($CFG->upgraderunning) && get_config('theme_' . $theme, 'setuppending')) {
            demo\setup::finish($theme);
        }
    }

    /**
     * Breadcrumb, menu item and motion of the home page and the pages of the theme.
     *
     * @param moodle_page $page
     */
    protected static function pages(moodle_page $page): void {
        if ($page->pagetype === 'site-index') {
            motion::init($page, ['groups' => self::MOTION['home']]);
            return;
        }
        $id = $page->pagetype === 'local-moon-page' ? optional_param('id', '', PARAM_ALPHANUMEXT) : '';
        if (!isset(self::PAGES[$id])) {
            return;
        }
        // A string of the theme with the same name goes first, like in the elements.
        $component = 'theme_' . $page->theme->name;
        $own = get_string_manager()->string_exists(self::PAGES[$id], $component);
        $page->navbar->add(get_string(self::PAGES[$id], $own ? $component : 'local_moon'));
        $page->set_primary_active_tab($id);
        if ($id === 'about') {
            motion::init($page, ['groups' => self::MOTION['about']]);
        } else if ($id === 'contact') {
            self::contact_form($page);
        }
    }

    /**
     * Classes for the links at the bottom of the page: "Privacy" and "Terms" need policies on the site, and "Log in"
     * is for visitors.
     *
     * @param moodle_page $page
     */
    protected static function body_classes(moodle_page $page): void {
        global $CFG;
        if (($CFG->sitepolicyhandler ?? '') !== 'tool_policy') {
            $page->add_body_class('tk-nopolicies');
        }
        if (isloggedin() && !isguestuser()) {
            $page->add_body_class('tk-member');
        }
        if (course_details::is_page($page)) {
            $page->add_body_class('tk-coursepage');
            $page->add_body_class('tk-coursehead-' . utilities::course_head($page->theme->name));
        }
        if (learning_page::has_lessons($page)) {
            $page->add_body_class('tk-lessonspage');
        }
        if (learning_page::is_page($page)) {
            $page->add_body_class('tk-learningpage');
        }
    }

    /**
     * Description for search engines: the site summary on the home page, the course summary on a course page.
     * Moon writes the one of a blog entry. The tag is added for this request only, nothing is saved.
     *
     * @param moodle_page $page
     */
    protected static function meta_description(moodle_page $page): void {
        global $CFG;
        if ($page->pagetype === 'site-index') {
            $summary = get_site()->summary;
            $format = get_site()->summaryformat;
            $context = \context_course::instance(SITEID);
        } else if (($page->pagelayout === 'course' && $page->course->id != SITEID) || course_details::is_page($page)) {
            $summary = $page->course->summary ?? '';
            $format = $page->course->summaryformat ?? FORMAT_HTML;
            $context = \context_course::instance($page->course->id);
        } else {
            return;
        }
        if (trim((string) $summary) === '') {
            return;
        }
        $summary = format_text($summary, $format, ['context' => $context, 'para' => false]);
        $text = preg_replace('~</(?:p|div|li|h[1-6])>|<br\s*/?>~i', '$0 ', $summary);
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8')));
        if ($text === '') {
            return;
        }
        $CFG->additionalhtmlhead = ($CFG->additionalhtmlhead ?? '') .
            \html_writer::empty_tag('meta', ['name' => 'description', 'content' => shorten_text($text, 160)]) . "\n";
    }

    /**
     * Menu on phones: Escape closes it and Tab stays inside.
     *
     * @param moodle_page $page
     */
    protected static function mobile_menu(moodle_page $page): void {
        $page->requires->js_amd_inline(<<<'JS'
    document.addEventListener('keydown', (e) => {
        const menu = document.querySelector('.drawer-primary.show');
        if (!menu || e.defaultPrevented) {
            return;
        }
        if (e.key === 'Escape') {
            const close = menu.querySelector('[data-action="closedrawer"]');
            if (close) {
                close.click();
            }
        } else if (e.key === 'Tab') {
            // From the last item to the first one and back, not to the page behind the menu.
            const items = [...menu.querySelectorAll('a[href], button, input, [tabindex="0"]')]
                .filter((item) => item.tabIndex >= 0 && item.getClientRects().length);
            const edge = e.shiftKey ? items[0] : items[items.length - 1];
            if (items.length && (document.activeElement === edge || !menu.contains(document.activeElement))) {
                e.preventDefault();
                (e.shiftKey ? items[items.length - 1] : items[0]).focus();
            }
        }
    });
    JS);
    }

    /**
     * Languages in the menu on phones and tablets, where the header has no room for them. Only visitors have this menu in the
     * header; people who are logged in find the languages in their user menu.
     *
     * @param moodle_page $page
     */
    protected static function mobile_language(moodle_page $page): void {
        $page->requires->js_amd_inline(<<<'JS'
    (() => {
        const toggle = document.querySelector('#usernavigation .langmenu [data-bs-toggle="dropdown"]');
        const list = document.querySelector('.drawer-primary .drawercontent > .list-group');
        const links = toggle ? toggle.closest('.langmenu').querySelectorAll('.dropdown-menu a') : [];
        if (!links.length || !list) {
            return;
        }
        // The same markup as an item of the menu with children.
        const item = document.createElement('a');
        item.href = '#';
        item.setAttribute('role', 'button');
        item.className = 'list-group-item list-group-item-action icons-collapse-expand collapsed d-flex moon-drawer-language';
        const icon = (name, place) => `<span class="ms-auto ${place}-icon icon-no-margin mx-2">` +
            `<i class="icon fa fa-chevron-${name} fa-fw" aria-hidden="true"></i></span>`;
        item.innerHTML = '<span><i class="icon fa fa-language fa-fw me-1" aria-hidden="true"></i>' +
            '<span class="visually-hidden"></span><span></span></span>' + icon('down', 'expanded') + icon('right', 'collapsed');
        item.querySelector('.visually-hidden').textContent = toggle.getAttribute('aria-label') + ' ';
        item.querySelector('.visually-hidden + span').textContent = toggle.textContent.trim();
        const box = document.createElement('div');
        box.id = 'moon-drawer-languages';
        box.className = 'collapse list-group-item p-0 border-0';
        links.forEach((link) => {
            const copy = link.cloneNode(true);
            copy.removeAttribute('role');
            copy.className = 'ps-5 list-group-item list-group-item-action' +
                (link.getAttribute('aria-current') === 'true' ? ' active' : ' bg-light');
            box.append(copy);
        });
        item.dataset.bsToggle = 'collapse';
        item.dataset.bsTarget = '#' + box.id;
        item.setAttribute('aria-expanded', 'false');
        item.setAttribute('aria-controls', box.id);
        list.append(item, box);
    })();
    JS);
    }

    /**
     * Below 992px the edit mode switch stands in the menu, above the light/dark switch, so it does not lie over the page.
     *
     * The element itself is moved, not a copy, so its events stay. On wide screens features::editmode_in_header()
     * takes it into the header.
     *
     * @param moodle_page $page
     */
    protected static function mobile_editmode(moodle_page $page): void {
        $label = json_encode(get_string('editmode'));
        $page->requires->js_init_code(<<<JS
(function() {
    var form = document.querySelector('.editmode-switch-form');
    var drawer = document.querySelector('.drawer-primary .drawercontent');
    if (!form || !drawer || !window.matchMedia) {
        return;
    }
    var row = document.createElement('div');
    row.className = 'moon-drawer-colormode moon-drawer-editmode';
    var text = document.createElement('span');
    text.setAttribute('aria-hidden', 'true');
    text.textContent = {$label};
    row.appendChild(text);
    row.addEventListener('click', function(e) {
        var input = form.querySelector('input:not([type="hidden"]), button');
        if (input && !form.contains(e.target)) {
            input.click();
        }
    });
    drawer.insertBefore(row, drawer.querySelector('.moon-drawer-colormode'));
    var mq = window.matchMedia('(max-width: 991.98px)');
    var place = function() {
        if (mq.matches) {
            form.classList.remove('moon-in-header');
            row.appendChild(form);
        }
    };
    place();
    mq.addEventListener('change', place);
})();
JS
        , true);
    }

    /**
     * Moodle marks "Home" as the current page wherever no item of the main menu fits, such as the profile or the calendar.
     *
     * @param moodle_page $page
     */
    protected static function home_highlight(moodle_page $page): void {
        if ($page->pagetype === 'site-index') {
            return;
        }
        $page->requires->js_init_code(<<<'JS'
(function() {
    var home = new URL(M.cfg.wwwroot + '/').pathname;
    document.querySelectorAll('nav.moremenu .nav-link.active, .drawer-primary .list-group-item.active').forEach(function(a) {
        var url = a.href && new URL(a.href);
        if (!url || url.hash || url.origin !== location.origin || url.pathname !== home) {
            return;
        }
        // The script of the menu marks its first item again when it finds no current one.
        var clear = function() {
            if (a.hasAttribute('aria-current')) {
                a.removeAttribute('aria-current');
            }
        };
        a.classList.remove('active');
        clear();
        new MutationObserver(clear).observe(a, {attributes: true, attributeFilter: ['aria-current']});
    });
})();
JS
        , true);
    }

    /**
     * Contact form: screen readers read the message of a field together with the field.
     *
     * @param moodle_page $page
     */
    protected static function contact_form(moodle_page $page): void {
        $page->requires->js_amd_inline(<<<'JS'
    document.querySelectorAll('.moon-contact-form .form-control').forEach((field) => {
        const message = field.parentElement.querySelector('.invalid-feedback');
        if (!message || !field.id) {
            return;
        }
        message.id = field.id + '-error';
        const update = () => {
            const invalid = field.classList.contains('is-invalid');
            field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
            if (invalid) {
                field.setAttribute('aria-describedby', message.id);
            } else {
                field.removeAttribute('aria-describedby');
            }
        };
        new MutationObserver(update).observe(field, {attributes: true, attributeFilter: ['class']});
        update();
    });
    JS);
    }
}
