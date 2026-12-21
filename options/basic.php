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
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

defined('MOODLE_INTERNAL') || die;
use local_moon\library\framework;
use local_moon\library\helper\constants;
framework::get_theme()->add_fields(
    'basic',
    [
        'label' => 'basic',
        'icon' => 'fas fa-cog',
        'order' => 1,
        'fields' => [
            // Group
            'page_settings' => ["type" => "group", "label" => "page_settings"],
            'preloader_options' => ["type" => "group", "label" => "preloader_options"],
            'webmanifest' => ["type" => "group", "label" => "favicon_site_webmanifest"],
            'backtotop_options' => ["type" => "group", "label" => "backtotop_options"],
            'colormode' => ["type" => "group", "label" => "color_mode"],

            // Page Settings
            'theme_layout' => [
                "group" => "page_settings",
                "type" => "radio",
                "label" => "theme_layout",
                "description" => "",
                "default" => "wide",
                "options" => [
                    "wide" => "wide",
                    "boxed" => "boxed"
                ]
            ],
            'body_padding' => [
                "group" => "page_settings",
                "type" => "spacing",
                "label" => "body_padding",
                "description" => "",
            ],

            'layout_background_image' => [
                "group" => "page_settings",
                "type" => "media",
                "attributes" => [
                    "media" => "images",
                ],
                "label" => "background_image",
                "default" => "",
                "conditions" => "[theme_layout]=='boxed'"
            ],
            'layout_background_repeat' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_repeat",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "no-repeat" => "no_repeat",
                    "repeat-x" => "repeat_x",
                    "repeat-y" => "repeat_y",
                    "repeat" => "repeat_all"
                ],
                "conditions" => "[theme_layout]=='boxed'"
            ],
            'layout_background_size' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_size",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "cover" => "cover",
                    "contain" => "contain",
                ],
                "conditions" => "[theme_layout]=='boxed'"
            ],
            'layout_background_position' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_position",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "left top" => "left_top",
                    "left center" => "left_center",
                    "left bottom" => "left_bottom",
                    "right top" => "right_top",
                    "right center" => "right_center",
                    "right bottom" => "right_bottom",
                    "center top" => "center_top",
                    "center center" => "center_center",
                    "center bottom" => "center_bottom",
                ],
                "conditions" => "[theme_layout]=='boxed'"
            ],
            'layout_background_attachment' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_attachment",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "fixed" => "fixed",
                    "scroll" => "scroll"
                ],
                "conditions" => "[theme_layout]=='boxed'"
            ],
            'theme_width' => [
                "group" => "page_settings",
                "type" => "text",
                "label" => "theme_width",
                "description" => "theme_width_desc",
                "default" => "",
                "attributes" => [
                    "hint" => "1400px",
                ],
            ],
            'container_background_setting' => [
                "group" => "page_settings",
                "type" => "radio",
                "label" => "container_background_setting",
                "description" => "container_background_setting_desc",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "image" => "background_image",
                    "video" => "background_video",
                ],
            ],
            'container_img_background_color' => [
                "group" => "page_settings",
                "type" => "color",
                "label" => "background_color",
                "default" => "",
                "conditions" => "[container_background_setting] =='image'"
            ],
            'container_background_image' => [
                "group" => "page_settings",
                "type" => "media",
                "attributes" => [
                    "media" => "images",
                ],
                "label" => "background_image",
                "default" => "",
                "conditions" => "[container_background_setting] =='image' OR [container_background_setting] =='video'"
            ],
            'container_background_repeat' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_repeat",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "no-repeat" => "no_repeat",
                    "repeat-x" => "repeat_x",
                    "repeat-y" => "repeat_y",
                    "repeat" => "repeat_all"
                ],
                "conditions" => "[container_background_setting] =='image'"
            ],
            'container_background_size' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_size",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "cover" => "cover",
                    "contain" => "contain",
                ],
                "conditions" => "[container_background_setting] =='image'"
            ],
            'container_background_attachment' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_attachment",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "fixed" => "fixed",
                    "scroll" => "scroll"
                ],
                "conditions" => "[container_background_setting] =='image'"
            ],
            'container_background_position' => [
                "group" => "page_settings",
                "type" => "list",
                "label" => "background_position",
                "default" => "",
                "options" => [
                    "" => "inherit",
                    "left top" => "left_top",
                    "left center" => "left_center",
                    "left bottom" => "left_bottom",
                    "right top" => "right_top",
                    "right center" => "right_center",
                    "right bottom" => "right_bottom",
                    "center top" => "center_top",
                    "center center" => "center_center",
                    "center bottom" => "center_bottom",
                ],
                "conditions" => "[container_background_setting] =='image'"
            ],
            'container_background_video' => [
                "group" => "page_settings",
                "type" => "media",
                "attributes" => [
                    "media" => "videos",
                ],
                "label" => "background_video",
                "default" => "",
                "conditions" => "[container_background_setting]=='video'"
            ],
            'container_background_image_overlay' => [
                "group" => "page_settings",
                "type" => "radio",
                "label" => "overlay_color",
                "default" => "",
                "options" => [
                    "" => "none",
                    "color" => "color",
                    "gradient" => "gradient",
                    "pattern" => "pattern"
                ],
                "conditions" => "[container_background_setting]=='image' OR [container_background_setting]=='video'"
            ],
            'container_background_image_overlay_color' => [
                "group" => "page_settings",
                "type" => "color",
                "label" => "background_color",
                "default" => "",
                "conditions" => "([container_background_setting]=='image' OR [container_background_setting]=='video') AND ([container_background_image_overlay]=='color' OR [container_background_image_overlay]=='pattern')"
            ],
            'container_background_image_overlay_gradient' => [
                "group" => "page_settings",
                "type" => "gradient",
                "label" => "gradient_color",
                "default" => "",
                "conditions" => "([container_background_setting]=='image' OR [container_background_setting]=='video') AND [container_background_image_overlay]=='gradient'"
            ],
            'container_background_image_overlay_pattern' => [
                "group" => "page_settings",
                "type" => "media",
                "attributes" => [
                    "media" => "images",
                ],
                "label" => "pattern",
                "default" => "",
                "conditions" => "([container_background_setting]=='image' OR [container_background_setting]=='video') AND [container_background_image_overlay]=='pattern'"
            ],

            // Preloader Settings
            'preloader' => [
                "group" => "preloader_options",
                "type" => "radio",
                "label" => "enable_preloader",
                "description" => "enable_preloader_desc",
                "default" => 1,
                "attributes" => [
                    "role" => "switch"
                ]
            ],
            'preloader_setting' => [
                "group" => "preloader_options",
                "type" => "radio",
                "label" => "type",
                "default" => "animation",
                "options" => [
                    "animation" => "animation",
                    "image" => "image",
                    "fontawesome" => "fontawesome",
                ],
                "conditions" => "[preloader]=='1'"
            ],
            'preloader_image' => [
                "group" => "preloader_options",
                "type" => "media",
                "attributes" => [
                    "media" => "images",
                ],
                "label" => "SELECT_IMAGE",
                "default" => "",
                "conditions" => "[preloader]=='1' AND [preloader_setting] =='image'"
            ],
            'preloader_animation' => [
                "group" => "preloader_options",
                "type" => "preloaders",
                "attributes" => [
                    "preloader" => constants::$preloaders,
                    "style" => 'animation',
                ],
                "label" => "preloader_animation",
                "description" => "preloader_animation_desc",
                "default" => "circle",
                "conditions" => "[preloader]=='1' AND [preloader_setting] =='animation'"
            ],
            'preloader_fontawesome' => [
                "group" => "preloader_options",
                "type" => "preloaders",
                "attributes" => [
                    "preloader" => constants::$preloaders_font,
                    "style" => 'fontawesome',
                ],
                "label" => "preloader_animation",
                "description" => "preloader_animation_desc",
                "default" => "fas fa-sun fa-spin",
                "conditions" => "[preloader]=='1' AND [preloader_setting] =='fontawesome'"
            ],
            'preloader_color' => [
                "group" => "preloader_options",
                "type" => "color",
                "label" => "preloader_color",
                "description" => "preloader_color_desc",
                "default" => "",
                "conditions" => "[preloader]=='1' AND ([preloader_setting] =='animation' OR [preloader_setting] =='fontawesome')"
            ],
            'preloader_bgcolor' => [
                "group" => "preloader_options",
                "type" => "color",
                "label" => "preloader_background_color",
                "description" => "preloader_background_color_desc",
                "default" => "",
                "conditions" => "[preloader]=='1'"
            ],
            'preloader_size' => [
                "group" => "preloader_options",
                "type" => "range",
                "label" => "preloader_size",
                "description" => "preloader_size_desc",
                "default" => 40,
                "attributes" => [
                    "min" => 20,
                    "max" => 500,
                    "step" => 1,
                    "postfix" => "px"
                ],
                "conditions" => "[preloader]=='1' AND ([preloader_setting] =='animation' OR [preloader_setting] =='fontawesome')"
            ],

            // Webmanifest
            'apple_touch_icon' => [
                "group" => "webmanifest",
                "type" => "media",
                "attributes" => [
                    "media" => "images",
                ],
                "label" => "favicon_apple_touch_icon",
                "description" => "favicon_apple_touch_icon_desc",
                "default" => ""
            ],
            'site_webmanifest' => [
                "group" => "webmanifest",
                "type" => "text",
                "attributes" => [
                    "hint" => "manifest.json",
                ],
                "label" => "favicon_site_webmanifest",
                "description" => "favicon_site_webmanifest_desc",
                "default" => ""
            ],

            // Back to top
            'backtotop' => [
                "group" => "backtotop_options",
                "type" => "radio",
                "label" => "enable_backtotop",
                "description" => "enable_backtotop_desc",
                "default" => 1,
                "attributes" => [
                    "role" => "switch"
                ]
            ],
            'backtotop_icon' => [
                "group" => "backtotop_options",
                "type" => "icon",
                "label" => "backtotop_icon",
                "description" => "backtotop_icon_desc",
                "default" => "fas fa-arrow-up",
                "conditions" => "[backtotop]=='1'"
            ],
            'backtotop_icon_size' => [
                "group" => "backtotop_options",
                "type" => "range",
                "label" => "backtotop_icon_size",
                "description" => "backtotop_icon_size_desc",
                "default" => 20,
                "attributes" => [
                    "min" => 20,
                    "max" => 200,
                    "step" => 1,
                    "postfix" => "px"
                ],
                "conditions" => "[backtotop]=='1'"
            ],
            'backtotop_icon_padding' => [
                "group" => "backtotop_options",
                "type" => "range",
                "label" => "backtotop_icon_padding",
                "description" => "backtotop_icon_padding_desc",
                "default" => 10,
                "attributes" => [
                    "min" => 5,
                    "max" => 100,
                    "step" => 1,
                    "postfix" => "px"
                ],
                "conditions" => "[backtotop]=='1'"
            ],
            'backtotop_border_style' => [
                "group" => "backtotop_options",
                "type" => "border",
                "label" => "backtotop_border_style",
                "description" => "backtotop_border_style_desc",
                "conditions" => "[backtotop]=='1'"
            ],
            'backtotop_icon_color' => [
                "group" => "backtotop_options",
                "type" => "color",
                "label" => "backtotop_icon_color",
                "description" => "backtotop_icon_color_desc",
                "default" => "",
                "conditions" => "[backtotop]=='1'"
            ],
            'backtotop_icon_bgcolor' => [
                "group" => "backtotop_options",
                "type" => "color",
                "label" => "backtotop_icon_background_color",
                "description" => "backtotop_icon_background_color_desc",
                "default" => "",
                "conditions" => "[backtotop]=='1'"
            ],
            'backtotop_icon_style' => [
                "group" => "backtotop_options",
                "type" => "list",
                "label" => "backtotop_icon_style",
                "description" => "backtotop_icon_style_desc",
                "default" => "rounded",
                "options" => [
                    "circle" => "circle",
                    "rounded" => "rounded",
                    "square" => "square",
                ],
                "conditions" => "[backtotop]=='1'"
            ],
            'backtotop_on_mobile' => [
                "group" => "backtotop_options",
                "type" => "radio",
                "label" => "backtotop_on_mobile",
                "description" => "backtotop_on_mobile_desc",
                "default" => 1,
                "attributes" => [
                    "role" => "switch"
                ],
                "conditions" => "[backtotop]=='1'"
            ],

            // Colormode
            'astroid_color_mode_enable' => [
                "group" => "colormode",
                "type" => "radio",
                "label" => "color_mode",
                "description" => "color_mode_desc",
                "default" => 1,
                "options" => [
                    "0" => "color_mode_light",
                    "1" => "color_mode_light_dark",
                    "2" => "color_mode_dark",
                ],
            ],
            'enable_color_mode_transform' => [
                "group" => "colormode",
                "type" => "radio",
                "label" => "enable_color_mode_transform",
                "description" => "enable_color_mode_transform_desc",
                "default" => 0,
                "attributes" => [
                    "role" => "switch"
                ],
                "conditions" => "[astroid_color_mode_enable]=='1'"
            ],
            'astroid_color_mode_default' => [
                "group" => "colormode",
                "type" => "radio",
                "label" => "color_mode_default",
                "description" => "color_mode_default_desc",
                "default" => 'auto',
                "options" => [
                    "auto" => "color_mode_auto",
                    "light" => "color_mode_light",
                    "dark" => "color_mode_dark",
                ],
                "conditions" => "[astroid_color_mode_enable]=='1' AND [enable_color_mode_transform]==0"
            ],
            'colormode_transform_type' => [
                "group" => "colormode",
                "type" => "list",
                "label" => "transform_type",
                "description" => "transform_type_desc",
                "default" => "light_dark",
                "options" => [
                    "light_dark" => "light_dark",
                    "dark_light" => "dark_light",
                ],
                "conditions" => "[astroid_color_mode_enable]=='1' AND [enable_color_mode_transform]==1"
            ],
            'astroid_colormode_transform_offset' => [
                "group" => "colormode",
                "type" => "range",
                "label" => "transform_offset",
                "description" => "transform_offset_desc",
                "default" => 50,
                "attributes" => [
                    "min" => 1,
                    "max" => 100,
                    "step" => 1,
                    "postfix" => "%"
                ],
                "conditions" => "[astroid_color_mode_enable]=='1' AND [enable_color_mode_transform]==1"
            ],

            'smooth_scroll' => [
                'type' => 'group',
                'label' => 'smooth_scroll_title',
            ],
            'enable_smooth_scroll' => [
                'group' => 'smooth_scroll',
                'type' => 'radio',
                'label' => 'smooth_scroll_enable',
                'description' => 'smooth_scroll_enable_desc',
                'attributes' => [
                    'role' => 'switch',
                ],
                'default' => '0',
            ],
            'smooth_scroll_speed' => [
                'group' => 'smooth_scroll',
                'type' => 'range',
                'label' => 'smooth_scroll_speed',
                'description' => 'smooth_scroll_speed_desc',
                'attributes' => [
                    'min' => 1,
                    'max' => 10000,
                    'step' => 1,
                    'postfix' => 'ms',
                    'responsive' => false,
                ],
                'default' => '1200',
                'conditions' => '[enable_smooth_scroll]==\'1\'',
            ],
            'smooth_scroll_easing' => [
                'group' => 'smooth_scroll',
                'type' => 'list',
                'label' => 'smooth_scroll_easing',
                'description' => 'smooth_scroll_easing_desc',
                'options' => [
                    '' => 'default',
                    'easeInSine' => 'easeInSine',
                    'easeOutSine' => 'easeOutSine',
                    'easeInOutSine' => 'easeInOutSine',
                    'easeInCubic' => 'easeInCubic',
                    'easeOutCubic' => 'easeOutCubic',
                    'easeInOutCubic' => 'easeInOutCubic',
                    'easeInQuint' => 'easeInQuint',
                    'easeOutQuint' => 'easeOutQuint',
                    'easeInOutQuint' => 'easeInOutQuint',
                    'easeInCirc' => 'easeInCirc',
                    'easeOutCirc' => 'easeOutCirc',
                    'easeInOutCirc' => 'easeInOutCirc',
                    'easeInElastic' => 'easeInElastic',
                    'easeOutElastic' => 'easeOutElastic',
                    'easeInOutElastic' => 'easeInOutElastic',
                    'easeInQuad' => 'easeInQuad',
                    'easeOutQuad' => 'easeOutQuad',
                    'easeInOutQuad' => 'easeInOutQuad',
                    'easeInQuart' => 'easeInQuart',
                    'easeOutQuart' => 'easeOutQuart',
                    'easeInOutQuart' => 'easeInOutQuart',
                    'easeInExpo' => 'easeInExpo',
                    'easeOutExpo' => 'easeOutExpo',
                    'easeInOutExpo' => 'easeInOutExpo',
                    'easeInBack' => 'easeInBack',
                    'easeOutBack' => 'easeOutBack',
                    'easeInOutBack' => 'easeInOutBack',
                    'easeInBounce' => 'easeInBounce',
                    'easeOutBounce' => 'easeOutBounce',
                ],
                'default' => '',
                'conditions' => '[enable_smooth_scroll]==\'1\'',
            ],
            'smooth_scroll_prevent' => [
                'group' => 'smooth_scroll',
                'type' => 'textarea',
                'label' => 'smooth_scroll_prevent',
                'description' => 'smooth_scroll_prevent_desc',
                'conditions' => '[enable_smooth_scroll]==\'1\'',
            ],

            'cursor_options' => [
                'type' => 'group',
                'label' => 'cursor_effect_title',
            ],
            'enable_cursor_effect' => [
                'group' => 'cursor_options',
                'type' => 'radio',
                'label' => 'cursor_effect_enable',
                'description' => 'cursor_effect_enable_desc',
                'attributes' => [
                    'role' => 'switch',
                ],
                'default' => '0',
            ],
            'cursor_effect' => [
                'group' => 'cursor_options',
                'type' => 'list',
                'label' => 'cursor_effect',
                'options' => [
                    'filled-circle' => 'cursor_effect_filled_circle',
                    'two-circles' => 'cursor_effect_two_circles',
                    'filter-1' => 'cursor_effect_filter_1',
                    'filter-2' => 'cursor_effect_filter_2',
                    'filter-3' => 'cursor_effect_filter_3',
                    'filter-4' => 'cursor_effect_filter_4',
                    'filter-5' => 'cursor_effect_filter_5',
                    'filter-6' => 'cursor_effect_filter_6',
                ],
                'default' => 'filled-circle',
                'conditions' => '[enable_cursor_effect]==1',
            ],
        ]
    ]
);