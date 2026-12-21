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
 * Element output: video.
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;

$params = $this->params;
$element = $this;

$video_type             = $params->get('video_type', 'url');
$url                    = $params->get('url', '');
$mp4_video              = $params->get('mp4_video', '');
$ogv_video              = $params->get('ogv_video', '');

$no_cookie              = $params->get('no_cookie', 0);
$show_rel_video         = $params->get('show_rel_video', 0);
$youtube_shorts         = $params->get('youtube_shorts', 0);
$aspect_ratio           = $params->get('aspect_ratio', '16x9');

$vimeo_show_author      = 'byline=' . $params->get('vimeo_show_author', 0);
$vimeo_mute_video       = 'muted=' . $params->get('vimeo_mute_video', 1);
$vimeo_show_author_profile = 'portrait=' . $params->get('vimeo_show_author_profile', 0);
$vimeo_show_video_title = 'title=' . $params->get('vimeo_show_video_title', 0);

$show_control           = $params->get('show_control', 1);
$video_loop             = $params->get('video_loop', 1);
$video_mute             = $params->get('video_mute', 1);
$autoplay_video         = $params->get('autoplay_video', 1);
$video_poster           = $params->get('video_poster', '');
$video_title            = '';

if ($url)
{
    $video = parse_url($url);

    $youtube_no_cookie = $no_cookie ? '-nocookie' : '';

    if(array_key_exists('host', $video)) {
        switch ($video['host'])
        {
            case 'youtu.be':
                $id 		 = trim($video['path'], '/');
                $src 		 = '//www.youtube' . $youtube_no_cookie . '.com/embed/' . $id . '?iv_load_policy=3&rel=' . ($show_rel_video ? 1 : 0);
                $video_title = $params->get('video_title', 'Youtube Video');
                break;

            case 'www.youtube.com':
            case 'youtube.com':
                $query = [];
                $playlist_id = null;
                if(array_key_exists('query', $video)) {
                    parse_str($video['query'], $query);
                }

                if($video['path'] === '/playlist') {
                    if (preg_match('/\blist=([^&]+)/', $video['query'], $matches)) {
                        $playlist_id = $matches[1];
                    }
                }

                $src 		 = '';

                if($playlist_id) {
                    $src 	 = '//www.youtube.com/embed/?listType=playlist&list=' . $playlist_id;
                } else {
                    $id  		 = ($youtube_shorts) ? str_replace('/shorts/', "", $video['path']) : $query['v'];
                    $src 	 = '//www.youtube' . $youtube_no_cookie . '.com/embed/' . $id . '?iv_load_policy=3&rel=' . ($show_rel_video ? 1 : 0);
                }

                $video_title = $params->get('video_title', 'Youtube Video');
                break;

            case 'vimeo.com':
            case 'www.vimeo.com':
            case 'player.vimeo.com':
                $initialSrc = $url;

                if($video['host'] !== 'player.vimeo.com') {
                    $id = trim($video['path'], '/');
                    $initialSrc = "//player.vimeo.com/video/{$id}";
                }

                $src = $initialSrc . '?' . implode('&', array($vimeo_mute_video, $vimeo_show_author, $vimeo_show_author_profile, $vimeo_show_video_title, 'autoplay='. $autoplay_video, 'loop='. $video_loop, 'controls='. $show_control));
                break;
        }
    }
}

if ($video_type == 'url' && empty($src)) {
    // No address of a video yet: an empty frame would load the page itself.
    return;
}
if ($video_type == 'url')
{
    echo '<div class="as-video-url-block ratio ratio-'.$aspect_ratio.'">';
    echo '<iframe class="as-video-item" src="' . s($src) . '" ' . ($video_title ? 'title="' . s($video_title) . '"' : '') . ' allow="accelerometer" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>';
    echo '</div>';
}
else
{
    if ($mp4_video || $ogv_video)
    {
        echo '<div class="as-video-local-wrap">';
        echo '<video class="as-video-local-source ratio ratio-'.$aspect_ratio.'"' . ($video_loop != 0 ? ' loop' : '') . ($autoplay_video != 0 ? ' autoplay' : '') . ($show_control != 0 ? ' controls' : '') . ($video_mute != 0 ? ' muted' : '') . ' poster="' . s($video_poster) . '" controlsList="nodownload" playsinline>';
        if (!empty($mp4_video))
        {
            echo '<source src="' . s($mp4_video) . '" type="video/mp4">';
        }
        if (!empty($ogv_video))
        {
            echo '<source src="' . s($ogv_video) . '" type="video/ogg">';
        }
        echo '</video>';
        echo '</div>';
    }
}
