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
 * Detail page of one site event (the "Read more" button of the Moon "events" element).
 *
 * Uses the theme's Moon "event" layout when it has one (elements event_detail, event_sidebar, event_related),
 * otherwise the standard layout. Only visible Site events are shown; viewing needs local/moon:view like Moon pages.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_moon\output\events;
use local_moon\output\kit_strings;

$id = required_param('id', PARAM_INT);

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/moon/event.php', ['id' => $id]));

if (!empty($CFG->forcelogin)) {
    require_login(null, false);
}
require_capability('local/moon:view', $context);

$listurl = new moodle_url('/local/moon/page.php', ['id' => 'events']);
$event = events::get_event($id);
if (!$event) {
    throw new moodle_exception('invalidevent', 'error', $listurl);
}

$name = format_string($event->name, true, ['context' => $context]);
$PAGE->set_pagelayout(array_key_exists('event', $PAGE->theme->layouts) ? 'event' : 'standard');
$PAGE->set_title($name);
$PAGE->set_heading($name);
$PAGE->navbar->add(kit_strings::get('events_breadcrumb_pages'));
$PAGE->navbar->add(kit_strings::get('events_page_title'), $listurl);
$PAGE->navbar->add($name);
$PAGE->set_primary_active_tab('events');

echo $OUTPUT->header();
echo $OUTPUT->footer();
