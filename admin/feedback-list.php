<?php

global $wpdb;

$table_name = $wpdb->prefix . 'feedback_table';

$worst_results = $wpdb->get_results(

    "SELECT message, created_at FROM $table_name where type = 'worst' "
);

$neutral_results = $wpdb->get_results(

    "SELECT message, created_at FROM $table_name where type = 'neutral' "
);

$good_results = $wpdb->get_results(

    "SELECT message, created_at FROM $table_name where type = 'good' "
);

if ($worst_results) 
{
    echo '<h2>Worst Feedbacks</h2>';
    echo '<ul>';

    foreach ($worst_results as $row) {
        echo '<li><strong>' . esc_html($row->created_at) . ':</strong> ' . esc_html( $row->message ) . '</li>';
    }

}

if ($neutral_results) 
{
    echo '<h2>Neutral Feedbacks</h2>';
    echo '<ul>';

    foreach ($neutral_results as $row) {
        echo '<li><strong>' . esc_html($row->created_at) . ':</strong> ' . esc_html( $row->message ) . '</li>';
    }

}

if ($good_results) 
{
    echo '<h2>Good Feedbacks</h2>';
    echo '<ul>';

    foreach ($good_results as $row) {
        echo '<li><strong>' . esc_html($row->created_at) . ':</strong> ' . esc_html( $row->message ) . '</li>';
    }

}
