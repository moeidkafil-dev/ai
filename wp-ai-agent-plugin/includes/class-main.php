<?php
/**
 * Main plugin class for WP AI Agent.
 *
 * Initializes all components and registers hooks.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

namespace WPAIAgent;

use WPAIAgent\Logs\Logger;
use WPAIAgent\AI\Phi3_Connector;

/**
 * Class Main
 *
 * Core plugin class that initializes all components.
 */
class Main {

    /**
     * The single instance of the class.
     *
     * @since 1.0.0
     * @var Main|null
     */
    private static ?Main $instance = null;

    /**
     * Plugin version.
     *
     * @since 1.0.0
     * @var string
     */
    private string $version = WP_AI_AGENT_VERSION;

    /**
     * Plugin name.
     *
     * @since 1.0.0
     * @var string
     */
    private string $plugin_name = 'wp-ai-agent-plugin';

    /**
     * Logger instance.
     *
     * @since 1.0.0
     * @var Logger
     */
    private Logger $logger;

    /**
     * AI Connector instance.
     *
     * @since 1.0.0
     * @var Phi3_Connector
     */
    private Phi3_Connector $ai_connector;

    /**
     * Registered agents.
     *
     * @since 1.0.0
     * @var array
     */
    private array $agents = array();

    /**
     * Get the singleton instance.
     *
     * @since 1.0.0
     * @return Main
     */
    public static function get_instance(): Main {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     *
     * @since 1.0.0
     */
    private function __construct() {
        $this->init_dependencies();
        $this->init_agents();
    }

    /**
     * Initialize dependencies.
     *
     * @since 1.0.0
     * @return void
     */
    private function init_dependencies(): void {
        $this->logger        = new Logger();
        $ollama_url          = get_option( 'wp_ai_agent_ollama_url', 'http://localhost:11434' );
        $model               = get_option( 'wp_ai_agent_model', 'phi3' );
        $timeout             = get_option( 'wp_ai_agent_timeout', 300 );
        $this->ai_connector  = new Phi3_Connector( $model, array( 'url' => $ollama_url, 'timeout' => $timeout ) );
    }

    /**
     * Initialize AI agents.
     *
     * @since 1.0.0
     * @return void
     */
    private function init_agents(): void {
        $this->agents = array(
            'planner'      => new Agents\Planner_Agent( $this->logger ),
            'designer'     => new Agents\Designer_Agent( $this->logger ),
            'developer'    => new Agents\Developer_Agent( $this->logger ),
            'tester'       => new Agents\Tester_Agent( $this->logger ),
            'self_healing' => new Agents\SelfHealing_Agent( $this->logger ),
        );
    }

    /**
     * Run the plugin.
     *
     * @since 1.0.0
     * @return void
     */
    public function run(): void {
        $this->define_hooks();
        $this->load_textdomain();
    }

    /**
     * Define all plugin hooks.
     *
     * @since 1.0.0
     * @return void
     */
    private function define_hooks(): void {
        // Set locale first.
        $this->set_locale();

        // Admin hooks.
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

        // Public hooks.
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ) );

