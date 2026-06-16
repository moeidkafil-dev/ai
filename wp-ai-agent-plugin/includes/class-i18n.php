<?php
/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class I18n
 */
class I18n {
    /**
     * Load the plugin text domain for translation.
     *
     * @since 1.0.0
     */
    public function load_plugin_textdomain(): void {
        load_plugin_textdomain(
            'wp-ai-agent-plugin',
            false,
            dirname(WP_AI_AGENT_PLUGIN_BASENAME) . '/languages/'
        );
    }
}
