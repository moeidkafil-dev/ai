<?php
/**
 * Activator class for WP AI Agent plugin.
 *
 * Handles plugin activation, including database table creation.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Activator
 *
 * Runs during plugin activation to set up database tables and options.
 */
class Activator {

    /**
     * Activate the plugin.
     *
     * Creates database tables and sets default options.
     *
     * @since 1.0.0
     * @return void
     */
    public static function activate(): void {
        self::create_database_tables();
        self::set_default_options();
        self::schedule_events();

        flush_rewrite_rules();
    }

    /**
     * Create custom database tables.
     *
     * @since 1.0.0
     * @global \wpdb $wpdb WordPress database abstraction object.
     * @return void
     */
    private static function create_database_tables(): void {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Table for storing AI requests and responses.
        $requests_table = $wpdb->prefix . 'ai_requests';
        $sql_requests   = "CREATE TABLE IF NOT EXISTS {$requests_table} (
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
            KEY idx_status (status),
            KEY idx_created_at (created_at)
        ) {$charset_collate};";

        // Table for storing generated artifacts.
        $artifacts_table = $wpdb->prefix . 'ai_artifacts';
        $sql_artifacts   = "CREATE TABLE IF NOT EXISTS {$artifacts_table} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            request_id bigint(20) NOT NULL,
            file_path varchar(255) NOT NULL,
            file_content longtext NOT NULL,
            file_type varchar(50) DEFAULT 'php',
            is_active tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_request (request_id),
            KEY idx_active (is_active)
        ) {$charset_collate};";

        // Table for storing AI agent logs.
        $logs_table = $wpdb->prefix . 'ai_agent_logs';
        $sql_logs   = "CREATE TABLE IF NOT EXISTS {$logs_table} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            request_id bigint(20) DEFAULT NULL,
            agent_name varchar(50) NOT NULL,
            log_message text NOT NULL,
            log_level varchar(20) DEFAULT 'info',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_agent (agent_name),
            KEY idx_request (request_id),
            KEY idx_created_at (created_at)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta( $sql_requests );
        dbDelta( $sql_artifacts );
        dbDelta( $sql_logs );
    }

    /**
     * Set default plugin options.
     *
     * @since 1.0.0
     * @return void
     */
    private static function set_default_options(): void {
        $defaults = array(
            'wp_ai_agent_ollama_url'     => 'http://localhost:11434',
            'wp_ai_agent_model'          => 'phi3',
            'wp_ai_agent_timeout'        => 300,
            'wp_ai_agent_log_enabled'    => true,
            'wp_ai_agent_log_level'      => 'info',
            'wp_ai_agent_cache_enabled'  => true,
            'wp_ai_agent_cache_duration' => 86400, // 24 hours in seconds.
        );

        foreach ( $defaults as $option => $value ) {
            if ( false === get_option( $option ) ) {
                add_option( $option, $value );
            }
        }
    }

    /**
     * Schedule cron events.
     *
     * @since 1.0.0
     * @return void
     */
    private static function schedule_events(): void {
        if ( ! wp_next_scheduled( 'wp_ai_agent_cleanup_old_logs' ) ) {
            wp_schedule_event( time(), 'daily', 'wp_ai_agent_cleanup_old_logs' );
        }

        if ( ! wp_next_scheduled( 'wp_ai_agent_cleanup_old_artifacts' ) ) {
            wp_schedule_event( time(), 'weekly', 'wp_ai_agent_cleanup_old_artifacts' );
        }
    }
}
