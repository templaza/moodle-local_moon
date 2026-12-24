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
 * Create a new theme on the Moon theme kit.
 *
 *     php local/moon/cli/create_theme.php --name=acme --fullname="Acme Academy" --brand=#0f766e
 *
 * Writes theme/<name>, a child theme of Boost that needs local_moon only: brand values, a sample home page and inner pages
 * (Moon layouts), pictures, demo content and cli/pack.php, which makes the zip to install.
 * Then visit Site administration > Notifications to install it. On a new site it imports its demo content by itself.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');

$colours = \local_moon\local\theme_generator::COLOURS;
[$options, $unrecognized] = cli_get_params(
    ['name' => '', 'fullname' => '', 'from' => '', 'target' => '', 'help' => false] + array_fill_keys(array_keys($colours), ''),
    ['h' => 'help']
);

$usage = "Create a new theme on the Moon theme kit.

Options:
--name=NAME          Theme name (lowercase letters, digits, underscores), e.g. acme -> theme_acme.
--fullname=TEXT      Human readable name, e.g. \"Acme Academy\".
--brand=#RRGGBB      Main colour: buttons and links (default {$colours['brand']}).
--dark=#RRGGBB       Dark colour: headings and footer (default {$colours['dark']}).
--soft=#RRGGBB       Light background of banners and tiles (default {$colours['soft']}).
--accent=#RRGGBB     Second colour (default {$colours['accent']}).
--from=THEME         Copy the Moon layouts and presets of this installed theme in place of the sample pages.
--target=FOLDER      Write the theme here (default: theme/NAME of this site).
-h, --help           Print this help.

Example:
\$ php local/moon/cli/create_theme.php --name=acme --fullname=\"Acme Academy\" --brand=#0f766e --dark=#134e4a
";

if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)));
}
if ($options['help'] || $options['name'] === '') {
    echo $usage;
    exit(0);
}

$name = (string) $options['name'];
if (!preg_match('/^[a-z][a-z0-9_]*$/', $name)) {
    cli_error('Invalid --name: use lowercase letters, digits and underscores, starting with a letter.');
}
$source = null;
if ($options['from'] !== '') {
    $from = clean_param($options['from'], PARAM_PLUGIN);
    $source = $CFG->dirroot . '/theme/' . $from;
    if ($from === '' || !is_dir($source . '/moon')) {
        cli_error("Theme '{$options['from']}' has no Moon layouts.");
    }
}
$target = $options['target'] !== '' ? rtrim($options['target'], '/\\') : $CFG->dirroot . '/theme/' . $name;
$plugin = new stdClass();
require($CFG->dirroot . '/local/moon/version.php');

try {
    $generator = new \local_moon\local\theme_generator(
        $name,
        (string) $options['fullname'],
        (int) $plugin->version,
        (string) $plugin->release,
        array_filter(array_intersect_key($options, $colours))
    );
    $files = $generator->generate($target, $source);
} catch (moodle_exception $e) {
    cli_error($e->getMessage() . ($e->debuginfo ? ' ' . $e->debuginfo : ''));
}

cli_writeln(count($files) . " files written to {$target}");
$chosen = array_filter(array_intersect_key($options, $colours)) + $colours;
if (\local_moon\local\theme_generator::contrast('#ffffff', $chosen['brand']) < 4.5) {
    cli_writeln('Note: white text on the brand colour is hard to read. Set $tk-on-brand and $tk-brand-text in scss/_brand.scss.');
}
if (\local_moon\local\theme_generator::contrast($chosen['dark'], $chosen['accent']) < 4.5) {
    cli_writeln('Note: the dark colour is hard to read on the accent colour. Choose a lighter accent or set $tk-on-accent.');
}
cli_writeln('Next: open Site administration > Notifications to install the theme.');
cli_writeln('  Colours, shapes, fonts   scss/_brand.scss');
cli_writeln('  Own styles               scss/style.scss');
cli_writeln('  Home page                Moon layout builder (Site administration > Appearance > Themes), layout "Home"');
cli_writeln("  Package                  php theme/{$name}/cli/pack.php");
exit(0);
