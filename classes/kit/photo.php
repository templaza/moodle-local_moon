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

/**
 * Pictures as uploaded, or any normal photo in a frame of the theme.
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */

namespace local_moon\kit;

/**
 * The choice "as uploaded" or "in a frame" of an element with a picture.
 *
 * A cut-out needs a picture without a background. For everybody else the theme cuts a normal photo to the shape of a frame:
 * the element only carries the classes, the shape is a matter of the styles (tk-framed in scss/theme-kit/_widgets.scss).
 *
 * @package   local_moon
 * @copyright 2026 TemPlaza
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU GPL v3 or later
 */
class photo {
    /** @var string[] Part of the photo that stays in the frame: value => label. */
    const FOCUS = [
        '' => 'kit_photo_focus_auto',
        'top' => 'kit_photo_focus_top',
        'bottom' => 'kit_photo_focus_bottom',
        'left' => 'kit_photo_focus_left',
        'right' => 'kit_photo_focus_right',
    ];

    /**
     * Options of the element.
     *
     * @return array name => field
     */
    public static function fields(): array {
        return [
            'tk_photo_style' => ['type' => 'list', 'label' => 'kit_photo_style', 'description' => 'kit_photo_style_desc',
                'default' => '', 'options' => ['' => 'kit_photo_auto', 'framed' => 'kit_photo_framed', 'plain' => 'kit_photo_plain']],
            'tk_photo_focus' => ['type' => 'list', 'label' => 'kit_photo_focus', 'default' => '', 'options' => self::FOCUS,
                'conditions' => "[tk_photo_style]!='plain'"],
        ];
    }

    /**
     * Whether an element "Image" stands in a place that a theme made for a cut-out: the panel above the footer.
     *
     * @param \local_moon\library\helper\registry $params
     * @return bool
     */
    public static function is_for_cutout($params): bool {
        return (bool) preg_match('/(^|\s)(tk-cta-photo|tk-footer-news__photo)(\s|$)/', (string) $params->get('customclass', ''));
    }

    /**
     * Classes for the box around the picture.
     *
     * Without a choice a normal photo gets the frame, and a cut-out or a drawing stays as it is.
     *
     * @param \local_moon\library\helper\registry $params
     * @param string $image Address of the picture. Empty for a place that shows any picture as uploaded unless the frame is chosen.
     * @return string Empty for a picture as uploaded.
     */
    public static function classes($params, string $image = ''): string {
        $style = $params->get('tk_photo_style', '');
        if ($style === 'plain' || ($style !== 'framed' && !picture::is_photo($image))) {
            return '';
        }
        $focus = (string) $params->get('tk_photo_focus', '');
        return 'tk-framed' . ($focus !== '' && isset(self::FOCUS[$focus]) ? ' tk-framed--' . $focus : '');
    }
}
