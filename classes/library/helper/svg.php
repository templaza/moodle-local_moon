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
 * Inline SVG helper: loads an SVG chosen in the media manager and strips anything that can run code.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

namespace local_moon\library\helper;

/**
 * Inline SVG helper.
 */
class svg {
    /**
     * Read an SVG file from a Moon media URL (pluginfile.php) or a file inside the Moodle code folder.
     *
     * @param string $url Value of a media field.
     * @return string|null Raw SVG source, or null when the file can't be read.
     */
    public static function read(string $url): ?string {
        global $CFG;
        $url = trim($url);
        if ($url === '' || strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) !== 'svg') {
            return null;
        }
        $path = rawurldecode(parse_url($url, PHP_URL_PATH) ?? '');
        if (preg_match('#/pluginfile\.php/(\d+)/(local_moon|theme_[a-z0-9_]+)/([a-z0-9_]+)/(\d+)(/.*)$#', $path, $m)) {
            $filepath = dirname($m[5]);
            $filepath = $filepath === '/' ? '/' : $filepath . '/';
            $file = get_file_storage()->get_file((int) $m[1], $m[2], $m[3], (int) $m[4], $filepath, basename($m[5]));
            return $file ? $file->get_content() : null;
        }
        // Site-relative file shipped with a theme or plugin, e.g. /theme/moon/moon/images/x.svg.
        $root = parse_url($CFG->wwwroot, PHP_URL_PATH) ?? '';
        if ($root !== '' && strpos($path, $root . '/') === 0) {
            $path = substr($path, strlen($root));
        }
        $dirroot = realpath($CFG->dirroot);
        $full = realpath($CFG->dirroot . '/' . ltrim($path, '/'));
        if ($full === false || $dirroot === false || strpos($full, $dirroot . DIRECTORY_SEPARATOR) !== 0 || !is_readable($full)) {
            return null;
        }
        $content = file_get_contents($full);
        return $content === false ? null : $content;
    }

    /**
     * Remove scripts, event handlers, foreign objects and external references from SVG markup.
     *
     * @param string $content SVG source.
     * @return string|null Clean <svg> markup, or null when the source is not a valid SVG.
     */
    public static function sanitize(string $content): ?string {
        if (trim($content) === '') {
            return null;
        }
        $previous = libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $loaded = $dom->loadXML($content, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (!$loaded || !$dom->documentElement || strtolower($dom->documentElement->localName) !== 'svg') {
            return null;
        }
        $remove = ['script', 'foreignobject', 'iframe', 'embed', 'object', 'audio', 'video', 'handler', 'listener'];
        $xpath = new \DOMXPath($dom);
        foreach (iterator_to_array($xpath->query('//*')) as $node) {
            if (in_array(strtolower($node->localName), $remove, true)
                    || (strtolower($node->localName) === 'style' && stripos($node->textContent, '@import') !== false)) {
                $node->parentNode->removeChild($node);
                continue;
            }
            foreach (iterator_to_array($node->attributes) as $attr) {
                $name = strtolower($attr->localName);
                $value = strtolower(preg_replace('/\s+/', '', $attr->value));
                if (strpos($name, 'on') === 0) {
                    $node->removeAttributeNode($attr);
                } else if (($name === 'href' || $name === 'src') && $value !== '' && $value[0] !== '#'
                        && strpos($value, 'data:image/') !== 0) {
                    $node->removeAttributeNode($attr);
                } else if (strpos($value, 'javascript:') !== false || strpos($value, 'url(http') !== false) {
                    $node->removeAttributeNode($attr);
                }
            }
        }
        foreach (iterator_to_array($xpath->query('//comment() | //processing-instruction()')) as $node) {
            $node->parentNode->removeChild($node);
        }
        return $dom->saveXML($dom->documentElement);
    }
}
