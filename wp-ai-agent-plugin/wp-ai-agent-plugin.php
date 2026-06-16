<?php
/**
 * Plugin Name: WP AI Agent
 * Plugin URI: https://example.com/wp-ai-agent
 * Description: A modular WordPress plugin integrating Phi-3 AI Agent for website design, development, and testing.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-ai-agent-plugin
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.1
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants.
define( 'WP_AI_AGENT_VERSION', '1.0.0' );
define( 'WP_AI_AGENT_PLUGIN_FILE', __FILE__ );
define( 'WP_AI_AGENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WP_AI_AGENT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WP_AI_AGENT_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Load Composer autoloader if exists.
if ( file_exists( WP_AI_AGENT_PLUGIN_DIR . 'vendor/autoload.php' ) ) {
    require_once WP_AI_AGENT_PLUGIN_DIR . 'vendor/autoload.php';
} else {
    // Fallback to manual autoloader if Composer is not installed.
    require_once WP_AI_AGENT_PLUGIN_DIR . 'includes/class-autoloader.php';
    WPAIAgent\Autoloader::register();
}

/**
 * Main plugin initialization function.
 *
 * @since 1.0.0
 * @return void
 */
function wp_ai_agent_run(): void {
    $plugin = WPAIAgent\Main::get_instance();
    $plugin->run();
}

// Initialize the plugin.
add_action( 'plugins_loaded', 'wp_ai_agent_run' );

// Activation hook.
register_activation_hook( __FILE__, array( 'WPAIAgent\Activator', 'activate' ) );

// Deactivation hook.
register_deactivation_hook( __FILE__, array( 'WPAIAgent\Deactivator', 'deactivate' ) );

// Uninstall hook (handled by uninstall.php).
