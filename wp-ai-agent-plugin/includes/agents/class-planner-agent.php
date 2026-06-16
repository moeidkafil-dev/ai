<?php
/**
 * Planner Agent class.
 *
 * Analyzes user requests and breaks them down into subtasks.
 *
 * @package WPAIAgent\Agents
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\Logs\Logger;

/**
 * Class Planner_Agent
 *
 * First agent in the pipeline that analyzes and plans tasks.
 */
class Planner_Agent implements Agent {

    /**
     * Logger instance.
     *
     * @since 1.0.0
     * @var Logger
     */
    private Logger $logger;

    /**
     * Constructor.
     *
     * @since 1.0.0
     * @param Logger $logger Logger instance.
     */
    public function __construct( Logger $logger ) {
        $this->logger = $logger;
    }

    /**
     * Process user input and generate a plan.
     *
     * @since 1.0.0
     * @param string|array $input User request (string or array).
     * @return array Planned tasks and architecture.
     */
    public function process( $input ): array {
        // Handle both string and array input.
        if ( is_array( $input ) ) {
            $input = wp_json_encode( $input );
        }

        $this->logger->info( 'Planner Agent processing request' );

        return array(
            'success'      => true,
            'agent'        => $this->get_name(),
            'analysis'     => $this->analyze_request( (string) $input ),
            'architecture' => $this->generate_architecture( (string) $input ),
            'tasks'        => $this->create_task_list( (string) $input ),
        );
    }

    /**
     * Analyze the user request.
     *
     * @since 1.0.0
     * @param string $input User request.
     * @return array Analysis results.
     */
    private function analyze_request( string $input ): array {
        // Simple keyword-based analysis (AI would do this better).
        $keywords = array(
            'post_type'     => stripos( $input, 'post type' ) !== false,
            'shortcode'     => stripos( $input, 'shortcode' ) !== false,
            'css'           => stripos( $input, 'css' ) !== false || stripos( $input, 'style' ) !== false,
            'javascript'    => stripos( $input, 'javascript' ) !== false || stripos( $input, 'js' ) !== false,
            'admin'         => stripos( $input, 'admin' ) !== false,
            'frontend'      => stripos( $input, 'frontend' ) !== false,
            'database'      => stripos( $input, 'database' ) !== false || stripos( $input, 'mysql' ) !== false,
        );

        return array(
            'complexity'    => 'medium',
            'estimated_time'=> '5-10 minutes',
            'components'    => array_filter( $keywords ),
        );
    }

    /**
     * Generate system architecture.
     *
     * @since 1.0.0
     * @param string $input User request.
     * @return array Architecture structure.
     */
    public function generate_architecture( string $input ): array {
        return array(
            'files'      => array(),
            'classes'    => array(),
            'functions'  => array(),
            'hooks'      => array(),
        );
    }

    /**
     * Create a list of tasks.
     *
     * @since 1.0.0
     * @param string $input User request.
     * @return array Task list.
     */
    public function create_task_list( string $input ): array {
        return array(
            array(
                'id'          => 1,
                'title'       => __( 'Analyze requirements', 'wp-ai-agent-plugin' ),
                'status'      => 'pending',
                'assigned_to' => 'planner',
            ),
            array(
                'id'          => 2,
                'title'       => __( 'Design system architecture', 'wp-ai-agent-plugin' ),
                'status'      => 'pending',
                'assigned_to' => 'designer',
            ),
            array(
                'id'          => 3,
                'title'       => __( 'Generate code', 'wp-ai-agent-plugin' ),
                'status'      => 'pending',
                'assigned_to' => 'developer',
            ),
            array(
                'id'          => 4,
                'title'       => __( 'Test and validate', 'wp-ai-agent-plugin' ),
                'status'      => 'pending',
                'assigned_to' => 'tester',
            ),
        );
    }

    /**
     * Get agent name.
     *
     * @since 1.0.0
     * @return string Agent name.
     */
    public function get_name(): string {
        return 'planner';
    }

    /**
     * Get required tools.
     *
     * @since 1.0.0
     * @return array Required tools.
     */
    public function get_required_tools(): array {
        return array( 'analysis', 'planning' );
    }
}
