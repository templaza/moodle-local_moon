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

namespace local_moon\library\helper;
defined('MOODLE_INTERNAL') || die;

use context_system;
use local_moon\library\element\layout;
use local_moon\library\framework;
use ScssPhp\ScssPhp\Exception\SassException;

class utilities
{
    /** @var string[] Styles of the banner on the detail page of a course. */
    const COURSE_HEADS = ['colour', 'photo', 'video'];

    public static function get_theme_configs($theme = ''): array|null
    {
        global $CFG;
        if (!file_exists($CFG->dirroot . '/theme/' . $theme . '/config.json')) {
            return null;
        }
        return json_decode(file_get_contents($CFG->dirroot . '/theme/' . $theme . '/config.json'), true);
    }
    public static function read_layouts_from_path($path): array
    {
        if (!file_exists($path)) {
            return [];
        }
        $files = array_filter(glob($path . '*.json'), 'is_file');
        if (empty($files)) {
            return [];
        }
        $list = [];
        foreach ($files as $key => $file) {
            $json = file_get_contents($file);
            $list[pathinfo($file, PATHINFO_FILENAME)] = \json_decode($json, true);
        }
        return $list;
    }
    public static function get_layouts_by_type($theme, $filearea = 'main_layouts', $itemid = 0): array
    {
        global $CFG;
        $context = context_system::instance();
        $fs = get_file_storage();

        $files = $fs->get_area_files($context->id, 'theme_' . $theme, $filearea, $itemid, 'timemodified DESC', false);
        $list = self::read_layouts_from_path($CFG->dirroot . "/theme/{$theme}/moon/{$filearea}/");

        foreach ($files as $file) {
            if (str_contains($file->get_mimetype(), 'json')) {
                $list[$file->get_filename()] = \json_decode($file->get_content(), true);
            }
        }
        return $list;
    }
    public static function get_layouts($theme): array
    {
        global $CFG;
        $layouts = self::get_layouts_by_type($theme);
        $configs = self::get_theme_configs($theme);
        $default = get_config('theme_'. $theme, 'layout');
        if (empty($default)) {
            $preset_path = $CFG -> dirroot . "/theme/{$theme}/moon/presets/default.json";
            if (file_exists($preset_path)) {
                $preset = \json_decode(\file_get_contents($preset_path), true);
                if (!empty($preset['preset']) && !empty($preset['preset']['layout']) && \file_exists($CFG -> dirroot . "/theme/{$theme}/moon/main_layouts/{$preset['preset']['layout']}.json")) {
                    $default = $preset['preset']['layout'];
                }
            }
        }
        $return = [];
        if (!empty($default)) {
            foreach (constants::$layouts as $layout) {
                if ($layout !== 'custom') {
                    $return[$layout] = [
                        'file' => 'default.php',
                        'regions' => $configs['layouts'][$layout]['regions'] ?? $configs['regions'],
                        'defaultregion' => $configs['layouts'][$layout]['defaultregion'] ?? $configs['defaultregion'],
                    ];
                    if (isset($configs['layouts'][$layout]['options'])) {
                        $return[$layout]['options'] = $configs['layouts'][$layout]['options'];
                    }
                }
            }
        }
        foreach ($layouts as $name => $layout) {
            if (empty($layout['layout']) || $layout['layout'] === 'custom') {
                $return[pathinfo($name, PATHINFO_FILENAME)] = [
                    'file' => 'default.php',
                    'regions' => $configs['regions'],
                    'defaultregion' => $configs['defaultregion'],
                ];
            } elseif (isset($configs['layouts'][$layout['layout']])) {
                $return[$layout['layout']] = [
                    'file' => 'default.php',
                    'regions' => $configs['layouts'][$layout['layout']]['regions'],
                    'defaultregion' => $configs['layouts'][$layout['layout']]['defaultregion'],
                ];
                if (isset($configs['layouts'][$layout['layout']]['options'])) {
                    $return[$layout['layout']]['options'] = $configs['layouts'][$layout['layout']]['options'];
                }
            } else {
                $return[$layout['layout']] = [
                    'file' => 'default.php',
                    'regions' => $configs['regions'],
                    'defaultregion' => $configs['defaultregion'],
                ];
            }
        }
        // Upgrade and maintenance pages: no block regions. Moodle would build every block, and with them the whole
        // administration menu, while its caches are off. That can take more memory than PHP may use.
        $return['maintenance'] = ['file' => 'default.php', 'regions' => []];
        return $return;
    }
    /**
     * Save configuration (key => value) to the Moodle database.
     *
     * @param string $name  Config name
     * @param mixed  $value Value to save
     * @param string $plugin Plugin name (e.g., local_moon or theme_moon)
     * @return bool
     */
    public static function save_config(string $name, $value, string $plugin = 'local_moon'): bool {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        set_config($name, $value, $plugin);
        return true;
    }

    /**
     * Get config value.
     * @param string $name Config name
     * @param string $plugin Plugin name (e.g., local_moon or theme_moon)
     * @param mixed $default Default value if config is not set
     * @return mixed Config value
     */
    public static function get_config(string $name, string $plugin = 'local_moon', $default = null): mixed {
        $value = get_config($plugin, $name);

        if ($value === null) {
            return $default;
        }

        $decoded = json_decode($value, true);
        return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $value;
    }

    /**
     * Get form template.
     * @param string $mode Mode (default '')
     * @return array Form template
     */
    public static function get_form_template(string $mode = ''): array
    {
        $form_template = array();
        $moon_elements = self::get_all_moon_elements($mode);
        foreach ($moon_elements as $moon_element) {
            $form_template[$moon_element->type] = $moon_element->render_json('addon');
        }
        if ($mode !== 'article_data') {
            foreach (['section', 'row', 'column', 'sublayout'] as $form_type) {
                $form = new form($form_type, [], $mode);
                $form_template[$form_type] = $form_type == 'sublayout' ? $form->render_json('sublayout') : $form->render_json();
            }
        }
        return $form_template;
    }

    /**
     * Folder of the theme kit elements (local/moon/kit/elements), for the themes that use the kit.
     *
     * A theme opts in with "kit": "theme" in its config.json; the other themes see no difference.
     *
     * @param string|null $theme Theme name, with or without "theme_".
     * @return string|null
     */
    public static function get_kit_elements_path(?string $theme): ?string {
        global $CFG;
        return (self::get_theme_config($theme)['kit'] ?? '') === 'theme' ? $CFG->dirroot . '/local/moon/kit/elements' : null;
    }

    /**
     * Whether a theme of the kit uses the filterable Courses page and the course detail page of Moon.
     *
     * A theme opts in with "coursepages": true in its config.json; the other themes see no difference.
     *
     * @param string|null $theme Theme name, with or without "theme_".
     * @return bool
     */
    public static function has_course_pages(?string $theme): bool {
        $config = self::get_theme_config($theme);
        return ($config['kit'] ?? '') === 'theme' && !empty($config['coursepages']);
    }

    /**
     * Whether a theme with the course pages also uses the learning page of Moon for the people in a course.
     *
     * A theme opts in with "learningpage": true next to "coursepages" in its config.json.
     *
     * @param string|null $theme Theme name, with or without "theme_".
     * @return bool
     */
    public static function has_learning_page(?string $theme): bool {
        return self::has_course_pages($theme) && !empty(self::get_theme_config($theme)['learningpage']);
    }

    /**
     * Whether the settings page of a theme shows the link "Buy me a coffee" of Moon Framework.
     *
     * A theme that is sold leaves it out with "donatelink": false in its config.json; without the key it is shown.
     *
     * @param string|null $theme Theme name, with or without "theme_".
     * @return bool
     */
    public static function has_donate_link(?string $theme): bool {
        return (bool) (self::get_theme_config($theme)['donatelink'] ?? true);
    }

    /**
     * Style of the banner on the detail page of a course: the setting of the site, or else "coursehead" in the config.json of
     * the theme.
     *
     * @param string|null $theme Theme name, with or without "theme_".
     * @return string One of COURSE_HEADS; an unknown value gives the first one.
     */
    public static function course_head(?string $theme): string {
        $style = get_config('local_moon', 'coursehead') ?: (self::get_theme_config($theme)['coursehead'] ?? '');
        return in_array($style, self::COURSE_HEADS, true) ? $style : self::COURSE_HEADS[0];
    }

    /**
     * The config.json of a theme.
     *
     * @param string|null $theme Theme name, with or without "theme_".
     * @return array Empty without a readable file.
     */
    public static function get_theme_config(?string $theme): array {
        global $CFG;
        static $configs = [];
        // Moon names a theme "acme" in some places and "theme_acme" in others.
        $theme = preg_replace('/^theme_/', '', (string) $theme);
        if (!isset($configs[$theme])) {
            $file = $CFG->dirroot . '/theme/' . $theme . '/config.json';
            $config = $theme !== '' && is_readable($file) ? json_decode(file_get_contents($file), true) : null;
            $configs[$theme] = is_array($config) ? $config : [];
        }
        return $configs[$theme];
    }

    public static function get_all_moon_elements(string $mode = ''): array
    {
        global $CFG;
        $template = framework::get_theme();
        $template_name = $template->get_name();

        // Template Directories
        $elements_dir = $CFG->dirroot . '/local/moon/elements/';
        $template_elements_dir = $CFG->dirroot . '/theme/' . $template_name . '/elements/';

        // Getting Elements from Template Directories
        $elements = self::folders($elements_dir, '.', false, true);

        $kit_elements_dir = self::get_kit_elements_path($template_name);
        if ($kit_elements_dir !== null) {
            $elements = array_merge($elements, self::folders($kit_elements_dir . '/', '.', false, true));
        }

        if ($template_name && file_exists($template_elements_dir)) {
            $template_elements = self::folders($template_elements_dir, '.', false, true);
            // Merging Elements
            $elements = array_merge($elements, $template_elements);
        }

        $return = array();

        foreach ($elements as $element_dir) {
            // String manipulation should be faster than pathinfo() on newer PHP versions.
            $slash = strrpos($element_dir, '/');

            if ($slash === false) {
                continue;
            }

            $type = substr($element_dir, $slash + 1);
            $config_file = $element_dir . '/config.php';
            if (file_exists($config_file)) {
                $element = new form($type, [], $mode);
                $return[] = $element;
            }
        }
        //exit;
        return $return;
    }

