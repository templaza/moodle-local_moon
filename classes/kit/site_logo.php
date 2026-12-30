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

/**
 * The logo of the site in every place where a theme of the theme kit shows its own one.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

namespace local_moon\kit;

use local_moon\library\helper\registry;

/**
 * The logo of the site in every place where a theme of the theme kit shows its own one.
 *
 * The layouts of a theme carry its logo as a picture in the footer and on the log in page. Once the site has another logo in
 * the header options, these pictures show that one. A picture that the site chose for the element itself stays.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class site_logo {
    /**
     * Which logo of the theme a picture is.
     *
     * @param string $image Address of the picture.
     * @param string $theme Theme name.
     * @return string|null logo (for light grounds), logo-white (for dark grounds) or null for any other picture
     */
    private static function own(string $image, string $theme): ?string {
        $pattern = '~/theme/image\.php/(?:_s/)?' . preg_quote($theme, '~') . '/theme/-?\d+/(logo|logo-white)$~';
        return preg_match($pattern, $image, $m) ? $m[1] : null;
    }

    /**
     * Logos of the header. A logo that the site has not replaced follows the one that it has: no other place keeps the old name.
     *
     * @param registry $params Settings of the site.
     * @param string $theme Theme name.
     * @return registry the same object while the site keeps the logo of the theme
     */
    public static function follow(registry $params, string $theme): registry {
        $main = trim((string) $params->get('default_logo', ''));
        if ($main === '' || self::own($main, $theme) !== null || palette::of($theme) === null) {
            return $params;
        }
        $params = clone $params;
        $isold = fn(string $key): bool => self::own(trim((string) $params->get($key, '')), $theme) !== null;
        if ($isold('default_logo_dark')) {
            $params->set('default_logo_dark', $main);
        }
        foreach (['mobile_logo' => $main, 'mobile_logo_dark' => $params->get('default_logo_dark')] as $key => $logo) {
            if ($isold($key)) {
                $params->set($key, $logo);
            }
        }
        return $params;
    }

    /**
     * Logo of the site for a picture that is the logo of the theme.
     *
     * @param string $image Address of the picture in the layout.
     * @param registry $params Settings of the site.
     * @param string $theme Theme name.
     * @return string|null HTML, null: the picture stays as it is
     */
    public static function instead_of(string $image, registry $params, string $theme): ?string {
        global $SITE;
        $own = self::own($image, $theme);
        if ($own === null || !$params->get('header', true) || palette::of($theme) === null) {
            return null;
        }
        // The white logo stands on a dark ground in both modes.
        $class = 'moon-site-logo' . ($own === 'logo-white' ? ' is-on-dark' : '');
        $context = ['context' => \context_course::instance(SITEID), 'escape' => false];
        if ($params->get('logo_type', 'image') === 'text') {
            $text = trim((string) $params->get('logo_text', '')) ?: format_string($SITE->shortname, true, $context);
            $tagline = trim((string) $params->get('tag_line', ''));
            return \html_writer::div(
                \html_writer::div(s($text), 'site-title') . ($tagline === '' ? '' : \html_writer::div(s($tagline), 'site-tagline')),
                $class . ' moon-site-logo-text',
                ['style' => self::dark_colours($params)]
            );
        }
        $params = self::follow($params, $theme);
        $logo = trim((string) $params->get('default_logo', ''));
        $dark = trim((string) $params->get('default_logo_dark', '')) ?: $logo;
        if ($logo === '' || (self::own($logo, $theme) !== null && self::own($dark, $theme) !== null)) {
            return null;
        }
        $size = '';
        foreach (['width', 'height'] as $side) {
            $value = trim((string) $params->get('default_logo_' . $side, ''));
            if (preg_match('/^\d+(\.\d+)?(px|rem|em|%|vw|vh)?$/', $value)) {
                $size .= '--moon-logo-' . $side . ':' . $value . (is_numeric($value) ? 'px' : '') . ';';
            }
        }
        $alt = format_string($SITE->fullname, true, $context);
        $img = fn(string $src, string $name): string => \html_writer::empty_tag('img', ['src' => $src, 'alt' => $alt, 'class' => $name]);
        $pictures = $own === 'logo-white' ? $img($dark, '') : $img($logo, 'is-light') . $img($dark, 'is-dark');
        return \html_writer::div($pictures, $class . ' moon-site-logo-image', ['style' => $size]);
    }

    /**
     * Colours of the text logo on a dark ground: those of the dark mode.
     *
     * @param registry $params
     * @return string CSS declarations
     */
    private static function dark_colours(registry $params): string {
        $out = '';
        foreach (['title' => 'logo', 'tagline' => 'logo_tag_line'] as $part => $key) {
            $options = json_decode(json_encode($params->get($key . '_typography_options', '')), true);
            $options = is_string($options) ? json_decode($options, true) : $options;
            $colour = $options['font_color'] ?? '';
            $colour = is_string($colour) ? json_decode($colour, true) : $colour;
            $dark = is_array($colour) ? trim((string) ($colour['dark'] ?? '')) : '';
            if ($params->get($key . '_typography', 'custom') === 'custom' && preg_match('/^(#[0-9a-f]{3,8}|rgba?\([\d.,\s]+\))$/i', $dark)) {
                $out .= '--moon-logo-' . $part . ':' . $dark . ';';
            }
        }
        return $out;
    }
}
