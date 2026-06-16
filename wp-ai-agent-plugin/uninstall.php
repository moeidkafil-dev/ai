<?php
/**
 * Uninstall script for AI Agent Builder plugin.
 *
 * Cleans up all plugin data when the plugin is deleted.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

// If uninstall not called from WordPress, exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options.
delete_option('wp_ai_agent_ollama_url');
delete_option('wp_ai_agent_model');
delete_option('wp_ai_agent_timeout');
delete_option('wp_ai_agent_log_enabled');
delete_option('wp_ai_agent_log_level');

// Get database instance.
global $wpdb;

// Drop custom tables.
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}ai_requests");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}ai_artifacts");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}ai_agent_logs");

// Delete uploaded exports directory.
$upload_dir = wp_upload_dir();
$exports_dir = $upload_dir['basedir'] . '/wp-ai-agent-exports';
$zips_dir = $upload_dir['basedir'] . '/wp-ai-agent-zips';

if (is_dir($exports_dir)) {
    // Remove all files in exports directory.
    $files = glob($exports_dir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    @rmdir($exports_dir);
}

if (is_dir($zips_dir)) {
    // Remove all files in zips directory.
    $files = glob($zips_dir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    @rmdir($zips_dir);
}

// Clear any scheduled hooks.
wp_clear_scheduled_hook('wp_ai_agent_cleanup_cron');

// Delete transients.
delete_transient('wp_ai_agent_connection_status');
delete_transient('wp_ai_agent_available_models');

// Log uninstallation for debugging.
error_log('AI Agent Builder plugin uninstalled. All data has been cleaned up.');
