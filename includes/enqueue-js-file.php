<?php
add_action('wp_enqueue_scripts', 'enqueue_feedback_js');

function enqueue_feedback_js() {

    //first attribute of both localize and enqueue script should match.
    wp_enqueue_script(
        'feedback-js',
        plugin_dir_url(__FILE__) . '../js/feedback.js',
        array(),
        '1.0.0',
        true
        );

    wp_localize_script(
        'feedback-js',
        'dataObject',//This is the name of the object that will be available in my JS as a global variable.
        array(
            'nonce' => wp_create_nonce('wp_rest'),//Same as we set in rest-endpoint.php.
            'rest_url' => esc_url_raw( rest_url('wpqf/v1/feedback') )
        )
    );


}