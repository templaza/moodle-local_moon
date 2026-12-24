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
 * Create a new Moon Kit based theme.
 *
 *     php local/moon/cli/create_theme.php --name=acme --fullname="Acme Academy" [--from=unilearn]
 *
 * Writes theme/<name> with design tokens, a brand stylesheet and the Moon Kit stubs (course renderer,
 * user menu, page features). The theme is a child theme of Boost and needs local_moon only. With --from it also gets the
 * Moon layouts and presets of that installed theme.
 * Then visit Site administration > Notifications to install it, and select it in the theme selector.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');

[$options, $unrecognized] = cli_get_params(
    ['name' => '', 'fullname' => '', 'from' => '', 'help' => false],
    ['h' => 'help']
);

$usage = "Create a new Moon Kit based theme.

Options:
--name=NAME          Theme name (lowercase letters, digits, underscores), e.g. acme -> theme_acme.
--fullname=TEXT      Human readable name, e.g. \"Acme Academy\".
--from=THEME         Copy the Moon layouts and presets of this installed theme (default: none).
-h, --help           Print this help.

Example:
\$ php local/moon/cli/create_theme.php --name=acme --fullname=\"Acme Academy\"
";

if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)));
}
if ($options['help'] || $options['name'] === '') {
    echo $usage;
    exit(0);
}

$name = clean_param($options['name'], PARAM_ALPHANUMEXT);
$target = $CFG->dirroot . '/theme/' . $name;
$source = null;
if (!in_array($options['from'], ['', 'none'], true)) {
    $source = $CFG->dirroot . '/theme/' . clean_param($options['from'], PARAM_ALPHANUMEXT);
    if (!is_dir($source . '/moon')) {
        cli_error('No Moon layouts found in ' . $source . '/moon');
    }
}

$plugin = new stdClass();
require($CFG->dirroot . '/local/moon/version.php');

try {
    $generator = new \local_moon\local\theme_generator($name, (string) $options['fullname'], (int) $plugin->version);
    $files = $generator->generate($target, $source);
} catch (Exception $e) {
    cli_error($e->getMessage());
}

cli_heading('Moon Kit theme created: theme_' . $name);
foreach ($files as $file) {
    echo '  ' . $file . "\n";
}
echo "\nNext: visit Site administration > Notifications to install it, then choose it in the theme selector.\n";
echo "Brand: edit theme/{$name}/scss/_tokens.scss (colours) and theme/{$name}/scss/style.scss (own styles).\n";
