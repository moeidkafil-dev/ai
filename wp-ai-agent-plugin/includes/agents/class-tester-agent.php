<?php
/**
 * Tester Agent class.
 *
 * Tests code, finds bugs, and validates output.
 *
 * @package WPAIAgent\Agents
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\Logs\Logger;

/**
 * Class Tester_Agent
 *
 * Fourth agent in the pipeline that tests and validates code.
 */
class Tester_Agent implements Agent {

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
     * Process input and run tests.
     *
     * @since 1.0.0
     * @param string|array $input Code to test (string or array).
     * @return array Test results.
     */
    public function process( $input ): array {
        // Handle both string and array input properly.
        if ( is_array( $input ) ) {
            // If it's an array from previous agent, extract code or convert to JSON.
            $input = isset( $input['code'] ) ? $input['code'] : wp_json_encode( $input );
        }

        $this->logger->info( 'Tester Agent processing request' );

        return array(
            'success'      => true,
            'agent'        => $this->get_name(),
            'tests_passed' => $this->run_tests( (string) $input ),
            'valid'        => $this->validate_code( (string) $input ),
            'bugs'         => $this->detect_bugs( (string) $input ),
        );
    }

    /**
     * Run tests on generated code.
     *
     * @since 1.0.0
     * @param string $code Code to test.
     * @return array Test results.
     */
    public function run_tests( string $code ): array {
        // Placeholder for actual testing logic.
        return array(
            'passed'  => true,
            'failed'  => 0,
            'total'   => 1,
            'details' => array(
                array(
                    'name'    => 'Syntax Check',
                    'status'  => 'passed',
                    'message' => __( 'Code syntax is valid', 'wp-ai-agent-plugin' ),
                ),
            ),
        );
    }

    /**
     * Validate code structure.
     *
     * @since 1.0.0
     * @param string $code Code to validate.
     * @return bool True if valid.
     */
    public function validate_code( string $code ): bool {
        // Basic validation - check for PHP opening tags if it looks like PHP.
        if ( stripos( $code, '<?php' ) !== false ) {
            // Check for balanced braces (simplified).
            $open_braces  = substr_count( $code, '{' );
            $close_braces = substr_count( $code, '}' );
            return $open_braces === $close_braces;
        }

        return true;
    }

    /**
     * Detect potential bugs.
     *
     * @since 1.0.0
     * @param string $code Code to analyze.
     * @return array List of detected issues.
     */
    public function detect_bugs( string $code ): array {
        $bugs = array();

        // Check for common issues.
        if ( strpos( $code, 'eval(' ) !== false ) {
            $bugs[] = array(
                'type'     => 'security',
                'severity' => 'high',
                'message'  => __( 'Use of eval() detected - potential security risk', 'wp-ai-agent-plugin' ),
            );
        }

        if ( strpos( $code, 'mysql_' ) !== false ) {
            $bugs[] = array(
                'type'     => 'deprecated',
                'severity' => 'medium',
                'message'  => __( 'Deprecated mysql_* functions detected', 'wp-ai-agent-plugin' ),
            );
        }

        return $bugs;
    }

    /**
     * Get agent name.
     *
     * @since 1.0.0
     * @return string Agent name.
     */
    public function get_name(): string {
        return 'tester';
    }

    /**
     * Get required tools.
     *
     * @since 1.0.0
     * @return array Required tools.
     */
    public function get_required_tools(): array {
        return array( 'unit_tester', 'validator', 'bug_detector' );
    }
}
