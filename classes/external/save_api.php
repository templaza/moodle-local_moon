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
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

namespace local_moon\external;

defined('MOODLE_INTERNAL') || die();

use core_external\external_function_parameters;
use core_external\external_value;
use local_moon\library\helper\utilities;
use local_moon\library\helper\media;
use local_moon\library\helper\text;
use local_moon\library\helper\settings;
use local_moon\library\framework;

class save_api extends api {
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'params' => new external_value(
                PARAM_RAW,
                'Parameters'
            ),
            'theme' => new external_value(
                PARAM_ALPHANUMEXT,
                'Theme Name'
            ),
            'astroid_preset_name' => new external_value(
                PARAM_TEXT,
                'Preset Name',
                VALUE_DEFAULT,
                ''
            ),
            'astroid_preset_desc' => new external_value(
                PARAM_TEXT,
                'Preset Description',
                VALUE_DEFAULT,
                ''
            ),
            'astroid_preset' => new external_value(
                PARAM_INT,
                'Preset Toggle',
                VALUE_DEFAULT,
                0
            )
        ]);
    }

    public static function execute($params, $theme, $astroid_preset_name, $astroid_preset_desc, $astroid_preset) {
        $value = self::validate_parameters(self::execute_parameters(), ['params' => $params, 'theme' => $theme, 'astroid_preset_name' => $astroid_preset_name, 'astroid_preset_desc' => $astroid_preset_desc, 'astroid_preset' => $astroid_preset]);
        self::validate_action($value);
        $data = \json_decode($value['params'], true);
        if (!is_array($data)) {
            throw new \moodle_exception('error_data_json_invalid', 'local_moon');
        }
        if ($value['astroid_preset']) {
            $preset = [
                'title' => $value['astroid_preset_name'],
                'desc' => $value['astroid_preset_desc'],
                'thumbnail' => '',
                'preset' => $data
            ];
            $preset_name = uniqid('preset-');

            media::create_from_string(\json_encode($preset), $preset_name . '.json', '/', 'presets', 0, 'theme_'.$value['theme']);

            // Save Main Layout Preset
            utilities::save_layout_preset('main_layouts', $value['theme']);

            // Save Sub-layouts Preset
            utilities::save_layout_preset('layouts', $value['theme']);
            return self::response($preset_name);
        } else {
            global $CFG;
            $theme = framework::get_theme();
            settings::load_options($CFG->dirroot . '/local/moon/options');
            $theme->load_settings();
            $component = 'theme_' . $value['theme'];
            $compiled = fn() => array_filter(
                (array) get_config($component),
                fn($name) => preg_match('/^theme_|^sass|scss|_typography(_options)?$/', $name),
                ARRAY_FILTER_USE_KEY
            );
            $before = $compiled();
            foreach ($data as $field => $val) {
                if ($theme->is_valid_field($field)) {
                    utilities::save_config($field, $val, $component);
                }
            }
            if ($before != $compiled()) {
                // Colours and fonts are part of the compiled styles.
                theme_reset_all_caches();
            }
            return self::response('Theme Saved');
        }
    }
}