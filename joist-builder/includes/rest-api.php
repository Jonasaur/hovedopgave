<?php
if (! defined('ABSPATH')) {
    exit;
}

function joist_register_rest_routes() {
    register_rest_route(
        'joist/v1',
        '/layout',
        array(
            array(
                'methods'               => WP_REST_Server::READABLE,
                'callback'              =>'joist_get_layout',
                'permission_callback'   =>'joist_can_edit',
            ),
            array(
                'methods'               => WP_REST_SERVER::EDITABLE,
                'callback'              => 'joist_save_layout',
                'permission_callback'   => 'joist_can_edit',
                'args'                  => array(
                    'text' => array(
                        'type'              => 'string',
                        'required'          => true,
                        'sanitize_callback' => 'sanitize_text_field',
                    ),
                ),
            ),
        )
    );
}
add_action('rest_api_init', 'joist_register_rest_routes');

function joist_can_edit() {
    return current_user_can('edit_posts');
}

function joist_get_layout() {
    $layout = get_option('joist_layout', array('text' => ''));
    return rest_ensure_response($layout);
}

function joist_save_layout(WP_REST_request $request) {
    $layout = array('text'  => $request->get_param('text'));
    update_option('joist_layout', $layout);
    return rest_ensure_response($layout);
}