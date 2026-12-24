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

namespace local_moon\kit\demo;

/**
 * Command line tools of the themes that use the theme kit (theme/<name>/cli).
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cli {
    /**
     * Import or remove the demo content of a theme.
     *
     * @param string $theme Theme name.
     * @return void
     */
    public static function import(string $theme): void {
        global $CFG;
        require_once($CFG->libdir . '/clilib.php');
        $name = get_string('pluginname', 'theme_' . $theme);
        [$options, $unrecognised] = cli_get_params(
            ['settings' => false, 'theme' => false, 'home' => false, 'images' => false, 'remove' => false, 'help' => false],
            ['s' => 'settings', 't' => 'theme', 'o' => 'home', 'i' => 'images', 'r' => 'remove', 'h' => 'help']
        );
        if ($unrecognised) {
            cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognised)));
        }
        if ($options['help']) {
            echo "Import the {$name} demo content (categories, courses, instructor, blog entries, events).
Only adds content; items that already exist are skipped.

Options:
  -s, --settings   Also apply the demo site settings (custom menu, user menu, blogs)
  -t, --theme      Also make {$name} the site theme
  -o, --home       Also turn on Moodle's Home page, which Moodle 5.3 turns off
  -i, --images     Only replace the images of the demo items already on the site with those of this package
  -r, --remove     Remove the demo content instead, and restore the settings and layouts it changed
  -h, --help       Print this help

Example:
  php theme/{$theme}/cli/import_demo.php --settings --theme
";
            exit(0);
        }

        \core\session\manager::set_user(get_admin());
        $importer = new importer($theme, function (string $line) {
            cli_writeln($line);
        });
        if ($options['remove']) {
            $importer->remove();
        } else if ($options['images']) {
            $importer->refresh_images();
        } else {
            $importer->run((bool) $options['settings'], (bool) $options['theme'], (bool) $options['home']);
        }
    }

    /**
     * Replace the old site address after a site moved: in the layout files of the theme, the settings and the database.
     *
     * @param string $theme Theme name.
     * @return void
     */
    public static function replace_urls(string $theme): void {
        global $CFG, $DB;
        require_once($CFG->libdir . '/clilib.php');
        require_once($CFG->libdir . '/adminlib.php');
        $component = 'theme_' . $theme;
        $name = get_string('pluginname', $component);
        [$options, $unrecognised] = cli_get_params(
            ['from' => '', 'to' => '', 'dryrun' => false, 'skipdb' => false, 'help' => false],
            ['n' => 'dryrun', 'h' => 'help']
        );
        if ($unrecognised) {
            cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognised)));
        }
        if ($options['help'] || $options['from'] === '') {
            echo "Replace an old site address (for example http://localhost:8080) after moving the site.
Changes the {$name} layout files and, unless --skipdb is given, the database.

Options:
  --from=URL       The old address, without a trailing slash
  --to=URL         The new address, without a trailing slash (default: \$CFG->wwwroot)
  -n, --dryrun     Only count what would change
  --skipdb         Change the layout files only, not the database and the plugin settings
  -h, --help       Print this help

Example:
  php theme/{$theme}/cli/replace_urls.php --from=http://localhost:8080
";
            exit(0);
        }

        $from = rtrim($options['from'], '/');
        $to = rtrim($options['to'] !== '' ? $options['to'] : $CFG->wwwroot, '/');
        if ($from === $to) {
            cli_error('The old and the new address are the same.');
        }
        $dryrun = (bool) $options['dryrun'];

        // The same address as it is written inside JSON (slashes escaped).
        $pairs = [$from => $to, str_replace('/', '\/', $from) => str_replace('/', '\/', $to)];

        // Whole addresses only: http://site.com must not match http://site.com.au, http://site.community or http://site.com:8080.
        $swap = function (string $text) use ($pairs): string {
            foreach ($pairs as $search => $replace) {
                $text = preg_replace('~' . preg_quote($search, '~') . '(?![\w:-]|\.\w)~', addcslashes($replace, '\\$'), $text);
            }
            return $text;
        };

        $fs = get_file_storage();
        $contextid = \context_system::instance()->id;
        $changed = 0;
        foreach (['main_layouts', 'layouts', 'css'] as $area) {
            foreach ($fs->get_area_files($contextid, $component, $area, false, 'id', false) as $file) {
                $content = $file->get_content();
                $new = $swap($content);
                if ($new === $content) {
                    continue;
                }
                cli_writeln(($dryrun ? 'Would change ' : 'Changed ') . $area . $file->get_filepath() . $file->get_filename());
                $changed++;
                if ($dryrun) {
                    continue;
                }
                $record = [
                    'contextid' => $file->get_contextid(), 'component' => $component, 'filearea' => $area,
                    'itemid' => $file->get_itemid(), 'filepath' => $file->get_filepath(), 'filename' => $file->get_filename(),
                ];
                $file->delete();
                $fs->create_file_from_string($record, $new);
            }
        }
        cli_writeln("Layout files: $changed");

        // Theme options (logos, backgrounds...) are plugin settings, which Moodle's replace skips.
        $settings = 0;
        // Look for the address without its scheme, which both the plain and the JSON form contain.
        $bare = preg_replace('~^[a-z]+://~i', '', $from);
        $where = $DB->sql_like('value', ':search', false);
        $rows = $options['skipdb'] ? [] :
            $DB->get_records_select('config_plugins', $where, ['search' => '%' . $DB->sql_like_escape($bare) . '%']);
        foreach ($rows as $row) {
            $value = $swap($row->value);
            if ($value === $row->value) {
                continue;
            }
            $settings++;
            cli_writeln(($dryrun ? 'Would change ' : 'Changed ') . "setting {$row->plugin} | {$row->name}");
            if (!$dryrun) {
                set_config($row->name, $value, $row->plugin);
            }
        }
        cli_writeln("Settings: $settings");

        if (!$options['skipdb'] && !$dryrun) {
            // Moodle's own replacement does not look at the end of the address.
            cli_writeln("Note: in the database every text that starts with $from changes, longer addresses too.");
            foreach ($pairs as $search => $replace) {
                cli_writeln("Database: $search -> $replace");
                // Keep the SQL debugging of db_replace() out of the output.
                ob_start();
                db_replace($search, $replace);
                ob_end_clean();
            }
        }

        if (!$dryrun) {
            theme_reset_all_caches();
            purge_all_caches();
            cli_writeln('Caches purged.');
        }
    }
}
