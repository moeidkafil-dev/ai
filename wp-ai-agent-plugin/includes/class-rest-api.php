<?php
/**
 * Class REST_API
 *
 * Registers and handles REST API endpoints for the plugin.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

use WPAIAgent\AI\Phi3_Connector;
use WPAIAgent\Agents\Agent;
use WPAIAgent\Logs\Logger;
use WP_REST_Request;
use WP_REST_Response;
use WP_Error;

/**
 * Class REST_API
 */
class REST_API {
    /**
     * AI Connector instance.
     *
     * @var Phi3_Connector
     */
    private Phi3_Connector $ai_connector;

    /**
     * Array of agents.
     *
     * @var array
     */
    private array $agents;

    /**
     * Logger instance.
     *
     * @var Logger
     */
    private Logger $logger;

    /**
     * Namespace for REST routes.
     *
     * @var string
     */
    private string $namespace = 'wp-ai-agent/v1';

    /**
     * Constructor.
     *
     * @param Phi3_Connector $ai_connector AI connector instance.
     * @param array          $agents       Array of agent instances.
     * @param Logger         $logger       Logger instance.
     */
    public function __construct(Phi3_Connector $ai_connector, array $agents, Logger $logger) {
        $this->ai_connector = $ai_connector;
        $this->agents = $agents;
        $this->logger = $logger;
    }

    /**
     * Register REST API routes.
     *
     * @since 1.0.0
     */
    public function register_routes(): void {
        register_rest_route($this->namespace, '/generate', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_generate'],
            'permission_callback' => [$this, 'check_permission'],
        ]);

        register_rest_route($this->namespace, '/status', [
            'methods'             => 'GET',
            'callback'            => [$this, 'get_status'],
            'permission_callback' => [$this, 'check_permission'],
        ]);

        register_rest_route($this->namespace, '/export', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_export'],
            'permission_callback' => [$this, 'check_permission'],
        ]);

        register_rest_route($this->namespace, '/logs', [
            'methods'             => 'GET',
            'callback'            => [$this, 'get_logs'],
            'permission_callback' => [$this, 'check_permission'],
        ]);

        register_rest_route($this->namespace, '/test-connection', [
            'methods'             => 'GET',
            'callback'            => [$this, 'test_phi3_connection'],
            'permission_callback' => [$this, 'check_permission'],
        ]);
    }

    /**
     * Check permissions for REST API requests.
     *
     * @return bool|WP_Error True if user has permission, WP_Error otherwise.
     */
    public function check_permission(): bool|WP_Error {
        if (!current_user_can('manage_options')) {
            return new WP_Error(
                'rest_forbidden',
                __('You do not have permission to access this endpoint.', 'wp-ai-agent-plugin'),
                ['status' => 403]
            );
        }

        return true;
    }

    /**
     * Handle generate request.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function handle_generate(WP_REST_Request $request): WP_REST_Response {
        $prompt = sanitize_text_field($request->get_param('prompt'));
        $model = sanitize_text_field($request->get_param('model') ?? 'phi3');
        $mode = sanitize_text_field($request->get_param('mode') ?? 'full');

        if (empty($prompt)) {
            return rest_ensure_response([
                'success' => false,
                'error'   => __('Prompt is required', 'wp-ai-agent-plugin'),
            ]);
        }

        try {
            $this->logger->info("REST Generate request: mode=$mode");

            // Process through agent pipeline.
            $ajax_handler = new Ajax_Handler($this->ai_connector, $this->agents, $this->logger);
            
            // Use reflection to call private method.
            $reflection = new \ReflectionClass($ajax_handler);
            $method = $reflection->getMethod('process_agent_pipeline');
            $method->setAccessible(true);
            $result = $method->invoke($ajax_handler, $prompt, $mode);

            return rest_ensure_response([
                'success' => true,
                'data'    => $result,
                'message' => __('Generation completed successfully', 'wp-ai-agent-plugin'),
            ]);
        } catch (\Exception $e) {
            $this->logger->error('REST Generate failed: ' . $e->getMessage());
            
            return rest_ensure_response([
                'success' => false,
                'error'   => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get system status.
     *
     * @return WP_REST_Response Response object.
     */
    public function get_status(): WP_REST_Response {
        $status = [
            'ollama_connected' => $this->ai_connector->test_connection(),
            'model'            => $this->ai_connector->get_model_name(),
            'max_tokens'       => $this->ai_connector->get_max_tokens(),
            'agents'           => [],
            'version'          => WP_AI_AGENT_PLUGIN_VERSION,
        ];

        foreach ($this->agents as $name => $agent) {
            $status['agents'][$name] = $agent->get_name();
        }

        return rest_ensure_response([
            'success' => true,
            'data'    => $status,
        ]);
    }

    /**
     * Handle export request.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function handle_export(WP_REST_Request $request): WP_REST_Response {
        $code = wp_unslash($request->get_param('code'));
        $file_type = sanitize_text_field($request->get_param('file_type') ?? 'php');

        if (empty($code)) {
            return rest_ensure_response([
                'success' => false,
                'error'   => __('No code to export', 'wp-ai-agent-plugin'),
            ]);
        }

        try {
            $exporter = new Export\Code_Exporter();
            $file_path = $exporter->export($code, $file_type);

            $this->logger->info("REST Code exported: $file_path");

            return rest_ensure_response([
                'success'      => true,
                'file_path'    => $file_path,
                'download_url' => content_url($file_path),
            ]);
        } catch (\Exception $e) {
            $this->logger->error('REST Export failed: ' . $e->getMessage());
            
            return rest_ensure_response([
                'success' => false,
                'error'   => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get logs.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function get_logs(WP_REST_Request $request): WP_REST_Response {
        $limit = absint($request->get_param('limit') ?? 100);
        $level = sanitize_text_field($request->get_param('level') ?? 'info');

        try {
            $logs = $this->logger->get_logs($limit, $level);
            
            return rest_ensure_response([
                'success' => true,
                'logs'    => $logs,
            ]);
        } catch (\Exception $e) {
            return rest_ensure_response([
                'success' => false,
                'error'   => $e->getMessage(),
            ]);
        }
    }

    /**
     * Test Phi-3 connection.
     *
     * @return WP_REST_Response Response object.
     */
    public function test_phi3_connection(): WP_REST_Response {
        $connected = $this->ai_connector->test_connection();

        return rest_ensure_response([
            'success'   => $connected,
            'connected' => $connected,
            'message'   => $connected 
                ? __('Connected to Ollama API successfully', 'wp-ai-agent-plugin')
                : __('Failed to connect to Ollama API', 'wp-ai-agent-plugin'),
        ]);
    }
}
