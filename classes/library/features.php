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

namespace local_moon\library;

use context_system;
use html_writer;
use local_moon\library\blocks\blog_handler;
use local_moon\library\helper\utilities;
use moodle_page;
use moodle_url;

/**
 * Moon Kit page features: behaviour shared by Moon themes, switched on per theme from its page_init:
 *
 *     function theme_xxx_page_init(moodle_page $page) {
 *         \local_moon\library\features::page_init($page, \local_moon\library\features::ALL);
 *     }
 *
 * Each feature is opt-in, so existing Moon themes are not affected until they list it.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class features {
    /** Load theme_boost/loader (combobox menus, help popovers, tooltips) that Moon layouts do not load. */
    const BOOST_LOADER = 'boost_loader';
    /** Management pages (course tabs, site home settings, site reports, question/content banks) use "admin". */
    const ADMIN_LAYOUT = 'admin_layout';
    /** The single section page also gets the course secondary menu. */
    const SECTION_SECONDARY_NAV = 'section_secondary_nav';
    /** Edit mode switch moves into the header on wide screens. */
    const EDITMODE_IN_HEADER = 'editmode_in_header';
    /** Fill the email in the user menu identity card (local_moon/usermenu_items). */
    const USERMENU_EMAIL = 'usermenu_email';
    /** Fix the highlighted item of the primary menu when items overflow into "More". */
    const MOREMENU_ACTIVE_FIX = 'moremenu_active_fix';
    /** Recalculate the primary menu overflow when fonts load or the header width changes. */
    const MOREMENU_RELAYOUT = 'moremenu_relayout';
    /** Guests see "Sign in" instead of "Log in" in the header. */
    const SIGNIN_LABEL = 'signin_label';
    /** Below 992px the light/dark switch moves to the end of the mobile menu. */
    const COLORMODE_IN_DRAWER = 'colormode_in_drawer';
    /** Blog list: 9 entries per page (3 x 3 grid) unless the user chose a page size. */
    const BLOG_PAGE_SIZE = 'blog_page_size';
    /** Blog entry page: "blogentry" layout, site blog breadcrumb, share tags and card motion. */
    const BLOG_ENTRY = 'blog_entry';
    /** Event detail page (/local/moon/event.php): highlight the menu item of the Events page. */
    const EVENT_DETAIL_MENU = 'event_detail_menu';

    /** All features. */
    const ALL = [
        self::BOOST_LOADER, self::ADMIN_LAYOUT, self::SECTION_SECONDARY_NAV, self::EDITMODE_IN_HEADER,
        self::USERMENU_EMAIL, self::MOREMENU_ACTIVE_FIX, self::MOREMENU_RELAYOUT, self::SIGNIN_LABEL,
        self::COLORMODE_IN_DRAWER, self::BLOG_PAGE_SIZE, self::BLOG_ENTRY, self::EVENT_DETAIL_MENU,
    ];

    /**
     * Run the listed features for a page (call from the theme's page_init).
     *
     * @param moodle_page $page
     * @param string[] $features Feature names (class constants).
     */
    public static function page_init(moodle_page $page, array $features): void {
        $map = [
            self::BOOST_LOADER => 'boost_loader',
            self::ADMIN_LAYOUT => 'admin_layout',
            self::SECTION_SECONDARY_NAV => 'section_secondary_nav',
            self::EDITMODE_IN_HEADER => 'editmode_in_header',
            self::USERMENU_EMAIL => 'usermenu_email',
            self::MOREMENU_ACTIVE_FIX => 'moremenu_active_fix',
            self::MOREMENU_RELAYOUT => 'moremenu_relayout',
            self::SIGNIN_LABEL => 'signin_label',
            self::COLORMODE_IN_DRAWER => 'colormode_in_drawer',
            self::BLOG_PAGE_SIZE => 'blog_page_size',
            self::BLOG_ENTRY => 'blog_entry',
            self::EVENT_DETAIL_MENU => 'event_detail_menu',
        ];
        foreach ($map as $feature => $method) {
            if (in_array($feature, $features, true)) {
                self::$method($page);
            }
        }
    }

    /**
     * Moon layouts do not load theme_boost/loader like Boost layouts do, so Boost's JS features do not run:
     * choosing an item in combobox-style menus, the "?" help icon popover, tooltips, remembering the open tab.
     *
     * @param moodle_page $page
     */
    public static function boost_loader(moodle_page $page): void {
        $page->requires->js_amd_inline("require(['theme_boost/loader']);");
    }

    /**
     * Moodle 4.x ships Bootstrap 4, which has no offcanvas: open and close the drawers of the course index and the
     * blocks. The default layout calls this on every page, a theme does not have to list it as a feature. The styles
     * are in scss/utility/_bs5compat4x.scss.
     *
     * @param moodle_page $page
     */
    public static function offcanvas_4x(moodle_page $page): void {
        $page->requires->js_amd_inline(<<<'JS'
    (function() {
        var current = null;
        var opener = null;
        var backdrop = null;
        var hide = function() {
            if (!current) {
                return;
            }
            current.classList.remove('show');
            current.removeAttribute('aria-modal');
            current.removeAttribute('role');
            backdrop.remove();
            document.body.style.overflow = '';
            current = null;
            if (opener) {
                opener.focus();
            }
        };
        var show = function(drawer, button) {
            hide();
            current = drawer;
            opener = button;
            backdrop = document.createElement('div');
            backdrop.className = 'offcanvas-backdrop';
            backdrop.addEventListener('click', hide);
            drawer.parentNode.insertBefore(backdrop, drawer);
            document.body.style.overflow = 'hidden';
            drawer.classList.add('show');
            drawer.setAttribute('aria-modal', 'true');
            drawer.setAttribute('role', 'dialog');
            drawer.focus();
        };
        document.addEventListener('click', function(e) {
            // The Moon manager loads its own copy of Bootstrap 5, which answers these clicks itself.
            if (window.bootstrap && window.bootstrap.Offcanvas) {
                return;
            }
            var button = e.target.closest('[data-bs-toggle="offcanvas"]');
            if (button) {
                var drawer = document.querySelector(button.getAttribute('data-bs-target'));
                if (drawer) {
                    e.preventDefault();
                    show(drawer, button);
                }
            } else if (e.target.closest('[data-bs-dismiss="offcanvas"]')) {
                hide();
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hide();
            }
        });
        // Keep the keyboard focus in the open drawer.
        document.addEventListener('focusin', function(e) {
            if (current && !current.contains(e.target) && !e.target.closest('.modal')) {
                current.focus();
            }
        });
    })();
JS);
    }

    /**
     * Switch management pages to the "admin" layout (no banner/breadcrumb, secondary menu at the top).
     *
     * - Courses: every page of the course secondary menu (Settings, Participants, Grades, Activities, More...);
     *   the "Course" tab (course/view.php) is unchanged.
     * - The site home course ("Site home settings": Settings, Participants, Reports, Question banks, Course
     *   reuse, Switch role to...): only tabs of its secondary menu, its overview pages and reports, so public
     *   site pages (calendar, blogs, files...) keep their banner.
     * - Site administration pages in the "report" layout (Cohorts, site reports...).
     * - Question banks and the content bank, which have no secondary menu of their own.
     * - Activities: the non-first tabs of their secondary menu.
     *
     * page_init runs inside $OUTPUT->header() just before Moodle fixes the body classes and picks the layout
     * file, so changing the layout here is safe.
     *
     * @param moodle_page $page
     */
    public static function admin_layout(moodle_page $page): void {
        // Only change "in course" layouts; leave course, mypublic, popup, embedded... unchanged.
        $sourcelayouts = ['incourse', 'report', 'standard', 'base'];
        // Pages in a course context still keep the banner + breadcrumb.
        $excludedpaths = [
            '/course/view.php',     // Tab "Course".
            '/course/section.php',  // Single section page of a course (part of the Course tab).
            '/enrol/index.php',     // Enrolment page for users not yet enrolled.
        ];
        if (utilities::has_course_pages($page->theme->name)) {
            $excludedpaths[] = '/course/info.php'; // Public detail page of a course.
        }
        // Management pages without a secondary menu.
        $managementpaths = [
            '/question/banks.php',
            '/contentbank/index.php',
            '/contentbank/view.php',
            '/contentbank/edit.php',
        ];

        if (during_initial_install() || !in_array($page->pagelayout, $sourcelayouts, true) || !$page->has_set_url()) {
            return;
        }
        $context = $page->context;

        foreach ($managementpaths as $path) {
            if ($page->url->compare(new moodle_url($path), URL_MATCH_BASE)) {
                $page->set_pagelayout('admin');
                return;
            }
        }
        if (!$page->has_secondary_navigation()) {
            return;
        }

        // Activity pages: only the first tab (the activity page itself, e.g. "Forum") keeps the banner.
        // The other tabs of the secondary menu (Reports, Subscriptions, Advanced grading, Logs, Backup...)
        // use the "admin" layout like the Settings tab. Learner-facing pages (discussions, attempts...) are not
        // in the secondary menu, so no tab is selected -> unchanged.
        if ($context->contextlevel == CONTEXT_MODULE) {
            $secondarynav = $page->secondarynav;
            $secondarynav->initialise();
            $active = $secondarynav->find_active_node();
            if ($active && $active->key !== 'modulepage') {
                $page->set_pagelayout('admin');
            }
            return;
        }

        // Site administration pages in the "report" layout.
        if ($context->contextlevel == CONTEXT_SYSTEM) {
            if ($page->pagelayout === 'report') {
                $page->set_pagelayout('admin');
            }
            return;
        }

        if ($context->contextlevel != CONTEXT_COURSE) {
            return;
        }
        foreach ($excludedpaths as $path) {
            if ($page->url->compare(new moodle_url($path), URL_MATCH_BASE)) {
                return;
            }
        }

        // Site home course - only its management pages (a selected tab of the secondary menu, or a report).
        if ($context->instanceid == SITEID) {
            // Switch role and the "Site home settings" overview (/course/admin.php, routed as /course/1/manage)
            // have no selected tab of their own.
            $path = $page->url->get_path();
            $isoverview = preg_match('~/course/(switchrole|admin)\.php$|/course/\d+/manage$~', $path);
            if ($page->pagelayout !== 'report' && !$isoverview) {
                $secondarynav = $page->secondarynav;
                $secondarynav->initialise();
                if (!$secondarynav->find_active_node()) {
                    return;
                }
            }
        }
        $page->set_pagelayout('admin');
    }

    /**
     * The single section page (course/section.php) also gets the course secondary menu, like the Course page.
     *
     * @param moodle_page $page
     */
    public static function section_secondary_nav(moodle_page $page): void {
        if (during_initial_install() || $page->pagelayout !== 'course') {
            return;
        }
        if (strpos((string) $page->pagetype, 'course-view-section-') === 0) {
            $page->set_secondary_navigation(true);
        }
    }

    /**
     * Move the Edit mode switch (floating) into the header, next to the light/dark switch, on wide screens
     * (>= 992px). Narrow screens keep the floating switch. The element itself is moved, so its events are kept.
     *
     * @param moodle_page $page
     */
    public static function editmode_in_header(moodle_page $page): void {
        $js = <<<'JS'
(function() {
    var form = document.querySelector('.editmode-switch-form');
    var nav = document.getElementById('usernavigation');
    if (!form || !nav || !window.matchMedia) {
        return;
    }
    var home = form.parentNode;
    var mq = window.matchMedia('(min-width: 992px)');
    // In the header the switch always sits right before the light/dark switch, or before the user menu when
    // the light/dark switch is elsewhere (mobile menu). Other scripts can move those elements later, so the
    // order is enforced again whenever the children of the user area change.
    var order = function() {
        if (form.parentNode !== nav) {
            return;
        }
        var mode = nav.querySelector(':scope > .moon-color-mode');
        var anchor = mode || nav.querySelector(':scope > .usermenu-container');
        if (anchor && form.nextElementSibling !== anchor) {
            nav.insertBefore(form, anchor);
        }
    };
    var place = function() {
        if (mq.matches) {
            if (form.parentNode !== nav) {
                nav.appendChild(form);
            }
            form.classList.add('moon-in-header');
            order();
        } else if (form.parentNode !== home) {
            home.appendChild(form);
            form.classList.remove('moon-in-header');
        }
    };
    place();
    if (mq.addEventListener) {
        mq.addEventListener('change', place);
    }
    new MutationObserver(order).observe(nav, {childList: true});
})();
JS;
        $page->requires->js_init_code($js, true);
    }

    /**
     * Show the email of the logged in user in the user menu identity card (local_moon/usermenu_items). The
     * user menu context has no email, so it is filled in here for the user's own menu only.
     *
     * @param moodle_page $page
     */
    public static function usermenu_email(moodle_page $page): void {
        global $USER;

        if (during_initial_install() || !isloggedin() || isguestuser() || empty($USER->email)) {
            return;
        }
        $email = json_encode((string) $USER->email, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $js = "(function() {
        var el = document.querySelector('[data-region=\"moon-usermenu-email\"]');
        if (el) {
            el.textContent = {$email};
            el.title = {$email};
        }
    })();";
        $page->requires->js_init_code($js, true);
    }

    /**
     * Fix the highlighted item in the primary menu (a core/moremenu bug): when the current item moves into
     * "More", core highlights the FIRST dropdown toggle of the menu instead of "More". A dropdown toggle is
     * now highlighted only if it contains the current item, recalculated after every menu change.
     *
     * @param moodle_page $page
     */
    public static function moremenu_active_fix(moodle_page $page): void {
        $page->requires->js_amd_inline(<<<'JS'
    (function() {
        var sel = '[data-bs-toggle="dropdown"]';
        var isCurrent = function(root) {
            return !!root.querySelector('.dropdown-item.active, .dropdown-item[aria-current="true"],' +
                ' .nav-link.active, [data-region="moredropdown"] [aria-current="true"]');
        };
        var fix = function(menu) {
            var nav = menu.querySelector(':scope > ul');
            if (!nav) {
                return;
            }
            Array.prototype.forEach.call(nav.children, function(li) {
                if (!li.classList.contains('dropdown')) {
                    return;
                }
                var toggle = li.querySelector(':scope > ' + sel);
                var menuel = li.querySelector(':scope > .dropdown-menu');
                if (!toggle || !menuel) {
                    return;
                }
                var on = isCurrent(menuel);
                toggle.classList.toggle('active', on);
                if (on) {
                    toggle.setAttribute('aria-current', 'true');
                } else {
                    toggle.removeAttribute('aria-current');
                }
            });
        };
        var init = function() {
            document.querySelectorAll('nav.moremenu').forEach(function(menu) {
                fix(menu);
                new MutationObserver(function() {
                    fix(menu);
                }).observe(menu, {childList: true, subtree: true});
            });
        };
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
        window.addEventListener('load', function() {
            document.querySelectorAll('nav.moremenu').forEach(fix);
        });
    })();
    JS
        );
    }

    /**
     * core/moremenu only measures the primary menu on page load / window resize, so the last item wraps to a
     * second line when web fonts load late or the header becomes sticky. Re-dispatch a resize event when
     * fonts are ready, when the menu container changes width or the menu wraps.
     *
     * @param moodle_page $page
     */
    public static function moremenu_relayout(moodle_page $page): void {
        $page->requires->js_init_code(<<<'JS'
(function() {
    var timer = null;
    var relayout = function() {
        clearTimeout(timer);
        timer = setTimeout(function() {
            window.dispatchEvent(new Event('resize'));
        }, 80);
    };
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(relayout);
    }
    window.addEventListener('load', relayout);
    // HQ5: on scroll the header becomes sticky and the menu container changes width without a window
    // resize, so core does not recalculate. Watch the menu container width to recalculate.
    if ('ResizeObserver' in window) {
        document.querySelectorAll('nav.moremenu').forEach(function(menu) {
            var box = menu.closest('.primary-navigation') || menu.parentElement;
            var last = 0;
            new ResizeObserver(function(entries) {
                var w = Math.round(entries[0].contentRect.width);
                if (Math.abs(w - last) > 1) {
                    last = w;
                    relayout();
                }
            }).observe(box.parentElement || box);
        });
        // A wrapped menu (taller than one row) is also a signal to recalculate. Recalculate at once: resize
        // observers run before the browser paints, so the wrapped row is never shown (it flashed for a
        // moment when the sticky header narrowed the menu or the screen was widened).
        document.querySelectorAll('nav.moremenu > ul').forEach(function(ul) {
            new ResizeObserver(function() {
                var first = ul.firstElementChild;
                if (first && ul.offsetHeight > first.offsetHeight * 1.5) {
                    window.dispatchEvent(new Event('resize'));
                }
            }).observe(ul);
        });
    }
})();
JS
        , true);
    }

    /**
     * Guests see "Sign in" instead of "Log in" in the header.
     *
     * @param moodle_page $page
     */
    public static function signin_label(moodle_page $page): void {
        $signin = json_encode(get_string('signin', 'local_moon'));
        $page->requires->js_init_code(<<<JS
(function() {
    document.querySelectorAll('.usermenu .login a').forEach(function(a) {
        a.textContent = {$signin};
    });
})();
JS
        , true);
    }

    /**
     * Below 992px the right part of the header is hidden, so the light/dark switch moves to the end of the
     * mobile menu (the element itself is moved, not cloned, to keep its handlers); >= 992px puts it back.
     *
     * @param moodle_page $page
     */
    public static function colormode_in_drawer(moodle_page $page): void {
        $colormode = json_encode(get_string('darkmode', 'local_moon'));
        $page->requires->js_init_code(<<<JS
(function() {
    // Below 992px the right part of the header is hidden, so move Moon's light/dark switch to the end
    // of the mobile menu (the element itself is moved, not cloned, to keep Moon's handlers); >= 992px puts it back.
    var mode = document.querySelector('#usernavigation .moon-color-mode');
    var drawer = document.querySelector('.drawer-primary .drawercontent');
    if (mode && drawer && window.matchMedia) {
        var home = mode.parentNode;
        var next = mode.nextSibling;
        var row = document.createElement('div');
        row.className = 'moon-drawer-colormode';
        var label = document.createElement('span');
        label.textContent = {$colormode};
        row.appendChild(label);
        row.addEventListener('click', function(e) {
            var input = mode.querySelector('input');
            if (input && !mode.contains(e.target)) {
                input.click();
            }
        });
        drawer.appendChild(row);
        var mq = window.matchMedia('(max-width: 991.98px)');
        var place = function() {
            if (mq.matches) {
                row.appendChild(mode);
            } else if (mode.parentNode !== home) {
                home.insertBefore(mode, next);
            }
        };
        if (mq.addEventListener) {
            mq.addEventListener('change', place);
        } else {
            mq.addListener(place);
        }
        place();
    }
})();
JS
        , true);
    }

    /**
     * BL6. Blog list page: 9 entries per page by default (3 x 3 grid) instead of core's 10.
     * Only set for the session when the user has not chosen a page size; never written to the database.
     *
     * @param moodle_page $page
     */
    public static function blog_page_size(moodle_page $page) {
        global $USER;
        if (strpos((string) $page->pagetype, 'blog-index') !== 0 || empty($USER)) {
            return;
        }
        get_user_preferences(); // Preload preferences so the temporary value is not overwritten.
        if (!isset($USER->preference['blogpagesize'])) {
            $USER->preference['blogpagesize'] = 9;
        }
    }

    /**
     * BE1 + BE2. Blog entry page (/blog/index.php?entryid=…): Moon "blogentry" layout and the site blog breadcrumb.
     *
     * Core shows one entry with the "standard" layout and the author's navigation path (Users › author › Blog entries).
     * The design uses its own layout and the site blog path: Home / Site pages / Site blogs / Blog entries. page_init runs
     * inside $OUTPUT->header() before the layout file is chosen and before the breadcrumb is built, so both can be set here.
     *
     * @param moodle_page $page
     */
    public static function blog_entry(moodle_page $page): void {
        $entryid = optional_param('entryid', 0, PARAM_INT);
        if ($page->pagetype !== 'blog-index' || !$entryid) {
            return;
        }
        if (optional_param('action', '', PARAM_ALPHA) !== '') {
            return;
        }
        if (array_key_exists('blogentry', $page->theme->layouts)) {
            $page->set_pagelayout('blogentry');
        }
        self::blog_entry_share_tags($entryid);

        $siteblog = $page->navigation->find('siteblog', null);
        if ($siteblog) {
            $active = $page->navigation->find_active_node();
            if ($active) {
                $active->make_inactive();
            }
            $siteblog->make_active();
        }

        // BE9: "Other posts" heading and cards fade up one after another (Moon Kit motion engine).
        motion::init($page, [
            'groups' => [
                ['.moon-blog-others .moon-related-head', 0, 0],
                ['.moon-blog-related-grid > *', 100, 3],
            ],
        ]);
    }

    /**
     * BF8. Open Graph / X card tags for the blog entry page, so a shared link shows the title, an excerpt and the picture.
     *
     * page_init runs before the page head is printed, so the tags are added to $CFG->additionalhtmlhead for this request
     * only (nothing is saved). They follow the publish state of the entry and the blog settings of the site.
     *
     * @param int $entryid
     */
    protected static function blog_entry_share_tags(int $entryid): void {
        global $CFG, $DB;
        $entry = $DB->get_record('post', ['id' => $entryid, 'module' => 'blog'], 'id, subject, summary, publishstate');
        if (!$entry || !blog_handler::can_view_blogs() || !in_array($entry->publishstate, blog_handler::visible_states(), true)) {
            return;
        }
        $context = context_system::instance();
        $title = format_string($entry->subject, true, ['context' => $context]);
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $entry->summary), ENT_QUOTES, 'UTF-8')));
        $tags = [
            'og:type' => 'article',
            'og:title' => $title,
            'og:description' => shorten_text($text, 200),
            'og:url' => (new moodle_url('/blog/index.php', ['entryid' => $entry->id]))->out(false),
            'og:site_name' => format_string(get_site()->fullname, true, ['context' => $context]),
        ];
        $image = self::blog_image_url((int) $entry->id);
        if ($image) {
            $tags['og:image'] = $image;
        }
        $html = '';
        foreach ($tags as $property => $content) {
            $html .= html_writer::empty_tag('meta', ['property' => $property, 'content' => $content]) . "\n";
        }
        $card = $image ? 'summary_large_image' : 'summary';
        $html .= html_writer::empty_tag('meta', ['name' => 'twitter:card', 'content' => $card]) . "\n";
        $html .= html_writer::empty_tag('meta', ['name' => 'description', 'content' => shorten_text($text, 160)]) . "\n";
        $CFG->additionalhtmlhead = ($CFG->additionalhtmlhead ?? '') . $html;
    }

    /**
     * URL of the first image attached to a blog entry, if any.
     *
     * @param int $blogid
     * @return string|null
     */
    protected static function blog_image_url(int $blogid): ?string {
        $context = context_system::instance();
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

    /**
     * ED19. Event detail page (/local/moon/event.php): highlight the "Event" item of the primary menu.
     *
     * The "Events" item sits in the "Event" dropdown and core only highlights an exact URL match
     * (/local/moon/page.php?id=events), so on the detail page nothing matches and core highlights "Home".
     * Mark "Events" as the current page (desktop menu + mobile menu) and remove the "Home" highlight;
     * moremenu_active_fix() then highlights the "Event" toggle that contains it.
     *
     * @param moodle_page $page
     */
    public static function event_detail_menu(moodle_page $page): void {
        if ($page->pagetype !== 'local-moon-event') {
            return;
        }
        $page->requires->js_amd_inline(<<<'JS'
    (function() {
        var mark = function() {
            var items = document.querySelectorAll('a[href*="/local/moon/page.php?id=events"]');
            if (!items.length) {
                return;
            }
            document.querySelectorAll('nav.moremenu .nav-link.active, .drawer-primary .list-group-item.active, ' +
                '#theme_boost-drawers-primary .list-group-item.active').forEach(function(a) {
                if (a.getAttribute('href') && a.getAttribute('href').indexOf('page.php?id=events') === -1) {
                    a.classList.remove('active');
                    a.removeAttribute('aria-current');
                }
            });
            items.forEach(function(a) {
                if (a.closest('nav.moremenu, .drawer-primary, #theme_boost-drawers-primary')) {
                    a.classList.add('active');
                    a.setAttribute('aria-current', 'true');
                }
            });
        };
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', mark);
        } else {
            mark();
        }
    })();
    JS
        );
    }
}
