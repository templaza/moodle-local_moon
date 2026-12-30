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

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use core_external\external_single_structure;
use local_moon\library\framework;
use local_moon\library\helper\action;

class api extends external_api {
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'theme' => new external_value(
                PARAM_ALPHANUMEXT,
                'Theme Name'
            ),

            'task' => new external_value(
                PARAM_ALPHANUMEXT,
                'Task Name',
            ),

            'filearea' => new external_value(
                PARAM_ALPHANUMEXT,
                'File Area',
                VALUE_DEFAULT,
                ''
            ),

            'itemid' => new external_value(
                PARAM_INT,
                'Item ID',
                VALUE_DEFAULT,
                0
            ),
        ]);
    }

    public static function execute_returns() {
        return new external_single_structure([
            'status' => new external_value(
                PARAM_TEXT,
                'Status'
            ),

            'data' => new external_value(
                PARAM_RAW,
                'JSON encoded response data'
            ),

            'code' => new external_value(
                PARAM_INT,
                'Error code',
                VALUE_OPTIONAL,
                0
            ),

            'message' => new external_value(
                PARAM_TEXT,
                'Error message',
                VALUE_OPTIONAL,
                ''
            ),
        ]);
    }

    public static function validate_action($params): void
    {
        \require_login();
        $context = \context_system::instance();
        self::validate_context($context);
        // Every task of these services belongs to the theme settings and the layout builder: saved layouts, presets
        // and the media library are only for people who manage Moon, also when a task only reads.
        \require_capability('local/moon:manage', $context);

        framework::init($params['theme'] ?? null);
        if (!framework::get_theme()->is_moon()) {
            throw new \moodle_exception('themenotmoon', 'local_moon', '', $params['theme'] ?? '');
        }
    }

    /**
     * @param array $params
     * @return action
     * @throws \moodle_exception
     */
    public static function action($params): action
    {
        self::validate_action($params);
        // A task is a public method that the action class declares itself: no constructor, no inherited helper.
        $task = (string) ($params['task'] ?? '');
        $own = method_exists(action::class, $task) ? new \ReflectionMethod(action::class, $task) : null;
        if (!$own || !$own->isPublic() || $own->isStatic() || $own->isConstructor() || $own->class !== action::class) {
            throw new \moodle_exception('invalidaction');
        }
        return new action($params);
    }

    public static function response($data, $status = 'success', $code = 200, $message = 'OK'): array
    {
        return ['status' => $status, 'code' => $code, 'data' => $data, 'message' => $message];
    }
}