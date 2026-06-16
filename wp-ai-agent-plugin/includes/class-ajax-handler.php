<?php
/**
 * AJAX Handler class.
 *
 * Handles AJAX requests for code generation.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

namespace WPAIAgent;

use WPAIAgent\Logs\Logger;
use WPAIAgent\AI\Phi3_Connector;
use WPAIAgent\Export\Code_Exporter;

/**
 * Class AJAX_Handler
 *
 * Processes AJAX requests for AI code generation.
 */
class AJAX_Handler {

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
     * @param Logger           $logger       Logger instance.
     * @param Phi3_Connector   $connector    AI Connector instance.
     * @param array            $agents       Registered agents.
     */
    public function __construct( Logger $logger, Phi3_Connector $connector, array $agents ) {
        $this->logger       = $logger;
        $this->ai_connector = $connector;
        $this->agents       = $agents;
    }

    /**
     * Handle code generation request.
     *
     * @since 1.0.0
     * @param string $prompt User prompt.
     * @param string $model  Model name.
     * @param string $mode   Generation mode.
     * @return array Generation results.
     * @throws \Exception If generation fails.
     */
    public function handle_generation( string $prompt, string $model, string $mode ): array {
        $this->logger->info( 'Starting code generation for: ' . substr( $prompt, 0, 50 ) . '...' );

        $results = array(
            'prompt'    => $prompt,
            'model'     => $model,
            'mode'      => $mode,
            'steps'     => array(),
            'code'      => '',
            'files'     => array(),
            'logs'      => array(),
        );

        try {
            // Step 1: Planner Agent.
            $planner_result = $this->agents['planner']->process( $prompt );
            $results['steps'][] = array(
                'agent'   => 'planner',
                'status'  => 'completed',
                'result'  => $planner_result,
            );
            $this->logger->info( 'Planner Agent completed' );

            // Step 2: Designer Agent.
            $designer_result = $this->agents['designer']->process( $planner_result );
            $results['steps'][] = array(
                'agent'   => 'designer',
                'status'  => 'completed',
                'result'  => $designer_result,
            );
            $this->logger->info( 'Designer Agent completed' );

            // Step 3: Developer Agent.
            $developer_result = $this->agents['developer']->process( $designer_result );
            $results['steps'][] = array(
                'agent'   => 'developer',
                'status'  => 'completed',
                'result'  => $developer_result,
            );
            $results['code'] = $developer_result['php'] ?? '';
            $this->logger->info( 'Developer Agent completed' );

            // Step 4: Tester Agent.
            $tester_result = $this->agents['tester']->process( $results['code'] );
            $results['steps'][] = array(
                'agent'   => 'tester',
                'status'  => 'completed',
                'result'  => $tester_result,
            );
            $this->logger->info( 'Tester Agent completed' );

            // Step 5: Self-Healing Agent (if bugs found).
            if ( ! empty( $tester_result['bugs'] ) ) {
                $healing_result = $this->agents['self_healing']->process( $tester_result );
                $results['steps'][] = array(
                    'agent'   => 'self_healing',
                    'status'  => 'completed',
                    'result'  => $healing_result,
                );
                $results['code'] = $healing_result['fixed_code'] ?? $results['code'];
                $this->logger->info( 'Self-Healing Agent completed' );
            }

            // Store in database.
            $this->store_request( $prompt, $results['code'], $model, $mode );

            $results['success'] = true;
            $results['message'] = __( 'Code generation completed successfully', 'wp-ai-agent-plugin' );

        } catch ( \Exception $e ) {
            $this->logger->error( 'Generation failed: ' . $e->getMessage() );
            $results['success'] = false;
            $results['message'] = $e->getMessage();
        }

        return $results;
    }

    /**
     * Store request in database.
     *
     * @since 1.0.0
     * @param string $request  Request text.
     * @param string $response Response code.
     * @param string $model    Model name.
     * @param string $mode     Generation mode.
     * @return void
     */
    private function store_request( string $request, string $response, string $model, string $mode ): void {
        global $wpdb;

        $table_name = $wpdb->prefix . 'ai_requests';

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->insert(
            $table_name,
            array(
                'user_id'        => get_current_user_id(),
                'request_text'   => wp_slash( $request ),
                'response_text'  => wp_slash( $response ),
                'model_name'     => sanitize_key( $model ),
                'status'         => 'completed',
                'agent_type'     => sanitize_key( $mode ),
                'generated_code' => wp_slash( $response ),
                'created_at'     => current_time( 'mysql' ),
            ),
            array( '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
        );
    }
}
