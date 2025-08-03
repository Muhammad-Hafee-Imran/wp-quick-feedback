<?php
/**
 * Plugin name: WP Quick feedback
 * Description: A learning-focused plugin for developers to understand admin forms, Javascript integration, Rest Api usage and styling in WordPress.
 * Version: 1.0.0
 * Author: Muhammad Hafee Imran
 */
defined('ABSPATH') || exit;

require_once plugin_dir_path(__FILE__) . 'includes/db-table.php';
register_activation_hook(__FILE__, 'wpqf_feedback_db_table');

require_once plugin_dir_path(__FILE__) . 'includes/rest-endpoint.php';

require_once plugin_dir_path(__FILE__) . 'includes/shortcodes.php';

require_once plugin_dir_path(__FILE__) . 'admin/admin-menu.php';
