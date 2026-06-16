<?php
/**
 * Deactivator class for WP AI Agent plugin.
 *
 * Handles plugin deactivation tasks.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Deactivator
 *
 * Runs during plugin deactivation to clean up scheduled events and flush rewrite rules.
 */
class Deactivator {

    /**
     * Deactivate the plugin.
     *
     * Unschedules cron events and flushes rewrite rules.
     *
     * @since 1.0.0
     * @return void
     */
    public static function deactivate(): void {
        self::unschedule_events();
        flush_rewrite_rules();
    }

    /**
     * Unschedule all cron events.
     *
     * @since 1.0.0
     * @return void
     */
    private static function unschedule_events(): void {
        $timestamp = wp_next_scheduled( 'wp_ai_agent_cleanup_old_logs' );
        if ( $timestamp ) {
            wp_unschedule_event( $timestamp, 'wp_ai_agent_cleanup_old_logs' );
        }

        $timestamp = wp_next_scheduled( 'wp_ai_agent_cleanup_old_artifacts' );
        if ( $timestamp ) {
            wp_unschedule_event( $timestamp, 'wp_ai_agent_cleanup_old_artifacts' );
        }
    }
}
