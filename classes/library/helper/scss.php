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
 * Shared SCSS entry point for every Moon based theme.
 *
 * The Moon design system, component and element styles live in local/moon/scss,
 * so a child theme only needs local_moon and can inherit straight from Boost:
 *
 *     $THEME->parents = ['boost'];
 *     $THEME->scss = fn($theme) => \local_moon\library\helper\scss::get_main_scss($theme);
 *
 * The Moon Kit (local/moon/scss/kit) is appended after the Moon styles. A theme sets its design
 * tokens (colours, radii, shadows: see kit/_tokens.scss) with the second argument:
 *
 *     \local_moon\library\helper\scss::get_main_scss($theme, '$moon-brand: #5b2bd6;')
 *
 * Moodle's SCSS compiler (core_scss::is_valid_file) only lets @import read files inside
 * theme folders, so the files of local/moon/scss are inlined here in PHP before compiling.
 * Imports that are not found in local/moon/scss (Boost, design-system, ...) are left as they
 * are and resolved by Moodle through the theme import paths, exactly as before.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

namespace local_moon\library\helper;

defined('MOODLE_INTERNAL') || die;

/**
 * Loads the shared Moon SCSS for themes.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
class scss {
    /** Guard against import cycles. */
    private const MAX_DEPTH = 20;

    /**
     * Absolute path of the shared SCSS folder.
     *
     * @return string
     */
    public static function get_path(): string {
        global $CFG;
        return $CFG->dirroot . '/local/moon/scss';
    }

    /**
     * The main SCSS of a Moon based theme: Moon variables from the theme settings,
     * Bootstrap + Boost + Moon styles, then the utilities for the running Moodle branch.
     *
     * The theme's own styles can be appended to the returned string.
     *
     * Moon colour settings are compiled with their light values (the CSS cache is shared by every
     * visitor; dark mode is applied at runtime with CSS variables).
     *
     * @param \theme_config|null $theme The theme being compiled (kept for future use).
     * @param string $tokens SCSS of the theme's design tokens ($moon-brand: ...;), read before
     *                       Bootstrap, Moon and the Moon Kit so that they can use them.
     * @return string
     */
    public static function get_main_scss($theme = null, string $tokens = ''): string {
        global $CFG;
        $content = utilities::get_moon_scss_variables('light');
        $content .= $tokens . "\n";
        $modern = !isset($CFG->branch) || (int) $CFG->branch >= 500;
        // Boost only has the design-system tokens from Moodle 5.2 on (style.scss imports them), so look for the
        // file instead of the branch: on Moodle 5.0 and 5.1 the import failed and Moodle fell back to Boost's CSS.
        if (is_readable($CFG->dirroot . '/theme/boost/scss/design-system.scss')) {
            $content .= self::get_file('style');
        } else {
            // Boost has no design-system tokens before Moodle 5.2: start from the Boost preset, then add Moon.
            $boost = $CFG->dirroot . '/theme/boost/scss/preset/default.scss';
            if (is_readable($boost)) {
                $content .= file_get_contents($boost) . "\n";
            }
            $content .= self::get_file('style4x');
        }
        $content .= self::get_file($modern ? 'utility' : 'utility4x');
        $content .= self::get_file('kit/kit');

        return $content;
    }

    /**
     * Content of one file of local/moon/scss with its local imports inlined.
     *
     * @param string $name Name as written in an @import, e.g. "style" or "elements/heading".
     * @return string
     */
    public static function get_file(string $name): string {
        $file = self::resolve(self::get_path(), $name);
        if ($file === null) {
            debugging('local_moon: SCSS file not found: ' . $name, DEBUG_DEVELOPER);
            return '';
        }
        return self::inline($file, 0) . "\n";
    }

    /**
     * Read a file and replace every @import of a file that exists next to it with its content.
     *
     * @param string $file
     * @param int $depth
     * @return string
     */
    private static function inline(string $file, int $depth): string {
        $content = file_get_contents($file);
        if ($depth >= self::MAX_DEPTH) {
            return $content;
        }
        $dir = dirname($file);

        return preg_replace_callback(
            '/^([ \t]*)@import\s+([^;]+);/m',
            function (array $m) use ($dir, $depth): string {
                $kept = [];
                $out = '';
                foreach (self::split_import_list($m[2]) as $name) {
                    $local = self::resolve($dir, $name);
                    if ($local !== null) {
                        $out .= self::inline($local, $depth + 1) . "\n";
                    } else {
                        $kept[] = '"' . $name . '"';
                    }
                }
                if ($kept) {
                    $out = $m[1] . '@import ' . implode(', ', $kept) . ";\n" . $out;
                }
                return $out;
            },
            $content
        );
    }

    /**
     * Split `"a", "b"` into ['a', 'b']; anything that is not a quoted name is returned as is.
     *
     * @param string $list
     * @return string[]
     */
    private static function split_import_list(string $list): array {
        if (!preg_match_all('/["\']([^"\']+)["\']/', $list, $m)) {
            return [trim($list)];
        }
        return $m[1];
    }

    /**
     * Find an SCSS partial the way Sass does: name.scss or _name.scss, relative to $dir.
     * Only files inside local/moon/scss are returned.
     *
     * @param string $dir
     * @param string $name
     * @return string|null
     */
    private static function resolve(string $dir, string $name): ?string {
        if (preg_match('~^(https?:)?//|\.css$|^url\(~i', $name)) {
            return null;
        }
        $base = basename($name);
        $sub = dirname($name);
        $folder = $dir . ($sub === '.' ? '' : '/' . $sub);
        foreach ([$base . '.scss', '_' . $base . '.scss'] as $candidate) {
            $path = realpath($folder . '/' . $candidate);
            $root = realpath(self::get_path());
            if ($path !== false && $root !== false && str_starts_with($path, $root)) {
                return $path;
            }
        }
        return null;
    }
}
