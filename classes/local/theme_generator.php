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
 * Creates a new theme from the theme kit skeleton (local/moon/kit/skeleton); used by cli/create_theme.php.
 *
 * The new theme holds what is its own: brand values, header, footer and home page styles, Moon layouts (with a sample home
 * page), pictures, demo content and a packing script. The code, the shared elements, templates and styles stay in
 * local_moon (config.json: "kit": "theme").
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class theme_generator {
    /** @var string[] Colours of the skeleton that can be chosen. */
    const COLOURS = ['brand' => '#2563eb', 'dark' => '#172554', 'soft' => '#eff6ff', 'accent' => '#fbbf24'];

    /** @var string Theme name (frankenstyle without "theme_"). */
    protected $name;
    /** @var string Human readable theme name. */
    protected $fullname;
    /** @var int local_moon version the theme requires. */
    protected $moonversion;
    /** @var string local_moon release the theme requires. */
    protected $moonrelease;
    /** @var string[] Chosen colours, by the keys of COLOURS. */
    protected $colours;

    /**
     * Constructor.
     *
     * @param string $name Theme name, lowercase letters, digits and underscores, starting with a letter.
     * @param string $fullname Human readable name.
     * @param int $moonversion local_moon version to require.
     * @param string $moonrelease local_moon release, for the comments and the README.
     * @param string[] $colours Colours (#rrggbb) by name: brand, dark, soft, accent. The others are mixed from them.
     */
    public function __construct(string $name, string $fullname, int $moonversion, string $moonrelease = '', array $colours = []) {
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $name)) {
            throw new \coding_exception('Invalid theme name: ' . $name);
        }
        foreach ($colours as $key => $colour) {
            if (!isset(self::COLOURS[$key]) || !preg_match('/^#[0-9a-f]{6}$/i', $colour)) {
                throw new \coding_exception('Invalid colour: ' . $key . ' ' . $colour);
            }
        }
        $this->name = $name;
        $this->fullname = trim($fullname) !== '' ? trim($fullname) : ucfirst($name);
        // The name is written into PHP, JSON, SVG, SCSS and Mustache files.
        if (preg_match('/["\'\\\\<>&{}$\x00-\x1f]/', $this->fullname)) {
            throw new \coding_exception('Quotes, brackets, &, $ and \\ are not allowed in the name: ' . $this->fullname);
        }
        $this->moonversion = $moonversion;
        $this->moonrelease = $moonrelease;
        $this->colours = $colours;
    }

    /**
     * Write the theme into $target (must not exist yet).
     *
     * @param string $target Folder of the new theme, e.g. $CFG->dirroot . '/theme/xyz'.
     * @param string|null $moonsource Theme folder whose Moon layouts and presets replace the sample ones, or null.
     * @return string[] Files written, relative to $target.
     */
    public function generate(string $target, ?string $moonsource = null): array {
        if (file_exists($target)) {
            throw new \moodle_exception('generalexceptionmessage', 'error', '', 'Folder already exists: ' . $target);
        }
        $files = $this->files();
        if ($moonsource !== null && is_dir($moonsource . '/moon')) {
            $files = array_filter($files, fn($path) => strpos($path, 'moon/') !== 0, ARRAY_FILTER_USE_KEY);
            foreach ($this->read_tree($moonsource . '/moon') as $path => $content) {
                $files['moon/' . $path] = $content;
            }
        }
        foreach ($files as $path => $content) {
            $file = $target . '/' . $path;
            if (!is_dir(dirname($file)) && !mkdir(dirname($file), 0777, true)) {
                throw new \moodle_exception('cannotcreatedir', 'error', '', dirname($file));
            }
            if (file_put_contents($file, $content) === false) {
                throw new \moodle_exception('cannotwritefile', 'error', '', $file);
            }
        }
        $written = array_keys($files);
        sort($written);
        return $written;
    }

    /**
     * Content of the generated files, by path.
     *
     * @return string[]
     */
    public function files(): array {
        $moon = dirname(__DIR__, 2);
        $files = [];
        foreach ($this->read_tree($moon . '/kit/skeleton') as $path => $content) {
            // The PHP, SCSS and Mustache files of the skeleton end in ".txt", so that no tool takes them for code of local_moon.
            $path = preg_replace('/\.txt$/', '', $path);
            if (!preg_match('/\.(jpe?g|png|ico|webp)$/i', $path)) {
                $content = $this->fill($content);
            } else if ($this->colours && preg_match('/\.jpg$/', $path)) {
                $content = $this->recolour($content);
            }
            $files[$this->fill($path)] = $content;
        }
        if (is_readable($moon . '/LICENSE')) {
            $files['LICENSE'] = file_get_contents($moon . '/LICENSE');
        }
        return $files;
    }

    /**
     * Put the name, the versions and the colours of the new theme in a text of the skeleton.
     *
     * @param string $text
     * @return string
     */
    protected function fill(string $text): string {
        $licence = trim($this->licence());
        $year = date('Y');
        $map = [
            '//__LICENSE__//' => $licence,
            '__MUSTACHELICENSE__' => preg_replace(['~^// ?~m', '~^(?=.)~m'], ['', '    '], $licence),
            '__DOC__' => " * @package   theme_{$this->name}\n * @copyright {$year} {$this->fullname}\n"
                . ' * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later',
            '__VERSION__' => date('Ymd') . '00',
            '__RELEASE__' => '0.1.0',
            '__MOONVERSION__' => (string) $this->moonversion,
            '__MOONRELEASE__' => $this->moonrelease,
            '__LOGOWIDTH__' => (string) $this->logo_width(),
            '__theme__' => $this->name,
            '__Theme__' => $this->fullname,
        ];
        foreach ($this->colours as $key => $colour) {
            $map[self::COLOURS[$key]] = strtolower($colour);
            // The presets of Moon write colours as rgba(r, g, b, a).
            $map['rgba(' . implode(', ', self::rgb(self::COLOURS[$key])) . ','] = 'rgba(' . implode(', ', self::rgb($colour)) . ',';
        }
        return strtr($text, $map);
    }

    /**
     * Width of the sample logo: the mark and the name in bold type of 25 px.
     *
     * @return int
     */
    protected function logo_width(): int {
        $width = 0;
        foreach (preg_split('//u', $this->fullname, -1, PREG_SPLIT_NO_EMPTY) as $letter) {
            if (preg_match('/[ijlIftr.,:;!|()\' -]/', $letter)) {
                $width += 10;
            } else if (preg_match('/[MWmw@%\x{2e80}-\x{ffff}]/u', $letter)) {
                $width += 24;
            } else {
                $width += preg_match('/\p{Lu}/u', $letter) ? 19 : 15;
            }
        }
        return max(120, 54 + $width);
    }

    /**
     * Demo picture in the chosen colours. The pictures are plain shapes in the four colours of the skeleton; the pixels at
     * the edges of a shape are a mix of two of them.
     *
     * @param string $jpeg
     * @return string The picture as it was when the GD extension is missing.
     */
    protected function recolour(string $jpeg): string {
        $image = function_exists('imagecreatefromstring') ? imagecreatefromstring($jpeg) : false;
        if (!$image) {
            return $jpeg;
        }
        $old = array_map([self::class, 'rgb'], array_values(self::COLOURS));
        $new = array_map([self::class, 'rgb'], array_values(array_merge(self::COLOURS, $this->colours)));
        imagetruecolortopalette($image, false, 128);
        for ($index = 0; $index < imagecolorstotal($image); $index++) {
            $pixel = array_values(array_slice(imagecolorsforindex($image, $index), 0, 3));
            $best = null;
            foreach ($old as $i => $from) {
                for ($j = $i + 1; $j < count($old); $j++) {
                    // Nearest point on the line between two colours.
                    $line = array_map(fn($a, $b) => $b - $a, $from, $old[$j]);
                    $offset = array_map(fn($a, $b) => $b - $a, $from, $pixel);
                    $length = array_sum(array_map(fn($a) => $a * $a, $line));
                    $share = array_sum(array_map(fn($a, $b) => $a * $b, $line, $offset)) / $length;
                    $share = max(0, min(1, $share));
                    $distance = array_sum(array_map(fn($a, $b) => ($b - $share * $a) ** 2, $line, $offset));
                    if ($best === null || $distance < $best[0]) {
                        $best = [$distance, $share, $new[$i], $new[$j]];
                    }
                }
            }
            [, $share, $from, $to] = $best;
            $mixed = array_map(fn($a, $b) => (int) round($a + $share * ($b - $a)), $from, $to);
            imagecolorset($image, $index, ...$mixed);
        }
        ob_start();
        imagejpeg($image, null, 86);
        return ob_get_clean();
    }

    /**
     * Red, green and blue of a colour.
     *
     * @param string $colour Colour as #rrggbb.
     * @return int[]
     */
    protected static function rgb(string $colour): array {
        return array_map('hexdec', str_split(substr($colour, 1), 2));
    }

    /**
     * Contrast of two colours (WCAG 2); text and buttons need 4.5 or more.
     *
     * @param string $one Colour as #rrggbb.
     * @param string $two Colour as #rrggbb.
     * @return float
     */
    public static function contrast(string $one, string $two): float {
        $light = array_map(function (string $colour): float {
            [$r, $g, $b] = array_map(function (int $value): float {
                $value /= 255;
                return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
            }, self::rgb($colour));
            return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b + 0.05;
        }, [$one, $two]);
        return max($light) / min($light);
    }

    /**
     * Files of a folder with their content, by path.
     *
     * @param string $folder
     * @return string[]
     */
    protected function read_tree(string $folder): array {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($folder, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $item) {
            $path = str_replace('\\', '/', substr($item->getPathname(), strlen($folder) + 1));
            $files[$path] = file_get_contents($item->getPathname());
        }
        ksort($files);
        return $files;
    }

    /**
     * Licence note at the top of the generated files.
     *
     * @return string
     */
    protected function licence(): string {
        return <<<TEXT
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
TEXT;
    }
}
