<?php
/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Deactivator
 */
class Deactivator {
    /**
     * Deactivate the plugin.
     *
     * Flush rewrite rules and clean up temporary data.
     *
     * @since 1.0.0
     */
    public static function deactivate(): void {
        // Flush rewrite rules.
        flush_rewrite_rules();

        // Clear any transients.
        delete_transient('wp_ai_agent_phi3_status');
    }
}
