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

/**
 * Strings of the Moon Kit components: a theme may override any local_moon string by defining the same
 * identifier in its own language file (same rule as the Moon element labels).
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class kit_strings {
    /**
     * Get a string from the current theme if it defines it, otherwise from local_moon.
     *
     * @param string $identifier
     * @param mixed $a
     * @return string
     */
    public static function get(string $identifier, $a = null): string {
        global $PAGE;
        $theme = 'theme_' . $PAGE->theme->name;
        if (get_string_manager()->string_exists($identifier, $theme)) {
            return get_string($identifier, $theme, $a);
        }
        return get_string($identifier, 'local_moon', $a);
    }

    /**
     * Share links for a page: Facebook and X share the URL; YouTube and TikTok link to the site's own
     * profiles (strings social_youtube / social_tiktok, "#" when not set).
     *
     * @param string $url Absolute URL of the page.
     * @param string $title Title of the page.
     * @return array[] Items with icon, label, url, external.
     */
    public static function share_links(string $url, string $title): array {
        $links = [
            ['icon' => 'fa-brands fa-facebook-f', 'label' => 'Facebook',
                'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($url)],
            ['icon' => 'fa-brands fa-x-twitter', 'label' => 'X',
                'url' => 'https://twitter.com/intent/tweet?url=' . rawurlencode($url) . '&text=' . rawurlencode($title)],
            ['icon' => 'fa-brands fa-youtube', 'label' => 'YouTube',
                'url' => trim(self::get('social_youtube')) ?: '#'],
            ['icon' => 'fa-brands fa-tiktok', 'label' => 'TikTok',
                'url' => trim(self::get('social_tiktok')) ?: '#'],
        ];
        foreach ($links as &$link) {
            $link['external'] = (bool) preg_match('~^https?://~', $link['url']);
        }
        return $links;
    }
}
