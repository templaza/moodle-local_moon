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

use local_moon\library\helper\sub_form;
use local_moon\library\helper\utilities;
use moodle_url;

/**
 * Template data for the Moon FX widgets (hero_aurora, section_heading, feature_cards, process_steps,
 * testimonial_wall, faq, cta_glow). Texts come from the element options and are escaped by the templates,
 * except the answers of the FAQ, which are rich text and go through format_text().
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class fx_widgets {
    /** @var string[] Accent colours an item can use. */
    const ACCENTS = ['brand', 'violet', 'pink', 'amber', 'teal', 'green'];

    /**
     * Items of a repeatable (subform) field.
     *
     * @param mixed $params Element parameters (registry).
     * @param string $name Field name.
     * @return array List of [item id, item registry].
     */
    public static function items($params, string $name): array {
        $raw = $params->get($name, '');
        if (!is_string($raw)) {
            $raw = json_encode($raw);
        }
        $items = [];
        foreach ((new sub_form($raw ?: '[]'))->data as $item) {
            $items[] = [$item->id, $item->params];
        }
        return $items;
    }

    /**
     * Trimmed string option.
     *
     * @param mixed $params Registry.
     * @param string $name Option name.
     * @param string $default Default value.
     * @return string
     */
    protected static function str($params, string $name, string $default = ''): string {
        $value = $params->get($name, $default);
        return is_scalar($value) ? trim((string) $value) : $default;
    }

    /**
     * Number option. Range fields may store a plain number or JSON with a value per device.
     *
     * @param mixed $params Registry.
     * @param string $name Option name.
     * @param int $default Default value.
     * @return int
     */
    protected static function num($params, string $name, int $default): int {
        $value = $params->get($name, $default);
        if (is_string($value) && $value !== '' && $value[0] === '{') {
            $value = json_decode($value, true);
        }
        if (is_object($value)) {
            $value = (array) $value;
        }
        if (is_array($value)) {
            $value = $value['value'] ?? $value['global'] ?? $value['desktop'] ?? $default;
        }
        return is_numeric($value) ? (int) $value : $default;
    }

    /**
     * Address for a link option: site-relative paths ("/course/index.php") get the site address.
     *
     * @param string $value
     * @return string
     */
    public static function url(string $value): string {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        if ($value[0] === '/' && strpos($value, '//') !== 0) {
            return utilities::site_url($value);
        }
        if ($value[0] === '#') {
            return $value;
        }
        return clean_param($value, PARAM_URL);
    }

    /**
     * Accent class name for an item.
     *
     * @param string $accent
     * @param int $index Index of the item, used when no accent is set.
     * @return string
     */
    protected static function accent(string $accent, int $index): string {
        if (!in_array($accent, self::ACCENTS, true)) {
            $accent = self::ACCENTS[$index % count(self::ACCENTS)];
        }
        return 'moon-fx-accent--' . $accent;
    }

    /**
     * A heading with an optional highlighted phrase, split into the parts before, in and after the phrase.
     *
     * @param string $title
     * @param string $highlight
     * @return array
     */
    protected static function title_parts(string $title, string $highlight): array {
        $at = $highlight !== '' ? \core_text::strpos(\core_text::strtolower($title), \core_text::strtolower($highlight)) : false;
        if ($at === false) {
            return ['before' => $title, 'highlight' => '', 'after' => '', 'hashighlight' => false];
        }
        $len = \core_text::strlen($highlight);
        return [
            'before' => \core_text::substr($title, 0, $at),
            'highlight' => \core_text::substr($title, $at, $len),
            'after' => \core_text::substr($title, $at + $len),
            'hashighlight' => true,
        ];
    }

    /**
     * Buttons of a widget (primary and secondary).
     *
     * @param mixed $params
     * @param string $prefix Option name prefix.
     * @return array
     */
    protected static function buttons($params, string $prefix = ''): array {
        $buttons = [];
        foreach (['primary', 'secondary'] as $kind) {
            $text = self::str($params, $prefix . $kind . '_text');
            $url = self::url(self::str($params, $prefix . $kind . '_url'));
            if ($text !== '' && $url !== '') {
                $buttons[] = ['text' => $text, 'url' => $url, 'primary' => $kind === 'primary',
                    'icon' => self::str($params, $prefix . $kind . '_icon')];
            }
        }
        return $buttons;
    }

    /**
     * Hero with an animated aurora background.
     *
     * @param mixed $params Element parameters.
     * @return array
     */
    public static function hero_context($params): array {
        global $CFG;
        $words = [];
        foreach (preg_split('/\R/u', self::str($params, 'hero_words')) as $word) {
            if (trim($word) !== '') {
                $words[] = trim($word);
            }
        }
        $chips = [];
        foreach (self::items($params, 'hero_chips') as $i => [$id, $item]) {
            if ($i >= 3) {
                break;
            }
            $value = self::str($item, 'value');
            $chips[] = [
                'icon' => self::str($item, 'icon', 'fa-solid fa-star'),
                'value' => $value,
                'count' => preg_match('/\d/', $value) ? $value : '',
                'label' => self::str($item, 'label'),
                'accent' => self::accent(self::str($item, 'accent'), $i + 1),
                'position' => 'moon-fx-chip--' . ($i + 1),
            ];
        }
        $lessons = [];
        foreach (preg_split('/\R/u', self::str($params, 'hero_card_lessons')) as $i => $lesson) {
            if (trim($lesson) !== '' && count($lessons) < 4) {
                $lessons[] = ['text' => trim($lesson), 'done' => $i < 2, 'current' => $i === 2];
            }
        }
        $progress = max(0, min(100, self::num($params, 'hero_card_progress', 68)));
        $image = content_blocks::media_url(self::str($params, 'hero_image'));
        $visual = self::str($params, 'hero_visual', 'card');
        $rating = self::str($params, 'hero_trust_rating');
        $initials = array_values(array_filter(array_map('trim', explode(',', self::str($params, 'hero_trust_avatars')))));
        $avatars = [];
        foreach (array_slice($initials, 0, 5) as $i => $initial) {
            $avatars[] = ['initial' => \core_text::substr($initial, 0, 2), 'accent' => self::accent('', $i)];
        }
        $variant = self::str($params, 'hero_variant', 'dark');
        return [
            'variant' => in_array($variant, ['dark', 'light', 'brand'], true) ? $variant : 'dark',
            'eyebrow' => self::str($params, 'hero_eyebrow'),
            'before' => self::str($params, 'hero_title_before'),
            'firstword' => $words[0] ?? '',
            'words' => count($words) > 1 ? json_encode($words, JSON_UNESCAPED_UNICODE) : '',
            'after' => self::str($params, 'hero_title_after'),
            'lead' => self::str($params, 'hero_lead'),
            'search' => (int) $params->get('hero_search', 1) === 1,
            'searchurl' => (new moodle_url('/course/search.php'))->out(false),
            'searchplaceholder' => self::str($params, 'hero_search_placeholder'),
            'searchbutton' => self::str($params, 'hero_search_button'),
            'buttons' => self::buttons($params, 'hero_'),
            'avatars' => $avatars,
            'rating' => $rating,
            'stars' => $rating !== '' ? [1, 2, 3, 4, 5] : [],
            'trusttext' => self::str($params, 'hero_trust_text'),
            'hastrust' => $avatars || $rating !== '' || self::str($params, 'hero_trust_text') !== '',
            'image' => $visual === 'image' ? $image : '',
            'imagealt' => self::str($params, 'hero_image_alt'),
            'card' => $visual === 'card',
            'cardtag' => self::str($params, 'hero_card_tag'),
            'cardtitle' => self::str($params, 'hero_card_title'),
            'cardmeta' => self::str($params, 'hero_card_meta'),
            'progress' => $progress,
            'progresslabel' => self::str($params, 'hero_card_progress_label'),
            'lessons' => $lessons,
            'chips' => $chips,
            'hasvisual' => $visual === 'card' || ($visual === 'image' && $image !== ''),
            'wwwroot' => $CFG->wwwroot,
        ];
    }

    /**
     * Section heading.
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function heading_context($params): ?array {
        $title = self::str($params, 'fx_title');
        $eyebrow = self::str($params, 'fx_eyebrow');
        $text = self::str($params, 'fx_text');
        if ($title === '' && $eyebrow === '' && $text === '') {
            return null;
        }
        $align = self::str($params, 'fx_align', 'center');
        $tag = self::str($params, 'fx_tag', 'h2');
        $context = self::title_parts($title, self::str($params, 'fx_highlight'));
        $context += [
            'eyebrow' => $eyebrow,
            'text' => $text,
            'align' => in_array($align, ['center', 'start', 'split'], true) ? $align : 'center',
            'tag' => in_array($tag, ['h1', 'h2', 'h3'], true) ? $tag : 'h2',
            'light' => self::str($params, 'fx_tone', 'auto') === 'light',
            'buttons' => self::buttons($params, 'fx_'),
        ];
        $context['h1'] = $context['tag'] === 'h1';
        $context['h2'] = $context['tag'] === 'h2';
        $context['h3'] = $context['tag'] === 'h3';
        return $context;
    }

    /**
     * Feature cards.
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function features_context($params): ?array {
        $cards = [];
        foreach (self::items($params, 'feature_items') as $i => [$id, $item]) {
            $title = self::str($item, 'title');
            if ($title === '') {
                continue;
            }
            $cards[] = [
                'icon' => self::str($item, 'icon', 'fa-solid fa-star'),
                'title' => $title,
                'text' => self::str($item, 'text'),
                'linktext' => self::str($item, 'link_text'),
                'url' => self::url(self::str($item, 'link')),
                'accent' => self::accent(self::str($item, 'accent'), $i),
                'delay' => ($i % 4) * 90,
            ];
        }
        if (!$cards) {
            return null;
        }
        $layout = self::str($params, 'feature_layout', 'bento');
        $layout = in_array($layout, ['bento', 'grid3', 'grid4', 'grid2'], true) ? $layout : 'bento';
        if ($layout === 'bento') {
            $cards[0]['wide'] = true;
        }
        return ['layout' => $layout, 'cards' => $cards];
    }

    /**
     * Process steps.
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function steps_context($params): ?array {
        $steps = [];
        foreach (self::items($params, 'step_items') as $i => [$id, $item]) {
            $title = self::str($item, 'title');
            if ($title === '') {
                continue;
            }
            $steps[] = [
                'number' => sprintf('%02d', count($steps) + 1),
                'icon' => self::str($item, 'icon'),
                'title' => $title,
                'text' => self::str($item, 'text'),
                'delay' => $i * 140,
            ];
        }
        if (!$steps) {
            return null;
        }
        return ['steps' => $steps, 'count' => count($steps)];
    }

    /**
     * Testimonial wall (rows of cards that scroll slowly).
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function testimonials_context($params): ?array {
        $cards = [];
        foreach (self::items($params, 'quote_items') as $i => [$id, $item]) {
            $quote = self::str($item, 'quote');
            if ($quote === '') {
                continue;
            }
            $name = self::str($item, 'name');
            $rating = max(0, min(5, (int) $item->get('rating', 5)));
            $avatar = content_blocks::media_url(self::str($item, 'avatar'));
            $cards[] = [
                'quote' => $quote,
                'name' => $name,
                'role' => self::str($item, 'role'),
                'avatar' => $avatar,
                'initial' => \core_text::strtoupper(\core_text::substr($name, 0, 1)),
                'accent' => self::accent('', $i),
                'stars' => array_fill(0, $rating, 1),
                'rating' => $rating,
            ];
        }
        if (!$cards) {
            return null;
        }
        $rows = max(1, min(2, (int) $params->get('quote_rows', 2)));
        if (count($cards) < 4) {
            $rows = 1;
        }
        $speed = max(15, min(160, self::num($params, 'quote_speed', 45)));
        $lists = [];
        $half = (int) ceil(count($cards) / $rows);
        for ($r = 0; $r < $rows; $r++) {
            $list = array_slice($cards, $r * $half, $half);
            // Each list is written twice so that the scroll loops without a gap; the copy is hidden from screen readers.
            $lists[] = [
                'cards' => $list,
                'reverse' => $r % 2 === 1,
                'duration' => $speed + $r * 8,
            ];
        }
        return ['rows' => $lists];
    }

    /**
     * Frequently asked questions.
     *
     * @param mixed $params Element parameters.
     * @param string $uid Unique ID of the element.
     * @return array|null
     */
    public static function faq_context($params, string $uid): ?array {
        $items = [];
        foreach (self::items($params, 'faq_items') as $i => [$id, $item]) {
            $question = self::str($item, 'question');
            if ($question === '') {
                continue;
            }
            $items[] = [
                'question' => $question,
                'answer' => format_text((string) $item->get('answer', ''), FORMAT_HTML),
                'open' => $i === 0 && (int) $params->get('faq_first_open', 1) === 1,
                'number' => sprintf('%02d', count($items) + 1),
                'delay' => $i * 60,
            ];
        }
        if (!$items) {
            return null;
        }
        return [
            'items' => $items,
            'group' => (int) $params->get('faq_single', 1) === 1 ? 'moon-faq-' . $uid : '',
        ];
    }

    /**
     * Call to action banner.
     *
     * @param mixed $params Element parameters.
     * @return array|null
     */
    public static function cta_context($params): ?array {
        $title = self::str($params, 'cta_title');
        if ($title === '') {
            return null;
        }
        $points = [];
        foreach (preg_split('/\R/u', self::str($params, 'cta_points')) as $point) {
            if (trim($point) !== '') {
                $points[] = ['text' => trim($point)];
            }
        }
        $context = self::title_parts($title, self::str($params, 'cta_highlight'));
        $context += [
            'eyebrow' => self::str($params, 'cta_eyebrow'),
            'text' => self::str($params, 'cta_text'),
            'buttons' => self::buttons($params, 'cta_'),
            'points' => $points,
        ];
        return $context;
    }
}
