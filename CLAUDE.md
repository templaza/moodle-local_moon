# Moon Framework (local_moon) – notes for Claude

Moon Framework is the **Moodle** version of Astroid Framework by TemPlaza: a Moodle
**local plugin** (`local_moon`) with a drag-and-drop layout builder, widgets ("elements")
and theme options. It must work on **Moodle 4.x and 5.x** and **PHP 8.1 – 8.3**
(CI tests MOODLE_405_STABLE on PostgreSQL and MariaDB).

## Layout

| Path | What it is |
| --- | --- |
| `version.php` | `$plugin->version` (YYYYMMDDXX) and `$plugin->release`. |
| `lib.php`, `index.php`, `page.php`, `settings.php` | Moodle entry points and admin settings. |
| `classes/library/` | Core framework, namespace `local_moon\library` (`framework`, `document`, `theme`, `element/`, `helper/`, `blocks/`). |
| `classes/external/` | Web-service (AJAX) APIs, registered in `db/services.php`. |
| `classes/privacy/` | Privacy API provider. |
| `db/` | `access.php` (capabilities), `caches.php`, `services.php`. |
| `elements/<name>/` | Layout-builder widgets: `config.php` (form/options) + `render.php` (output). |
| `templates/` | Mustache templates. |
| `amd/src/` → `amd/build/` | AMD JavaScript; `build/*.min.js` + `.map` are committed. |
| `lang/en/local_moon.php` | Language strings (`$string['key'] = '...';`). |
| `assets/` | Third-party and own media (bootstrap, uikit, swiper, `manage` app…). |
| `vendor/` | Composer dependencies, committed. **Never edit.** |

## Coding rules (Moodle)

- CI runs `moodle-plugin-ci` with **phpcs (moodle standard) and phpdoc at 0 warnings**, mustache lint and grunt. Write code that passes them:
  GPL header + `@package local_moon` docblock on every file, PHPDoc on every class/function, `defined('MOODLE_INTERNAL') || die();` where neighbours have it, lowercase snake_case names, no closing `?>`.
- Use Moodle APIs: `$DB` with placeholders, `required_param`/`optional_param` with `PARAM_*`, `require_login`, `require_capability`, `require_sesskey` for state changes, `format_string`/`format_text`/`s()` for output, `get_string()` for text.
- New user-facing strings go in `lang/en/local_moon.php`, next to related strings.
- New web services: class in `classes/external/` **and** entry in `db/services.php`; bump `$plugin->version` in `version.php` so Moodle registers them. Do the same for changes in `db/access.php` or `db/caches.php`.
- New elements: follow the structure of an existing element in `elements/`.
- JavaScript: edit `amd/src/*.js`. You cannot run Moodle's grunt here, so if you change AMD source, say in the PR that `amd/build` must be rebuilt with `npx grunt amd` in a Moodle checkout before merging.
- `assets/manage/index.js` is the built settings app (Vue). These changes were made in the bundle itself and must be repeated when the app is
  built again: uploads go to `upload.php` with the session key (no web service token), server errors of an upload are shown, the media window opens
  at the top folder, Enter in a field of the settings form does nothing, a link with `data-moon-field="name"` opens that setting,
  and so does the address `index.php#field-name`.
- Don't bump `$plugin->release` or edit `.github/workflows/` unless asked. Never commit secrets.

## Checks before you push

```bash
php -l path/to/changed-file.php
```
Full checks (phpcs, phpdoc, behat, phpunit) run in CI on the PR; mention anything you expect CI to flag.

## Pull requests
One topic per PR, title in English, imperative. Describe what changed, why, how it was checked,
and `Fixes #<issue>` when it closes an issue.
