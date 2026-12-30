<div align="center">

# 🌙 Moon Framework for Moodle

**Design a beautiful, modern Moodle site without writing code, and build Moodle themes faster when you do.**

[![GitHub release](https://img.shields.io/github/release/templaza/moodle-local_moon.svg)](https://github.com/templaza/moodle-local_moon/releases/latest)
[![Downloads](https://img.shields.io/github/downloads/templaza/moodle-local_moon/total.svg)](https://github.com/templaza/moodle-local_moon/releases)
[![Moodle 4.5 – 5.x](https://img.shields.io/badge/Moodle-4.5%20%E2%80%93%205.x-f98012.svg)](https://moodle.org)
[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777bb4.svg)](https://www.php.net)
[![License: GPL v3](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](https://www.gnu.org/licenses/gpl-3.0)

[Website](https://moonframe.work) · [Documentation](https://docs.moonframe.work) · [Download](https://github.com/templaza/moodle-local_moon/releases/latest) · [Theme Moon](https://github.com/templaza/moodle-theme_moon) · [Report an issue](https://github.com/templaza/moodle-local_moon/issues)


<sub>The default front page of Theme Moon, built entirely with Moon Framework widgets. It follows the user's light or dark mode.</sub>

</div>

---

## What is Moon Framework?

Moon Framework (`local_moon`) brings the drag-and-drop design workflow of
[Astroid Framework](https://github.com/templaza/astroid-framework), TemPlaza's popular Joomla template framework, to
**Moodle LMS**. It is a local plugin that powers Moon-based themes such as
[Theme Moon](https://github.com/templaza/moodle-theme_moon) and gives them:

- a **visual layout builder** for every Moodle page type, from the front page to the course page,
- **80+ ready-made widgets** for courses, events, blogs, marketing sections and more,
- **a complete set of theme options** for colours, typography, header, dark mode and effects,
- the **Moon Kit**, a toolkit that lets developers ship a complete Moodle theme in hours instead of weeks.

Moodle stays Moodle: courses, activities, enrolments, the mobile app and every core page keep working as
usual. Moon only changes how your site looks and how fast you can change it.

## Who is it for?

| You are… | Moon gives you… |
| --- | --- |
| **A school, university or training company** | A professional, on-brand learning site that you edit yourself, with light and dark mode, without hiring a front-end developer for every change. |
| **A Moodle administrator** | One settings screen for layout, colours, fonts and header, with presets and import/export to copy a design between sites. |
| **A designer or agency** | Sections, rows, columns and widgets you drag into place, responsive controls per breakpoint, animations and custom SCSS when you need the last 5%. |
| **A theme developer** | Design tokens, shared styles, renderers, page features and a CLI that creates a new Moon-based theme for you. |

## Features

### 🧱 Layout Builder
- Drag-and-drop **sections, rows, columns and widgets** with live settings for each item.
- **Sub-layouts** for reusable parts such as headers and footers.
- Separate layouts for Moodle's page types: front page, course, in course, course category, admin,
  report, popup, print, maintenance and more.
- Per-breakpoint **responsive controls** (show, hide, column widths, spacing) and customisable breakpoints.
- Background images, videos, parallax and gradients for any section.

### 🎨 Design and styling
- **Light and dark colour mode**, with an optional switch for users and colour transformation between modes.
- **Typography** controls with Google Fonts and your own uploaded fonts, per element (body, headings, menus).
- **Theming**: Bootstrap colour palette, design tokens and **SCSS overrides** compiled by Moodle.
- **Presets**: save a whole design, switch between designs, import and export settings as a file.
- **Custom code**: your own CSS and SCSS, written in a built-in code editor.
- **RTL support** and accessible, responsive markup.

### 🧭 Header, navigation and site-wide options
- Logo options with **SVG logo** support, mobile logo and sticky header.
- Header modes, off-canvas menu, header blocks and a polished user menu.
- Preloader, back-to-top button, web app manifest, social profiles and contact details.
- **Animation and cursor effects**: reveal on scroll, counters, typed words, tilt, spotlight and scroll progress.
- **Smooth scroll** (Lenis), **cursor effects**, a **cookie consent** notice and **animated backgrounds** (waves, particles) for any section.

### 🧩 80+ widgets
Drop them into any layout. Each widget has its own design options and inherits your colours and fonts.

| Group | Widgets |
| --- | --- |
| **Moon FX (marketing sections)** | Hero – Aurora, Section heading, Feature cards, Process steps, Testimonial wall, FAQ, Call to action – Glow, Statistics band, Logo strip, Pricing plans, Team members |
| **Courses** | Featured courses (latest, by category or hand-picked), Course by category, Course by category tab, Course popular |
| **Events and blog** | Events grid, Event detail, Event info sidebar, Other events, Blog recent, Blog – Other posts |
| **Content** | Heading, Animated heading, Text, Button, Image, SVG, Icons, List, Listing Pro, Navigation, Divider, Accordion, Grid, UK grid, Gallery, Counter, Countdown, Progress, Pie progress, Testimonials, Pricing table, Video, Video button, Circle text, Run text, Marquee, Shape, Toast, Timeline, Horizontal timeline, Steps, Opening hours, Event dates, Estimator, Finder, Content filter, Popup, Tabs, Table, Flip box, Search, Codepen, Raw HTML |
| **Galleries** | Image group, Flex gallery, UK gallery, Hover motion gallery, Image motion cursor, Before / After, Hotspot, Lottie |
| **Sliders (Swiper and UIkit)** | Slideshow, Image carousel, Art slider, Accordion slider, Stage slider, UK slider, UK image carousel, UK image, UK testimonials, UK pricing table, UK event |
| **Contact** | Contact form, Contact info, Contact map, Map (Google Maps or OpenStreetMap) |
| **Moodle page parts** | Main content, Blocks, Menu, Header, Full header, Breadcrumb, Course content header and footer, Activity header, Activity navigation |

See every widget and its options in the [widget documentation](https://docs.moonframe.work/category/widgets).

### ⚡ Built for Moodle
- Works on **Moodle 4.5 to 5.x**, including the new `public/` folder layout of Moodle 5.1 and later.
- Uses Moodle's own APIs: capabilities, caches, web services, the privacy API and the SCSS compiler.
- Checked on every pull request with `moodle-plugin-ci` (coding style, PHPDoc, Mustache, Grunt) on
  PostgreSQL and MariaDB.

## Requirements

| | |
| --- | --- |
| **Moodle** | 4.5 or later, 5.x |
| **PHP** | 8.1 or later, within the range your Moodle version supports (Moodle 5.x needs PHP 8.2+) |
| **Database** | Any database your Moodle version supports (PostgreSQL, MariaDB, MySQL) |
| **PHP settings** | `max_input_vars` of at least **5000** (the settings screen sends many fields at once), `memory_limit` 512M recommended |
| **Theme** | A Moon-based theme, for example [Theme Moon](https://github.com/templaza/moodle-theme_moon) |

## Installation

> [!IMPORTANT]
> Install **Moon Framework first, then the theme**. The theme depends on this plugin.

### From the Moodle admin screen

1. Download `local_moon-<version>.zip` from the [latest Moon Framework release](https://github.com/templaza/moodle-local_moon/releases/latest).
2. Go to **Site administration › Plugins › Install plugins**, upload the zip and finish the upgrade.
   It installs as `local/moon`.
3. Download the theme zip from the [latest Theme Moon release](https://github.com/templaza/moodle-theme_moon/releases/latest)
   and install it the same way. It installs as `theme/moon`.
4. Go to **Site administration › Appearance › Themes** and select **Moon**.
5. Purge all caches (**Site administration › Development › Purge caches**).

### With Git

```bash
# Moodle 4.x and 5.0: run from the Moodle root
git clone https://github.com/templaza/moodle-local_moon.git local/moon
git clone https://github.com/templaza/moodle-theme_moon.git theme/moon

# Moodle 5.1 and later: plugins live in the public/ folder
git clone https://github.com/templaza/moodle-local_moon.git public/local/moon
git clone https://github.com/templaza/moodle-theme_moon.git public/theme/moon

php admin/cli/upgrade.php
php admin/cli/purge_caches.php
```

Full guide: [Installation](https://docs.moonframe.work/getting-started/installation).

## Getting started

1. Open **Site administration › Appearance › Themes › Moon** (or any Moon-based theme). This opens the
   **Moon Framework settings** screen.
2. Pick a **preset**, then adjust **Colours**, **Typography** and **Header** to match your brand.
3. Open **Layout**, choose a page type (for example the front page) and drag widgets into place.
4. Save. Your changes are live, no file editing and no theme rebuild needed.

New to Moon? Start with [Layout Manager for dummies](https://docs.moonframe.work/getting-started/layout-manager-for-dummies)
and the [Layout Builder guide](https://docs.moonframe.work/layout-builder/layout-builder).

## For theme developers: the Moon Kit

The Moon Kit lets you build a complete Moodle theme on top of Moon with only design tokens and a brand
stylesheet. Moon provides the rest: shared SCSS for Moodle's UI, course cards, blocks, the user menu,
renderers, templates, motion and page features.

Create a new theme in one command:

```bash
php local/moon/cli/create_theme.php --name=acme --fullname="Acme Academy"
```

This writes `theme/acme` with brand values, a sample home page and inner pages in the design of UniLearn, neutral pictures, demo content and
`cli/pack.php`, which makes the installation zip. It needs no other theme. Set the colours with `--brand`, `--dark`,
`--soft` and `--accent`, or copy the layouts of an installed theme with `--from=THEME`. Visit
**Site administration › Notifications** to install it; a new site gets the demo content by itself.

### The theme kit

A theme with `"kit": "theme"` in its `config.json` also uses the parts that finished themes share. Other themes are not affected.

| Part | Where |
| --- | --- |
| Demo content: import, removal that keeps the content of the site, automatic setup of a new site | `classes/kit/demo/` |
| Widgets such as hero, course cards, pricing, newsletter | `kit/elements/`; a theme replaces one with `elements/NAME` |
| Templates and renderers of the inner pages | `templates/kit/`, `classes/kit/` |
| Styles from the brand values, dark mode, spacing | `scss/theme-kit/`; the values of a theme are in `scss/_brand.scss` |
| Left side of the login page | elements of the layout `login` with these classes: `tk-login__art` (picture over the full width at the foot), `tk-login__small` (small picture beside the logo on phones), `tk-login__forgot` (heading for the page "Forgotten password") |
| Any normal photo in a frame of the theme, instead of a cut-out | option "Kind of picture" of the hero and of the image widget; the class `tk-framed`, the shape is in the styles of the theme |
| Files of a new theme | `kit/skeleton/` |

#### Courses page with filters and a detail page for every course

Add `"coursepages": true` to `config.json`, next to `"kit": "theme"`. Without it nothing changes. With it:

- `/course/index.php` and every category page show one list of cards with a search field, sorting and filters for subject, level,
  price, teacher and topic (course tags). Only courses and categories that the person may see are listed and counted.
- `/course/info.php?id=…`, open to everybody, and the enrolment page `/enrol/index.php` for people who are not in the course yet, show the
  course in full: price, facts, content, teachers, questions and the ways to enrol.

Create the fields you want in **Site administration › Courses › Course custom fields**; what a course leaves empty is not shown.

| Short name | Type | Shown as |
| --- | --- | --- |
| `level` | Dropdown menu | Filter, card and facts |
| `label` | Short text | Small label such as "New" |
| `duration`, `effort`, `language` | Short text | Facts: length (also on the card), study time such as "2 hours a week", language |
| `certificate` | Checkbox | Facts, and a drawn sample of the certificate with the names of the course and the site |
| `about` | Text area | "About This Course" |
| `outcomes`, `requirements` | Text area | "What You Will Learn", "What You Need", one item per line |
| `faq` | Text area | "Questions and Answers": a heading, a bold line or a line that ends with "?" is a question, the text below it the answer |
| `introvideo` | Short text | Address of a video on YouTube or Vimeo, or of a video file |

A course that starts later shows the day it opens (Moodle's course start date). The profile text of the teachers appears after you switch on
**Site administration › Plugins › Local plugins › Moon Framework › Teacher profile on course pages**; a user profile field with the short name
`degree` that everybody may see is shown with it. The summary of a section is its introduction in the course content. Site administrators keep
Moodle's own menus.

The banner of the detail page has three styles: `colour`, `photo` (the picture of the course behind header and title) and `video` (a large
introduction video). `"coursehead"` in `config.json` chooses the one of the theme, a setting of Moon Framework lets a site choose another.
For `photo`, set `--tk-cp-header` to the height of the header when it is not 110 px (96 px on phones and tablets).
`--tk-cp-top` is the distance from the banner to the content of the Courses page, the detail page and the learning page. It is
the same as on every other inner page: `$tk-top`, `$tk-top-tablet` and `$tk-top-phone` (80, 64 and 48 px). A theme whose banner has a wavy
edge sets these three SCSS variables, minus the height of the wave.

#### Link "Buy me a coffee"

The settings page of a theme shows it at the top and at the end. `"donatelink": false` in `config.json` leaves it out; new themes of
`create_theme.php` have this line.

#### Learning page of a course

Add `"learningpage": true` next to `"coursepages": true`. Without it the course page stays as it is. With it `/course/view.php` has:

- a head with the picture, name, summary and teacher of the course, the progress of the learner ("4 of 8 lessons done") and one button to
  the next lesson. It counts the activities with completion tracking. A course without completion tracking shows no progress, and the button
  leads to the activity opened last;
- a menu beside the lessons: course index, dates of the next weeks from the calendar, the facts of the course, the certificate
  (`mod_customcert` or `mod_coursecertificate`) and the teacher. A part without content is left out. The drawer with the course index stays on
  the pages of the activities;
- sections with the number of finished lessons, which open and close with a click on their title bar. On the first visit only the section with
  the next lesson is open, later Moodle remembers what the learner opened;
- on phones and tablets the parts of the menu as tabs, and a bar with the button when the head is out of sight.

It works in edit mode, in the topics and weekly formats and in other formats that have a course index. The page of one section
(`/course/section.php`) shows its activities in the same style.

Switch on shared behaviour from your theme's `page_init`:

```php
function theme_acme_page_init(moodle_page $page) {
    \local_moon\library\features::page_init($page, \local_moon\library\features::ALL);
}
```

Learn more:
- [Moon Kit introduction](https://docs.moonframe.work/moon-kit/introduction) ·
  [Create a theme](https://docs.moonframe.work/moon-kit/create-a-theme) ·
  [Design tokens](https://docs.moonframe.work/moon-kit/design-tokens) ·
  [Page features](https://docs.moonframe.work/moon-kit/page-features)
- [Create your own widget](https://docs.moonframe.work/developer-guide/create-a-widget) and the
  [widget field reference](https://docs.moonframe.work/developer-guide/widget-fields)
- [moodle-theme_moon](https://github.com/templaza/moodle-theme_moon) and
  [moodle-theme_unilearn](https://github.com/templaza/moodle-theme_unilearn) are complete example themes.

## Project structure

| Path | Contents |
| --- | --- |
| `classes/library/` | Framework core: theme, document, layout builder, elements, helpers, Moon Kit features |
| `classes/external/` | Web services used by the settings screen (registered in `db/services.php`) |
| `elements/<name>/` | Widgets: `config.php` (options) and `render.php` (output) |
| `options/` | Theme option groups shown in the settings screen |
| `scss/` | Framework styles and the Moon Kit (`scss/kit/`) |
| `templates/` | Mustache templates |
| `amd/src/` | AMD JavaScript (built files in `amd/build/`) |
| `kit/`, `classes/kit/`, `scss/theme-kit/` | The theme kit, see above |
| `cli/` | Command line tools, such as `create_theme.php` |

## Contributing

Bug reports, ideas and pull requests are welcome.

1. Fork the repository and create a branch from `main`.
2. Follow the [Moodle coding style](https://moodledev.io/general/development/policies/codingstyle).
   CI runs `moodle-plugin-ci` with phpcs and phpdoc at zero warnings.
3. If you change `amd/src/`, rebuild `amd/build/` with `npx grunt amd` in a Moodle checkout.
4. If you change `db/`, bump `$plugin->version` in `version.php`.
5. Open a pull request that explains what changed and how you tested it.

Please report bugs in [GitHub Issues](https://github.com/templaza/moodle-local_moon/issues) with your
Moodle version, PHP version, theme and steps to reproduce.

## Browser support

Chrome 64+, Firefox 58+, Edge 14+ (Chromium), Safari 10+, plus current mobile browsers.

## Credits

Moon Framework is made by [TemPlaza](https://www.templaza.com), the team behind
[Astroid Framework](https://github.com/templaza/astroid-framework). It ships with Bootstrap, UIkit, Swiper,
GSAP, Font Awesome, Monaco Editor, TinyMCE and Vue. See [`thirdpartylibs.xml`](thirdpartylibs.xml)
for versions and licences.

## License

Moon Framework is free software, released under the [GNU General Public License v3 or later](LICENSE).
