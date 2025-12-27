<?php

if (!defined('ABSPATH')) exit;

function clickit_readmore_enqueue_scripts()
{
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    wp_enqueue_script('clickit-readmore-script', $plugin_url . 'clickit-readmore-script.js', array('jquery'), '1.0', true);
    wp_enqueue_style(
        'clickit-readmore-style',
        $plugin_url . 'clickit-readmore-style.css',
        array(),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'clickit_readmore_enqueue_scripts');


function clickit_readmore_custom_css()
{
    $bg      = get_option('readmore_btn_bg', '#0073aa');
    $bgHover = get_option('readmore_btn_bg_hover', '#005177');
    $color   = get_option('readmore_btn_color', '#ffffff');
    $colorHover   = get_option('readmore_btn_color_hover', '#ffffff');
    $size    = get_option('readmore_btn_size', 14);
    $padding = get_option('readmore_btn_padding', '6px 12px');

    $css = "
    .clickit-readmore-toggle {
        background-color: {$bg};
        color: {$color};
        font-size: {$size}px;
        padding: {$padding};
    }
    .clickit-readmore-toggle:hover {
        background-color: {$bgHover};
        color:{$colorHover};
    }
    ";

    wp_add_inline_style('clickit-readmore-style', $css);
}
add_action('wp_enqueue_scripts', 'clickit_readmore_custom_css');
