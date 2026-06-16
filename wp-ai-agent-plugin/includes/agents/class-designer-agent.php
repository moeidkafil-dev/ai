<?php
/**
 * Designer Agent
 *
 * Generates CSS, design systems, and layouts.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\AI\AI_Provider;
use WPAIAgent\Logs\Logger;

/**
 * Class Designer_Agent
 */
class Designer_Agent implements Agent {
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
        $this->logger->log('Designer Agent processing: ' . substr($input, 0, 100), 'info');

        try {
            $design_system = $this->design_system($input);
            $css = $this->generate_css($input);

            $this->logger->log('Designer Agent completed successfully', 'info');

            return [
                'success'       => true,
                'design_system' => $design_system,
                'css'           => $css,
            ];
        } catch (\Exception $e) {
            $this->logger->error('Designer Agent failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate a design system.
     *
     * @param string $input Design requirements.
     * @return array Design system details.
     */
    public function design_system(string $input): array {
        $this->logger->log('Generating design system for: ' . substr($input, 0, 100), 'info');

        $prompt = "Create a design system based on these requirements. " .
                  "Return JSON with 'colors', 'typography', 'spacing', 'components'.\n\n" .
                  "Requirements: " . $input;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a UI/UX designer.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            $design = json_decode($response['message']['content'] ?? '{}', true);

            return is_array($design) ? $design : [];
        } catch (\Exception $e) {
            $this->logger->error('Design system generation failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Generate CSS code.
     *
     * @param string $input Design specifications.
     * @return string CSS code.
     */
    public function generate_css(string $input): string {
        $this->logger->log('Generating CSS for: ' . substr($input, 0, 100), 'info');

        $prompt = "Generate clean, modern CSS based on these specifications. " .
                  "Include responsive design principles.\n\n" .
                  "Specifications: " . $input;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a CSS expert. Output only CSS code.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            return $response['message']['content'] ?? '';
        } catch (\Exception $e) {
            $this->logger->error('CSS generation failed: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Get the agent name.
     *
     * @return string
     */
    public function get_name(): string {
        return 'Designer';
    }

    /**
     * Get required tools for this agent.
     *
     * @return array
     */
    public function get_required_tools(): array {
        return ['color_picker', 'layout_generator', 'css_compiler'];
    }
}
