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

namespace local_moon\local;

/**
 * Creates the skeleton of a new Moon Kit based theme (used by cli/create_theme.php).
 *
 * The new theme is thin: design tokens, a brand stylesheet, and one-line stubs that use the Moon Kit
 * course renderer, user menu template and page features. Moon layouts and presets are copied from a
 * source theme (by default theme_moon), so the theme can be opened in the Moon layout builder at once.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class theme_generator {
    /** @var string Theme name (frankenstyle without "theme_"). */
    protected $name;
    /** @var string Human readable theme name. */
    protected $fullname;
    /** @var int local_moon version the theme requires. */
    protected $moonversion;

    /**
     * Constructor.
     *
     * @param string $name Theme name, lowercase letters, digits and underscores, starting with a letter.
     * @param string $fullname Human readable name.
     * @param int $moonversion local_moon version to require.
     */
    public function __construct(string $name, string $fullname, int $moonversion) {
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $name)) {
            throw new \coding_exception('Invalid theme name: ' . $name);
        }
        $this->name = $name;
        $this->fullname = $fullname !== '' ? $fullname : ucfirst($name);
        $this->moonversion = $moonversion;
    }

    /**
     * Write the theme into $target (must not exist yet).
     *
     * @param string $target Folder of the new theme, e.g. $CFG->dirroot . '/theme/xyz'.
     * @param string|null $moonsource Folder whose "moon" sub-folder (layouts, presets) is copied, or null.
     * @return string[] Files written, relative to $target.
     */
    public function generate(string $target, ?string $moonsource = null): array {
        if (file_exists($target)) {
            throw new \moodle_exception('generalexceptionmessage', 'error', '', 'Folder already exists: ' . $target);
        }
        $written = [];
        foreach ($this->files() as $path => $content) {
            $file = $target . '/' . $path;
            if (!is_dir(dirname($file))) {
                mkdir(dirname($file), 0777, true);
            }
            file_put_contents($file, $content);
            $written[] = $path;
        }
        if ($moonsource !== null && is_dir($moonsource . '/moon')) {
            foreach ($this->copy_tree($moonsource . '/moon', $target . '/moon') as $path) {
                $written[] = 'moon/' . $path;
            }
        }
        return $written;
    }

    /**
     * Content of the generated files, by path.
     *
     * @return string[]
     */
    public function files(): array {
        $n = $this->name;
        $component = 'theme_' . $n;
        $files = [
            'version.php' => $this->php_header("Version information for {$component}.") . <<<PHP
defined('MOODLE_INTERNAL') || die();

\$plugin->component = '{$component}';
\$plugin->version   = {$this->today()}00;
\$plugin->requires  = 2022041900;
\$plugin->maturity  = MATURITY_ALPHA;
\$plugin->release   = '0.1.0';
\$plugin->dependencies = [
    'local_moon' => {$this->moonversion},
    'theme_moon' => ANY_VERSION,
];

PHP,
            'config.php' => $this->php_header("Theme config for {$component}.") . <<<PHP
defined('MOODLE_INTERNAL') || die();

use local_moon\library\helper\utilities;

\$THEME->name = '{$n}';
\$THEME->sheets = [];
\$THEME->editor_sheets = [];
\$THEME->parents = ['boost', 'moon'];
\$THEME->enable_dock = false;
\$THEME->yuicssmodules = [];
\$THEME->requiredblocks = '';
\$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
\$THEME->rendererfactory = 'theme_overridden_renderer_factory';
\$THEME->scss = function (\$theme) {
    return {$component}_get_main_scss_content(\$theme);
};
\$THEME->layouts = utilities::get_layouts(\$THEME->name);

PHP,
            'lib.php' => $this->php_header("Library functions for {$component}.") . <<<PHP
// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded
defined('MOODLE_INTERNAL') || die();

/**
 * Page initialisation: Moon Kit page features (admin layout for management pages, Edit mode switch in
 * the header, user menu email, primary menu fixes, "Sign in" label, light/dark switch in the mobile menu).
 *
 * @param moodle_page \$page
 */
function {$component}_page_init(moodle_page \$page) {
    \\local_moon\\library\\features::page_init(\$page, \\local_moon\\library\\features::ALL);
}

/**
 * Main SCSS: Moon variables, the theme's design tokens, Moon styles, the Moon Kit, then the theme's styles.
 *
 * @param theme_config \$theme
 * @return string
 */
function {$component}_get_main_scss_content(\$theme) {
    global \$CFG;

    \$tokens = file_get_contents(\$CFG->dirroot . '/theme/{$n}/scss/_tokens.scss');
    \$scss = \\local_moon\\library\\helper\\scss::get_main_scss(\$theme, \$tokens);
    \$scss .= file_get_contents(\$CFG->dirroot . '/theme/{$n}/scss/style.scss');
    return \$scss;
}

/**
 * Serve the files of the theme file areas (Moon layouts, generated CSS...).
 *
 * @param stdClass \$course
 * @param stdClass \$cm
 * @param context \$context
 * @param string \$filearea
 * @param array \$args
 * @param bool \$forcedownload
 * @param array \$options
 * @return bool
 */
function {$component}_pluginfile(\$course, \$cm, \$context, \$filearea, \$args, \$forcedownload, array \$options = []) {
    \\local_moon\\library\\helper\\media::plugin_file('{$component}', \$context, \$filearea, \$args, \$forcedownload, \$options);
    return true;
}

PHP,
            "lang/en/{$component}.php" => $this->php_header("Language strings for {$component}.") . <<<PHP
defined('MOODLE_INTERNAL') || die();

\$string['choosereadme'] = '{$this->escape($this->fullname)} – a Moon Kit theme.';
\$string['pluginname'] = '{$this->escape($this->fullname)}';
\$string['privacy:metadata'] = 'The {$this->escape($this->fullname)} theme only displays existing Moodle data.';

PHP,
            'classes/privacy/provider.php' => $this->php_header("Privacy provider for {$component}.") . <<<PHP
namespace {$component}\\privacy;

/**
 * Declares that this theme stores no personal data.
 *
 * @package   {$component}
 * @copyright {$this->year()}
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class provider implements \\core_privacy\\local\\metadata\\null_provider {
    /**
     * Language string identifier explaining why no data is stored.
     *
     * @return string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}

PHP,
            'classes/output/core/course_renderer.php' => $this->php_header("Course renderer of {$component}.") . <<<PHP
namespace {$component}\\output\\core;

/**
 * Course renderer: the Moon Kit course list (course cards, category bars, flat list for a chosen category).
 *
 * @package   {$component}
 * @copyright {$this->year()}
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class course_renderer extends \\local_moon\\output\\course_renderer {
}

PHP,
            'layout/default.php' => $this->php_header("Default layout proxy for {$component}.") . <<<PHP
defined('MOODLE_INTERNAL') || die();

require_once(\$CFG->dirroot . '/local/moon/layout/default.php');

PHP,
            'templates/core/user_action_menu_items.mustache' => <<<MUSTACHE
{{!
    This file is part of Moodle - http://moodle.org/

    Moodle is free software: you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    Moodle is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
}}
{{!
    @template {$component}/core/user_action_menu_items

    User menu items with the Moon Kit identity card (see local_moon/usermenu_items).
}}
{{> local_moon/usermenu_items }}

MUSTACHE,
            'scss/_tokens.scss' => <<<SCSS
// {$this->fullname} design tokens for the Moon Kit (see local/moon/scss/kit/_tokens.scss for the full list
// and https://docs.moonframe.work/moon-kit/design-tokens). Plain values only: Bootstrap variables are not defined yet here.
// Every token is optional; unset tokens use the kit defaults derived from \$moon-brand.

\$moon-brand: #4f46e5;
\$moon-brand-strong: #1e1b4b;
\$moon-accent: #c7d2fe;
\$moon-ink: #374151;
\$moon-muted: #6b7280;
\$moon-surface-alt: #f8fafc;
\$moon-border: #e5e7eb;

// Dark mode.
\$moon-dark-bg: #111827;
\$moon-dark-alt: #1f2937;
\$moon-dark-card: #273244;
\$moon-dark-footer: #0b1120;

SCSS,
            'scss/style.scss' => <<<SCSS
// {$this->fullname} – brand styles on top of the Moon Kit.
// Generic Moodle page styles, the course card, the user menu and the header helpers come from
// local/moon/scss/kit; add here only what is specific to this theme.

SCSS,
        ];
        return $files;
    }

    /**
     * Copy a folder recursively.
     *
     * @param string $from
     * @param string $to
     * @return string[] Copied files, relative to $to.
     */
    protected function copy_tree(string $from, string $to): array {
        $copied = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($from, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iterator as $item) {
            $relative = substr($item->getPathname(), strlen($from) + 1);
            $dest = $to . '/' . $relative;
            if ($item->isDir()) {
                if (!is_dir($dest)) {
                    mkdir($dest, 0777, true);
                }
            } else {
                if (!is_dir(dirname($dest))) {
                    mkdir(dirname($dest), 0777, true);
                }
                copy($item->getPathname(), $dest);
                $copied[] = str_replace('\\', '/', $relative);
            }
        }
        sort($copied);
        return $copied;
    }

    /**
     * GPL header and file docblock of a generated PHP file.
     *
     * @param string $summary One-line description.
     * @return string
     */
    protected function php_header(string $summary): string {
        return <<<PHP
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
 * {$summary}
 *
 * @package   theme_{$this->name}
 * @copyright {$this->year()}
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */


PHP;
    }

    /**
     * Escape a value for a single-quoted PHP string.
     *
     * @param string $value
     * @return string
     */
    protected function escape(string $value): string {
        return str_replace(['\\', "'"], ['\\\\', "\\'"], $value);
    }

    /**
     * Today as YYYYMMDD.
     *
     * @return string
     */
    protected function today(): string {
        return date('Ymd');
    }

    /**
     * Current year.
     *
     * @return string
     */
    protected function year(): string {
        return date('Y');
    }
}
