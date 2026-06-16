<?php
/**
 * Logger class for WP AI Agent plugin.
 *
 * Handles logging of events, errors, and debug information.
 *
 * @package WPAIAgent\Logs
 * @since 1.0.0
 */

namespace WPAIAgent\Logs;

use WPAIAgent\Main;

/**
 * Class Logger
 *
 * Provides logging functionality with rotation and level filtering.
 */
class Logger {

    /**
     * Log levels.
     *
     * @since 1.0.0
     * @var array
     */
    const LEVELS = array(
        'debug'   => 100,
        'info'    => 200,
        'notice'  => 250,
        'warning' => 300,
        'error'   => 400,
        'critical'=> 500,
    );

    /**
     * Current log level.
     *
     * @since 1.0.0
     * @var int
     */
    private $log_level;

    /**
     * Whether logging is enabled.
     *
     * @since 1.0.0
     * @var bool
     */
    private $enabled;

    /**
     * Log file path.
     *
     * @since 1.0.0
     * @var string
     */
    private $log_file;

    /**
     * Constructor.
     *
     * @since 1.0.0
     */
    public function __construct() {
        $this->enabled     = get_option( 'wp_ai_agent_log_enabled', true );
        $level             = get_option( 'wp_ai_agent_log_level', 'info' );
        $this->log_level   = self::LEVELS[ $level ] ?? self::LEVELS['info'];
        $this->log_file    = WP_AI_AGENT_PLUGIN_DIR . 'includes/logs/debug.log';
    }

    /**
     * Log a message.
     *
     * @since 1.0.0
     * @param string $message The message to log.
     * @param string $level   The log level (debug, info, warning, error, critical).
     * @return void
     */
    public function log( string $message, string $level = 'info' ): void {
        if ( ! $this->enabled ) {
            return;
        }

        $level_value = self::LEVELS[ $level ] ?? self::LEVELS['info'];

        // Check if the message level meets the minimum log level.
        if ( $level_value < $this->log_level ) {
            return;
        }

        $timestamp = current_time( 'mysql' );
        $formatted_message = sprintf(
            "[%s] [%s] %s",
            $timestamp,
            strtoupper( $level ),
            $message
        );

        // Rotate logs if file is too large (> 1MB).
        $this->rotate_logs();

        // Write to file.
        error_log( $formatted_message . PHP_EOL, 3, $this->log_file );

        // Also store in database for recent logs view.
        $this->store_in_database( $message, $level );
    }

    /**
     * Log an error message.
     *
     * @since 1.0.0
     * @param string $message The error message.
     * @return void
     */
    public function error( string $message ): void {
        $this->log( $message, 'error' );
    }

    /**
     * Log a debug message.
     *
     * @since 1.0.0
     * @param string $message The debug message.
     * @return void
     */
    public function debug( string $message ): void {
        $this->log( $message, 'debug' );
    }

    /**
     * Log an info message.
     *
     * @since 1.0.0
     * @param string $message The info message.
     * @return void
     */
    public function info( string $message ): void {
        $this->log( $message, 'info' );
    }

    /**
     * Get recent logs from database.
     *
     * @since 1.0.0
     * @param int    $limit  Number of logs to retrieve.
     * @param string $level  Filter by log level.
     * @return array Array of log entries.
     */
    public function get_logs( int $limit = 100, ?string $level = null ): array {
        global $wpdb;

        $table_name = $wpdb->prefix . 'ai_agent_logs';

        $where_clause = '';
        $params       = array();

        if ( $level ) {
            $where_clause = ' WHERE log_level = %s';
            $params[]     = $level;
        }

        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table_name}{$where_clause} ORDER BY created_at DESC LIMIT %d",
                array_merge( $params, array( $limit ) )
            ),
            ARRAY_A
        );

        return $results ?: array();
    }

    /**
     * Store log in database.
     *
     * @since 1.0.0
     * @param string $message The log message.
     * @param string $level   The log level.
     * @return void
     */
    private function store_in_database( string $message, string $level ): void {
        global $wpdb;

        $table_name = $wpdb->prefix . 'ai_agent_logs';

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->insert(
            $table_name,
            array(
                'agent_name'  => 'system',
                'log_message' => sanitize_text_field( $message ),
                'log_level'   => sanitize_key( $level ),
                'created_at'  => current_time( 'mysql' ),
            ),
            array( '%s', '%s', '%s', '%s' )
        );
    }

    /**
     * Rotate log files if they exceed size limit.
     *
     * @since 1.0.0
     * @return void
     */
    private function rotate_logs(): void {
        if ( ! file_exists( $this->log_file ) ) {
            return;
        }

        $max_size = 1048576; // 1MB

        if ( filesize( $this->log_file ) > $max_size ) {
            $backup_file = $this->log_file . '.' . time();
            rename( $this->log_file, $backup_file );

            // Keep only last 5 rotated logs.
            $log_dir = dirname( $this->log_file );
            $files   = glob( $log_dir . '/debug.log.*' );

            if ( count( $files ) > 5 ) {
                sort( $files );
                unlink( $files[0] );
            }
        }
    }

    /**
     * Export logs as CSV.
     *
     * @since 1.0.0
     * @return string CSV content.
     */
    public function export_csv(): string {
        $logs   = $this->get_logs( 1000 );
        $output = fopen( 'php://temp', 'r+' );

        fputcsv( $output, array( 'ID', 'Agent', 'Message', 'Level', 'Created At' ) );

        foreach ( $logs as $log ) {
            fputcsv(
                $output,
                array(
                    $log['id'] ?? '',
                    $log['agent_name'] ?? '',
                    $log['log_message'] ?? '',
                    $log['log_level'] ?? '',
                    $log['created_at'] ?? '',
                )
            );
        }

        rewind( $output );
        $csv = stream_get_contents( $output );
        fclose( $output );

        return $csv;
    }
}