    /**
     * @param $dir
     * @param string $filter
     * @param bool $recurse
     * @param bool $full
     * @param array $exclude
     * @param array $exclude_filter
     * @return array
     */
    public static function folders($dir, $filter = '.', $recurse = false, $full = false, $exclude = ['.svn', 'CVS', '.DS_Store', '__MACOSX'], $exclude_filter = ['^\..*']) : array
    {
        $elements = [];
        if (is_dir($dir)) {
            // Compute the excludefilter string
            if (\count($exclude_filter)) {
                $exclude_filter_string = '/(' . implode('|', $exclude_filter) . ')/';
            } else {
                $exclude_filter_string = '';
            }
            // Get the folders
            $elements = self::_items($dir, $filter, $recurse, $full, $exclude, $exclude_filter_string, false);

            // Sort the folders
            asort($elements);

            return array_values($elements);
        }
        return $elements;
    }
    protected static function _items($path, $filter, $recurse, $full, $exclude, $exclude_filter_string, $findfiles)
    {
        if (\function_exists('set_time_limit')) {
            set_time_limit(ini_get('max_execution_time'));
        }

        $arr = [];

        // Read the source directory
        if (!($handle = @opendir($path))) {
            return $arr;
        }

        while (($file = readdir($handle)) !== false) {
            if (
                $file != '.' && $file != '..' && !\in_array($file, $exclude)
                && (empty($exclude_filter_string) || !preg_match($exclude_filter_string, $file))
            ) {
                // Compute the fullpath
                $fullpath = $path . '/' . $file;

                // Compute the isDir flag
                $is_dir = is_dir($fullpath);

                if (($is_dir xor $findfiles) && preg_match("/$filter/", $file)) {
                    // (fullpath is dir and folders are searched or fullpath is not dir and files are searched) and file matches the filter
                    if ($full) {
                        // Full path is requested
                        $arr[] = $fullpath;
                    } else {
                        // Filename is requested
                        $arr[] = $file;
                    }
                }

                if ($is_dir && $recurse) {
                    // Search recursively
                    if (\is_int($recurse)) {
                        // Until depth 0 is reached
                        $arr = array_merge($arr, self::_items($fullpath, $filter, $recurse - 1, $full, $exclude, $exclude_filter_string, $findfiles));
                    } else {
                        $arr = array_merge($arr, self::_items($fullpath, $filter, $recurse, $full, $exclude, $exclude_filter_string, $findfiles));
                    }
                }
            }
        }

        closedir($handle);

        return $arr;
    }
    public static function get_json_data($name)
    {
        global $CFG;
        $json = file_get_contents($CFG->dirroot . '/local/moon/assets/json/' . $name . '.json');
        return \json_decode($json, true);
    }

    public static function is_json_string($string): bool
    {
        return preg_match('/^\s*(\{.*\}|\[.*\])\s*$/s', $string) === 1;
    }

    /**
     * @throws SassException
     */
    public static function get_moon_css(): string
    {
        global $CFG;
        $scss = new \ScssPhp\ScssPhp\Compiler();
        $scss->setImportPaths($CFG->dirroot . '/local/moon/assets/scss/');
        $version = $CFG->branch;
        if(isset($version)){
            if ($version >= 500) {
                $content = static::get_moon_scss_variables(null) . '@import "style";';
            }else{
                $content = static::get_moon_scss_variables(null) . '@import "style4x";';
            }
        }

        return $scss->compileString($content)->getCss();
    }

    /**
     * Moon colour settings as SCSS variables.
     *
     * Colour settings hold a light and a dark value. A theme's compiled CSS is cached and shared by
     * every visitor, so it must be built from one fixed mode: by default the light values are used and
     * dark mode is applied at runtime with CSS variables ([data-bs-theme="dark"]). Before, the mode of
     * whoever happened to trigger the cache rebuild was used, so purging caches while browsing in dark
     * mode froze dark colours (e.g. a different primary colour) for the whole site.
     *
     * @param string|null $colormode 'light' (default) or 'dark'; null uses the current visitor's mode,
     *                               for CSS that is compiled per request.
     * @return string
     */
    public static function get_moon_scss_variables(?string $colormode = 'light'): string {
        $template = framework::get_theme();
        $variables = $template->get_theme_variables();
        $content = '';
        if (!empty($variables)) {
            $colormode = $colormode ?? $template->get_actual_color_mode();
            foreach ($variables as $key => $variable) {
                $result = json_decode((string) $variable);
                if (json_last_error() === JSON_ERROR_NONE) {
                    if (is_object($result) && !empty($result->{$colormode})) {
                        $content .= '$' . $key . ': ' . $result->{$colormode} . ' !default;';
                    }
                } else {
                    $content .= '$' . $key . ': ' . $variable . ' !default;';
                }
            }
        }
        return $content;
    }

    public static function typography(): void
    {
        $params = framework::get_theme()->get_params();
        $customselector = $params->get('custom_typography_selectors', '');
        $logo_type = $params->get('logo_type', 'none');

        $types = array(
            'body' => ['body', '.body'],
            'h1' => ['h1', '.h1', '.uk-h1'],
            'h2' => ['h2', '.h2', '.uk-h2'],
            'h3' => ['h3', '.h3', '.uk-h3'],
            'h4' => ['h4', '.h4', '.uk-h4'],
            'h5' => ['h5', '.h5', '.uk-h5'],
            'h6' => ['h6', '.h6', '.uk-h6'],
            'logo' => ['a.moon-logo-text > .site-title', '.moon-site-logo-text > .site-title'],
            'logo_tag_line' => ['a.moon-logo-text > .site-tagline', '.moon-site-logo-text > .site-tagline'],
            'menu' => [
                '.primary-navigation > .navigation li.nav-item'
            ],
            'submenu' => [
                '.nav-submenu-container .nav-submenu > li',
                '.dropdown-menu .dropdown-item',
                '.moon-mobile-menu .nav-child .menu-go-back',
                '.moon-mobile-menu .nav-child .nav-item-submenu > .as-menu-item',
                '.nav-item-submenu .as-menu-item'
            ],
            'secondmenu' => [
                '.secondary-navigation .navigation .nav-tabs .nav-item'
            ],
            'custom' => $customselector
        );
        $body_typography = null;
        foreach ($types as $type => $selector) {
            if (empty($selector)) {
                continue;
            }

            if ($logo_type != 'text' && ($type == 'logo' || $type == 'logo_tag_line')) {
                continue;
            }

            if ($params->exists($type . '_typography')) {
                $status = $params->get($type . '_typography');
            } else {
                $status = $params->get($type . 's_typography');
            }
            if (!empty($status) && trim($status) !== 'custom') {
                continue;
            }
            $typography = $params->get($type . '_typography_options', null);
            if (empty($typography)) {
                continue;
            }
            if ($type == 'body') {
                $body_typography = $typography;
            }
            style::render_typography($selector, $typography, $body_typography, true);
        }
    }

    /**
     * Settings of the theme; in a theme of the theme kit, colours that nobody changed follow the main colour of the site.
     *
     * @return registry
     */
    private static function get_colour_params(): registry {
        $theme = framework::get_theme();
        $palette = \local_moon\kit\palette::of($theme->name);
        return $palette ? $palette->follow($theme->get_params()) : $theme->get_params();
    }

