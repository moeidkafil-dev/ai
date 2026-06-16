<?php
/**
 * Developer Agent class.
 *
 * Generates PHP, JS, and HTML code.
 *
 * @package WPAIAgent\Agents
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\Logs\Logger;

/**
 * Class Developer_Agent
 *
 * Third agent in the pipeline that generates code.
 */
class Developer_Agent implements Agent {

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
     * Process input and generate code.
     *
     * @since 1.0.0
     * @param string|array $input Code specifications.
     * @return array Generated code results.
     */
    public function process( $input ): array {
        if ( is_array( $input ) ) {
            $input = isset( $input['code_spec'] ) ? $input['code_spec'] : wp_json_encode( $input );
        }

        $this->logger->info( 'Developer Agent processing request' );

        return array(
            'success' => true,
            'agent'   => $this->get_name(),
            'php'     => $this->generate_php( (string) $input ),
            'js'      => $this->generate_js( (string) $input ),
            'html'    => $this->generate_html( (string) $input ),
        );
    }

    /**
     * Generate PHP code.
     *
     * @since 1.0.0
     * @param string $spec Code specifications.
     * @return string Generated PHP code.
     */
    public function generate_php( string $spec ): string {
        $default_code = <<<'PHP'
<?php
/**
 * Generated Plugin File
 *
 * @package Generated
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Your generated PHP code here.
PHP;

        return $default_code;
    }

    /**
     * Generate JavaScript code.
     *
     * @since 1.0.0
     * @param string $spec Code specifications.
     * @return string Generated JavaScript code.
     */
    public function generate_js( string $spec ): string {
        $default_code = <<<'JS'
/**
 * Generated JavaScript File
 */

(function() {
    'use strict';

    // Your generated JavaScript code here.

})();
JS;

        return $default_code;
    }

    /**
     * Generate HTML code.
     *
     * @since 1.0.0
     * @param string $spec Code specifications.
     * @return string Generated HTML code.
     */
    public function generate_html( string $spec ): string {
        $default_code = <<<'HTML'
<!-- Generated HTML -->
<div class="wp-ai-agent-generated">
    <h2>Generated Content</h2>
    <p>Your generated HTML content here.</p>
</div>
HTML;

        return $default_code;
    }

    /**
     * Get agent name.
     *
     * @since 1.0.0
     * @return string Agent name.
     */
    public function get_name(): string {
        return 'developer';
    }

    /**
     * Get required tools.
     *
     * @since 1.0.0
     * @return array Required tools.
     */
    public function get_required_tools(): array {
        return array( 'php_generator', 'js_generator', 'html_generator' );
    }
}
