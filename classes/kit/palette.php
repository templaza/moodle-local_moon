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

use local_moon\library\framework;
use local_moon\library\helper\font;
use local_moon\library\helper\registry;
use local_moon\library\theme;

/**
 * Main colour and fonts of the settings page, for the brand values ($tk-*) of a theme of the theme kit.
 *
 * A theme writes its approved colours into scss/_brand.scss and the same main colour into moon/presets/default.json. As long
 * as the site keeps the main colour of that preset nothing happens here. When the site has another one, every brand value of
 * the same family of hues moves to the new hue and keeps its luminance, so a text stays as readable as in the approved
 * design; greys and colours of another family (a yellow accent beside a blue brand) stay.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class palette {
    /** @var float Contrast that text needs (WCAG 2.2 AA). */
    private const READABLE = 4.5;

    /** @var string[] Grounds and the text that stands on them. */
    private const PAIRS = [
        'tk-brand' => 'tk-on-brand', 'tk-accent' => 'tk-on-accent', 'tk-banner-bg' => 'tk-on-banner', 'tk-dm-brand' => 'tk-dm-on-brand',
        'tk-tone-1' => 'tk-tone-1-ink', 'tk-tone-2' => 'tk-tone-2-ink', 'tk-tone-3' => 'tk-tone-3-ink',
        'tk-tone-4' => 'tk-tone-4-ink', 'tk-tone-5' => 'tk-tone-5-ink', 'tk-tone-6' => 'tk-tone-6-ink',
    ];

    /** @var string[] Fields of the page "Colors" that a theme of the theme kit does not use, or in a few places only: it has colours of its own there. */
    private const IDLE = [
        'body_background_color', 'body_heading_color', 'body_text_color', 'header_text_color', 'header_heading_color', 'header_link_hover_color',
        'stick_header_menu_link_active_color', 'stick_header_menu_link_hover_color', 'stick_header_mobile_menu_icon_color',
        'dropdown_bg_color', 'dropdown_link_color', 'dropdown_menu_active_link_color', 'dropdown_menu_active_bg_color',
        'dropdown_menu_link_hover_color', 'dropdown_menu_hover_bg_color', 'course_index_button_color', 'course_index_button_bg_color',
        'course_index_button_hover_color', 'course_index_button_hover_bg_color', 'offcanvas_backgroundcolor', 'offcanvas_heading_color',
        'offcanvas_text_color', 'offcanvas_link_color', 'offcanvas_link_hover_color', 'offcanvas_active_link_color', 'offcanvas_icon_color',
        'mobilemenu_backgroundcolor', 'mobilemenu_menu_text_color', 'mobilemenu_menu_link_color', 'mobilemenu_menu_active_link_color',
        'mobilemenu_menu_active_bg_color', 'mobilemenu_menu_icon_color', 'mobilemenu_menu_active_icon_color',
    ];

    /** @var array<string, string[]> Fields that the styles of a theme would cover: where the colour belongs (inside html) and the property. */
    private const COVERED = [
        'body_link_color' => ['', '--bs-link-color'],
        'body_link_hover_color' => ['', '--bs-link-hover-color'],
        'header_bg' => [' body .moon-header-section.moon-header-section', 'background'],
        'stick_header_bg_color' => [' body .moon-header.moon-header', '--mf-stick-header-bg-color'],
        'stick_header_menu_link_color' => [' body .moon-header.moon-header', '--mf-stick-header-menu-link-color'],
        'main_menu_link_active_color' => [' body .moon-header .nav-item > .nav-link.active', 'color'],
        'course_index_link_color' => [' body', '--tk-index-title'],
        'main_menu_link_hover_color' => [' body .moon-header .nav-item > .nav-link:is(:hover, :focus)', 'color'],
    ];

    /** @var array<string, self|null> Palettes by theme name. */
    private static array $instances = [];

    /** @var registry Settings of the site. */
    private registry $params;
    /** @var array Settings that the theme came with. */
    private array $shipped;
    /** @var array<string, string> Colours of scss/_brand.scss, name without $ => #rrggbb. */
    private array $tokens;
    /** @var array{light: float[]|null, dark: float[]|null} New main colour (red, green, blue from 0 to 1), null: not changed. */
    private array $main = ['light' => null, 'dark' => null];
    /** @var bool Whether the theme takes the corrections that change how a page looks ($tk-refined). */
    private bool $isrefined;
    /** @var bool Whether the site chose a colour of its own for the dark mode. */
    private bool $owndark = false;

    /**
     * The palette of a theme.
     *
     * @param string $name Theme name.
     * @return self|null null for a theme without the theme kit
     */
    public static function of(string $name): ?self {
        global $CFG;
        if (!array_key_exists($name, self::$instances)) {
            $theme = framework::get_theme();
            $theme = $theme->name === $name ? $theme : new theme($name);
            $brand = $CFG->dirroot . '/theme/' . $name . '/scss/_brand.scss';
            $preset = $CFG->dirroot . '/theme/' . $name . '/moon/presets/default.json';
            $isreadable = ($theme->get_theme_configs()['kit'] ?? '') === 'theme' && is_readable($brand) && is_readable($preset);
            self::$instances[$name] = $isreadable ? new self(
                $theme->get_params(),
                json_decode(file_get_contents($preset), true)['preset'] ?? [],
                file_get_contents($brand)
            ) : null;
        }
        return self::$instances[$name];
    }

    /**
     * Constructor.
     *
     * @param registry $params Settings of the site.
     * @param array $shipped Settings that the theme came with.
     * @param string $brand Content of scss/_brand.scss.
     */
    public function __construct(registry $params, array $shipped, string $brand) {
        $this->params = $params;
        $this->shipped = $shipped;
        preg_match_all('/^\$([\w-]+):\s*(#[0-9a-f]{3}(?:[0-9a-f]{3})?)\s*;/mi', $brand, $found, PREG_SET_ORDER);
        $this->tokens = array_column($found, 2, 1);

        $this->isrefined = (bool) preg_match('/^\$tk-refined:\s*true\b/m', $brand);

        $before = $this->main_setting(fn(string $key) => $shipped[$key] ?? '');
        $now = $this->main_setting(fn(string $key) => $params->get($key, ''));
        if (!isset($this->tokens['tk-brand']) || $before['light'] === null) {
            return;
        }
        $islight = $now['light'] !== null && self::hex($now['light']) !== self::hex($before['light']);
        $isdark = $now['dark'] !== null && $before['dark'] !== null && self::hex($now['dark']) !== self::hex($before['dark']);
        $this->owndark = $isdark;
        $this->main['light'] = $islight ? $now['light'] : null;
        // Dark mode follows the light one until it gets a colour of its own.
        $this->main['dark'] = $isdark ? $now['dark'] : $this->main['light'];
    }

    /**
     * Brand values for the settings of the site: the text of scss/_brand.scss or scss/_tokens.scss with other colours and fonts.
     *
     * @param string $scss
     * @return string the same text while the site keeps the colour and the fonts of the theme
     */
    public function apply(string $scss): string {
        if ($this->main['light'] !== null || $this->main['dark'] !== null) {
            $new = $this->recoloured();
            $scss = preg_replace_callback(
                '/^(\$([\w-]+):\s*)(#[0-9a-f]{3}(?:[0-9a-f]{3})?)(\s*(?:!default)?\s*;)/mi',
                fn(array $m): string => $m[1] . ($new[$m[2]] ?? $this->token($m[2], $m[3])) . $m[4],
                $scss
            );
        }
        foreach ($this->fonts() as $token => $family) {
            $scss = preg_replace_callback(
                '/^(\$' . $token . ':\s*)[^;]+;/m',
                fn(array $m): string => $m[1] . $family . ';',
                $scss
            );
        }
        return $scss;
    }

    /**
     * Styles for headings that have another font than the rest of the headings.
     *
     * @return string SCSS, empty while all headings share one font
     */
    public function heading_styles(): string {
        $faces = $this->heading_faces();
        if ($faces === null) {
            return '';
        }
        $out = '';
        $main = $this->main_face($faces);
        foreach ($faces as $level => $face) {
            if ($face !== $main) {
                $out .= ":is(h{$level}, .h{$level}) { font-family: " . $this->family($face) . " !important; }\n";
            }
        }
        return $out;
    }

    /**
     * Colour settings that still have the value of the theme follow the main colour: links, menu, preloader, back to top.
     *
     * @param registry $params
     * @return registry the same object while the site keeps the main colour of the theme
     */
    public function follow(registry $params): registry {
        if ($this->main['light'] === null && $this->main['dark'] === null) {
            return $params;
        }
        $params = clone $params;
        foreach ($this->shipped as $key => $value) {
            if (!is_string($value) || !str_starts_with($value, '{"light"') || str_starts_with($key, 'theme_')) {
                continue;
            }
            $before = json_decode($value, true);
            $now = json_decode((string) $params->get($key, ''), true);
            if (!is_array($before) || !is_array($now)) {
                continue;
            }
            $istext = (bool) preg_match('/link|text|heading/', $key);
            foreach (['light', 'dark'] as $mode) {
                $old = self::parse((string) ($before[$mode] ?? ''));
                $current = self::parse((string) ($now[$mode] ?? ''));
                if ($old === null || $current === null || $this->main[$mode] === null || self::hex($old) !== self::hex($current)) {
                    continue;
                }
                $new = $this->move($old, $mode, $istext);
                $alpha = preg_match('/^rgba\(.*,\s*([\d.]+)\s*\)$/', $now[$mode], $m) ? $m[1] : '1';
                $rgb = array_map(fn(float $c): int => (int) round($c * 255), $new);
                $now[$mode] = 'rgba(' . implode(', ', $rgb) . ', ' . $alpha . ')';
            }
            $params->set($key, json_encode($now));
        }
        return $params;
    }

    /**
     * Whether the theme takes the corrections that change how a page looks ($tk-refined).
     *
     * @return bool
     */
    public function is_refined(): bool {
        return $this->isrefined;
    }

    /**
     * Fields of the page "Colors" that would change nothing in this theme. A field that the site has changed stays.
     *
     * @return string[]
     */
    public function idle_fields(): array {
        return array_values(array_filter(
            self::IDLE,
            fn(string $key): bool => $this->changed($key, 'light') === null && $this->changed($key, 'dark') === null
        ));
    }

    /**
     * Styles for the colours that the site has changed and the styles of the theme would cover.
     *
     * @return array[] selector, property and value
     */
    public function changed_colours(): array {
        $out = [];
        if ($this->isrefined && ($this->main['light'] !== null || $this->main['dark'] !== null)) {
            // The icons between moving words are see-through. That suits the colour of the theme; another one gets dull.
            $out[] = ['html .tk-marquee .as-mq-sep i', 'opacity', '1 !important'];
        }
        foreach ($this->isrefined ? self::COVERED : [] as $key => [$place, $property]) {
            foreach (['light' => 'html:not([data-bs-theme="dark"])', 'dark' => 'html[data-bs-theme="dark"]'] as $mode => $page) {
                $value = $this->changed($key, $mode);
                if ($value === null) {
                    continue;
                }
                $selector = $place === '' ? $page . ':root' : $page . $place;
                $isvariable = str_starts_with($property, '--');
                $out[] = [$selector, $property, $value . ($isvariable ? '' : ' !important')];
                if ($place === '') {
                    // Bootstrap paints links with the three numbers.
                    $rgb = array_map(fn(float $c): int => (int) round($c * 255), self::parse($value));
                    $out[] = [$selector, $property . '-rgb', implode(', ', $rgb)];
                }
            }
        }
        return $out;
    }

    /**
     * Colour of a field that is not the one the theme came with.
     *
     * @param string $key Name of the field.
     * @param string $mode light or dark
     * @return string|null null: not changed, or empty
     */
    private function changed(string $key, string $mode): ?string {
        $read = function ($value) use ($mode): string {
            $modes = is_string($value) ? json_decode($value, true) : (array) $value;
            return trim((string) ($modes[$mode] ?? ''));
        };
        $now = $read($this->params->get($key, ''));
        $before = $read($this->shipped[$key] ?? '');
        $plain = fn(string $value): string => strtolower(preg_replace('/\s+/', '', $value));
        return self::parse($now) === null || $plain($now) === $plain($before) ? null : $now;
    }

    /**
     * All colours of scss/_brand.scss for the new main colour.
     *
     * @return array<string, string>
     */
    private function recoloured(): array {
        $new = [];
        foreach ($this->tokens as $name => $value) {
            $new[$name] = $this->token($name, $value);
        }
        // The new main colour can be lighter or darker than the old one: the text on it stays readable.
        foreach (self::PAIRS as $ground => $text) {
            if (!isset($new[$ground], $this->tokens[$ground])) {
                continue;
            }
            $old = $this->tokens[$text] ?? '#ffffff';
            $current = $new[$text] ?? $old;
            $needed = min(self::READABLE, self::contrast(self::parse($this->tokens[$ground]), self::parse($old)));
            if (self::contrast(self::parse($new[$ground]), self::parse($current)) >= $needed - .01) {
                continue;
            }
            $dark = $new['tk-dark'] ?? '#111111';
            $ofdark = self::contrast(self::parse($new[$ground]), self::parse($dark));
            $new[$text] = $ofdark > self::contrast(self::parse($new[$ground]), [1.0, 1.0, 1.0]) ? $dark : '#ffffff';
        }
        return $new;
    }

    /**
     * One brand value for the new main colour.
     *
     * @param string $name Name without $.
     * @param string $value
     * @return string
     */
    private function token(string $name, string $value): string {
        $mode = preg_match('/(^|-)dm-/', $name) ? 'dark' : 'light';
        // Colours with a meaning of their own.
        if ($this->main[$mode] === null || preg_match('/fault|danger|error|success|warning/', $name)) {
            return $value;
        }
        $old = self::parse($value);
        $brand = self::parse($this->tokens[$mode === 'dark' ? 'tk-dm-brand' : 'tk-brand'] ?? $this->tokens['tk-brand']);
        if (preg_match('/^tk-(dm-)?brand-hover$/', $name)) {
            // As much lighter or darker than the main colour as before.
            if (!$this->is_family($old, $mode) && !$this->owndark) {
                return $value;
            }
            $main = self::oklch($this->move($brand, $mode, false));
            $step = self::oklch($old)[0] - self::oklch($brand)[0];
            return self::hex(self::rgb([max(0, min(1, $main[0] + $step)), $main[1], $main[2]]));
        }
        $istext = (bool) preg_match('/-(text|ink|active|heading|muted|accent)$/', $name) && $name !== 'tk-accent';
        // A text on a ground of its own: the current page in the banner, the icon of a category.
        $ground = preg_match('/^tk-(?:(banner)-active|(tone-\d)-ink)$/', $name, $m) ? 'tk-' . ($m[2] ?? 'banner-bg') : '';
        $new = $this->move($old, $mode, $istext, self::parse($this->tokens[$ground] ?? ''));
        return self::hex($new) === self::hex($old) ? $value : self::hex($new);
    }

    /**
     * Move a colour of the theme to the new main colour.
     *
     * @param float[] $old
     * @param string $mode light or dark
     * @param bool $istext Whether it is the colour of a text or an icon on the usual grounds.
     * @param float[]|null $ground Ground that the text has besides the usual ones.
     * @return float[]
     */
    private function move(array $old, string $mode, bool $istext, ?array $ground = null): array {
        $main = $this->main[$mode];
        $light = self::parse($this->tokens['tk-brand']);
        $brand = $mode === 'dark' ? self::parse($this->tokens['tk-dm-brand'] ?? $this->tokens['tk-brand']) : $light;
        $ismain = self::hex($old) === self::hex($brand) && ($mode === 'light' || $this->owndark || $this->is_family($old, $mode));
        if ($ismain) {
            $new = $main;
            if ($istext || ($mode === 'dark' && !$this->owndark)) {
                $needed = fn(array $ground): float => min($istext ? self::READABLE : 1.6, self::contrast($old, $ground)) - .01;
                foreach ($this->grounds($mode) as $ground) {
                    $new = self::readable($new, $ground, $needed($ground), $mode);
                }
            }
            return $new;
        }
        if (!$this->is_family($old, $mode)) {
            return $old;
        }
        $from = self::oklch($light);
        $to = self::oklch($main);
        $lch = self::oklch($old);
        if ($istext && $mode === 'light' && $lch[1] >= .6 * $from[1] && self::luminance($ground ?? [1.0, 1.0, 1.0]) > .4) {
            // The main colour as text. It is that colour itself wherever it is readable, darker only where it is not.
            $new = $main;
            foreach (array_filter(array_merge($this->grounds($mode), [$ground])) as $behind) {
                $new = self::readable($new, $behind, min(self::READABLE, self::contrast($old, $behind)) + .03, $mode);
            }
            return $new;
        }
        $chroma = $lch[1] * min(1, $to[1] / max($from[1], .001));
        // A grey main colour has no hue.
        $hue = $to[1] < .01 ? $lch[2] : fmod($lch[2] + $to[2] - $from[2] + 720, 360);
        return self::with_luminance($chroma, $hue, self::luminance($old));
    }

    /**
     * Whether a colour belongs to the hues of the main colour of the theme. Greys do not.
     *
     * @param float[] $colour
     * @param string $mode light or dark
     * @return bool
     */
    private function is_family(array $colour, string $mode): bool {
        $brand = self::oklch(self::parse($this->tokens['tk-brand']));
        $lch = self::oklch($colour);
        if ($lch[1] < .005 || $brand[1] < .02) {
            return self::hex($colour) === self::hex(self::rgb($brand));
        }
        $distance = abs(fmod($lch[2] - $brand[2] + 540, 360) - 180);
        return $distance <= ($lch[1] < .04 ? 45 : 28);
    }

    /**
     * Grounds of the pages in the new colours.
     *
     * @param string $mode light or dark
     * @return array[]
     */
    private function grounds(string $mode): array {
        $names = $mode === 'dark' ? ['tk-dm-bg', 'tk-dm-card'] : ['tk-page', 'tk-soft'];
        $out = [];
        foreach ($names as $name) {
            $colour = self::parse($this->tokens[$name] ?? '');
            // The luminance of a ground does not change, so the old colour is good enough here.
            if ($colour !== null && (self::luminance($colour) > .4) === ($mode === 'light')) {
                $out[] = $colour;
            }
        }
        return $out;
    }

    /**
     * Make a colour darker (light mode) or lighter (dark mode) until it is readable on a ground.
     *
     * @param float[] $colour
     * @param float[] $ground
     * @param float $needed Contrast.
     * @param string $mode light or dark
     * @return float[]
     */
    private static function readable(array $colour, array $ground, float $needed, string $mode): array {
        if (self::contrast($colour, $ground) >= $needed) {
            return $colour;
        }
        $lch = self::oklch($colour);
        $base = self::luminance($ground) + .05;
        $target = $mode === 'light' ? $base / $needed - .05 : $base * $needed - .05;
        return self::with_luminance($lch[1], $lch[2], max(0, min(1, $target)));
    }

    /**
     * The main colour in the settings, as {@see \local_moon\library\theme::get_theme_variables()} reads it.
     *
     * @param callable $get Value of a setting.
     * @return array{light: float[]|null, dark: float[]|null}
     */
    private function main_setting(callable $get): array {
        $name = (string) $get('theme_primary') ?: 'blue';
        $value = $name === 'custom' ? (string) $get('theme_primary_custom') : (string) $get('theme_' . $name);
        $value = $value !== '' ? $value : (string) $get('theme_blue');
        $modes = json_decode($value, true);
        if (!is_array($modes)) {
            // One colour for both modes. The default of the settings page means that nobody chose a colour.
            $modes = strtolower($value) === '#007bff' ? [] : ['light' => $value, 'dark' => $value];
        }
        return ['light' => self::parse((string) ($modes['light'] ?? '')), 'dark' => self::parse((string) ($modes['dark'] ?? ''))];
    }

    /**
     * Fonts that the site changed.
     *
     * @return array<string, string> token without $ => font-family
     */
    private function fonts(): array {
        $out = [];
        $faces = $this->heading_faces();
        if ($faces !== null) {
            $out['tk-display'] = $this->family($this->main_face($faces));
        }
        $body = $this->face('body', false);
        if ($body !== $this->face('body', true)) {
            $out['tk-body'] = $this->family($body);
        }
        return $out;
    }

    /**
     * Fonts of the headings.
     *
     * @return string[]|null level => value of the font field, null while they are those of the theme
     */
    private function heading_faces(): ?array {
        $now = $before = [];
        for ($level = 1; $level <= 6; $level++) {
            $now[$level] = $this->face('h' . $level, false);
            $before[$level] = $this->face('h' . $level, true);
        }
        return $now === $before ? null : $now;
    }

    /**
     * The font that most headings have; it is also the font of prices, figures and names.
     *
     * @param string[] $faces
     * @return string
     */
    private function main_face(array $faces): string {
        $count = array_count_values($faces);
        return (string) array_search(max($count), $count, true);
    }

    /**
     * Value of a font field.
     *
     * @param string $type body or h1 to h6
     * @param bool $shipped The value that the theme came with instead of the one of the site.
     * @return string empty: the font of the theme
     */
    private function face(string $type, bool $shipped): string {
        $get = fn(string $key) => $shipped ? ($this->shipped[$key] ?? null) : $this->params->get($key);
        $read = function ($options): string {
            $options = is_string($options) ? json_decode($options, true) : json_decode(json_encode($options), true);
            return (string) ($options['font_face'] ?? '');
        };
        $face = $read($get($type . '_typography_options'));
        $status = $get($type . '_typography');
        $isown = $shipped || empty($status) || trim((string) $status) === 'custom';
        if (!$isown || $face === '') {
            return $read($this->shipped[$type . '_typography_options'] ?? '');
        }
        if ($face === '__default') {
            return $type === 'body' ? $read($this->shipped['body_typography_options'] ?? '') : $this->face('body', $shipped);
        }
        return $face;
    }

    /**
     * CSS font family for the value of a font field.
     *
     * @param string $face
     * @return string
     */
    private function family(string $face): string {
        if ($face === '') {
            return 'system-ui, sans-serif';
        }
        if (font::get_font_type($face) === 'system') {
            return $face;
        }
        if (font::get_font_type($face) === 'local') {
            $fonts = font::get_uploaded_fonts(framework::get_theme()->name);
            return '"' . ($fonts[$face]['name'] ?? $face) . '", system-ui, sans-serif';
        }
        $name = '"' . str_replace(['+', '"', '\\'], [' ', '', ''], explode(':', $face)[0]) . '"';
        return $name . (font::falls_back_to_sans($face) ? ', system-ui, sans-serif' : ', serif');
    }

    /**
     * Read a colour: #rgb, #rrggbb, rgb() or rgba(). The alpha value is left out.
     *
     * @param string $value
     * @return float[]|null red, green and blue from 0 to 1
     */
    private static function parse(string $value): ?array {
        $value = trim($value);
        if (preg_match('/^#([0-9a-f]{3})$/i', $value, $m)) {
            $value = '#' . preg_replace('/./', '$0$0', $m[1]);
        }
        if (preg_match('/^#([0-9a-f]{6})(?:[0-9a-f]{2})?$/i', $value, $m)) {
            return array_map(fn(string $c): float => hexdec($c) / 255, str_split($m[1], 2));
        }
        if (preg_match('/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $value, $m)) {
            return array_map(fn(string $c): float => min(255, (float) $c) / 255, array_slice($m, 1));
        }
        return null;
    }

    /**
     * Write a colour as #rrggbb.
     *
     * @param float[] $rgb
     * @return string
     */
    private static function hex(array $rgb): string {
        return vsprintf('#%02x%02x%02x', array_map(fn(float $c): int => (int) round(max(0, min(1, $c)) * 255), $rgb));
    }

    /**
     * Linear light of the three channels.
     *
     * @param float[] $rgb
     * @return float[]
     */
    private static function linear(array $rgb): array {
        return array_map(fn(float $c): float => $c <= .04045 ? $c / 12.92 : (($c + .055) / 1.055) ** 2.4, $rgb);
    }

    /**
     * Relative luminance (WCAG).
     *
     * @param float[] $rgb
     * @return float
     */
    private static function luminance(array $rgb): float {
        [$r, $g, $b] = self::linear($rgb);
        return .2126 * $r + .7152 * $g + .0722 * $b;
    }

    /**
     * Contrast of two colours (WCAG).
     *
     * @param float[] $a
     * @param float[] $b
     * @return float
     */
    private static function contrast(array $a, array $b): float {
        $one = self::luminance($a) + .05;
        $two = self::luminance($b) + .05;
        return max($one, $two) / min($one, $two);
    }

    /**
     * Lightness, chroma and hue (OKLCH), where equal steps look equal.
     *
     * @param float[] $rgb
     * @return float[]
     */
    private static function oklch(array $rgb): array {
        [$r, $g, $b] = self::linear($rgb);
        $l = (.4122214708 * $r + .5363325363 * $g + .0514459929 * $b) ** (1 / 3);
        $m = (.2119034982 * $r + .6806995451 * $g + .1073969566 * $b) ** (1 / 3);
        $s = (.0883024619 * $r + .2817188376 * $g + .6299787005 * $b) ** (1 / 3);
        $one = 1.9779984951 * $l - 2.4285922050 * $m + .4505937099 * $s;
        $two = .0259040371 * $l + .7827717662 * $m - .8086757660 * $s;
        $light = .2104542553 * $l + .7936177850 * $m - .0040720468 * $s;
        return [$light, hypot($one, $two), fmod(rad2deg(atan2($two, $one)) + 360, 360)];
    }

    /**
     * The colour of the screen for lightness, chroma and hue; too much chroma for the screen is taken back.
     *
     * @param float[] $lch
     * @return float[]
     */
    private static function rgb(array $lch): array {
        [$light, $chroma, $hue] = $lch;
        for ($try = 0; $try < 60; $try++) {
            $one = $chroma * cos(deg2rad($hue));
            $two = $chroma * sin(deg2rad($hue));
            $l = ($light + .3963377774 * $one + .2158037573 * $two) ** 3;
            $m = ($light - .1055613458 * $one - .0638541728 * $two) ** 3;
            $s = ($light - .0894841775 * $one - 1.2914855480 * $two) ** 3;
            $linear = [
                4.0767416621 * $l - 3.3077115913 * $m + .2309699292 * $s,
                -1.2684380046 * $l + 2.6097574011 * $m - .3413193965 * $s,
                -.0041960863 * $l - .7034186147 * $m + 1.7076147010 * $s,
            ];
            if (min($linear) >= -.0005 && max($linear) <= 1.0005) {
                break;
            }
            $chroma *= .93;
        }
        return array_map(function (float $c): float {
            $c = max(0, min(1, $c));
            return $c <= .0031308 ? $c * 12.92 : 1.055 * $c ** (1 / 2.4) - .055;
        }, $linear);
    }

    /**
     * The colour with a hue, a chroma and a luminance.
     *
     * @param float $chroma
     * @param float $hue
     * @param float $luminance
     * @return float[]
     */
    private static function with_luminance(float $chroma, float $hue, float $luminance): array {
        $low = 0.0;
        $high = 1.0;
        for ($step = 0; $step < 24; $step++) {
            $middle = ($low + $high) / 2;
            if (self::luminance(self::rgb([$middle, $chroma, $hue])) < $luminance) {
                $low = $middle;
            } else {
                $high = $middle;
            }
        }
        return self::rgb([$high, $chroma, $hue]);
    }
}