    public static function colors(): void
    {
        $params = self::get_colour_params();
        $root = new style(':root, [data-bs-theme="light"]', '', true);
        $root_dark = new style('[data-bs-theme="dark"]', '', true);
        // Body
        $body_background_color  =   style::get_color($params->get('body_background_color', ''));
        $body_text_color        =   style::get_color($params->get('body_text_color', ''));
        $body_link_color        =   style::get_color($params->get('body_link_color', ''));
        $body_link_hover_color  =   style::get_color($params->get('body_link_hover_color', ''));
        $body_heading_color     =   style::get_color($params->get('body_heading_color', ''));

        $root->add_css('--bs-body-bg', $body_background_color['light']);
        $root->add_css('--bs-body-color', $body_text_color['light']);
        $root->add_css('--bs-link-color', $body_link_color['light']);
        $rgba = self::get_rgba_values($body_link_color['light']);
        if (!empty($rgba)) {
            $root->add_css('--bs-link-color-rgb', $rgba['r'].','.$rgba['g'].','.$rgba['b']);
            $root->add_css('--bs-link-opacity', $rgba['a']);
        }
        $root->add_css('--bs-link-hover-color', $body_link_hover_color['light']);
        $rgba = self::get_rgba_values($body_link_hover_color['light']);
        if (!empty($rgba)) {
            $root->add_css('--bs-link-hover-color-rgb', $rgba['r'].','.$rgba['g'].','.$rgba['b']);
        }

        $root_dark->add_css('--bs-body-bg', $body_background_color['dark']);
        $root_dark->add_css('--bs-body-color', $body_text_color['dark']);
        $root_dark->add_css('--bs-link-color', $body_link_color['dark']);
        $rgba = self::get_rgba_values($body_link_color['dark']);
        if (!empty($rgba)) {
            $root_dark->add_css('--bs-link-color-rgb', $rgba['r'].','.$rgba['g'].','.$rgba['b']);
            $root_dark->add_css('--bs-link-opacity', $rgba['a']);
        }
        $root_dark->add_css('--bs-link-hover-color', $body_link_hover_color['dark']);
        $rgba = self::get_rgba_values($body_link_hover_color['dark']);
        if (!empty($rgba)) {
            $root_dark->add_css('--bs-link-hover-color-rgb', $rgba['r'].','.$rgba['g'].','.$rgba['b']);
        }

        $root->add_css('--bs-heading-color', $body_heading_color['light']);
        $root_dark->add_css('--bs-heading-color', $body_heading_color['dark']);

        // Header
        $header_text_color      =   style::get_color($params->get('header_text_color', ''));
        $header_bg              =   style::get_color($params->get('header_bg', ''));
        $header_heading_color   =   style::get_color($params->get('header_heading_color', ''));
        $header_link_color      =   style::get_color($params->get('header_link_color', ''));
        $header_link_hover_color=   style::get_color($params->get('header_link_hover_color', ''));

        $root->add_css('--mf-header-text-color', $header_text_color['light']);
        $root->add_css('--mf-header-heading-color', $header_heading_color['light']);
        $root->add_css('--mf-header-link-color', $header_link_color['light']);
        $root->add_css('--mf-header-link-hover-color', $header_link_hover_color['light']);

        $root_dark->add_css('--mf-header-text-color', $header_text_color['dark']);
        $root_dark->add_css('--mf-header-heading-color', $header_heading_color['dark']);
        $root_dark->add_css('--mf-header-link-color', $header_link_color['dark']);
        $root_dark->add_css('--mf-header-link-hover-color', $header_link_hover_color['dark']);

        $root->add_css('--mf-header-bg', $header_bg['light']);
        $root_dark->add_css('--mf-header-bg', $header_bg['dark']);

        // Sticky Header
        $stick_header_bg_color              =   style::get_color($params->get('stick_header_bg_color', ''));
        $stick_header_menu_link_color       =   style::get_color($params->get('stick_header_menu_link_color', ''));
        $stick_header_menu_link_hover_color =   style::get_color($params->get('stick_header_menu_link_hover_color', ''));
        $stick_header_menu_link_active_color=   style::get_color($params->get('stick_header_menu_link_active_color', ''));

        $root->add_css('--mf-stick-header-bg-color', $stick_header_bg_color['light']);
        $root->add_css('--mf-stick-header-menu-link-color', $stick_header_menu_link_color['light']);
        $root->add_css('--mf-stick-header-menu-link-hover-color', $stick_header_menu_link_hover_color['light']);
        $root->add_css('--mf-stick-header-menu-link-active-color', $stick_header_menu_link_active_color['light']);

        $root_dark->add_css('--mf-stick-header-bg-color', $stick_header_bg_color['dark']);
        $root_dark->add_css('--mf-stick-header-menu-link-color', $stick_header_menu_link_color['dark']);
        $root_dark->add_css('--mf-stick-header-menu-link-hover-color', $stick_header_menu_link_hover_color['dark']);
        $root_dark->add_css('--mf-stick-header-menu-link-active-color', $stick_header_menu_link_active_color['dark']);

        // Menu
        $main_menu_link_color           =   style::get_color($params->get('main_menu_link_color', ''));
        $main_menu_link_background      =   style::get_color($params->get('main_menu_link_background', ''));
        $main_menu_link_hover_color     =   style::get_color($params->get('main_menu_link_hover_color', ''));
        $main_menu_link_active_color    =   style::get_color($params->get('main_menu_link_active_color', ''));
        $main_menu_active_background    =   style::get_color($params->get('main_menu_active_background', ''));
        $main_menu_hover_background     =   style::get_color($params->get('main_menu_hover_background', ''));

        $root->add_css('--mf-main-menu-link-color', $main_menu_link_color['light']);
        $root->add_css('--mf-main-menu-link-background', $main_menu_link_background['light']);
        $root->add_css('--mf-main-menu-link-hover-color', $main_menu_link_hover_color['light']);
        $root->add_css('--mf-main-menu-hover-background', $main_menu_hover_background['light']);
        $root->add_css('--mf-main-menu-link-active-color', $main_menu_link_active_color['light']);
        $root->add_css('--mf-main-menu-active-background', $main_menu_active_background['light']);

        $root_dark->add_css('--mf-main-menu-link-color', $main_menu_link_color['dark']);
        $root_dark->add_css('--mf-main-menu-link-background', $main_menu_link_background['dark']);
        $root_dark->add_css('--mf-main-menu-link-hover-color', $main_menu_link_hover_color['dark']);
        $root_dark->add_css('--mf-main-menu-hover-background', $main_menu_hover_background['dark']);
        $root_dark->add_css('--mf-main-menu-link-active-color', $main_menu_link_active_color['dark']);
        $root_dark->add_css('--mf-main-menu-active-background', $main_menu_active_background['dark']);

        // Dropdown Menu
        $dropdown_bg_color  =   style::get_color($params->get('dropdown_bg_color', ''));
        $dropdown_link_color            =   style::get_color($params->get('dropdown_link_color', ''));
        $dropdown_menu_link_hover_color =   style::get_color($params->get('dropdown_menu_link_hover_color', ''));
        $dropdown_menu_hover_bg_color   =   style::get_color($params->get('dropdown_menu_hover_bg_color', ''));
        $dropdown_menu_active_bg_color  =   style::get_color($params->get('dropdown_menu_active_bg_color', ''));
        $dropdown_menu_active_link_color=   style::get_color($params->get('dropdown_menu_active_link_color', ''));

        $root->add_css('--mf-dropdown-bg-color', $dropdown_bg_color['light']);
        $root_dark->add_css('--mf-dropdown-bg-color', $dropdown_bg_color['dark']);

        $root->add_css('--mf-dropdown-link-color', $dropdown_link_color['light']);
        $root_dark->add_css('--mf-dropdown-link-color', $dropdown_link_color['dark']);

        $root->add_css('--mf-dropdown-menu-link-hover-color', $dropdown_menu_link_hover_color['light']);
        $root_dark->add_css('--mf-dropdown-menu-link-hover-color', $dropdown_menu_link_hover_color['dark']);

        $root->add_css('--mf-dropdown-menu-hover-bg-color', $dropdown_menu_hover_bg_color['light']);
        $root_dark->add_css('--mf-dropdown-menu-hover-bg-color', $dropdown_menu_hover_bg_color['dark']);

        $root->add_css('--mf-dropdown-menu-active-link-color', $dropdown_menu_active_link_color['light']);
        $root_dark->add_css('--mf-dropdown-menu-active-link-color', $dropdown_menu_active_link_color['dark']);

        $root->add_css('--mf-dropdown-menu-active-bg-color', $dropdown_menu_active_bg_color['light']);
        $root_dark->add_css('--mf-dropdown-menu-active-bg-color', $dropdown_menu_active_bg_color['dark']);

        // Sticky Menu
        $stick_header_mobile_menu_icon_color = style::get_color($params->get('stick_header_mobile_menu_icon_color', ''));
        $root->add_css('--mf-stick-header-mobile-menu-icon-color', $stick_header_mobile_menu_icon_color['light']);
        $root_dark->add_css('--mf-stick-header-mobile-menu-icon-color', $stick_header_mobile_menu_icon_color['dark']);

        // Course Color
        $course_index_bg_color = style::get_color($params->get('course_index_bg_color', ''));
        $course_index_link_color = style::get_color($params->get('course_index_link_color', ''));
        $course_index_link_bg_color = style::get_color($params->get('course_index_link_bg_color', ''));
        $course_index_link_hover_color = style::get_color($params->get('course_index_link_hover_color', ''));
        $course_index_link_bg_hover_color = style::get_color($params->get('course_index_link_bg_hover_color', ''));
        $course_index_button_color = style::get_color($params->get('course_index_button_color', ''));
        $course_index_button_bg_color = style::get_color($params->get('course_index_button_bg_color', ''));
        $course_index_button_hover_color = style::get_color($params->get('course_index_button_hover_color', ''));
        $course_index_button_hover_bg_color = style::get_color($params->get('course_index_button_hover_bg_color', ''));
        $course_index_link_active_color = style::get_color($params->get('course_index_link_active_color', ''));
        $course_index_link_bg_active_color = style::get_color($params->get('course_index_link_bg_active_color', ''));

        $root->add_css('--mf-course-index-bg-color', $course_index_bg_color['light']);
        $root->add_css('--mf-course-index-link-color', $course_index_link_color['light']);
        $root->add_css('--mf-course-index-link-bg-color', $course_index_link_bg_color['light']);
        $root->add_css('--mf-course-index-link-hover-color', $course_index_link_hover_color['light']);
        $root->add_css('--mf-course-index-link-bg-hover-color', $course_index_link_bg_hover_color['light']);
        $root->add_css('--mf-course-index-button-color', $course_index_button_color['light']);
        $root->add_css('--mf-course-index-button-bg-color', $course_index_button_bg_color['light']);
        $root->add_css('--mf-course-index-button-hover-color', $course_index_button_hover_color['light']);
        $root->add_css('--mf-course-index-button-hover-bg-color', $course_index_button_hover_bg_color['light']);
        $root->add_css('--mf-course-index-link-active-color', $course_index_link_active_color['light']);
        $root->add_css('--mf-course-index-link-bg-active-color', $course_index_link_bg_active_color['light']);

        $root_dark->add_css('--mf-course-index-bg-color', $course_index_bg_color['dark']);
        $root_dark->add_css('--mf-course-index-link-color', $course_index_link_color['dark']);
        $root_dark->add_css('--mf-course-index-link-bg-color', $course_index_link_bg_color['dark']);
        $root_dark->add_css('--mf-course-index-link-hover-color', $course_index_link_hover_color['dark']);
        $root_dark->add_css('--mf-course-index-link-bg-hover-color', $course_index_link_bg_hover_color['dark']);
        $root_dark->add_css('--mf-course-index-button-color', $course_index_button_color['dark']);
        $root_dark->add_css('--mf-course-index-button-bg-color', $course_index_button_bg_color['dark']);
        $root_dark->add_css('--mf-course-index-button-hover-color', $course_index_button_hover_color['dark']);
        $root_dark->add_css('--mf-course-index-button-hover-bg-color', $course_index_button_hover_bg_color['dark']);
        $root_dark->add_css('--mf-course-index-link-active-color', $course_index_link_active_color['dark']);
        $root_dark->add_css('--mf-course-index-link-bg-active-color', $course_index_link_bg_active_color['dark']);

        // Offcanvas Menu
        $offcanvas_background_color = style::get_color($params->get('offcanvas_backgroundcolor', ''));
        $offcanvas_link_color = style::get_color($params->get('offcanvas_link_color', ''));
        $offcanvas_menu_text_color = style::get_color($params->get('offcanvas_text_color', ''));
        $offcanvas_link_hover_color = style::get_color($params->get('offcanvas_link_hover_color', ''));
        $offcanvas_active_link_color = style::get_color($params->get('offcanvas_active_link_color', ''));
        $offcanvas_icon_color = style::get_color($params->get('offcanvas_icon_color', ''));
        $offcanvas_heading_color = style::get_color($params->get('offcanvas_heading_color', ''));

        $root->add_css('--mf-offcanvas-text-color', $offcanvas_menu_text_color['light']);
        $root->child('.drawer.drawer-right')->add_css('--bs-body-color', $offcanvas_menu_text_color['light']);
        $root->add_css('--mf-offcanvas-backgroundcolor', $offcanvas_background_color['light']);
        $root->add_css('--mf-offcanvas-link-color', $offcanvas_link_color['light']);
        $root->add_css('--mf-offcanvas-link-hover-color', $offcanvas_link_hover_color['light']);
        $root->add_css('--mf-offcanvas-active-link-color', $offcanvas_active_link_color['light']);
        $root->add_css('--mf-offcanvas-heading-color', $offcanvas_heading_color['light']);

        $root_dark->add_css('--mf-offcanvas-text-color', $offcanvas_menu_text_color['dark']);
        $root_dark->child('.drawer.drawer-right')->add_css('--bs-body-color', $offcanvas_menu_text_color['dark']);
        $root_dark->add_css('--mf-offcanvas-backgroundcolor', $offcanvas_background_color['dark']);
        $root_dark->add_css('--mf-offcanvas-link-color', $offcanvas_link_color['dark']);
        $root_dark->add_css('--mf-offcanvas-link-hover-color', $offcanvas_link_hover_color['dark']);
        $root_dark->add_css('--mf-offcanvas-active-link-color', $offcanvas_active_link_color['dark']);
        $root_dark->add_css('--mf-offcanvas-heading-color', $offcanvas_heading_color['dark']);

        $root->add_css('--mf-offcanvas-toggle-color', $offcanvas_icon_color['light']);
        $root_dark->add_css('--mf-offcanvas-toggle-color', $offcanvas_icon_color['dark']);

        // Mobile Menu
        $mobilemenu_background_color = style::get_color($params->get('mobilemenu_backgroundcolor', ''));
        $mobilemenu_link_color = style::get_color($params->get('mobilemenu_menu_link_color', ''));
        $mobilemenu_menu_text_color = style::get_color($params->get('mobilemenu_menu_text_color', ''));
        $mobilemenu_hover_background_color = style::get_color($params->get('mobilemenu_hover_background_color', ''));
        $mobilemenu_active_link_color = style::get_color($params->get('mobilemenu_menu_active_link_color', ''));
        $mobilemenu_active_background_color = style::get_color($params->get('mobilemenu_menu_active_bg_color', ''));
        $mobilemenu_menu_icon_color = style::get_color($params->get('mobilemenu_menu_icon_color', ''));
        $mobilemenu_menu_active_icon_color = style::get_color($params->get('mobilemenu_menu_active_icon_color', ''));

        $root->add_css('--mf-mobilemenu-backgroundcolor', $mobilemenu_background_color['light']);
        $root->add_css('--mf-mobilemenu-menu-text-color', $mobilemenu_menu_text_color['light']);
        $root->add_css('--mf-mobilemenu-menu-link-color', $mobilemenu_link_color['light']);
        $root->add_css('--mf-mobilemenu-hover-background-color', $mobilemenu_hover_background_color['light']);
        $root->add_css('--mf-mobilemenu-menu-active-link-color', $mobilemenu_active_link_color['light']);
        $root->add_css('--mf-mobilemenu-menu-active-bg-color', $mobilemenu_active_background_color['light']);

        $root_dark->add_css('--mf-mobilemenu-backgroundcolor', $mobilemenu_background_color['dark']);
        $root_dark->add_css('--mf-mobilemenu-menu-text-color', $mobilemenu_menu_text_color['dark']);
        $root_dark->add_css('--mf-mobilemenu-menu-link-color', $mobilemenu_link_color['dark']);
        $root_dark->add_css('--mf-mobilemenu-hover-background-color', $mobilemenu_hover_background_color['dark']);
        $root_dark->add_css('--mf-mobilemenu-menu-active-link-color', $mobilemenu_active_link_color['dark']);
        $root_dark->add_css('--mf-mobilemenu-menu-active-bg-color', $mobilemenu_active_background_color['dark']);

        $root->add_css('--mf-mobilemenu-menu-icon-color', $mobilemenu_menu_icon_color['light']);
        $root_dark->add_css('--mf-mobilemenu-menu-icon-color', $mobilemenu_menu_icon_color['dark']);

        $root->add_css('--mf-mobilemenu-menu-active-icon-color', $mobilemenu_menu_active_icon_color['light']);
        $root_dark->add_css('--mf-mobilemenu-menu-active-icon-color', $mobilemenu_menu_active_icon_color['dark']);

        // Contact Icon
        $contact_icon_color     =   style::get_color($params->get('icon_color', ''));
        $root->add_css('--mf-contact-info-icon-color', $contact_icon_color['light']);
        $root_dark->add_css('--mf-contact-info-icon-color', $contact_icon_color['dark']);

        $root->render();
        $root_dark->render();

        // Theme kit: a colour that the site has chosen counts more than the styles of the theme.
        $palette = \local_moon\kit\palette::of(framework::get_theme()->name);
        foreach ($palette ? $palette->changed_colours() : [] as [$selector, $property, $value]) {
            $chosen = new style($selector, '', true);
            $chosen->add_css($property, $value);
            $chosen->render();
        }
    }

