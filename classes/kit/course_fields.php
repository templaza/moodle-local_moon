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

/**
 * Course custom fields that the Courses page and the detail page of a course read. A site creates the fields it wants
 * (Site administration > Courses > Course custom fields); what a course leaves empty is not shown.
 *
 * | Short name   | Type                | Shown as                                        |
 * | ------------ | ------------------- | ----------------------------------------------- |
 * | level        | Dropdown menu       | filter, card, facts                             |
 * | label        | Short text          | small label, for example "New"                  |
 * | duration     | Short text          | card, facts                                     |
 * | effort       | Short text          | facts, for example "2 hours a week"             |
 * | about        | Text area           | "About This Course"                             |
 * | outcomes     | Text area           | "What You Will Learn", one item per line        |
 * | requirements | Text area           | "What You Need", one item per line              |
 * | introvideo   | Short text          | address of the video: YouTube, Vimeo or a file  |
 * | certificate  | Checkbox            | facts, and a drawing of the certificate         |
 * | faq          | Text area           | "Questions and Answers": a question is a heading, a |
 * |              |                     | bold line or a line that ends with "?"; the text   |
 * |              |                     | below it is the answer                          |
 * | language     | Short text          | facts; empty: the language the course is set to |
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_fields {
    /** @var string[] Short names of the fields. */
    const NAMES = [
        'level', 'label', 'duration', 'effort', 'about', 'outcomes', 'requirements', 'introvideo', 'certificate', 'language', 'faq',
    ];

    /** @var array Values by course id, for this request. */
    protected static $loaded = [];

    /**
     * Read the fields of several courses with one query.
     *
     * @param int[] $courseids
     */
    public static function load(array $courseids): void {
        $missing = array_values(array_diff($courseids, array_keys(self::$loaded)));
        if (!$missing) {
            return;
        }
        $handler = \core_course\customfield\course_handler::create();
        foreach ($handler->get_instances_data($missing, true) as $courseid => $values) {
            self::$loaded[$courseid] = [];
            foreach ($values as $data) {
                $name = $data->get_field()->get('shortname');
                if (in_array($name, self::NAMES, true)) {
                    self::$loaded[$courseid][$name] = $data;
                }
            }
        }
    }

    /**
     * One line of text, ready for {{escaped}} output.
     *
     * @param int $courseid
     * @param string $name Short name of the field.
     * @return string Empty without a value.
     */
    public static function text(int $courseid, string $name): string {
        $data = self::data($courseid, $name);
        if (!$data) {
            return '';
        }
        if ($data->get_field()->get('type') === 'select') {
            $options = $data->get_field()->get_options();
            // The options come escaped from format_string().
            return html_entity_decode((string) ($options[(int) $data->get_value()] ?? ''), ENT_QUOTES, 'UTF-8');
        }
        $value = trim((string) $data->get_value());
        return $value === '' ? '' : format_string($value, true, [
            'context' => \context_course::instance($courseid), 'escape' => false,
        ]);
    }

    /**
     * Number of the chosen option of a dropdown field.
     *
     * @param int $courseid
     * @param string $name Short name of the field.
     * @return int 0 without a choice, or when the field has another type.
     */
    public static function option(int $courseid, string $name): int {
        $data = self::data($courseid, $name);
        return $data && $data->get_field()->get('type') === 'select' ? (int) $data->get_value() : 0;
    }

    /**
     * Options of a dropdown field.
     *
     * @param string $name Short name of the field.
     * @return string[] Escaped names by number; empty when the site has no such field.
     */
    public static function options(string $name): array {
        foreach (\core_course\customfield\course_handler::create()->get_fields() as $field) {
            if ($field->get('shortname') === $name && $field->get('type') === 'select') {
                return array_filter($field->get_options(), fn($option) => $option !== '');
            }
        }
        return [];
    }

    /**
     * Whether a checkbox field is ticked.
     *
     * @param int $courseid
     * @param string $name Short name of the field.
     * @return bool
     */
    public static function checked(int $courseid, string $name): bool {
        $data = self::data($courseid, $name);
        return $data && $data->get_field()->get('type') === 'checkbox' && $data->get_value();
    }

    /**
     * Formatted text of a text area.
     *
     * @param int $courseid
     * @param string $name Short name of the field.
     * @return string HTML, empty when the field holds no text and no picture.
     */
    public static function html(int $courseid, string $name): string {
        $data = self::data($courseid, $name);
        $html = $data ? (string) $data->export_value() : '';
        // The filter "Activity names auto-linking" points at lessons that a visitor cannot open yet.
        $html = preg_replace('~<a\b[^>]*\bclass="[^"]*\bautolink\b[^"]*"[^>]*>(.*?)</a>~is', '$1', $html);
        return trim(html_to_text($html, 0, false)) === '' && !preg_match('/<(img|video|audio|iframe)\b/i', $html) ? '' : $html;
    }

    /**
     * Items of a text area with one item per line; a list made in the editor gives the same items.
     *
     * @param int $courseid
     * @param string $name Short name of the field.
     * @return string[] Plain text, ready for {{escaped}} output.
     */
    public static function lines(int $courseid, string $name): array {
        $html = self::html($courseid, $name);
        if ($html === '') {
            return [];
        }
        $text = strip_tags(preg_replace('~<br\s*/?>|</(?:p|div|li|h[1-6])>~i', "\n", $html));
        $lines = preg_split('/\R/u', html_entity_decode($text, ENT_QUOTES, 'UTF-8'));
        // A dash, a star or a dot in front of an item is the sign of a typed list.
        $lines = array_map(fn($line) => trim(preg_replace('/^[\s\x{00a0}]*(?:[-*•]\s+)?/u', '', $line)), $lines);
        return array_values(array_filter($lines, fn($line) => $line !== ''));
    }

    /**
     * Questions and answers of a text area. A question is a heading, a bold line or a line that ends with a question mark.
     *
     * @param int $courseid
     * @param string $name Short name of the field.
     * @return array[] Each with "question" (plain text, ready for {{escaped}} output) and "answer" (HTML).
     */
    public static function questions(int $courseid, string $name): array {
        $html = self::html($courseid, $name);
        if ($html === '') {
            return [];
        }
        $document = new \DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><body>' . $html . '</body>');
        libxml_clear_errors();
        $top = $document->getElementsByTagName('body')->item(0);
        // Moodle and its editors may put one box around the whole text.
        while ($top && $top->childElementCount === 1 && $top->firstElementChild->nodeName === 'div') {
            $top = $top->firstElementChild;
        }
        $questions = [];
        foreach ($top->childNodes ?? [] as $node) {
            $text = trim(preg_replace('/[\s\x{00a0}]+/u', ' ', $node->textContent));
            $bold = '';
            foreach ($node instanceof \DOMElement ? $node->childNodes : [] as $part) {
                $bold .= in_array($part->nodeName, ['strong', 'b']) ? $part->textContent : '';
            }
            $isquestion = $text !== '' && (preg_match('/^h[1-6]$/', $node->nodeName) || preg_match('/[?？؟]$/u', $text)
                || trim(preg_replace('/[\s\x{00a0}]+/u', ' ', $bold)) === $text);
            if ($isquestion) {
                $questions[] = ['question' => $text, 'answer' => ''];
            } else if ($questions && ($text !== '' || $node instanceof \DOMElement)) {
                $questions[count($questions) - 1]['answer'] .= $document->saveHTML($node);
            }
        }
        return array_values(array_filter($questions, fn($item) => trim(strip_tags($item['answer'], ['img'])) !== ''));
    }

    /**
     * The field of a course.
     *
     * @param int $courseid
     * @param string $name Short name of the field.
     * @return \core_customfield\data_controller|null
     */
    protected static function data(int $courseid, string $name): ?\core_customfield\data_controller {
        self::load([$courseid]);
        return self::$loaded[$courseid][$name] ?? null;
    }
}
