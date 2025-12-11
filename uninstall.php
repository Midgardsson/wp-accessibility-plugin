<?php
/**
 * Uninstall script for Midgardsson Accessibility Toolkit
 *
 * This file is executed when the plugin is deleted via the WordPress admin.
 *
 * @package Midgardsson_Accessibility_Toolkit
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options
delete_option('atk_settings');

// For multisite installations
if (is_multisite()) {
    global $wpdb;

    // Get all blog IDs
    $blog_ids = $wpdb->get_col("SELECT blog_id FROM $wpdb->blogs");

    foreach ($blog_ids as $blog_id) {
        switch_to_blog($blog_id);

        // Delete options for this blog
        delete_option('atk_settings');

        restore_current_blog();
    }
}

// Clear any cached data
wp_cache_flush();