    public static function back_to_top() : bool {
        $params = self::get_colour_params();
        $enable_backtotop = $params->get('backtotop', 1);
        if (!$enable_backtotop) {
            return false;
        }

        $backtotop_icon_size    = $params->get('backtotop_icon_size', 20);
        $backtotop_icon_padding = $params->get('backtotop_icon_padding', 10);
        $backtotop_icon_color   = style::get_color($params->get('backtotop_icon_color', ''));
        $backtotop_icon_bgcolor = style::get_color($params->get('backtotop_icon_bgcolor', ''));
        $backtotop_icon_style   = $params->get('backtotop_icon_style', 'circle');

        $a_style        =   new style('#moon-backtotop', '', true);
        $a_style_dark   =   new style('#moon-backtotop', 'dark', true);
        $i_style        =   new style('#moon-backtotop > i', '', true);
        $i_style_dark   =   new style('#moon-backtotop > i', 'dark', true);
        $i_style->add_responsive_css('font-size', $backtotop_icon_size , 'px');
        $i_style->add_css('color', $backtotop_icon_color['light']);
        $i_style_dark->add_css('color', $backtotop_icon_color['dark']);

        if ($backtotop_icon_style == 'rounded') {
            $border_radius          = ($backtotop_icon_padding * 2 + $backtotop_icon_size) * 0.1;
            $a_style->add_css('border-radius', round($border_radius) . 'px !important');
        }

        $i_style->add_responsive_css('width', $backtotop_icon_size , 'px');
        $i_style->add_responsive_css('height', $backtotop_icon_size , 'px');
        $i_style->add_responsive_css('line-height', $backtotop_icon_size , 'px');
        $i_style->add_css('text-align', 'center');

        $a_style->add_css('background', $backtotop_icon_bgcolor['light']);
        $a_style_dark->add_css('background', $backtotop_icon_bgcolor['dark']);
        $a_style->add_responsive_css('padding', $backtotop_icon_padding , 'px');
        $border = json_decode($params->get('backtotop_border_style', ''), true);
        if (!empty($border)) {
            $a_style->add_border($border);
        }

        $a_style->render();
        $i_style->render();
        $a_style_dark->render();
        $i_style_dark->render();

        return true;
    }

    public static function favicon(): void
    {
        global $CFG;
        $params = framework::get_theme()->get_params();
        $document = framework::get_document();
        $apple_touch_icon = $params->get('apple_touch_icon', '');
        if (!empty($apple_touch_icon)) {
            try {
                // getimagesize() emits a warning (not an exception) on failure, so suppress it.
                $image_type = @getimagesize($apple_touch_icon);
            } catch (\Throwable $e) {
                $image_type = false;
            }
            if (!empty($image_type['mime'])) {
                $document->add_link($apple_touch_icon, 'apple-touch-icon', ['type' => $image_type['mime'], 'sizes' => 'any']);
            }
        }

        $site_webmanifest = $params->get('site_webmanifest', '');
        if (!empty($site_webmanifest)) {
            if ( (strpos( $site_webmanifest, 'http://' ) !== false) || (strpos( $site_webmanifest, 'https://' ) !== false) ) {
                $site_webmanifest = $params->get('site_webmanifest', '');
            } else {
                $site_webmanifest = self::site_url('/' . ltrim((string) $params->get('site_webmanifest', ''), '/'));
            }
            $document->add_link($site_webmanifest, 'manifest', ['type' => 'application/json', 'crossorigin' => 'use-credentials']);
        }
    }

    public static function page_settings(): void
    {
        $params = framework::get_theme()->get_params();
        $body_padding = $params->get('body_padding', '');
        $style = new style('body');
        if (!empty($body_padding)) {
            style::set_spacing_style($style, $body_padding);
        }
        $style->render();
    }

