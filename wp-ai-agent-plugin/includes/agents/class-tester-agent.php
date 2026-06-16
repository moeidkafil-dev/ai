<?php
/**
 * Tester Agent
 *
 * Tests code, finds bugs, and validates.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\AI\AI_Provider;
use WPAIAgent\Logs\Logger;

/**
 * Class Tester_Agent
 */
class Tester_Agent implements Agent {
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
        $this->logger->log('Tester Agent processing: ' . substr($input, 0, 100), 'info');

        try {
            $validation = $this->validate_code($input);
            $bugs = $this->detect_bugs($input);

            $this->logger->log('Tester Agent completed successfully', 'info');

            return [
                'success'    => true,
                'valid'      => $validation['valid'],
                'bugs'       => $bugs,
                'suggestions'=> $validation['suggestions'] ?? [],
            ];
        } catch (\Exception $e) {
            $this->logger->error('Tester Agent failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Run tests on generated code.
     *
     * @return array Test results.
     */
    public function run_tests(): array {
        $this->logger->log('Running automated tests', 'info');

        // Placeholder for actual test execution logic.
        return [
            'passed' => 0,
            'failed' => 0,
            'tests'  => [],
        ];
    }

    /**
     * Validate code quality and standards.
     *
     * @param string $code Code to validate.
     * @return array Validation results.
     */
    public function validate_code(string $code): array {
        $this->logger->log('Validating code', 'info');

        $prompt = "Analyze the following code for quality, security, and best practices. " .
                  "Return JSON with 'valid' (boolean), 'issues' (array), and 'suggestions' (array).\n\n" .
                  "Code:\n" . $code;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a code reviewer and QA engineer.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            $result = json_decode($response['message']['content'] ?? '{}', true);

            return is_array($result) ? $result : ['valid' => false, 'issues' => [], 'suggestions' => []];
        } catch (\Exception $e) {
            $this->logger->error('Code validation failed: ' . $e->getMessage());
            return ['valid' => false, 'issues' => [], 'suggestions' => []];
        }
    }

    /**
     * Detect bugs in code.
     *
     * @param string $code Code to analyze.
     * @return array List of detected bugs.
     */
    public function detect_bugs(string $code): array {
        $this->logger->log('Detecting bugs in code', 'info');

        $prompt = "Find all bugs, potential errors, and security vulnerabilities in this code. " .
                  "Return a JSON array of issues with 'type', 'severity', 'line', and 'description'.\n\n" .
                  "Code:\n" . $code;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a bug detection specialist.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            $bugs = json_decode($response['message']['content'] ?? '[]', true);

            return is_array($bugs) ? $bugs : [];
        } catch (\Exception $e) {
            $this->logger->error('Bug detection failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get the agent name.
     *
     * @return string
     */
    public function get_name(): string {
        return 'Tester';
    }

    /**
     * Get required tools for this agent.
     *
     * @return array
     */
    public function get_required_tools(): array {
        return ['unit_tester', 'linter', 'security_scanner'];
    }
}
