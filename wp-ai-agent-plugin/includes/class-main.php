<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique instance of the plugin.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

use WPAIAgent\AI\Phi3_Connector;
use WPAIAgent\Logs\Logger;

/**
 * Main Plugin Class
 */
class Main {
    /**
     * The single instance of the class.
     *
     * @since 1.0.0
     * @var Main
     */
    private static ?Main $instance = null;

    /**
     * The loader that's responsible for maintaining and registering all hooks.
     *
     * @since 1.0.0
     * @var Loader
     */
    protected Loader $loader;

    /**
     * The name of the plugin.
     *
     * @since 1.0.0
     * @var string
     */
    protected string $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since 1.0.0
     * @var string
     */
    protected string $version;

    /**
     * The logger instance.
     *
     * @since 1.0.0
     * @var Logger
     */
    protected Logger $logger;

    /**
     * The AI connector instance.
     *
     * @since 1.0.0
     * @var Phi3_Connector
     */
    protected Phi3_Connector $ai_connector;

    /**
     * Array of agent instances.
     *
     * @since 1.0.0
     * @var array
     */
    protected array $agents = [];

    /**
     * Get the instance of the class.
     *
     * @since 1.0.0
     * @return Main
     */
    public static function get_instance(): self {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor - prevent direct instantiation.
     *
     * @since 1.0.0
     */
    private function __construct() {
        $this->version = WP_AI_AGENT_PLUGIN_VERSION;
        $this->plugin_name = 'wp-ai-agent-plugin';
        $this->load_dependencies();
        $this->init_agents();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * @since 1.0.0
     */
    private function load_dependencies(): void {
        // Initialize loader.
        $this->loader = new Loader();

        // Initialize logger.
        $this->logger = new Logger();

        // Initialize AI connector.
        $ollama_url = get_option('wp_ai_agent_ollama_url', 'http://localhost:11434');
        $model = get_option('wp_ai_agent_model', 'phi3');
        $this->ai_connector = new Phi3_Connector($model, ['api_url' => $ollama_url]);
    }

    /**
     * Initialize the AI agents.
     *
     * @since 1.0.0
     */
    private function init_agents(): void {
        $this->agents = [
            'planner'      => new Agents\Planner_Agent($this->ai_connector, $this->logger),
            'designer'     => new Agents\Designer_Agent($this->ai_connector, $this->logger),
            'developer'    => new Agents\Developer_Agent($this->ai_connector, $this->logger),
            'tester'       => new Agents\Tester_Agent($this->ai_connector, $this->logger),
            'self_healing' => new Agents\SelfHealing_Agent($this->ai_connector, $this->logger),
        ];
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * @since 1.0.0
     */
    private function set_locale(): void {
        $plugin_i18n = new I18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all of the hooks related to the admin area functionality.
     *
     * @since 1.0.0
     */
    private function define_admin_hooks(): void {
        $settings = new Settings();
        
        $this->loader->add_action('admin_menu', $settings, 'add_admin_menu');
        $this->loader->add_action('admin_init', $settings, 'register_settings');
        $this->loader->add_action('admin_enqueue_scripts', $settings, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $settings, 'enqueue_scripts');

        // AJAX handlers.
        $ajax_handler = new Ajax_Handler($this->ai_connector, $this->agents, $this->logger);
        $this->loader->add_action('wp_ajax_wp_ai_agent_generate', $ajax_handler, 'handle_generate');
        $this->loader->add_action('wp_ajax_wp_ai_agent_export', $ajax_handler, 'handle_export');
        $this->loader->add_action('wp_ajax_wp_ai_agent_get_logs', $ajax_handler, 'handle_get_logs');

        $this->set_locale();
    }

    /**
     * Register all of the hooks related to the public-facing functionality.
     *
     * @since 1.0.0
     */
    private function define_public_hooks(): void {
        // Register REST API routes.
        $rest_api = new REST_API($this->ai_connector, $this->agents, $this->logger);
        $this->loader->add_action('rest_api_init', $rest_api, 'register_routes');
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since 1.0.0
     */
    public function run(): void {
        $this->loader->run();
    }

    /**
     * Get the plugin name.
     *
     * @since 1.0.0
     * @return string
     */
    public function get_plugin_name(): string {
        return $this->plugin_name;
    }

    /**
     * Get the loader instance.
     *
     * @since 1.0.0
     * @return Loader
     */
    public function get_loader(): Loader {
        return $this->loader;
    }

    /**
     * Get the version number.
     *
     * @since 1.0.0
     * @return string
     */
    public function get_version(): string {
        return $this->version;
    }

    /**
     * Get the logger instance.
     *
     * @since 1.0.0
     * @return Logger
     */
    public function get_logger(): Logger {
        return $this->logger;
    }

    /**
     * Get the AI connector instance.
     *
     * @since 1.0.0
     * @return Phi3_Connector
     */
    public function get_ai_connector(): Phi3_Connector {
        return $this->ai_connector;
    }

    /**
     * Get an agent by name.
     *
     * @since 1.0.0
     * @param string $name The agent name.
     * @return Agents\Agent|null
     */
    public function get_agent(string $name): ?Agents\Agent {
        return $this->agents[$name] ?? null;
    }

    /**
     * Get all agents.
     *
     * @since 1.0.0
     * @return array
     */
    public function get_agents(): array {
        return $this->agents;
    }
}
