# __Theme__ - Education theme for Moodle

A learning site made with the Moon theme kit. Describe your theme here.

__Theme__ is a child theme of Boost built on the Moon Framework (`local_moon`).

## Requirements
* Moodle 5.0 to 5.3, PHP 8.2 or higher
* Moon Framework (`local_moon`) __MOONRELEASE__ or higher

## Installation
1. Install `local_moon`, then `theme___theme__` (Site administration > Plugins > Install plugins).
2. On a new site (no courses, no site events) __Theme__ becomes the site theme and imports its demo content on the first page.
   On any other site it changes nothing but an empty main menu; import the demo content from
   **Site administration > Appearance > Themes > __Theme__ demo content**, or run
   `php theme/__theme__/cli/import_demo.php --settings --theme` (`--help` lists the options, `--remove` takes it all away again).

## Pages
Home, About, Contact, Events, Event, Pricing, Instructors, Questions and answers, Blog, Blog entry, Course categories, Course,
Activities, Log in, Reports and Administration are Moon layouts in `moon/main_layouts`. The extra pages open at
`/local/moon/page.php?id=about|contact|events|pricing|instructors|faq`. Edit any of them in the Moon layout builder.

## Moon elements of the theme kit
`local/moon/kit/elements/tk_*`: hero, course categories, courses, photo group, tiles, live lessons, price plans, newsletter form and copyright line.
The newsletter form sends the address to the site support contact; nothing is stored on the site.

## Styles
* `scss/_brand.scss`: colours, shapes, distances and fonts. Everything else is mixed from them by the theme kit.
* `scss/style.scss`: header, footer, page banner and home page of __Theme__.
* Shared styles, elements and templates are in `local_moon` (theme kit).

## Notes for the demo site
* Course prices use Moodle's "Enrolment on payment". To sell courses, enable that enrolment method and add a payment account.
* "Rating" and "Duration" on the course cards are course custom fields you fill in yourself; Moodle has no course rating of its own.
* The theme holds no photos: `pix/home` and `demo/images` are simple drawings in its colours. Choose your own pictures in the layout builder.
* The wide picture below the hero links to the About page. To show a film there, use the Moon element "Video Button".
* The theme uses the font of the visitor's system. Set another one in `scss/_brand.scss` (`$tk-display`, `$tk-body`).