        // REST API.
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );

        // AJAX handlers.
        add_action( 'wp_ajax_wp_ai_agent_generate', array( $this, 'handle_ajax_generate' ) );
        add_action( 'wp_ajax_nopriv_wp_ai_agent_generate', array( $this, 'handle_ajax_generate' ) );

        // Cron events.
        add_action( 'wp_ai_agent_cleanup_old_logs', array( $this, 'cleanup_old_logs' ) );
        add_action( 'wp_ai_agent_cleanup_old_artifacts', array( $this, 'cleanup_old_artifacts' ) );
    }

    /**
     * Set plugin locale for internationalization.
     *
     * @since 1.0.0
     * @return void
     */
    private function set_locale(): void {
        load_plugin_textdomain(
            $this->plugin_name,
            false,
            dirname( WP_AI_AGENT_PLUGIN_BASENAME ) . '/languages/'
        );
    }

    /**
     * Add admin menu pages.
     *
     * @since 1.0.0
     * @return void
     */
    public function add_admin_menu(): void {
        add_menu_page(
            __( 'AI Agent Builder', $this->plugin_name ),
            __( 'AI Agent', $this->plugin_name ),
            'manage_options',
            $this->plugin_name,
            array( $this, 'render_admin_page' ),
            'dashicons-art',
            30
        );

        add_submenu_page(
            $this->plugin_name,
            __( 'Settings', $this->plugin_name ),
            __( 'Settings', $this->plugin_name ),
            'manage_options',
            $this->plugin_name . '-settings',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Enqueue admin scripts and styles.
     *
     * @since 1.0.0
     * @param string $hook Current admin page hook.
     * @return void
     */
    public function enqueue_admin_assets( string $hook ): void {
        // Only load on plugin pages.
        if ( false === strpos( $hook, $this->plugin_name ) ) {
            return;
        }

        wp_enqueue_style(
            $this->plugin_name . '-admin-css',
            WP_AI_AGENT_PLUGIN_URL . 'assets/css/admin-style.css',
            array(),
            $this->version
        );

        wp_enqueue_script(
            $this->plugin_name . '-admin-js',
            WP_AI_AGENT_PLUGIN_URL . 'assets/js/admin-script.js',
            array( 'jquery' ),
            $this->version,
            true
        );

        wp_localize_script(
            $this->plugin_name . '-admin-js',
            'wpAiAgentConfig',
            array(
                'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
                'nonce'     => wp_create_nonce( 'wp_ai_agent_nonce' ),
                'restUrl'   => rest_url( 'wp-ai-agent/v1' ),
                'restNonce' => wp_create_nonce( 'wp_rest' ),
            )
        );
    }

    /**
     * Enqueue public scripts and styles.
     *
     * @since 1.0.0
     * @return void
     */
    public function enqueue_public_assets(): void {
        wp_enqueue_style(
            $this->plugin_name . '-frontend-css',
            WP_AI_AGENT_PLUGIN_URL . 'assets/css/frontend-style.css',
            array(),
            $this->version
        );

        wp_enqueue_script(
            $this->plugin_name . '-frontend-js',
            WP_AI_AGENT_PLUGIN_URL . 'assets/js/frontend-script.js',
            array( 'jquery' ),
            $this->version,
            true
        );
    }

    /**
     * Register REST API routes.
     *
     * @since 1.0.0
     * @return void
     */
    public function register_rest_routes(): void {
        $rest_api = new REST_API( $this->logger, $this->ai_connector, $this->agents );
        $rest_api->register_routes();
    }

    /**
     * Handle AJAX request for code generation.
     *
     * @since 1.0.0
     * @return void
     */
    public function handle_ajax_generate(): void {
        check_ajax_referer( 'wp_ai_agent_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Unauthorized', $this->plugin_name ) ) );
        }

        $prompt = isset( $_POST['prompt'] ) ? sanitize_textarea_field( wp_unslash( $_POST['prompt'] ) ) : '';
        $model  = isset( $_POST['model'] ) ? sanitize_key( $_POST['model'] ) : 'phi3';
        $mode   = isset( $_POST['mode'] ) ? sanitize_key( $_POST['mode'] ) : 'full';

        if ( empty( $prompt ) ) {
            wp_send_json_error( array( 'message' => __( 'Prompt is required', $this->plugin_name ) ) );
        }

        try {
            $ajax_handler = new AJAX_Handler( $this->logger, $this->ai_connector, $this->agents );
            $result       = $ajax_handler->handle_generation( $prompt, $model, $mode );
            wp_send_json_success( $result );
        } catch ( \Exception $e ) {
            $this->logger->error( 'AJAX generation failed: ' . $e->getMessage() );
            wp_send_json_error( array( 'message' => $e->getMessage() ) );
        }
    }

    /**
     * Render the main admin page.
     *
     * @since 1.0.0
     * @return void
     */
    public function render_admin_page(): void {
        include WP_AI_AGENT_PLUGIN_DIR . 'templates/admin-page.php';
    }

    /**
     * Render the settings page.
     *
     * @since 1.0.0
     * @return void
     */
    public function render_settings_page(): void {
        $settings = new Settings();
        $settings->render();
    }

    /**
     * Cleanup old logs (cron callback).
     *
     * @since 1.0.0
     * @return void
     */
    public function cleanup_old_logs(): void {
        global $wpdb;

        $table_name = $wpdb->prefix . 'ai_agent_logs';
        $days_to_keep = 30;

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$table_name} WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
                $days_to_keep
            )
        );

        $this->logger->info( "Cleaned up logs older than {$days_to_keep} days" );
    }

    /**
     * Cleanup old artifacts (cron callback).
     *
     * @since 1.0.0
     * @return void
     */
    public function cleanup_old_artifacts(): void {
        global $wpdb;

        $table_name = $wpdb->prefix . 'ai_artifacts';
        $days_to_keep = 7;

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$table_name} WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY) AND is_active = 0",
                $days_to_keep
            )
        );

        $this->logger->info( "Cleaned up inactive artifacts older than {$days_to_keep} days" );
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
     * Get all registered agents.
     *
     * @since 1.0.0
     * @return array
     */
    public function get_agents(): array {
        return $this->agents;
    }
}
