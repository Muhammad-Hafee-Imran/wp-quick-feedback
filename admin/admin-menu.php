<?php

add_action('admin_menu', 'wpqf_admin_menu');

function wpqf_admin_menu()
{
    add_menu_page(
        'Quick Feedback Admin Menu',
        'Quick Feedback',
        'manage_options',
        'feedback-form',
        'wpqf_admin_page_callback'
    );

}

function wpqf_admin_page_callback() {

    require_once plugin_dir_path(__FILE__) . 'feedback-list.php';
}