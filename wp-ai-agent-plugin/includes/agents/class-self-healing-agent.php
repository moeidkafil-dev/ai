<?php
/**
 * Self-Healing Agent class.
 *
 * Fixes bugs and optimizes code.
 *
 * @package WPAIAgent\Agents
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\Logs\Logger;

/**
 * Class SelfHealing_Agent
 *
 * Fifth agent in the pipeline that fixes bugs and optimizes code.
 */
class SelfHealing_Agent implements Agent {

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
     * Process input and fix issues.
     *
     * @since 1.0.0
     * @param string|array $input Error report or code to fix.
     * @return array Fix results.
     */
    public function process( $input ): array {
        // Handle both string and array input properly.
        if ( is_array( $input ) ) {
            // If it's an error report array, use it directly.
            $error_report = isset( $input['errors'] ) ? $input : array( 'errors' => array( $input ) );
        } else {
            // If it's a string, treat it as code that needs optimization.
            $error_report = array( 'code' => (string) $input );
        }

        $this->logger->info( 'Self-Healing Agent processing request' );

        return array(
            'success'   => true,
            'agent'     => $this->get_name(),
            'fixed_code'=> $this->fix_bug( $error_report ),
            'optimized' => $this->optimize_code( $error_report['code'] ?? '' ),
        );
    }

    /**
     * Analyze errors and determine fixes.
     *
     * @since 1.0.0
     * @param array $errors Array of error reports.
     * @return array Analysis results.
     */
    public function analyze_errors( array $errors ): array {
        $analysis = array();

        foreach ( $errors as $error ) {
            $analysis[] = array(
                'type'       => $error['type'] ?? 'unknown',
                'severity'   => $error['severity'] ?? 'low',
                'suggested_fix' => $this->suggest_fix( $error ),
            );
        }

        return $analysis;
    }

    /**
     * Fix bugs in code.
     *
     * @since 1.0.0
     * @param array|string $error_report Error report or code.
     * @return string Fixed code.
     */
    public function fix_bug( $error_report ): string {
        // Handle both array and string input.
        if ( is_string( $error_report ) ) {
            return $error_report; // Return as-is if no specific errors.
        }

        $code = $error_report['code'] ?? '';
        $errors = $error_report['errors'] ?? array();

        // Apply fixes based on error types.
        foreach ( $errors as $error ) {
            if ( isset( $error['type'] ) && 'security' === $error['type'] ) {
                // Remove dangerous functions.
                $code = preg_replace( '/eval\s*\([^)]*\)/', '/* eval removed for security */', $code );
            }

            if ( isset( $error['type'] ) && 'deprecated' === $error['type'] ) {
                // Replace deprecated mysql_ with mysqli_ (simplified).
                $code = str_replace( 'mysql_', 'mysqli_', $code );
            }
        }

        return $code;
    }

    /**
     * Optimize code for performance.
     *
     * @since 1.0.0
     * @param string $code Code to optimize.
     * @return string Optimized code.
     */
    public function optimize_code( string $code ): string {
        // Remove extra whitespace (simplified optimization).
        $code = preg_replace( '/\s+/', ' ', $code );

        // Add comments for optimization notes.
        $optimization_note = "/* Code optimized by Self-Healing Agent */\n";

        return $optimization_note . $code;
    }

    /**
     * Suggest a fix for an error.
     *
     * @since 1.0.0
     * @param array $error Error details.
     * @return string Suggested fix.
     */
    private function suggest_fix( array $error ): string {
        $type = $error['type'] ?? 'unknown';

        switch ( $type ) {
            case 'security':
                return __( 'Remove or replace dangerous function calls', 'wp-ai-agent-plugin' );
            case 'deprecated':
                return __( 'Update to modern API equivalents', 'wp-ai-agent-plugin' );
            case 'performance':
                return __( 'Optimize loops and database queries', 'wp-ai-agent-plugin' );
            default:
                return __( 'Review and fix manually', 'wp-ai-agent-plugin' );
        }
    }

    /**
     * Get agent name.
     *
     * @since 1.0.0
     * @return string Agent name.
     */
    public function get_name(): string {
        return 'self_healing';
    }

    /**
     * Get required tools.
     *
     * @since 1.0.0
     * @return array Required tools.
     */
    public function get_required_tools(): array {
        return array( 'bug_fixer', 'optimizer', 'analyzer' );
    }
}
