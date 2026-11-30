<?php
if (! defined('ABSPATH')) {
    exit;
}

function joist_register_admin_page() {
    add_menu_page(
        __('Joist Builder', 'joist-builder'),
        __('Joist Builder', 'joist-builder'),
        'edit_posts',
        'joist-builder',
        'joist_render_admin_page',
        'dashicons-layout',
        58
    );
}
add_action('admin_menu', 'joist_register_admin_page');

function joist_render_admin_page() {
    echo '<div class"wrap"><div id="joist-root">Loading Joist Builder...</div></div>';
}