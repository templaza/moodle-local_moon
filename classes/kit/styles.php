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

use local_moon\library\helper\scss;
use local_moon\library\helper\utilities;

/**
 * Styles of the themes that use the theme kit.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class styles {
    /**
     * Main SCSS of a theme, in this order: Moon variables, the brand values and tokens of the theme (scss/_brand.scss and
     * the optional scss/_tokens.scss) with the defaults of the kit, Bootstrap, Moon and the Moon Kit, the theme kit, the
     * own styles of the theme (scss/style.scss) and the spacing between the sections. The main colour and the
     * fonts of the settings page replace those of the theme once the site changes them, see {@see palette}.
     *
     * @param string $name Theme name.
     * @param \theme_config|null $theme
     * @return string
     */
    public static function get(string $name, $theme = null): string {
        global $CFG;
        $dir = $CFG->dirroot . '/theme/' . $name . '/scss/';
        $read = fn(string $file): string => is_readable($dir . $file) ? file_get_contents($dir . $file) . "\n" : '';
        $palette = palette::of($name);
        if ($theme instanceof \theme_config && $palette?->is_refined()) {
            require_once($CFG->dirroot . '/local/moon/lib.php');
            $theme->csspostprocess = 'local_moon_css_postprocess';
        }
        $brand = fn(string $file): string => $palette ? $palette->apply($read($file)) : $read($file);
        $tokens = $brand('_brand.scss') . scss::get_file('theme-kit/brand');
        $tokens .= $brand('_tokens.scss') . scss::get_file('theme-kit/tokens');
        $out = scss::get_main_scss($theme, $tokens) . scss::get_file('theme-kit/kit');
        if (utilities::has_course_pages($name)) {
            $out .= scss::get_file('theme-kit/coursepages');
        }
        if (utilities::has_learning_page($name)) {
            $out .= scss::get_file('theme-kit/learningpage');
        }
        // About and Contact pages with sections of their own; the theme gives them their shape.
        $out .= scss::get_file('theme-kit/company');
        return $out . $read('style.scss') . scss::get_file('theme-kit/spacing')
            . ($palette ? $palette->heading_styles() : '');
    }

    /**
     * Compiled styles in which only the keyboard leaves a frame: ":focus" becomes ":focus-visible" for links and buttons.
     *
     * Moodle, Bootstrap and Moon paint many controls on ":focus", so a click with the mouse left a frame or a coloured ground round an
     * arrow or a title. Fields keep ":focus": a list or a tick box shows it after a click too.
     *
     * @param string $css
     * @return string
     */
    public static function keyboard_focus(string $css): string {
        $fields = '/\b(input|select|textarea)\b|form-(control|select|check|range|switch)|custom-(select|control|range|file|switch)|focusable|contenteditable|tox|editor_/';
        return preg_replace_callback('/[^{}]*:focus(?![\w-])[^{}]*(?=\{)/', function (array $found) use ($fields): string {
            // The commas between the selectors, not those inside brackets.
            $selectors = preg_split('/,(?![^(]*\))/', $found[0]);
            foreach ($selectors as &$selector) {
                if (!preg_match($fields, $selector)) {
                    $selector = preg_replace('/:focus(?![\w-])/', ':focus-visible', $selector);
                }
            }
            return implode(',', $selectors);
        }, $css) ?? $css;
    }
}
