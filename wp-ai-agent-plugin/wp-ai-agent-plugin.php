<?php
/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://example.com
 * @since             1.0.0
 * @package           WP_AIAgent_Plugin
 *
 * @wordpress-plugin
 * Plugin Name:       AI Agent Builder
 * Plugin URI:        https://example.com/wp-ai-agent-plugin
 * Description:       A modular WordPress plugin with Phi-3 AI Agent capabilities for website design, development, and testing.
 * Version:           1.0.0
 * Author:            Your Name
 * Author URI:        https://example.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       wp-ai-agent-plugin
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Currently plugin version.
 */
define('WP_AI_AGENT_PLUGIN_VERSION', '1.0.0');

/**
 * The directory path of the plugin.
 */
define('WP_AI_AGENT_PLUGIN_DIR', plugin_dir_path(__FILE__));

/**
 * The URL of the plugin.
 */
define('WP_AI_AGENT_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * The basename of the plugin file.
 */
define('WP_AI_AGENT_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Load required files.
 */
require_once WP_AI_AGENT_PLUGIN_DIR . 'includes/class-autoloader.php';
require_once WP_AI_AGENT_PLUGIN_DIR . 'includes/class-loader.php';
require_once WP_AI_AGENT_PLUGIN_DIR . 'includes/class-i18n.php';
require_once WP_AI_AGENT_PLUGIN_DIR . 'includes/class-activator.php';
require_once WP_AI_AGENT_PLUGIN_DIR . 'includes/class-deactivator.php';
require_once WP_AI_AGENT_PLUGIN_DIR . 'includes/class-main.php';

/**
 * Register activation hook.
 */
register_activation_hook(__FILE__, ['WPAIAgent\Activator', 'activate']);

/**
 * Register deactivation hook.
 */
register_deactivation_hook(__FILE__, ['WPAIAgent\Deactivator', 'deactivate']);

/**
 * Begins execution of the plugin.
 *
 * @since 1.0.0
 */
function wp_ai_agent_plugin_run(): void {
    $plugin = WPAIAgent\Main::get_instance();
    $plugin->run();
}

wp_ai_agent_plugin_run();
