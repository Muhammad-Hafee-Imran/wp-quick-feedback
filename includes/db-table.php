<?php


function wpqf_feedback_db_table() {
    //Making the table for the Database.

    global $wpdb;

    $table_name = $wpdb->prefix . 'feedback_table';
    $charset_collate =  $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $sql = "CREATE TABLE $table_name (
    /*  Column name | Input type| Condition   */
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        type text NOT NULL,
        message text NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY (id)
    )$charset_collate;";
    dbDelta($sql);
}