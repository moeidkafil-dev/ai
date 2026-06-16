<?php
/**
 * REST API class.
 *
 * Registers and handles REST API endpoints.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

namespace WPAIAgent;

use WPAIAgent\Logs\Logger;
use WPAIAgent\AI\Phi3_Connector;
use WPAIAgent\Export\Code_Exporter;
use WP_REST_Request;
use WP_REST_Response;

/**
 * Class REST_API
 *
 * Manages REST API routes for the plugin.
 */
class REST_API {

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
    private array $agents;

    /**
     * Constructor.
     *
     * @since 1.0.0
     * @param Logger         $logger    Logger instance.
     * @param Phi3_Connector $connector AI Connector instance.
     * @param array          $agents    Registered agents.
     */
    public function __construct( Logger $logger, Phi3_Connector $connector, array $agents ) {
        $this->logger       = $logger;
        $this->ai_connector = $connector;
        $this->agents       = $agents;
    }

    /**
     * Register REST API routes.
     *
     * @since 1.0.0
     * @return void
     */
    public function register_routes(): void {
        // Generate endpoint.
        register_rest_route(
            'wp-ai-agent/v1',
            '/generate',
            array(
                'methods'             => 'POST',
                'callback'            => array( $this, 'handle_generate' ),
                'permission_callback' => array( $this, 'check_permission' ),
                'args'                => array(
                    'prompt' => array(
                        'required'          => true,
                        'type'              => 'string',
                        'sanitize_callback' => 'sanitize_textarea_field',
                    ),
                    'model'  => array(
                        'required'          => false,
                        'type'              => 'string',
                        'default'           => 'phi3',
                        'sanitize_callback' => 'sanitize_key',
                    ),
                    'mode'   => array(
                        'required'          => false,
                        'type'              => 'string',
                        'default'           => 'full',
                        'sanitize_callback' => 'sanitize_key',
                    ),
                ),
            )
        );

        // Status endpoint.
        register_rest_route(
            'wp-ai-agent/v1',
            '/status',
            array(
                'methods'             => 'GET',
                'callback'            => array( $this, 'get_status' ),
                'permission_callback' => array( $this, 'check_permission' ),
            )
        );

        // Export endpoint.
        register_rest_route(
            'wp-ai-agent/v1',
            '/export',
            array(
                'methods'             => 'POST',
                'callback'            => array( $this, 'handle_export' ),
                'permission_callback' => array( $this, 'check_permission' ),
            )
        );

        // Logs endpoint.
        register_rest_route(
            'wp-ai-agent/v1',
            '/logs',
            array(
                'methods'             => 'GET',
                'callback'            => array( $this, 'get_logs' ),
                'permission_callback' => array( $this, 'check_permission' ),
            )
        );

        // Test connection endpoint.
        register_rest_route(
            'wp-ai-agent/v1',
            '/test-connection',
            array(
                'methods'             => 'GET',
                'callback'            => array( $this, 'test_phi3_connection' ),
                'permission_callback' => array( $this, 'check_permission' ),
            )
        );
    }

    /**
     * Check user permission.
     *
     * @since 1.0.0
     * @return bool True if user has permission.
     */
    public function check_permission(): bool {
        return current_user_can( 'manage_options' );
    }

    /**
     * Handle code generation request.
     *
     * @since 1.0.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function handle_generate( WP_REST_Request $request ): WP_REST_Response {
        try {
            $prompt = $request->get_param( 'prompt' );
            $model  = $request->get_param( 'model' ) ?: 'phi3';
            $mode   = $request->get_param( 'mode' ) ?: 'full';

            $ajax_handler = new AJAX_Handler( $this->logger, $this->ai_connector, $this->agents );
            $result       = $ajax_handler->handle_generation( $prompt, $model, $mode );

            if ( $result['success'] ) {
                return new WP_REST_Response( $result, 200 );
            } else {
                return new WP_REST_Response( $result, 400 );
            }
        } catch ( \Exception $e ) {
            $this->logger->error( 'REST generate failed: ' . $e->getMessage() );
            return new WP_REST_Response(
                array(
                    'success' => false,
                    'message' => $e->getMessage(),
                ),
                500
            );
        }
    }

    /**
     * Get system status.
     *
     * @since 1.0.0
     * @return WP_REST_Response Response object.
     */
    public function get_status(): WP_REST_Response {
        $status = array(
            'plugin_version' => WP_AI_AGENT_VERSION,
            'ollama_connected' => $this->ai_connector->test_connection(),
            'model'          => $this->ai_connector->get_model_name(),
            'agents'         => array_keys( $this->agents ),
            'cache_enabled'  => get_option( 'wp_ai_agent_cache_enabled', true ),
        );

        return new WP_REST_Response( $status, 200 );
    }

    /**
     * Handle export request.
     *
     * @since 1.0.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function handle_export( WP_REST_Request $request ): WP_REST_Response {
        try {
            $code = $request->get_param( 'code' );
            $format = $request->get_param( 'format' ) ?: 'zip';

            $exporter = new Code_Exporter();

            if ( 'zip' === $format ) {
                $zip_path = $exporter->export_to_zip( $code );
                return new WP_REST_Response(
                    array(
                        'success' => true,
                        'path'    => $zip_path,
                    ),
                    200
                );
            } else {
                return new WP_REST_Response(
                    array(
                        'success' => true,
                        'code'    => $code,
                    ),
                    200
                );
            }
        } catch ( \Exception $e ) {
            return new WP_REST_Response(
                array(
                    'success' => false,
                    'message' => $e->getMessage(),
                ),
                500
            );
        }
    }

    /**
     * Get logs.
     *
     * @since 1.0.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function get_logs( WP_REST_Request $request ): WP_REST_Response {
        $limit  = $request->get_param( 'limit' ) ?: 100;
        $level  = $request->get_param( 'level' );

        $logs = $this->logger->get_logs( intval( $limit ), $level );

        return new WP_REST_Response(
            array(
                'success' => true,
                'logs'    => $logs,
            ),
            200
        );
    }

    /**
     * Test Phi-3 connection.
     *
     * @since 1.0.0
     * @return WP_REST_Response Response object.
     */
    public function test_phi3_connection(): WP_REST_Response {
        $connected = $this->ai_connector->test_connection();

        return new WP_REST_Response(
            array(
                'success'   => $connected,
                'connected' => $connected,
                'model'     => $this->ai_connector->get_model_name(),
            ),
            $connected ? 200 : 503
        );
    }
}
