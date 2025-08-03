<?php

add_action('rest_api_init', 'wpqf_register_feedback_routes');

function wpqf_register_feedback_routes()
{
    //This is required by the rest_api_init hook.
    register_rest_route(
        'wpqf/v1', //This is namespace and version of my plugin. I can set it any name here.
        '/feedback', //This is the specific path.
        array(
            'methods' => 'POST',
            'callback' => 'wpqf_handle_feedback_submission',
            'permission_callback' => 'wpqf_feedback_permission_check'
        )

    );
}

//Handles permission.
function wpqf_feedback_permission_check(WP_REST_Request $request)
{
    $nonce = $request->get_header('X-WP-Nonce');

    if (!wp_verify_nonce($nonce, 'wp_rest')) {
        return new WP_Error('invalid_nonce', 'Invalid nonce', array('status' => 403));
    }
    return true;
}


//Handles submission.
function wpqf_handle_feedback_submission(WP_REST_Request $request)
{

    $data =  $request->get_json_params();

    //Extracting data.
    $feedback_type = $data['type'];
    $feedback_message = $data['message'];

    error_log('Type: ' . $data['type']);
    error_log('Message: ' . $data['message']);

    //Sanitizing the data.
    $feedback_type = sanitize_text_field($feedback_type);
    $feedback_message = sanitize_textarea_field($feedback_message);

    global $wpdb;

    $table_name = $wpdb->prefix . 'feedback_table';

    $wpdb->insert(
        $table_name,
        array(
            'type' => $feedback_type,
            'message' => $feedback_message,
            'created_at' => current_time('mysql')
        )
    );

    $response = new WP_REST_Response([
        'success' => true,
        'message' => 'Feedback received successfully'
    ], 200);

    return $response;
}