    public static function color_mode(): void
    {
        global $PAGE;
        $theme = framework::get_theme();
        $color_mode = $theme->get_color_mode();
        if ($color_mode) {
            $params = $theme->get_params();
            $enable_color_mode_transform    =   $params->get('enable_color_mode_transform', 0);
            if ($enable_color_mode_transform) {
                $colormode_transform_type               =   $params->get('colormode_transform_type', 'light_dark');
                $astroid_colormode_transform_offset     =   $params->get('astroid_colormode_transform_offset', 50);
                if ($colormode_transform_type === 'light_dark') {
                    $from   =   'light';
                    $to     =   'dark';
                } else {
                    $from   =   'dark';
                    $to     =   'light';
                }
                $PAGE->requires->js_call_amd(
                    'local_moon/colortransform',
                    'init',
                    [
                        'from' => $from,
                        'to' => $to,
                        'offset' => $astroid_colormode_transform_offset
                    ]
                );
            } else {
                $PAGE->requires->js_call_amd(
                    'local_moon/colormode',
                    'init',
                    [
                        'mode' => $color_mode,
                        'templatehash' => md5($theme->name)
                    ]
                );
            }
        }
    }

    public static function sticky_menu(): void
    {
        $params = framework::get_theme()->get_params();
        $enable_sticky_menu = $params->get('enable_sticky_menu', 1);
        if (!$enable_sticky_menu) {
            return;
        }
        $header_sticky_container_type = $params->get('header_sticky_container_type', '');
        $stickyheader = $params->get('stickyheader', 'sticky');
        $stickyheadertablet  = $params->get('stickyheadertablet', 'static');
        $stickyheadermobile  = $params->get('stickyheadermobile', 'static');

        global $PAGE;
        $PAGE->requires->js_call_amd(
            'local_moon/stickymenu',
            'init',
            [
                'containerParam' => $header_sticky_container_type,
                'stickyheaderParam' => $stickyheader,
                'stickyheadertabletParam' => $stickyheadertablet,
                'stickyheadermobileParam' => $stickyheadermobile
            ]
        );
    }

