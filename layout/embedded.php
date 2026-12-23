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
 * Layout of pages that need the whole window: the assignment grader, content inside a frame, redirect messages.
 *
 * No header, banner or footer of the theme, like Boost's embedded layout. Included by layout/default.php.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die();

$fakeblockshtml = $OUTPUT->blocks('side-pre', [], 'aside', true);
$document = \local_moon\library\framework::get_document();
$document->get_scripts();

echo $OUTPUT->render_from_template('local_moon/embedded', [
    'output' => $OUTPUT,
    'document' => $document,
    'headercontent' => $PAGE->activityheader->export_for_template($PAGE->get_renderer('core')),
    'hasfakeblocks' => strpos($fakeblockshtml, 'data-block="_fake"') !== false,
    'fakeblocks' => $fakeblockshtml,
]);
