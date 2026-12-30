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
 * Tells a normal photo from a cut-out.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

namespace local_moon\kit;

/**
 * Tells a normal photo, which fills its whole rectangle, from a cut-out: a person or thing without a background.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class picture {
    /** @var int Pixels that are read at most; a larger picture with an alpha channel counts as a cut-out. */
    private const LARGEST = 16000000;

    /** @var float Part of a cut-out that is see-through at least. Round corners alone are less. */
    private const CLEAR = .05;

    /**
     * Whether a picture is a normal photo. The answer is kept, the file is not read again for every page.
     *
     * @param string $url Value of a media field.
     * @return bool false also for a drawing, a picture that comes with a theme and a file that cannot be read
     */
    public static function is_photo(string $url): bool {
        $url = trim($url);
        if ($url === '' || str_contains($url, '/theme/image.php')) {
            return false;
        }
        $type = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
        if (in_array($type, ['jpg', 'jpeg', 'jfif'])) {
            return true;
        }
        if (!in_array($type, ['png', 'webp', 'avif'])) {
            return false;
        }
        $cache = \cache::make('local_moon', 'picture');
        $key = sha1($url);
        $known = $cache->get($key);
        if ($known === false) {
            $content = self::content($url);
            $known = $content !== null && self::is_solid($content) ? 'photo' : 'other';
            $cache->set($key, $known);
        }
        return $known === 'photo';
    }

    /**
     * Content of an uploaded picture or of a file in the code of the site.
     *
     * @param string $url
     * @return string|null null when it cannot be read or belongs to another site
     */
    private static function content(string $url): ?string {
        global $CFG;
        $host = parse_url($url, PHP_URL_HOST);
        if ($host !== null && $host !== parse_url($CFG->wwwroot, PHP_URL_HOST)) {
            return null;
        }
        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));
        if (preg_match('~/pluginfile\.php/(\d+)/(local_moon|theme_[a-z0-9_]+)/([a-z0-9_]+)/(\d+)(/.*)$~', $path, $m)) {
            $folder = rtrim(dirname($m[5]), '/') . '/';
            $file = get_file_storage()->get_file((int) $m[1], $m[2], $m[3], (int) $m[4], $folder, basename($m[5]));
            return $file ? $file->get_content() : null;
        }
        $root = (string) parse_url($CFG->wwwroot, PHP_URL_PATH);
        if ($root !== '' && str_starts_with($path, $root . '/')) {
            $path = substr($path, strlen($root));
        }
        $dirroot = realpath($CFG->dirroot);
        $full = realpath($CFG->dirroot . '/' . ltrim($path, '/'));
        if ($full === false || $dirroot === false || !str_starts_with($full, $dirroot . DIRECTORY_SEPARATOR) || !is_readable($full)) {
            return null;
        }
        return file_get_contents($full) ?: null;
    }

    /**
     * Whether a picture has no see-through part.
     *
     * @param string $content Content of a PNG, WebP or AVIF file.
     * @return bool false also when the picture cannot be read
     */
    private static function is_solid(string $content): bool {
        // The head of a file often says that there is no alpha channel at all.
        if (str_starts_with($content, "\x89PNG") && strlen($content) > 26) {
            if (!in_array(ord($content[25]), [4, 6]) && !str_contains(substr($content, 0, (int) strpos($content, 'IDAT')), 'tRNS')) {
                return true;
            }
        } else if (str_starts_with($content, 'RIFF') && substr($content, 12, 4) === 'VP8 ') {
            return true;
        }
        $size = @getimagesizefromstring($content);
        if (!$size || $size[0] < 1 || $size[1] < 1 || $size[0] * $size[1] > self::LARGEST) {
            return false;
        }
        raise_memory_limit(MEMORY_EXTRA);
        $image = @imagecreatefromstring($content);
        if (!$image) {
            return false;
        }
        $clear = 0;
        $steps = 50;
        for ($x = 0; $x < $steps; $x++) {
            for ($y = 0; $y < $steps; $y++) {
                $at = imagecolorat($image, (int) (($x + .5) * $size[0] / $steps), (int) (($y + .5) * $size[1] / $steps));
                $clear += imagecolorsforindex($image, $at)['alpha'] > 64 ? 1 : 0;
            }
        }
        return $clear / $steps ** 2 < self::CLEAR;
    }
}
