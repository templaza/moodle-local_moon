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
 * Takes a file from the theme settings page into the draft area of the user, where the AJAX functions of Moon pick it up.
 *
 * It works with the session of the user, so web services need not be enabled on the site.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

define('AJAX_SCRIPT', true);

require_once(__DIR__ . '/../../config.php');

require_login(null, false, null, false, true);
require_sesskey();
$context = context_system::instance();
require_capability('local/moon:manage', $context);
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/moon/upload.php'));

echo $OUTPUT->header();
echo json_encode([\local_moon\library\helper\media::upload_draft($_FILES['file'] ?? [])]);
