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
 * Moon element events: output.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

global $OUTPUT;
$params = $this->params;
$ctx = \local_moon\output\events::grid_context([
    'show' => $params->get('events_show', 'upcoming'),
    'limit' => $params->get('events_limit', 9),
    'pagination' => (int) $params->get('events_pagination', 1) === 1,
    'buttontext' => format_string((string) $params->get('events_button_text', '')),
    'defaultimage' => clean_param((string) $params->get('events_default_image', ''), PARAM_URL),
]);
echo $OUTPUT->render_from_template('local_moon/events_grid', $ctx);
