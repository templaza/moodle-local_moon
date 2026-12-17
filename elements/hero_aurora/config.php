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

/**
 * Moon element hero_aurora: definition and options.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Moon element: hero – aurora.
 */
class moon_element_hero_aurora extends moon_element {
    /**
     * Element definition.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'hero_aurora',
            'title' => 'Hero – Aurora',
            'description' => 'Full-width hero with a moving aurora background, typed words, course search, buttons and a floating course card',
            'icon' => 'fa-solid fa-wand-magic-sparkles',
            'category' => 'Content',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');

        $this->add_field('hero_content', ['type' => 'group', 'label' => 'hero_content']);
        $this->add_field('hero_variant', [
            'group' => 'hero_content',
            'type' => 'list',
            'label' => 'hero_variant',
            'default' => 'dark',
            'options' => [
                'dark' => 'hero_variant_dark',
                'brand' => 'hero_variant_brand',
                'light' => 'hero_variant_light',
            ],
        ]);
        $this->add_field('hero_eyebrow', [
            'group' => 'hero_content',
            'type' => 'text',
            'label' => 'fx_eyebrow',
        ]);
        $this->add_field('hero_title_before', [
            'group' => 'hero_content',
            'type' => 'text',
            'label' => 'hero_title_before',
            'default' => 'Learn',
        ]);
        $this->add_field('hero_words', [
            'group' => 'hero_content',
            'type' => 'textarea',
            'label' => 'hero_words',
            'description' => 'hero_words_desc',
            'default' => 'new skills
design
coding',
        ]);
        $this->add_field('hero_title_after', [
            'group' => 'hero_content',
            'type' => 'text',
            'label' => 'hero_title_after',
            'default' => 'with experts',
        ]);
        $this->add_field('hero_lead', [
            'group' => 'hero_content',
            'type' => 'textarea',
            'label' => 'fx_text',
        ]);
        $this->add_field('hero_search_options', ['type' => 'group', 'label' => 'hero_search_options']);
        $this->add_field('hero_search', [
            'group' => 'hero_search_options',
            'type' => 'radio',
            'label' => 'hero_search',
            'default' => 1,
            'attributes' => [
                'role' => 'switch',
            ],
        ]);
        $this->add_field('hero_search_placeholder', [
            'group' => 'hero_search_options',
            'type' => 'text',
            'label' => 'hero_search_placeholder',
            'default' => 'What do you want to learn?',
            'conditions' => '[hero_search]==1',
        ]);
        $this->add_field('hero_search_button', [
            'group' => 'hero_search_options',
            'type' => 'text',
            'label' => 'hero_search_button',
            'default' => 'Search',
            'conditions' => '[hero_search]==1',
        ]);
        $this->add_field('hero_buttons', ['type' => 'group', 'label' => 'fx_buttons']);
        $this->add_field('hero_primary_text', [
            'group' => 'hero_buttons',
            'type' => 'text',
            'label' => 'fx_primary_text',
        ]);
        $this->add_field('hero_primary_url', [
            'group' => 'hero_buttons',
            'type' => 'text',
            'label' => 'fx_primary_url',
            'attributes' => [
                'hint' => '/course/index.php',
            ],
        ]);
        $this->add_field('hero_secondary_text', [
            'group' => 'hero_buttons',
            'type' => 'text',
            'label' => 'fx_secondary_text',
        ]);
        $this->add_field('hero_secondary_url', [
            'group' => 'hero_buttons',
            'type' => 'text',
            'label' => 'fx_secondary_url',
            'attributes' => [
                'hint' => '/course/index.php',
            ],
        ]);
        $this->add_field('hero_trust', ['type' => 'group', 'label' => 'hero_trust']);
        $this->add_field('hero_trust_avatars', [
            'group' => 'hero_trust',
            'type' => 'text',
            'label' => 'hero_trust_avatars',
            'description' => 'hero_trust_avatars_desc',
        ]);
        $this->add_field('hero_trust_rating', [
            'group' => 'hero_trust',
            'type' => 'text',
            'label' => 'hero_trust_rating',
        ]);
        $this->add_field('hero_trust_text', [
            'group' => 'hero_trust',
            'type' => 'text',
            'label' => 'hero_trust_text',
        ]);
        $this->add_field('hero_visual_options', ['type' => 'group', 'label' => 'hero_visual_options']);
        $this->add_field('hero_visual', [
            'group' => 'hero_visual_options',
            'type' => 'list',
            'label' => 'hero_visual',
            'default' => 'card',
            'options' => [
                'card' => 'hero_visual_card',
                'image' => 'hero_visual_image',
                'none' => 'hero_visual_none',
            ],
        ]);
        $this->add_field('hero_image', [
            'group' => 'hero_visual_options',
            'type' => 'media',
            'label' => 'image',
            'attributes' => [
                'media' => 'images',
            ],
            'conditions' => '[hero_visual]==\'image\'',
        ]);
        $this->add_field('hero_image_alt', [
            'group' => 'hero_visual_options',
            'type' => 'text',
            'label' => 'hero_image_alt',
            'conditions' => '[hero_visual]==\'image\'',
        ]);
        $this->add_field('hero_card_tag', [
            'group' => 'hero_visual_options',
            'type' => 'text',
            'label' => 'hero_card_tag',
            'conditions' => '[hero_visual]==\'card\'',
        ]);
        $this->add_field('hero_card_title', [
            'group' => 'hero_visual_options',
            'type' => 'text',
            'label' => 'hero_card_title',
            'conditions' => '[hero_visual]==\'card\'',
        ]);
        $this->add_field('hero_card_meta', [
            'group' => 'hero_visual_options',
            'type' => 'text',
            'label' => 'hero_card_meta',
            'conditions' => '[hero_visual]==\'card\'',
        ]);
        $this->add_field('hero_card_progress', [
            'group' => 'hero_visual_options',
            'type' => 'range',
            'label' => 'hero_card_progress',
            'default' => 68,
            'attributes' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'postfix' => '%',
            ],
            'conditions' => '[hero_visual]==\'card\'',
        ]);
        $this->add_field('hero_card_progress_label', [
            'group' => 'hero_visual_options',
            'type' => 'text',
            'label' => 'hero_card_progress_label',
            'default' => 'Your progress',
            'conditions' => '[hero_visual]==\'card\'',
        ]);
        $this->add_field('hero_card_lessons', [
            'group' => 'hero_visual_options',
            'type' => 'textarea',
            'label' => 'hero_card_lessons',
            'description' => 'hero_card_lessons_desc',
            'conditions' => '[hero_visual]==\'card\'',
        ]);
        $this->add_items_field('hero_chips', 'hero_visual_options', 'hero_chips', [
            'icon' => [
                'type' => 'icons',
                'label' => 'icon',
            ],
            'value' => [
                'type' => 'text',
                'label' => 'hero_chip_value',
            ],
            'label' => [
                'type' => 'text',
                'label' => 'hero_chip_label',
            ],
            'accent' => [
                'type' => 'list',
                'label' => 'fx_accent',
                'default' => '',
                'options' => [
                    '' => 'fx_accent_auto',
                    'brand' => 'fx_accent_brand',
                    'violet' => 'fx_accent_violet',
                    'pink' => 'fx_accent_pink',
                    'amber' => 'fx_accent_amber',
                    'teal' => 'fx_accent_teal',
                    'green' => 'fx_accent_green',
                ],
            ],
        ]);
    }

    /**
     * Repeatable item field (one form per item).
     *
     * @param string $name Field name.
     * @param string $group Group of the field.
     * @param string $label Label string.
     * @param array $fields Fields of one item.
     */
    protected function add_items_field(string $name, string $group, string $label, array $fields): void {
        $repeater = new form('subform', ['formsource' => ['general-settings' => ['label' => 'general', 'fields' => $fields]],
            'formtype' => 'string']);
        $this->add_field($name, [
            'group' => $group,
            'type' => 'subform',
            'label' => $label,
            'attributes' => ['form' => $repeater->render_json('subform')],
        ]);
    }
}
