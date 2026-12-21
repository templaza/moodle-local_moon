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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * Element form: video.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

use local_moon\library\helper\moon_element;

/**
 * Moon element: video (ported from Astroid).
 */
class moon_element_video extends moon_element {
    /**
     * Element info.
     */
    public function __construct() {
        parent::__construct([
            'name' => 'video',
            'title' => 'Video',
            'description' => 'Video',
            'icon' => 'as-icon as-icon-camera',
            'category' => 'media',
            'element_type' => 'widget',
        ]);
    }

    /**
     * Form fields.
     */
    public function set_fields(): void {
        $this->set_field_set('general-settings');
        $this->add_field('widget_styles', [
            'type' => 'group',
            'label' => 'widget_styles',
        ]);
        $this->add_field('video_type', [
            'group' => 'general',
            'type' => 'list',
            'label' => 'video_type',
            'options' => [
                'url' => 'video_url',
                'local' => 'video_local',
            ],
            'default' => 'url',
        ]);
        $this->add_field('url', [
            'group' => 'general',
            'type' => 'text',
            'label' => 'video_button_url',
            'attributes' => [
                'hint' => 'https://www.youtube.com/watch?v=xxxxx',
            ],
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('mp4_video', [
            'group' => 'general',
            'type' => 'media',
            'label' => 'video_mp4',
            'attributes' => [
                'media' => 'videos',
            ],
            'conditions' => '[video_type]==\'local\'',
        ]);
        $this->add_field('ogv_video', [
            'group' => 'general',
            'type' => 'media',
            'label' => 'video_ogv',
            'attributes' => [
                'media' => 'videos',
            ],
            'conditions' => '[video_type]==\'local\'',
        ]);
        $this->add_field('video_title', [
            'group' => 'widget_styles',
            'type' => 'text',
            'label' => 'video_title',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('show_rel_video', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'show_related_videos',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('no_cookie', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'no_cookie',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('youtube_shorts', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'add_youtube_shorts',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('aspect_ratio', [
            'group' => 'widget_styles',
            'type' => 'list',
            'label' => 'youtube_aspect_ratio',
            'options' => [
                '1x1' => '1x1',
                '4x3' => '4x3',
                '16x9' => '16x9',
                '21x9' => '21x9',
            ],
            'default' => '16x9',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('vimeo_show_author', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'vimeo_show_author',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('vimeo_mute_video', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'vimeo_mute_video',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('vimeo_show_author_profile', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'vimeo_show_author_profile',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('vimeo_show_video_title', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'vimeo_show_title',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '0',
            'conditions' => '[video_type]==\'url\'',
        ]);
        $this->add_field('show_control', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'video_show_control',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('video_loop', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'video_video_loop',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('video_mute', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'video_video_mute',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
            'conditions' => '[video_type]==\'local\'',
        ]);
        $this->add_field('autoplay_video', [
            'group' => 'widget_styles',
            'type' => 'radio',
            'label' => 'autoplay',
            'attributes' => [
                'role' => 'switch',
            ],
            'default' => '1',
        ]);
        $this->add_field('video_poster', [
            'group' => 'widget_styles',
            'type' => 'media',
            'label' => 'video_poster',
            'attributes' => [
                'media' => 'images',
            ],
            'conditions' => '[video_type]==\'local\'',
        ]);
    }
}
