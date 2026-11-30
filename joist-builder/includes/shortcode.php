<?php
if (! defined('ABSPATH')) {
    exit;
}

function joist_render_shortcode() {
    $layout = get_option('joist_layout', array('text' => ''));

    if (empty($layout['text'])) {
        return '';
    }

    return '<div class="joist-layout"><p>' . esc_html($layout['text']) . '</p></div>';
}
add_shortcode('joist_layout', 'joist_render_shortcode');

