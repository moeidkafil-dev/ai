<?php
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Activator
 */
class Activator {
    /**
     * Activate the plugin.
     *
     * Create database tables and set default options.
     *
     * @since 1.0.0
     */
    public static function activate(): void {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Table for storing AI requests and responses.
        $table_requests = $wpdb->prefix . 'ai_requests';
        $sql_requests = "CREATE TABLE IF NOT EXISTS {$table_requests} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) DEFAULT 0,
            request_text longtext NOT NULL,
            response_text longtext NOT NULL,
            model_name varchar(50) DEFAULT 'phi3',
            status varchar(20) DEFAULT 'completed',
            agent_type varchar(50) DEFAULT 'full',
            generated_code longtext,
            log_data longtext,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_user (user_id),
            KEY idx_status (status)
        ) {$charset_collate};";

        // Table for storing generated artifacts.
        $table_artifacts = $wpdb->prefix . 'ai_artifacts';
        $sql_artifacts = "CREATE TABLE IF NOT EXISTS {$table_artifacts} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            request_id bigint(20) NOT NULL,
            file_path varchar(255) NOT NULL,
            file_content longtext NOT NULL,
            file_type varchar(50) DEFAULT 'php',
            is_active tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_request (request_id)
        ) {$charset_collate};";

        // Table for storing AI agent logs.
        $table_logs = $wpdb->prefix . 'ai_agent_logs';
        $sql_logs = "CREATE TABLE IF NOT EXISTS {$table_logs} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            request_id bigint(20) DEFAULT NULL,
            agent_name varchar(50) NOT NULL,
            log_message text NOT NULL,
            log_level varchar(20) DEFAULT 'info',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_agent (agent_name),
            KEY idx_request (request_id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta($sql_requests);
        dbDelta($sql_artifacts);
        dbDelta($sql_logs);

        // Set default options.
        add_option('wp_ai_agent_ollama_url', 'http://localhost:11434');
        add_option('wp_ai_agent_model', 'phi3');
        add_option('wp_ai_agent_timeout', 300);
        add_option('wp_ai_agent_log_enabled', true);
        add_option('wp_ai_agent_log_level', 'info');

        // Flush rewrite rules.
        flush_rewrite_rules();
    }
}
