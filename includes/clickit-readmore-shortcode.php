<?php
if (!defined('ABSPATH')) exit;

function clickit_readmore_read_more_shortcode($atts, $content = null)
{
    if (!$content) return '';
    $id = uniqid('clickit_readmore_');

    return '<div class="clickit-readmore-container">
        <button class="clickit-readmore-toggle" data-target="' . esc_attr($id) . '">Read More</button>
        <div id="' . esc_attr($id) . '" class="clickit-readmore-hidden">'
        . wp_kses_post($content) .
        '</div>
    </div>';
}
add_shortcode('read-more', 'clickit_readmore_read_more_shortcode');