    public static function preloader(): void
    {
        $params = self::get_colour_params();
        $document = framework::get_document();

        $enable_preloader = $params->get('preloader', 1);
        if (!$enable_preloader) {
            return;
        }

        $preloader_setting = $params->get('preloader_setting', 'animation');
        $preloader_animation = $params->get('preloader_animation', 'circle');
        $preloader_size = $params->get('preloader_size', 40);
        $preloader_color = style::get_color($params->get('preloader_color', ''));
        $preloader_bgcolor = style::get_color($params->get('preloader_bgcolor', ''));
        $preloader_styles='';
        if($preloader_setting == "animation"){
            switch ($preloader_animation) {
                case 'rotating-plane':
                    $preloader_styles .= '.sk-rotating-plane{width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;background-color:' . $preloader_color['light'] . ';margin:0 auto;-webkit-animation:sk-rotatePlane 1.2s infinite ease-in-out;animation:sk-rotatePlane 1.2s infinite ease-in-out}@-webkit-keyframes sk-rotatePlane{0%{-webkit-transform:perspective(120px) rotateX(0) rotateY(0);transform:perspective(120px) rotateX(0) rotateY(0)}50%{-webkit-transform:perspective(120px) rotateX(-180.1deg) rotateY(0);transform:perspective(120px) rotateX(-180.1deg) rotateY(0)}100%{-webkit-transform:perspective(120px) rotateX(-180deg) rotateY(-179.9deg);transform:perspective(120px) rotateX(-180deg) rotateY(-179.9deg)}}@keyframes sk-rotatePlane{0%{-webkit-transform:perspective(120px) rotateX(0) rotateY(0);transform:perspective(120px) rotateX(0) rotateY(0)}50%{-webkit-transform:perspective(120px) rotateX(-180.1deg) rotateY(0);transform:perspective(120px) rotateX(-180.1deg) rotateY(0)}100%{-webkit-transform:perspective(120px) rotateX(-180deg) rotateY(-179.9deg);transform:perspective(120px) rotateX(-180deg) rotateY(-179.9deg)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-rotating-plane{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'double-bounce':
                    $preloader_styles .= '.sk-double-bounce{width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;position:relative;margin:0 auto}.sk-double-bounce .sk-child{width:100%;height:100%;border-radius:50%;background-color:' . $preloader_color['light'] . ';opacity:.6;position:absolute;top:0;left:0;-webkit-animation:sk-doubleBounce 2s infinite ease-in-out;animation:sk-doubleBounce 2s infinite ease-in-out}.sk-double-bounce .sk-double-bounce2{-webkit-animation-delay:-1s;animation-delay:-1s}@-webkit-keyframes sk-doubleBounce{0%,100%{-webkit-transform:scale(0);transform:scale(0)}50%{-webkit-transform:scale(1);transform:scale(1)}}@keyframes sk-doubleBounce{0%,100%{-webkit-transform:scale(0);transform:scale(0)}50%{-webkit-transform:scale(1);transform:scale(1)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-double-bounce .sk-child{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'wave':
                    $preloader_styles .= '.sk-wave{margin:0 auto;width:50px;height:' . $preloader_size . 'px;text-align:center;font-size:10px}.sk-wave .sk-rect{background-color:' . $preloader_color['light'] . ';height:100%;width:6px;display:inline-block;-webkit-animation:sk-waveStretchDelay 1.2s infinite ease-in-out;animation:sk-waveStretchDelay 1.2s infinite ease-in-out}.sk-wave .sk-rect1{-webkit-animation-delay:-1.2s;animation-delay:-1.2s}.sk-wave .sk-rect2{-webkit-animation-delay:-1.1s;animation-delay:-1.1s}.sk-wave .sk-rect3{-webkit-animation-delay:-1s;animation-delay:-1s}.sk-wave .sk-rect4{-webkit-animation-delay:-.9s;animation-delay:-.9s}.sk-wave .sk-rect5{-webkit-animation-delay:-.8s;animation-delay:-.8s}@-webkit-keyframes sk-waveStretchDelay{0%,100%,40%{-webkit-transform:scaleY(.4);transform:scaleY(.4)}20%{-webkit-transform:scaleY(1);transform:scaleY(1)}}@keyframes sk-waveStretchDelay{0%,100%,40%{-webkit-transform:scaleY(.4);transform:scaleY(.4)}20%{-webkit-transform:scaleY(1);transform:scaleY(1)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-wave .sk-rect{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'wandering-cubes':
                    $preloader_styles .= '.sk-wandering-cubes{margin:0 auto;width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;position:relative}.sk-wandering-cubes .sk-cube{background-color:' . $preloader_color['light'] . ';width:10px;height:10px;position:absolute;top:0;left:0;-webkit-animation:sk-wanderingCube 1.8s ease-in-out -1.8s infinite both;animation:sk-wanderingCube 1.8s ease-in-out -1.8s infinite both}.sk-wandering-cubes .sk-cube2{-webkit-animation-delay:-.9s;animation-delay:-.9s}@-webkit-keyframes sk-wanderingCube{0%{-webkit-transform:rotate(0);transform:rotate(0)}25%{-webkit-transform:translateX(30px) rotate(-90deg) scale(.5);transform:translateX(30px) rotate(-90deg) scale(.5)}50%{-webkit-transform:translateX(30px) translateY(30px) rotate(-179deg);transform:translateX(30px) translateY(30px) rotate(-179deg)}50.1%{-webkit-transform:translateX(30px) translateY(30px) rotate(-180deg);transform:translateX(30px) translateY(30px) rotate(-180deg)}75%{-webkit-transform:translateX(0) translateY(30px) rotate(-270deg) scale(.5);transform:translateX(0) translateY(30px) rotate(-270deg) scale(.5)}100%{-webkit-transform:rotate(-360deg);transform:rotate(-360deg)}}@keyframes sk-wanderingCube{0%{-webkit-transform:rotate(0);transform:rotate(0)}25%{-webkit-transform:translateX(30px) rotate(-90deg) scale(.5);transform:translateX(30px) rotate(-90deg) scale(.5)}50%{-webkit-transform:translateX(30px) translateY(30px) rotate(-179deg);transform:translateX(30px) translateY(30px) rotate(-179deg)}50.1%{-webkit-transform:translateX(30px) translateY(30px) rotate(-180deg);transform:translateX(30px) translateY(30px) rotate(-180deg)}75%{-webkit-transform:translateX(0) translateY(30px) rotate(-270deg) scale(.5);transform:translateX(0) translateY(30px) rotate(-270deg) scale(.5)}100%{-webkit-transform:rotate(-360deg);transform:rotate(-360deg)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-wandering-cubes .sk-cube{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'pulse':
                    $preloader_styles .= '.sk-spinner-pulse{width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;margin:0 auto;background-color:' . $preloader_color['light'] . ';border-radius:100%;-webkit-animation:sk-pulseScaleOut 1s infinite ease-in-out;animation:sk-pulseScaleOut 1s infinite ease-in-out}@-webkit-keyframes sk-pulseScaleOut{0%{-webkit-transform:scale(0);transform:scale(0)}100%{-webkit-transform:scale(1);transform:scale(1);opacity:0}}@keyframes sk-pulseScaleOut{0%{-webkit-transform:scale(0);transform:scale(0)}100%{-webkit-transform:scale(1);transform:scale(1);opacity:0}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-spinner-pulse{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'chasing-dots':
                    $preloader_styles .= '.sk-chasing-dots{margin:0 auto;width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;position:relative;text-align:center;-webkit-animation:sk-chasingDotsRotate 2s infinite linear;animation:sk-chasingDotsRotate 2s infinite linear}.sk-chasing-dots .sk-child{width:60%;height:60%;display:inline-block;position:absolute;top:0;background-color:' . $preloader_color['light'] . ';border-radius:100%;-webkit-animation:sk-chasingDotsBounce 2s infinite ease-in-out;animation:sk-chasingDotsBounce 2s infinite ease-in-out}.sk-chasing-dots .sk-dot2{top:auto;bottom:0;-webkit-animation-delay:-1s;animation-delay:-1s}@-webkit-keyframes sk-chasingDotsRotate{100%{-webkit-transform:rotate(360deg);transform:rotate(360deg)}}@keyframes sk-chasingDotsRotate{100%{-webkit-transform:rotate(360deg);transform:rotate(360deg)}}@-webkit-keyframes sk-chasingDotsBounce{0%,100%{-webkit-transform:scale(0);transform:scale(0)}50%{-webkit-transform:scale(1);transform:scale(1)}}@keyframes sk-chasingDotsBounce{0%,100%{-webkit-transform:scale(0);transform:scale(0)}50%{-webkit-transform:scale(1);transform:scale(1)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-chasing-dots .sk-child{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'three-bounce':
                    $preloader_styles .= '.sk-three-bounce{margin:0 auto;width:80px;text-align:center}.sk-three-bounce .sk-child{width:20px;height:20px;background-color:' . $preloader_color['light'] . ';border-radius:100%;display:inline-block;-webkit-animation:sk-three-bounce 1.4s ease-in-out 0s infinite both;animation:sk-three-bounce 1.4s ease-in-out 0s infinite both}.sk-three-bounce .sk-bounce1{-webkit-animation-delay:-.32s;animation-delay:-.32s}.sk-three-bounce .sk-bounce2{-webkit-animation-delay:-.16s;animation-delay:-.16s}@-webkit-keyframes sk-three-bounce{0%,100%,80%{-webkit-transform:scale(0);transform:scale(0)}40%{-webkit-transform:scale(1);transform:scale(1)}}@keyframes sk-three-bounce{0%,100%,80%{-webkit-transform:scale(0);transform:scale(0)}40%{-webkit-transform:scale(1);transform:scale(1)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-three-bounce .sk-child{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'circle':
                    $preloader_styles .= '.sk-circle{margin:0 auto;width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;position:relative}.sk-circle .sk-child{width:100%;height:100%;position:absolute;left:0;top:0}.sk-circle .sk-child:before{content:"";display:block;margin:0 auto;width:15%;height:15%;background-color:' . $preloader_color['light'] . ';border-radius:100%;-webkit-animation:sk-circleBounceDelay 1.2s infinite ease-in-out both;animation:sk-circleBounceDelay 1.2s infinite ease-in-out both}.sk-circle .sk-circle2{-webkit-transform:rotate(30deg);-ms-transform:rotate(30deg);transform:rotate(30deg)}.sk-circle .sk-circle3{-webkit-transform:rotate(60deg);-ms-transform:rotate(60deg);transform:rotate(60deg)}.sk-circle .sk-circle4{-webkit-transform:rotate(90deg);-ms-transform:rotate(90deg);transform:rotate(90deg)}.sk-circle .sk-circle5{-webkit-transform:rotate(120deg);-ms-transform:rotate(120deg);transform:rotate(120deg)}.sk-circle .sk-circle6{-webkit-transform:rotate(150deg);-ms-transform:rotate(150deg);transform:rotate(150deg)}.sk-circle .sk-circle7{-webkit-transform:rotate(180deg);-ms-transform:rotate(180deg);transform:rotate(180deg)}.sk-circle .sk-circle8{-webkit-transform:rotate(210deg);-ms-transform:rotate(210deg);transform:rotate(210deg)}.sk-circle .sk-circle9{-webkit-transform:rotate(240deg);-ms-transform:rotate(240deg);transform:rotate(240deg)}.sk-circle .sk-circle10{-webkit-transform:rotate(270deg);-ms-transform:rotate(270deg);transform:rotate(270deg)}.sk-circle .sk-circle11{-webkit-transform:rotate(300deg);-ms-transform:rotate(300deg);transform:rotate(300deg)}.sk-circle .sk-circle12{-webkit-transform:rotate(330deg);-ms-transform:rotate(330deg);transform:rotate(330deg)}.sk-circle .sk-circle2:before{-webkit-animation-delay:-1.1s;animation-delay:-1.1s}.sk-circle .sk-circle3:before{-webkit-animation-delay:-1s;animation-delay:-1s}.sk-circle .sk-circle4:before{-webkit-animation-delay:-.9s;animation-delay:-.9s}.sk-circle .sk-circle5:before{-webkit-animation-delay:-.8s;animation-delay:-.8s}.sk-circle .sk-circle6:before{-webkit-animation-delay:-.7s;animation-delay:-.7s}.sk-circle .sk-circle7:before{-webkit-animation-delay:-.6s;animation-delay:-.6s}.sk-circle .sk-circle8:before{-webkit-animation-delay:-.5s;animation-delay:-.5s}.sk-circle .sk-circle9:before{-webkit-animation-delay:-.4s;animation-delay:-.4s}.sk-circle .sk-circle10:before{-webkit-animation-delay:-.3s;animation-delay:-.3s}.sk-circle .sk-circle11:before{-webkit-animation-delay:-.2s;animation-delay:-.2s}.sk-circle .sk-circle12:before{-webkit-animation-delay:-.1s;animation-delay:-.1s}@-webkit-keyframes sk-circleBounceDelay{0%,100%,80%{-webkit-transform:scale(0);transform:scale(0)}40%{-webkit-transform:scale(1);transform:scale(1)}}@keyframes sk-circleBounceDelay{0%,100%,80%{-webkit-transform:scale(0);transform:scale(0)}40%{-webkit-transform:scale(1);transform:scale(1)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-circle .sk-child:before{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'cube-grid':
                    $preloader_styles .= '.sk-cube-grid{width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;margin:0 auto}.sk-cube-grid .sk-cube{width:33.33%;height:33.33%;background-color:' . $preloader_color['light'] . ';float:left;-webkit-animation:sk-cubeGridScaleDelay 1.3s infinite ease-in-out;animation:sk-cubeGridScaleDelay 1.3s infinite ease-in-out}.sk-cube-grid .sk-cube1{-webkit-animation-delay:.2s;animation-delay:.2s}.sk-cube-grid .sk-cube2{-webkit-animation-delay:.3s;animation-delay:.3s}.sk-cube-grid .sk-cube3{-webkit-animation-delay:.4s;animation-delay:.4s}.sk-cube-grid .sk-cube4{-webkit-animation-delay:.1s;animation-delay:.1s}.sk-cube-grid .sk-cube5{-webkit-animation-delay:.2s;animation-delay:.2s}.sk-cube-grid .sk-cube6{-webkit-animation-delay:.3s;animation-delay:.3s}.sk-cube-grid .sk-cube7{-webkit-animation-delay:0ms;animation-delay:0ms}.sk-cube-grid .sk-cube8{-webkit-animation-delay:.1s;animation-delay:.1s}.sk-cube-grid .sk-cube9{-webkit-animation-delay:.2s;animation-delay:.2s}@-webkit-keyframes sk-cubeGridScaleDelay{0%,100%,70%{-webkit-transform:scale3D(1,1,1);transform:scale3D(1,1,1)}35%{-webkit-transform:scale3D(0,0,1);transform:scale3D(0,0,1)}}@keyframes sk-cubeGridScaleDelay{0%,100%,70%{-webkit-transform:scale3D(1,1,1);transform:scale3D(1,1,1)}35%{-webkit-transform:scale3D(0,0,1);transform:scale3D(0,0,1)}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-cube-grid .sk-cube{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'fading-circle':
                    $preloader_styles .= '.sk-fading-circle{margin:0 auto;width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;position:relative}.sk-fading-circle .sk-circle{width:100%;height:100%;position:absolute;left:0;top:0}.sk-fading-circle .sk-circle:before{content:"";display:block;margin:0 auto;width:15%;height:15%;background-color:' . $preloader_color['light'] . ';border-radius:100%;-webkit-animation:sk-circleFadeDelay 1.2s infinite ease-in-out both;animation:sk-circleFadeDelay 1.2s infinite ease-in-out both}.sk-fading-circle .sk-circle2{-webkit-transform:rotate(30deg);-ms-transform:rotate(30deg);transform:rotate(30deg)}.sk-fading-circle .sk-circle3{-webkit-transform:rotate(60deg);-ms-transform:rotate(60deg);transform:rotate(60deg)}.sk-fading-circle .sk-circle4{-webkit-transform:rotate(90deg);-ms-transform:rotate(90deg);transform:rotate(90deg)}.sk-fading-circle .sk-circle5{-webkit-transform:rotate(120deg);-ms-transform:rotate(120deg);transform:rotate(120deg)}.sk-fading-circle .sk-circle6{-webkit-transform:rotate(150deg);-ms-transform:rotate(150deg);transform:rotate(150deg)}.sk-fading-circle .sk-circle7{-webkit-transform:rotate(180deg);-ms-transform:rotate(180deg);transform:rotate(180deg)}.sk-fading-circle .sk-circle8{-webkit-transform:rotate(210deg);-ms-transform:rotate(210deg);transform:rotate(210deg)}.sk-fading-circle .sk-circle9{-webkit-transform:rotate(240deg);-ms-transform:rotate(240deg);transform:rotate(240deg)}.sk-fading-circle .sk-circle10{-webkit-transform:rotate(270deg);-ms-transform:rotate(270deg);transform:rotate(270deg)}.sk-fading-circle .sk-circle11{-webkit-transform:rotate(300deg);-ms-transform:rotate(300deg);transform:rotate(300deg)}.sk-fading-circle .sk-circle12{-webkit-transform:rotate(330deg);-ms-transform:rotate(330deg);transform:rotate(330deg)}.sk-fading-circle .sk-circle2:before{-webkit-animation-delay:-1.1s;animation-delay:-1.1s}.sk-fading-circle .sk-circle3:before{-webkit-animation-delay:-1s;animation-delay:-1s}.sk-fading-circle .sk-circle4:before{-webkit-animation-delay:-.9s;animation-delay:-.9s}.sk-fading-circle .sk-circle5:before{-webkit-animation-delay:-.8s;animation-delay:-.8s}.sk-fading-circle .sk-circle6:before{-webkit-animation-delay:-.7s;animation-delay:-.7s}.sk-fading-circle .sk-circle7:before{-webkit-animation-delay:-.6s;animation-delay:-.6s}.sk-fading-circle .sk-circle8:before{-webkit-animation-delay:-.5s;animation-delay:-.5s}.sk-fading-circle .sk-circle9:before{-webkit-animation-delay:-.4s;animation-delay:-.4s}.sk-fading-circle .sk-circle10:before{-webkit-animation-delay:-.3s;animation-delay:-.3s}.sk-fading-circle .sk-circle11:before{-webkit-animation-delay:-.2s;animation-delay:-.2s}.sk-fading-circle .sk-circle12:before{-webkit-animation-delay:-.1s;animation-delay:-.1s}@-webkit-keyframes sk-circleFadeDelay{0%,100%,39%{opacity:0}40%{opacity:1}}@keyframes sk-circleFadeDelay{0%,100%,39%{opacity:0}40%{opacity:1}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-fading-circle .sk-circle:before{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'folding-cube':
                    $preloader_styles .= '.sk-folding-cube{margin:0 auto;width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;position:relative;-webkit-transform:rotateZ(45deg);transform:rotateZ(45deg)}.sk-folding-cube .sk-cube{float:left;width:50%;height:50%;position:relative;-webkit-transform:scale(1.1);-ms-transform:scale(1.1);transform:scale(1.1)}.sk-folding-cube .sk-cube:before{content:"";position:absolute;top:0;left:0;width:100%;height:100%;background-color:' . $preloader_color['light'] . ';-webkit-animation:sk-foldCubeAngle 2.4s infinite linear both;animation:sk-foldCubeAngle 2.4s infinite linear both;-webkit-transform-origin:100% 100%;-ms-transform-origin:100% 100%;transform-origin:100% 100%}.sk-folding-cube .sk-cube2{-webkit-transform:scale(1.1) rotateZ(90deg);transform:scale(1.1) rotateZ(90deg)}.sk-folding-cube .sk-cube3{-webkit-transform:scale(1.1) rotateZ(180deg);transform:scale(1.1) rotateZ(180deg)}.sk-folding-cube .sk-cube4{-webkit-transform:scale(1.1) rotateZ(270deg);transform:scale(1.1) rotateZ(270deg)}.sk-folding-cube .sk-cube2:before{-webkit-animation-delay:.3s;animation-delay:.3s}.sk-folding-cube .sk-cube3:before{-webkit-animation-delay:.6s;animation-delay:.6s}.sk-folding-cube .sk-cube4:before{-webkit-animation-delay:.9s;animation-delay:.9s}@-webkit-keyframes sk-foldCubeAngle{0%,10%{-webkit-transform:perspective(140px) rotateX(-180deg);transform:perspective(140px) rotateX(-180deg);opacity:0}25%,75%{-webkit-transform:perspective(140px) rotateX(0);transform:perspective(140px) rotateX(0);opacity:1}100%,90%{-webkit-transform:perspective(140px) rotateY(180deg);transform:perspective(140px) rotateY(180deg);opacity:0}}@keyframes sk-foldCubeAngle{0%,10%{-webkit-transform:perspective(140px) rotateX(-180deg);transform:perspective(140px) rotateX(-180deg);opacity:0}25%,75%{-webkit-transform:perspective(140px) rotateX(0);transform:perspective(140px) rotateX(0);opacity:1}100%,90%{-webkit-transform:perspective(140px) rotateY(180deg);transform:perspective(140px) rotateY(180deg);opacity:0}}';
                    $preloader_styles .= '[data-bs-theme=dark] .sk-folding-cube .sk-cube:before{background-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'bouncing-loader':
                    $preloader_styles .= '.bouncing-loader{display:flex;justify-content:center;margin: 0 auto;}.bouncing-loader>div{width:' . $preloader_size . 'px;height:' . $preloader_size . 'px;margin:1rem 0.2rem 0;background:' . $preloader_color['light'] . ';border-radius:50%;animation:bouncing-loader 0.6s infinite alternate;}.bouncing-loader>div:nth-child(2){animation-delay:0.2s;}.bouncing-loader>div:nth-child(3){animation-delay:0.4s;}@keyframes bouncing-loader{to{opacity:0.1;transform:translate3d(0, -1rem, 0);}}';
                    $preloader_styles .= '[data-bs-theme=dark] .bouncing-loader>div{background:' . $preloader_color['dark'] . ';}';
                    break;
                case 'donut':
                    $preloader_styles .= '@keyframes donut-spin{ 0% { transform:rotate(0deg); } 100% { transform:rotate(360deg); } } .donut {display:inline-block;border:4px solid rgba(0, 0, 0, 0.1);border-left-color:' . $preloader_color['light'] . ';border-radius:50%;margin:0 auto;width: ' . $preloader_size . 'px;height: ' . $preloader_size . 'px;animation:donut-spin 1.2s linear infinite;}';
                    $preloader_styles .= '[data-bs-theme=dark] .donut {border-left-color:' . $preloader_color['dark'] . ';}';
                    break;
                case 'triple-spinner':
                    $preloader_styles .= '.triple-spinner {display: block;position: relative;width: ' . $preloader_size . 'px;height: ' . $preloader_size . 'px;border-radius: 50%;border: 2px solid transparent;border-top: 2px solid ' . $preloader_color['light'] . ';border-left: 2px solid ' . $preloader_color['light'] . ';-webkit-animation: preload-spin 2s linear infinite;animation: preload-spin 2s linear infinite;}.triple-spinner::before, .triple-spinner::after {content: "";position: absolute;border-radius: 50%;border: 2px solid transparent;}.triple-spinner::before {opacity: 0.85;top: 8%;left: 8%;right: 8%;bottom: 8%;border-top-color: ' . $preloader_color['light'] . ';border-left-color: ' . $preloader_color['light'] . ';-webkit-animation: preload-spin 3s linear infinite;animation: preload-spin 3.5s linear infinite;}.triple-spinner::after {opacity: 0.7;top: 18%;left: 18%;right: 18%;bottom: 18%;border-top-color: ' . $preloader_color['light'] . ';border-left-color: ' . $preloader_color['light'] . ';-webkit-animation: preload-spin 1.5s linear infinite;animation: preload-spin 1.75s linear infinite;}@-webkit-keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}@keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}';
                    $preloader_styles .= '[data-bs-theme=dark] .triple-spinner {border-top: 2px solid ' . $preloader_color['dark'] . ';border-left: 2px solid ' . $preloader_color['dark'] . ';}[data-bs-theme=dark] .triple-spinner::before {border-top-color: ' . $preloader_color['dark'] . ';border-left-color: ' . $preloader_color['dark'] . ';}[data-bs-theme=dark] .triple-spinner::after {border-top-color: ' . $preloader_color['dark'] . ';border-left-color: ' . $preloader_color['dark'] . ';}';
                    break;
                case 'cm-spinner':
                    $preloader_styles .= '.cm-spinner {height: ' . $preloader_size . 'px;width: ' . $preloader_size . 'px;border: 2px solid transparent;border-radius: 50%;border-top: 2px solid ' . $preloader_color['light'] . ';-webkit-animation: preload-spin 4s linear infinite;animation: preload-spin 4s linear infinite;position: relative;}.cm-spinner::before, .cm-spinner::after {content: "";position: absolute;top: 10%;bottom: 10%;left: 10%;right: 10%;border-radius: 50%;border: 2px solid transparent;}.cm-spinner::before {opacity: 0.8;border-top-color: ' . $preloader_color['light'] . ';-webkit-animation: 3s preload-spin linear infinite;animation: 3s preload-spin linear infinite;}.cm-spinner::after {opacity: 0.9;border-top-color: ' . $preloader_color['light'] . ';-webkit-animation: preload-spin 1.5s linear infinite;animation: preload-spin 1.5s linear infinite;}@-webkit-keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}@keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}';
                    $preloader_styles .= '[data-bs-theme=dark] .cm-spinner {border-top: 2px solid ' . $preloader_color['dark'] . ';}[data-bs-theme=dark] .cm-spinner::before {border-top-color: ' . $preloader_color['dark'] . ';}[data-bs-theme=dark] .cm-spinner::after {border-top-color: ' . $preloader_color['dark'] . ';}';
                    break;
                case 'hm-spinner':
                    $preloader_styles .= '.hm-spinner{height: ' . $preloader_size . 'px;width: ' . $preloader_size . 'px;border: 2px solid transparent;border-top-color: ' . $preloader_color['light'] . ';border-bottom-color: ' . $preloader_color['light'] . ';border-radius: 50%;position: relative;-webkit-animation: preload-spin 3s linear infinite;animation: preload-spin 3s linear infinite;}.hm-spinner::before{opacity: 0.7;content: "";position: absolute;top: 15%;right: 15%;bottom: 15%;left: 15%;border: 2px solid transparent;border-top-color: ' . $preloader_color['light'] . ';border-bottom-color: ' . $preloader_color['light'] . ';border-radius: 50%;-webkit-animation: preload-spin 1.5s linear infinite;animation: preload-spin 1.5s linear infinite;}@-webkit-keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}@keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}';
                    $preloader_styles .= '[data-bs-theme=dark] .hm-spinner{border-top-color: ' . $preloader_color['dark'] . ';border-bottom-color: ' . $preloader_color['dark'] . ';}[data-bs-theme=dark] .hm-spinner::before{border-top-color: ' . $preloader_color['dark'] . ';border-bottom-color: ' . $preloader_color['dark'] . ';}';
                    break;
                case 'reverse-spinner':
                    $preloader_styles .= '.reverse-spinner {position: relative;height: ' . $preloader_size . 'px;width: ' . $preloader_size . 'px;border: 2px solid transparent;border-top-color: ' . $preloader_color['light'] . ';border-left-color: ' . $preloader_color['light'] . ';border-radius: 50%;-webkit-animation: preload-spin 1.5s linear infinite;animation: preload-spin 1.5s linear infinite;}.reverse-spinner::before {position: absolute;top: 15%;left: 15%;right: 15%;bottom: 15%;content: "";border: 2px solid transparent;border-top-color: ' . $preloader_color['light'] . ';border-left-color: ' . $preloader_color['light'] . ';border-radius: 50%;-webkit-animation: preload-spin-back 1s linear infinite;animation: preload-spin-back 1s linear infinite;}@-webkit-keyframes preload-spin-back {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(-720deg);transform: rotate(-720deg);}}@keyframes preload-spin-back {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(-720deg);transform: rotate(-720deg);}}@-webkit-keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}@keyframes preload-spin {from {-webkit-transform: rotate(0deg);transform: rotate(0deg);}to {-webkit-transform: rotate(360deg);transform: rotate(360deg);}}';
                    $preloader_styles .= '[data-bs-theme=dark] .reverse-spinner {border-top-color: ' . $preloader_color['dark'] . ';border-left-color: ' . $preloader_color['dark'] . ';}[data-bs-theme=dark] .reverse-spinner::before {border-top-color: ' . $preloader_color['dark'] . ';border-left-color: ' . $preloader_color['dark'] . ';}';
                    break;
            }
        } elseif ($preloader_setting == "image") {
            $preloader_image = $params->get('preloader_image', '');
            $styles = [];
            if (!empty($preloader_image)) {
                $styles[] = 'background-image:url(' . $preloader_image . ')';
                $styles[] = 'background-repeat:' . $params->get('preloader_image_repeat', 'inherit');
                $styles[] = 'background-size:' . $params->get('preloader_image_size', 'inherit');
                $styles[] = 'background-position:' . $params->get('preloader_image_position', 'inherit');
                $styles[] = 'height:'.'100%';
                $styles[] = 'width:'.'100%';
            }
            $preloader_styles .= '.preloader-image{ '.implode(';', $styles).' }';

        } elseif ($preloader_setting == "fontawesome") {
            $preloader_styles .= '.preload_fontawesome{font-size:'.$preloader_size.'px; color: '.$preloader_color['light'].'; display: flex;justify-content: center;margin: 0 auto;}';
            $preloader_styles .= '[data-bs-theme=dark] .preload_fontawesome{color: '.$preloader_color['dark'].';}';
        }
        $preloader_styles    .=  '#moon-preloader{background:' . $preloader_bgcolor['light'] . ';z-index: 99999;}';
        $preloader_styles    .=  '[data-bs-theme=dark] #moon-preloader{background:' . $preloader_bgcolor['dark'] . ';}';
        $document->add_style_declaration($preloader_styles);
    }

