<?php

add_shortcode('wpqf-quick-feedback-form', 'wpqf_render_quick_feedback_form');

function wpqf_render_quick_feedback_form()
{
    wp_enqueue_style(
        'wpqf-feedback-form-style',
        plugin_dir_url(__FILE__) . '../css/feedback-form.css',
        array(),
        'all'
    );

    require_once plugin_dir_path(__FILE__) . 'enqueue-js-file.php';

    ob_start();
    $form_path = plugin_dir_path(__FILE__) . 'form.php';
    if(file_exists($form_path)) {
        include $form_path;
    } else {
        echo '<div style = "color: red;">Feedback form file missing!</div>';  
    }

    return ob_get_clean();
}