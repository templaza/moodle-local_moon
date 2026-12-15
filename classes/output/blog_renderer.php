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

namespace local_moon\output;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/blog/renderer.php');

/**
 * Moon Kit blog renderer: compact cards on the blog list, the "Single blog" design on the entry page
 * (template local_moon/blog_entry). A theme uses it with a stub:
 * class theme_xxx_core_blog_renderer extends \local_moon\output\blog_renderer {}.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class blog_renderer extends \core_blog_renderer {

    /**
     * Renders a blog entry
     *
     * @param blog_entry $entry
     * @return string The table HTML
     */
    public function render_blog_entry(\blog_entry $entry) {
        // BL1–BL5: the list page uses compact cards (image, date, title, excerpt).
        if (optional_param('entryid', 0, PARAM_INT) != $entry->id) {
            return $this->render_blog_card($entry);
        }
        // BE3–BE8: the entry page follows the "Single blog" design (local_moon/blog_entry).
        return $this->render_from_template('local_moon/blog_entry', $this->blog_entry_context($entry));
    }

    /**
     * BE3–BE8: context for the local_moon/blog_entry template (blog entry page).
     *
     * @param blog_entry $entry
     * @return array
     */
    protected function blog_entry_context(\blog_entry $entry): array {
        global $CFG;

        $entryurl = new \moodle_url('/blog/index.php', ['entryid' => $entry->id]);
        $title = format_string($entry->subject);
        $state = $entry->renderable->unassociatedentry ? 'draft' : $entry->publishstate;

        // First image attachment = the large picture; other attachments are listed as files.
        $imageurl = '';
        $files = [];
        foreach ($entry->renderable->attachments ?? [] as $attachment) {
            $url = $attachment->url instanceof \moodle_url ? $attachment->url->out(false) : (string) $attachment->url;
            if ($imageurl === '' && !empty($attachment->file) && $attachment->file->is_valid_image()) {
                $imageurl = $url;
                continue;
            }
            $files[] = ['url' => $url, 'name' => s($attachment->filename)];
        }

        // Only entries that are not visible to everyone get an audience label.
        $audience = '';
        if ($state === 'draft') {
            $audience = get_string('publishtonoone', 'blog');
        } else if ($state === 'site') {
            $audience = get_string('publishtosite', 'blog');
        }

        $content = format_text($entry->summary, $entry->summaryformat, ['overflowdiv' => true]);
        $externallink = '';
        if (!empty($entry->uniquehash)) {
            // Uniquehash is used as a link to an external blog.
            $externallink = clean_param($entry->uniquehash, PARAM_URL);
        }

        // BE6: tags of the entry.
        $tags = [];
        foreach (\core_tag_tag::get_item_tags('core', 'post', $entry->id) as $tag) {
            $tags[] = ['name' => $tag->get_display_name(), 'url' => $tag->get_view_url()->out(false)];
        }

        // BE6: share links.
        $share = kit_strings::share_links($entryurl->out(false), $title);

        // BE7: icon edit / delete buttons for users who may change the entry.
        $actions = [];
        if ($entry->renderable->usercanedit) {
            if (empty($entry->uniquehash)) {
                $editurl = new \moodle_url('/blog/edit.php', ['action' => 'edit', 'entryid' => $entry->id]);
                $actions[] = ['url' => $editurl->out(false), 'label' => get_string('edit'),
                    'icon' => $this->output->pix_icon('i/edit', ''), 'delete' => false];
            }
            $deleteurl = new \moodle_url('/blog/edit.php', ['action' => 'delete', 'entryid' => $entry->id]);
            $actions[] = ['url' => $deleteurl->out(false), 'label' => get_string('delete'),
                'icon' => $this->output->pix_icon('t/delete', ''), 'delete' => true];
        }

        $date = trim(preg_replace('/\s+/', ' ', userdate($entry->created, '%B %e, %Y')));

        // BF4: author next to the date, with an estimated reading time (about 200 words per minute).
        $author = $entry->renderable->user;
        $authorname = fullname($author, has_capability('moodle/site:viewfullnames', \context_system::instance()));
        if (method_exists('\\core\\user', 'can_view_profile')) {
            $canviewprofile = \core\user::can_view_profile($author); // Moodle 5.3+.
        } else {
            require_once($CFG->dirroot . '/user/lib.php');
            $canviewprofile = user_can_view_profile($author);
        }
        $authorurl = $canviewprofile ? (new \moodle_url('/user/profile.php', ['id' => $author->id]))->out(false) : '';
        $plain = trim(html_entity_decode(strip_tags((string) $entry->summary), ENT_QUOTES, 'UTF-8'));
        $words = count(preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY));
        $readtime = max(1, (int) ceil($words / 200));

        // BF3: no comments card when there are no comments and the user may not add one.
        $comments = '';
        if (!empty($entry->renderable->comment)) {
            $comment = $entry->renderable->comment;
            if ($comment->count() > 0 || $comment->can_post()) {
                $comments = $comment->output(true);
            }
        }

        return [
            'id' => $entry->id,
            'state' => $state,
            'title' => $title,
            'imageurl' => $imageurl,
            'date' => $date,
            'datetime' => date('c', $entry->created),
            'calendaricon' => $this->output->pix_icon('i/calendar', ''),
            'readtime' => kit_strings::get('blog_readtime', $readtime),
            'authorname' => $authorname,
            'authorurl' => $authorurl,
            'authorpicture' => $this->output->user_picture($author, ['size' => 56, 'link' => false, 'alttext' => false,
                'class' => 'moon-blog-entry__avatar']),
            'audience' => $audience,
            'externalblogtext' => $entry->renderable->externalblogtext ?? '',
            'content' => $content,
            'externallink' => $externallink,
            'files' => $files,
            'hasfiles' => !empty($files),
            'associations' => $this->blog_entry_associations($entry),
            'unassociated' => $entry->renderable->unassociatedentry
                ? get_string('associationunviewable', 'blog') : '',
            'tags' => $tags,
            'hastags' => !empty($tags),
            'share' => $share,
            'actions' => $actions,
            'hasactions' => !empty($actions),
            'comments' => $comments,
            'strings' => [
                'tags' => kit_strings::get('blog_tags'),
                'share' => kit_strings::get('blog_share'),
                'linktooriginal' => get_string('linktooriginalentry', 'blog'),
                'attachments' => get_string('files'),
                'comments' => get_string('comments'),
                'by' => kit_strings::get('blog_by'),
            ],
        ];
    }

    /**
     * Course / activity associations of an entry (when blog associations are enabled), as HTML.
     *
     * @param blog_entry $entry
     * @return string
     */
    protected function blog_entry_associations(\blog_entry $entry): string {
        global $CFG;
        if (empty($CFG->useblogassociations) || empty($entry->renderable->blogassociations)) {
            return '';
        }
        $courses = [];
        $modules = [];
        foreach ($entry->renderable->blogassociations as $assocrec) {
            $icon = $this->output->action_icon($assocrec->url, $assocrec->icon, null, [], true);
            if ($assocrec->contextlevel == CONTEXT_COURSE) {
                $courses[] = $icon;
            } else if ($assocrec->contextlevel == CONTEXT_MODULE) {
                $modules[] = get_string('associated', 'blog', $assocrec->type) . ': ' . $icon;
            }
        }
        $lines = [];
        if ($courses) {
            $lines[] = get_string('associated', 'blog', get_string('course')) . ': ' . implode(', ', $courses);
        }
        return implode('<br>', array_merge($lines, $modules));
    }

    /**
     * BL1–BL5: entry card on the blog list page.
     *
     * Only the (clickable) image, date label, title and excerpt. Icon edit/delete buttons are only shown
     * to users with permission. The entry detail page still uses the full render_blog_entry().
     *
     * @param blog_entry $entry
     * @return string
     */
    protected function render_blog_card(\blog_entry $entry) {
        $entryurl = new \moodle_url('/blog/index.php', ['entryid' => $entry->id]);
        $title = format_string($entry->subject);
        $state = $entry->renderable->unassociatedentry ? 'draft' : $entry->publishstate;

        // Column: keep the ?column= parameter as before.
        $colclass = 'col-lg-4 col-sm-6 ';
        $column = optional_param('column', 0, PARAM_INT);
        if ($column == 1) {
            $colclass = 'col-lg-12 col-sm-12 ';
        } else if ($column == 2) {
            $colclass = 'col-lg-6 col-sm-12 ';
        } else if ($column == 3) {
            $colclass = 'col-lg-4 col-sm-12 ';
        }

        // Image: first image attachment.
        $imageurl = '';
        if (!empty($entry->renderable->attachments)) {
            foreach ($entry->renderable->attachments as $attachment) {
                if (!empty($attachment->file) && $attachment->file->is_valid_image()) {
                    $imageurl = $attachment->url;
                    break;
                }
            }
        }

        // Icon edit/delete buttons (BL5).
        $actions = '';
        if ($entry->renderable->usercanedit) {
            if (empty($entry->uniquehash)) {
                $actions .= \html_writer::link(
                    new \moodle_url('/blog/edit.php', ['action' => 'edit', 'entryid' => $entry->id]),
                    $this->output->pix_icon('i/edit', get_string('edit')),
                    ['class' => 'moon-post-card-action', 'title' => get_string('edit')]
                );
            }
            $actions .= \html_writer::link(
                new \moodle_url('/blog/edit.php', ['action' => 'delete', 'entryid' => $entry->id]),
                $this->output->pix_icon('t/delete', get_string('delete')),
                ['class' => 'moon-post-card-action moon-post-card-action-delete', 'title' => get_string('delete')]
            );
            $actions = \html_writer::div($actions, 'moon-post-card-actions');
        }

        $o = \html_writer::start_div($colclass . $state);
        $o .= \html_writer::start_tag('article', [
            'class' => 'forumpost blog_entry blog moon-post-card ' . $state,
            'id' => 'b' . $entry->id,
        ]);

        if ($imageurl || $actions) {
            $o .= \html_writer::start_div('moon-post-card-media' . ($imageurl ? '' : ' moon-post-card-media-empty'));
            if ($imageurl) {
                $o .= \html_writer::link($entryurl,
                    \html_writer::empty_tag('img', ['src' => $imageurl, 'alt' => '', 'loading' => 'lazy']),
                    ['class' => 'moon-post-card-image', 'tabindex' => '-1', 'aria-hidden' => 'true']);
            }
            $o .= $actions;
            $o .= \html_writer::end_div();
        }

        $o .= \html_writer::start_div('moon-post-card-body');

        // Date label (BL2): "November 10, 2026".
        $date = userdate($entry->created, '%B %d, %Y');
        $o .= \html_writer::div(
            $this->output->pix_icon('i/calendar', '', 'moodle', ['class' => 'moon-post-card-date-icon']) .
            \html_writer::tag('time', $date, ['datetime' => date('c', $entry->created)]),
            'moon-post-card-date'
        );

        $o .= \html_writer::tag('h3', \html_writer::link($entryurl, $title), ['class' => 'moon-post-card-title']);

        if (!empty($entry->renderable->externalblogtext)) {
            $o .= $this->output->container($entry->renderable->externalblogtext, 'externalblog');
        }

        // Excerpt (BL3): take enough text; CSS clamps it to 3 lines with "…".
        $summary = isset($entry->summary) ? trim(preg_replace('/\s+/u', ' ',
            html_entity_decode(strip_tags($entry->summary), ENT_QUOTES, 'UTF-8'))) : '';
        if ($summary !== '') {
            $o .= \html_writer::tag('p', s(shorten_text($summary, 220)), ['class' => 'moon-post-card-excerpt']);
        }

        if ($entry->renderable->unassociatedentry) {
            $o .= $this->output->container(get_string('associationunviewable', 'blog'), 'noticebox');
        }

        $o .= \html_writer::end_div();
        $o .= \html_writer::end_tag('article');
        $o .= \html_writer::end_div();

        return $o;
    }

    /**
     * Renders an entry attachment
     *
     * Print link for non-images and returns images as HTML
     *
     * @param blog_entry_attachment $attachment
     * @return string List of attachments depending on the $return input
     */
    public function render_blog_entry_attachment(\blog_entry_attachment $attachment) {
        // Image attachments don't get printed as links.
        $attrs = ['src' => $attachment->url, 'alt' => ''];
        $o = \html_writer::empty_tag('img', $attrs);
        $class = 'attachedimages';

        return $this->output->container($o, $class);
    }
}