    public static function get_rgba_values(string $rgba_string): ?array
    {
        // Match the rgba or rgb pattern
        if (preg_match('/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*([\d.]+))?\)/', $rgba_string, $matches)) {
            return [
                'r' => (int)$matches[1],
                'g' => (int)$matches[2],
                'b' => (int)$matches[3],
                'a' => isset($matches[4]) ? (float)$matches[4] : 1.0, // Default alpha to 1.0 if not provided
            ];
        }

        // Return null if the string is not in the correct format
        return null;
    }

    public static function load_region($region, $classes = [], $tag = 'aside', $fakeblocksonly = false): string
    {
        global $OUTPUT;
        if (empty($region)) {
            return '';
        }
        $addblockbutton = $OUTPUT->addblockbutton($region);
        $blockshtml = $OUTPUT->blocks($region, $classes, $tag, $fakeblocksonly);
        $hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
        $content = framework::get_document()->_position_content($region, 'before');
        if ($hasblocks) {
            $content .= $addblockbutton . $blockshtml;
        }
        $content .= framework::get_document()->_position_content($region, 'after');
        return $content;
    }

    public static function load_params($data): registry
    {
        $params_data   = new registry();
        if (isset($data) && !empty($data)) {
            $params = [];
            foreach ($data as $param) {
                if (is_array($param)) {
                    $params[$param['name']] = $param['value'];
                } elseif (is_object($param)) {
                    $params[$param->name] = $param->value;
                }
            }
            $params_data->load_array($params);
        }
        return $params_data;
    }

