# Moon Kit

The Moon Kit is the shared layer of local_moon for Moon based themes. A theme only declares its brand (design tokens, logo, layouts) and gets the Moodle page styles, the course list, the user menu and the page behaviour from local_moon. Fixes made in the kit reach every theme at once.

theme_unilearn was the first theme built this way; most kit parts were extracted from it.

## Layers

```
local_moon (framework, shared)
  scss/kit/           design tokens + shared styles
  classes/output/     course_card, course_renderer (base class)
  classes/library/    features (opt-in page behaviour)
  templates/          course_card, usermenu_items
  cli/create_theme.php

theme_xxx (brand, thin)
  scss/_tokens.scss   brand values of the tokens
  scss/style.scss     brand-only styles
  moon/               Moon layouts and presets
  stubs               course renderer, user menu template, page_init, SCSS callback
```

Moodle only lets themes override renderers and core templates. So the logic lives in local_moon, and the theme keeps one-line stubs that extend or include it.

## Create a theme

```
php local/moon/cli/create_theme.php --name=acme --fullname="Acme Academy" [--from=moon]
```

Then visit *Site administration > Notifications* to install it, and choose it in the theme selector.

- `--from` copies the Moon layouts and presets of an existing theme. Use `--from=unilearn` to start from UniLearn's pages.
- Brand colours go in `theme/acme/scss/_tokens.scss`.

## Design tokens

Tokens are SCSS variables with `!default` values, defined in `scss/kit/_tokens.scss`. They are also exported as CSS custom properties `--moon-*`. A theme sets them in its `_tokens.scss`, which `scss::get_main_scss($theme, $tokens)` reads before Bootstrap, Moon and the kit.

Values must be plain: Bootstrap variables are not defined yet at that point.

| Token | Use |
|---|---|
| `$moon-brand` | Main action colour |
| `$moon-brand-hover` | Hover of the brand colour |
| `$moon-brand-strong` | Strong brand surfaces (dark buttons) |
| `$moon-brand-soft` | Soft brand background (hover rows, badges) |
| `$moon-brand-text` | Brand colour for text on light backgrounds |
| `$moon-accent` | Accent on dark surfaces |
| `$moon-heading` | Headings |
| `$moon-ink` | Body text |
| `$moon-muted` | Secondary text |
| `$moon-surface` | Cards, menus |
| `$moon-surface-alt` | Alternate background |
| `$moon-surface-hover` | Hovered rows and bars |
| `$moon-border` | Default border |
| `$moon-border-strong` | Stronger border |
| `$moon-success` | Success colour ("Free" price) |
| `$moon-radius`, `$moon-radius-sm` | Radii |
| `$moon-shadow` | Shadow |
| `$moon-dark-bg`, `-alt`, `-card`, `-card-hover`, `-footer` | Dark mode surfaces |
| `$moon-dark-border`, `-ink`, `-muted`, `-shadow` | Dark mode borders, text and shadow |
| `$moon-dark-accent`, `-accent-strong`, `-accent-soft`, `-accent-alt`, `-indicator` | Dark mode accents |
| `$moon-dark-success` | Success colour in dark mode |

Components also have their own variables, which default to the tokens:
- `$moon-course-card-*`
- `$moon-catbar-bg`, `$moon-catcount-bg`
- `$moon-usermenu-active-bg`
- `$moon-drawer-divider`, `$moon-drawer-dark-color`

Theme colour settings from the Moon layout builder are compiled with their **light** values. Dark mode is applied at runtime with CSS variables (`[data-bs-theme="dark"]`).

## Shared styles (`scss/kit/`)

| File | Content |
|---|---|
| `_moodle-ui.scss` | Moodle pages: forms, autocomplete, Edit mode switch, buttons, course secondary menu, management pages, restore tables, banners, Courses / Profile / Calendar / Blog list, dark mode |
| `_course-card.scss` | Course card (`.moon-course-card__*`), course list wrapper, category bars and counts |
| `_usermenu.scss` | User menu and its identity card (`.moon-usermenu-head__*`) |
| `_header.scss` | Light/dark row of the mobile menu (`.moon-drawer-colormode`) |

Class names of kit components start with `moon-`.

## Renderers and templates

- **Course list.** In the theme, `classes/output/core/course_renderer.php` contains:
  ```php
  class course_renderer extends \local_moon\output\course_renderer {}
  ```
  It provides:
  - course cards on the Courses page;
  - course counts on category bars;
  - the first category level opened with its courses;
  - a flat, paginated list for `/course/index.php?categoryid=N`.
- **Course card data.** `\local_moon\output\course_card::export($course)` returns:
  - category, instructor;
  - real price from paid enrolment methods, or "Free";
  - lessons (visible activities);
  - learners;
  - the button label (Continue / View course / Enroll now).
  
  With `theme_<name> | demolearners = 1` a demo site shows symbolic learner numbers, stable per course. The template is `local_moon/course_card`.
- **User menu.** In the theme, `templates/core/user_action_menu_items.mustache` contains `{{> local_moon/usermenu_items }}`. This adds the identity card (avatar, name, email).

## Page features

In the theme's `page_init`:

```php
\local_moon\library\features::page_init($page, \local_moon\library\features::ALL);
```

Or list only the features you want:

| Feature | What it does |
|---|---|
| `boost_loader` | Loads `theme_boost/loader` (combobox menus, help popovers, tooltips) |
| `admin_layout` | Management pages use the "admin" layout (course tabs, site home settings, site reports, question/content banks, activity tabs) |
| `section_secondary_nav` | The single section page gets the course secondary menu |
| `editmode_in_header` | Edit mode switch in the header on ≥ 992px, kept before the light/dark switch |
| `usermenu_email` | Email in the user menu identity card |
| `moremenu_active_fix` | Correct highlighted item when items overflow into "More" |
| `moremenu_relayout` | Recalculates the menu overflow when fonts load or the header width changes |
| `signin_label` | "Sign in" for guests |
| `colormode_in_drawer` | Light/dark switch in the mobile menu below 992px |

## Roadmap

These parts are still in theme_unilearn and will move next:
- **Motion kit:** fade-up, stagger, counters and sequences driven by data attributes / element options.
- **Blog:** list cards, entry page, "Other posts", share tags.
- **Events:** list, detail page, sidebar, related events.
- **Content elements:** contact info, map, logo strip, team.
- **Shared components:** share buttons, section head with "View all".
