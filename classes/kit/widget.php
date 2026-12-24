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

use local_moon\library\helper\form;
use local_moon\library\helper\moon_element;

/**
 * Shared parts of the Moon elements of the theme kit (local/moon/kit/elements/tk_*).
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class widget extends moon_element {
    /** @var string Element type, the name of its folder. */
    const TYPE = '';

    /** @var string Icon in the layout builder. */
    const ICON = 'fa-solid fa-shapes';

    /**
     * Element definition; name and description are the strings kit_<type> and kit_<type>_desc.
     */
    public function __construct() {
        parent::__construct([
            'name' => static::TYPE,
            'title' => get_string('kit_' . static::TYPE, 'local_moon'),
            'description' => get_string('kit_' . static::TYPE . '_desc', 'local_moon'),
            'icon' => static::ICON,
            'category' => get_string('kit_group', 'local_moon'),
            'element_type' => 'widget',
        ]);
    }

    /**
     * Element options.
     *
     * @return void
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('tk_options', ['type' => 'group', 'label' => 'kit_options']);
        foreach ($this->options() as $name => $field) {
            $this->add_field($name, $this->field($field));
        }
    }

    /**
     * Options of the element: name => field, or name => ['items' => fields] for a repeatable list.
     *
     * @return array
     */
    abstract protected function options(): array;

    /**
     * One field of the form.
     *
     * @param array $field
     * @return array
     */
    protected function field(array $field): array {
        if (isset($field['items'])) {
            $repeater = new form('subform', ['formsource' => ['general-settings' => ['label' => 'general',
                'fields' => $field['items']]], 'formtype' => 'string']);
            $attributes = ['form' => $repeater->render_json('subform')];
            $field = ['type' => 'subform', 'label' => $field['label'], 'attributes' => $attributes];
        }
        return $field + ['group' => 'tk_options'];
    }

    /**
     * Text field.
     *
     * @param string $label
     * @param string $default
     * @param string $type text or textarea
     * @return array
     */
    protected static function text(string $label, string $default = '', string $type = 'text'): array {
        return ['type' => $type, 'label' => $label, 'default' => $default];
    }

    /**
     * Choice list.
     *
     * @param string $label
     * @param array $options value => label
     * @param string $default
     * @return array
     */
    protected static function choice(string $label, array $options, string $default = ''): array {
        return ['type' => 'list', 'label' => $label, 'default' => $default, 'options' => $options];
    }

    /**
     * Yes / no switch.
     *
     * @param string $label
     * @param int $default
     * @return array
     */
    protected static function toggle(string $label, int $default = 1): array {
        return ['type' => 'radio', 'label' => $label, 'default' => $default, 'attributes' => ['role' => 'switch']];
    }

    /**
     * Colour tone of an item: the theme gives each number its own background and text colour (_brand.scss).
     *
     * @return array
     */
    protected static function tone(): array {
        $options = ['' => 'kit_tone_auto'];
        for ($i = 1; $i <= 6; $i++) {
            $options[(string) $i] = (string) $i;
        }
        return self::choice('kit_tone', $options);
    }
}