    /**
     * @param $filearea
     * @param $theme_name
     * @param $itemid
     * @return bool
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function save_layout_preset($filearea, $theme_name = '', $itemid = 0): bool
    {
        if (empty($theme_name)) {
            $theme_name = framework::get_theme()->name;
        }
        $context = context_system::instance();
        $fs = get_file_storage();

        $files = $fs->get_area_files($context->id, 'theme_'.$theme_name, $filearea, $itemid, 'timemodified DESC', false);
        foreach ($files as $file) {
            if ($file->get_filepath() !== '/') {
                continue;
            }
            if (!$file->is_directory() && str_contains($file->get_mimetype(), 'json')) {
                media::create_from_string($file->get_content(), $file->get_filename(), $filearea, 'presets', 0, 'theme_'.$theme_name);
            }
        }
        return true;
    }

    /**
     * Make site-relative Moodle URLs absolute when Moodle runs in a subfolder.
     *
     * Moon layouts, presets and settings can store addresses such as "/pluginfile.php/1/theme_x/images/0/a.jpg"
     * or "/course/index.php" so that they work on any host. On a site whose wwwroot has a path
     * (https://example.com/moodle) such an address must start with that path. JSON-escaped slashes
     * ("\/pluginfile.php\/...", at any escaping level) are kept as they are.
     *
     * @param string $text JSON or plain text.
     * @return string
     */
    public static function site_urls(string $text): string {
        global $CFG;
        $path = trim((string) parse_url($CFG->wwwroot, PHP_URL_PATH), '/');
        if ($path === '' || $text === '') {
            return $text;
        }
        $roots = 'pluginfile\.php|draftfile\.php|tokenpluginfile\.php|index\.php|help\.php|course|blog|local|admin|calendar|user|login|my|mod|theme'
            . '|tag|message|grade|blocks|enrol|question|badges|search|contentbank|cohort|report|notes|payment|lib|pix';
        // Write the folder with the same slash escaping as the address itself.
        $folder = fn(string $slash): string => $slash . str_replace('/', $slash, $path) . $slash;
        $pattern = '~(?<=["\'(=\s])((?:\\\\)*\\\\?/)(?!' . preg_quote($path, '~') . '(?:\\\\)*\\\\?/)(?=(?:' . $roots . ')\b)~';
        $text = preg_replace_callback($pattern, fn(array $m): string => $folder($m[1]), $text) ?? $text;
        // The front page is a single slash, which can be anything but an address: only in an option or attribute for addresses.
        $names = '[a-z0-9_]*(?:link|url|href)[a-z0-9_]*';
        $pattern = '~((?:\\\\*"name\\\\*"\s*:\s*\\\\*"' . $names . '\\\\*"\s*,\s*\\\\*"value|"' . $names . ')\\\\*"\s*:\s*\\\\*"|\bhref=\\\\*["\'])'
            . '((?:\\\\)*\\\\?/)(?=\\\\*["\'#?])~i';
        return preg_replace_callback($pattern, fn(array $m): string => $m[1] . $folder($m[2]), $text) ?? $text;
    }

    /**
     * Full address of a site-relative address ("/course/index.php"); any other value comes back as it is.
     *
     * The value may already start with the folder of the site, because site_urls() went over the layout or the settings.
     *
     * @param string $value
     * @return string
     */
    public static function site_url(string $value): string {
        global $CFG;
        $value = trim($value);
        if ($value === '' || $value[0] !== '/' || strpos($value, '//') === 0) {
            return $value;
        }
        $path = rtrim((string) parse_url($CFG->wwwroot, PHP_URL_PATH), '/');
        if ($path !== '' && ($value === $path || strpos($value, $path . '/') === 0)) {
            return substr($CFG->wwwroot, 0, -strlen($path)) . $value;
        }
        return $CFG->wwwroot . $value;
    }

    /**
     * Smooth scrolling with Lenis (theme option Basic > Smooth Scroll).
     */
    public static function smooth_scroll(): void {
        $params = framework::get_theme()->get_params();
        if ((string) $params->get('enable_smooth_scroll', '0') !== '1') {
            return;
        }
        $speed = (float) $params->get('smooth_scroll_speed', 1200);
        $options = ['duration: ' . round(max(1, $speed) / 1000, 3)];
        $easing = (string) $params->get('smooth_scroll_easing', '');
        if ($easing !== '' && isset(constants::$easing[$easing])) {
            $options[] = 'easing: ' . constants::$easing[$easing];
        }
        $prevent = [];
        foreach (explode(',', (string) $params->get('smooth_scroll_prevent', '')) as $selector) {
            $selector = trim($selector);
            if ($selector !== '') {
                $prevent[] = $selector;
            }
        }
        $document = framework::get_document();
        $document->load_lenis();
        $script = '(function(){var lenis=new Lenis({' . implode(',', $options) . '});'
            . 'if(typeof ScrollTrigger!=="undefined"&&typeof gsap!=="undefined"){'
            . 'lenis.on("scroll",ScrollTrigger.update);gsap.ticker.add(function(t){lenis.raf(t*1000);});gsap.ticker.lagSmoothing(0);'
            . '}else{var raf=function(t){lenis.raf(t);requestAnimationFrame(raf);};requestAnimationFrame(raf);}';
        if (!empty($prevent)) {
            $script .= 'document.querySelectorAll(' . json_encode(implode(',', $prevent)) . ').forEach(function(el){'
                . 'el.setAttribute("data-lenis-prevent","");});';
        }
        $script .= '})();';
        $document->add_script_declaration($script);
    }

    /**
     * Custom mouse cursor (theme option Basic > Cursor Effect).
     */
    public static function cursor_effect(): void {
        $params = framework::get_theme()->get_params();
        if (!$params->get('enable_cursor_effect', 0)) {
            return;
        }
        $effect = (string) $params->get('cursor_effect', 'filled-circle');
        $effects = ['filled-circle', 'two-circles', 'filter-1', 'filter-2', 'filter-3', 'filter-4', 'filter-5', 'filter-6'];
        if (!in_array($effect, $effects, true)) {
            return;
        }
        $document = framework::get_document();
        $document->load_gsap();
        $document->load_widget_asset('cursor', ['cursors/' . $effect . '/base.css'], ['cursors/' . $effect . '/index.js']);
    }
}
