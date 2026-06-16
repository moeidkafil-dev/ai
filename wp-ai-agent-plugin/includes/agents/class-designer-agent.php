<?php
/**
 * Designer Agent class.
 *
 * Generates CSS, design systems, and layouts.
 *
 * @package WPAIAgent\Agents
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\Logs\Logger;

/**
 * Class Designer_Agent
 *
 * Second agent in the pipeline that handles design aspects.
 */
class Designer_Agent implements Agent {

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
     * Process input and generate design.
     *
     * @since 1.0.0
     * @param string|array $input Design specifications.
     * @return array Design results.
     */
    public function process( $input ): array {
        if ( is_array( $input ) ) {
            $input = isset( $input['design_spec'] ) ? $input['design_spec'] : wp_json_encode( $input );
        }

        $this->logger->info( 'Designer Agent processing request' );

        return array(
            'success'       => true,
            'agent'         => $this->get_name(),
            'design_system' => $this->design_system(),
            'css'           => $this->generate_css( (string) $input ),
            'layout'        => $this->generate_layout( (string) $input ),
        );
    }

    /**
     * Generate a design system.
     *
     * @since 1.0.0
     * @return array Design system configuration.
     */
    public function design_system(): array {
        return array(
            'colors'   => array(
                'primary'   => '#0073aa',
                'secondary' => '#2271b1',
                'accent'    => '#d63638',
                'background'=> '#f0f0f1',
                'text'      => '#3c434a',
            ),
            'fonts'    => array(
                'heading' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
                'body'    => 'Helvetica Neue, Helvetica, Arial, sans-serif',
            ),
            'spacing'  => array(
                'xs' => '4px',
                'sm' => '8px',
                'md' => '16px',
                'lg' => '24px',
                'xl' => '32px',
            ),
            'breakpoints' => array(
                'mobile'  => '480px',
                'tablet'  => '768px',
                'desktop' => '1024px',
            ),
        );
    }

    /**
     * Generate CSS based on specifications.
     *
     * @since 1.0.0
     * @param string $spec Design specifications.
     * @return string Generated CSS.
     */
    public function generate_css( string $spec ): string {
        $default_css = <<<CSS
.wp-ai-agent-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 20px;
}

.wp-ai-agent-input-panel,
.wp-ai-agent-output-panel {
    background: #fff;
    border: 1px solid #ccd0d4;
    border-radius: 4px;
    padding: 20px;
    min-height: 400px;
}

#ai-agent-prompt {
    width: 100%;
    height: 150px;
    resize: vertical;
}

.wp-ai-agent-status {
    display: flex;
    gap: 15px;
    margin: 15px 0;
    padding: 10px;
    background: #f5f5f5;
    border-radius: 4px;
}

.agent-status {
    font-size: 13px;
}

.status-idle { color: #666; }
.status-running { color: #00a32a; }
.status-error { color: #d63638; }
.status-completed { color: #0073aa; }

@media (max-width: 768px) {
    .wp-ai-agent-container {
        grid-template-columns: 1fr;
    }
}
CSS;

        return $default_css;
    }

    /**
     * Generate layout structure.
     *
     * @since 1.0.0
     * @param string $spec Design specifications.
     * @return array Layout configuration.
     */
    public function generate_layout( string $spec ): array {
        return array(
            'type'       => 'grid',
            'columns'    => 2,
            'responsive' => true,
            'sections'   => array(
                'header',
                'content',
                'sidebar',
                'footer',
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
        return 'designer';
    }

    /**
     * Get required tools.
     *
     * @since 1.0.0
     * @return array Required tools.
     */
    public function get_required_tools(): array {
        return array( 'css_generator', 'layout_builder' );
    }
}
