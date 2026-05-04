<?php
/**
 * Plugin Name: Legacy Product Manager
 * Plugin URI:  https://example.com
 * Description: Legacy product management plugin (PHP 5.x procedural)
 * Version:     1.0.0
 * Author:      Legacy Dev
 *
 * @package LegacyProductManager
 */

if (!defined('ABSPATH')) exit;

global $wpdb;
define('LPM_TABLE', $wpdb->prefix . 'lpm_products');

// Activation hook
register_activation_hook(__FILE__, 'lpm_activate');
function lpm_activate() {
    global $wpdb;
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE " . LPM_TABLE . " (
        id int(11) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        price decimal(10,2) NOT NULL,
        description text,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset;";
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Add admin menu
add_action('admin_menu', 'lpm_admin_menu');
function lpm_admin_menu() {
    add_menu_page('Products', 'Products', 'manage_options', 'lpm-products', 'lpm_admin_page');
}

// Admin page
function lpm_admin_page() {
    global $wpdb;
    $results = $wpdb->get_results("SELECT * FROM " . LPM_TABLE . " ORDER BY id DESC");

    echo '<div class="wrap"><h1>Products</h1><table class="wp-list-table widefat">';
    echo '<thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr></thead><tbody>';
    foreach ($results as $row) {
        echo "<tr><td>{$row->id}</td><td>{$row->name}</td><td>\${$row->price}</td>";
        echo "<td><a href='?page=lpm-products&action=edit&id={$row->id}'>Edit</a></td></tr>";
    }
    echo '</tbody></table></div>';
}
