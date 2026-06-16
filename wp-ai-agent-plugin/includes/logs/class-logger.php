<?php
/**
 * Logger class for the plugin.
 *
 * Handles logging of all AI agent activities and errors.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Logs;

use WPAIAgent\AI\Phi3_Connector;

/**
 * Class Logger
 */
class Logger {
    /**
     * Log table name.
     *
     * @var string
     */
    private string $table_name;

    /**
     * Whether logging is enabled.
     *
     * @var bool
     */
    private bool $log_enabled;

    /**
     * Log level threshold.
     *
     * @var string
     */
    private string $log_level;

    /**
     * Log levels hierarchy.
     *
     * @var array
     */
    private array $log_levels = [
        'debug'   => 1,
        'info'    => 2,
        'notice'  => 3,
        'warning' => 4,
        'error'   => 5,
        'critical'=> 6,
    ];

    /**
     * Constructor.
     */
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'ai_agent_logs';
        $this->log_enabled = (bool) get_option('wp_ai_agent_log_enabled', true);
        $this->log_level = get_option('wp_ai_agent_log_level', 'info');
    }

    /**
     * Log a message.
     *
     * @param string $message The message to log.
     * @param string $level   The log level.
     * @param int|null $request_id Optional request ID.
     */
    public function log(string $message, string $level = 'info', ?int $request_id = null): void {
        if (!$this->log_enabled) {
            return;
        }

        // Check if this level should be logged.
        if (!isset($this->log_levels[$level]) || 
            $this->log_levels[$level] < $this->log_levels[$this->log_level]) {
            return;
        }

        global $wpdb;

        $wpdb->insert(
            $this->table_name,
            [
                'request_id'  => $request_id,
                'agent_name'  => $this->get_calling_agent(),
                'log_message' => sanitize_textarea_field($message),
                'log_level'   => sanitize_key($level),
                'created_at'  => current_time('mysql'),
            ],
            ['%d', '%s', '%s', '%s', '%s']
        );

        // Also log to WordPress debug log if WP_DEBUG is enabled.
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('[WP AI Agent] [' . strtoupper($level) . '] ' . $message);
        }
    }

    /**
     * Log an error message.
     *
     * @param string $message The message to log.
     * @param int|null $request_id Optional request ID.
     */
    public function error(string $message, ?int $request_id = null): void {
        $this->log($message, 'error', $request_id);
    }

    /**
     * Log a debug message.
     *
     * @param string $message The message to log.
     * @param int|null $request_id Optional request ID.
     */
    public function debug(string $message, ?int $request_id = null): void {
        $this->log($message, 'debug', $request_id);
    }

    /**
     * Log an info message.
     *
     * @param string $message The message to log.
     * @param int|null $request_id Optional request ID.
     */
    public function info(string $message, ?int $request_id = null): void {
        $this->log($message, 'info', $request_id);
    }

    /**
     * Get logs from database.
     *
     * @param int $limit Maximum number of logs to retrieve.
     * @param string $level Filter by log level.
     * @return array
     */
    public function get_logs(int $limit = 100, string $level = ''): array {
        global $wpdb;

        $where = '';
        if (!empty($level)) {
            $where = $wpdb->prepare(' WHERE log_level = %s', $level);
        }

        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $results = $wpdb->get_results(
            "SELECT * FROM {$this->table_name}{$where} ORDER BY created_at DESC LIMIT %d",
            ARRAY_A
        );

        return $results ?: [];
    }

    /**
     * Clear old logs.
     *
     * @param int $days Number of days to keep logs.
     */
    public function clear_old_logs(int $days = 30): void {
        global $wpdb;

        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$this->table_name} WHERE created_at < %s",
                $date
            )
        );
    }

    /**
     * Get the calling agent/class name.
     *
     * @return string
     */
    private function get_calling_agent(): string {
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);
        
        if (isset($backtrace[2]['class'])) {
            $parts = explode('\\', $backtrace[2]['class']);
            return end($parts);
        }

        return 'unknown';
    }
}
