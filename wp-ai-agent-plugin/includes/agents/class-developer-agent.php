<?php
/**
 * Developer Agent
 *
 * Generates PHP, JS, and HTML code.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\AI\AI_Provider;
use WPAIAgent\Logs\Logger;

/**
 * Class Developer_Agent
 */
class Developer_Agent implements Agent {
    /**
     * AI Provider instance.
     *
     * @var AI_Provider
     */
    private AI_Provider $ai_provider;

    /**
     * Logger instance.
     *
     * @var Logger
     */
    private Logger $logger;

    /**
     * Constructor.
     *
     * @param AI_Provider $ai_provider AI provider instance.
     * @param Logger      $logger      Logger instance.
     */
    public function __construct(AI_Provider $ai_provider, Logger $logger) {
        $this->ai_provider = $ai_provider;
        $this->logger = $logger;
    }

    /**
     * Process input and return results.
     *
     * @param string $input User input or request.
     * @return array Processing results.
     */
    public function process(string $input): array {
        $this->logger->log('Developer Agent processing: ' . substr($input, 0, 100), 'info');

        try {
            $php_code = $this->generate_php($input);
            $js_code = $this->generate_js($input);
            $html_code = $this->generate_html($input);

            $this->logger->log('Developer Agent completed successfully', 'info');

            return [
                'success' => true,
                'php'     => $php_code,
                'js'      => $js_code,
                'html'    => $html_code,
            ];
        } catch (\Exception $e) {
            $this->logger->error('Developer Agent failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate PHP code.
     *
     * @param string $spec Code specifications.
     * @return string PHP code.
     */
    public function generate_php(string $spec): string {
        $this->logger->log('Generating PHP code for: ' . substr($spec, 0, 100), 'info');

        $prompt = "Generate clean, well-documented PHP code following WordPress coding standards. " .
                  "Include proper error handling and security measures.\n\n" .
                  "Specifications: " . $spec;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a senior PHP developer. Output only PHP code with comments.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            return $response['message']['content'] ?? '';
        } catch (\Exception $e) {
            $this->logger->error('PHP code generation failed: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Generate JavaScript code.
     *
     * @param string $spec Code specifications.
     * @return string JavaScript code.
     */
    public function generate_js(string $spec): string {
        $this->logger->log('Generating JavaScript code for: ' . substr($spec, 0, 100), 'info');

        $prompt = "Generate clean, modern JavaScript (ES6+) code. " .
                  "Follow best practices and include error handling.\n\n" .
                  "Specifications: " . $spec;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a JavaScript expert. Output only JavaScript code.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            return $response['message']['content'] ?? '';
        } catch (\Exception $e) {
            $this->logger->error('JavaScript code generation failed: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Generate HTML code.
     *
     * @param string $spec HTML specifications.
     * @return string HTML code.
     */
    public function generate_html(string $spec): string {
        $this->logger->log('Generating HTML code for: ' . substr($spec, 0, 100), 'info');

        $prompt = "Generate semantic, accessible HTML5 code. " .
                  "Follow WCAG guidelines and best practices.\n\n" .
                  "Specifications: " . $spec;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are an HTML expert. Output only HTML code.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            return $response['message']['content'] ?? '';
        } catch (\Exception $e) {
            $this->logger->error('HTML code generation failed: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Get the agent name.
     *
     * @return string
     */
    public function get_name(): string {
        return 'Developer';
    }

    /**
     * Get required tools for this agent.
     *
     * @return array
     */
    public function get_required_tools(): array {
        return ['code_editor', 'compiler', 'debugger'];
    }
}
