<?php
/**
 * Class SelfHealing_Agent
 *
 * Fixes bugs and optimizes code.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\AI\AI_Provider;
use WPAIAgent\Logs\Logger;

/**
 * Class SelfHealing_Agent
 */
class SelfHealing_Agent implements Agent {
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
        $this->logger->log('Self-Healing Agent processing', 'info');

        try {
            $error_data = json_decode($input, true);
            
            if (!is_array($error_data) || empty($error_data['errors'])) {
                return [
                    'success' => false,
                    'error'   => 'No errors to fix',
                ];
            }

            $fixed_code = $this->fix_bug($error_data);

            return [
                'success'    => true,
                'fixed_code' => $fixed_code,
                'message'    => __('Code optimized and bugs fixed', 'wp-ai-agent-plugin'),
            ];
        } catch (\Exception $e) {
            $this->logger->error('Self-Healing Agent failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Analyze errors from test results.
     *
     * @param array $errors Array of error reports.
     * @return array Analysis results.
     */
    public function analyze_errors(array $errors): array {
        $this->logger->log('Analyzing ' . count($errors) . ' errors', 'info');

        $analysis = [];
        foreach ($errors as $error) {
            $analysis[] = [
                'type'        => $error['type'] ?? 'unknown',
                'severity'    => $error['severity'] ?? 'medium',
                'description' => $error['message'] ?? '',
                'line'        => $error['line'] ?? null,
                'file'        => $error['file'] ?? null,
            ];
        }

        return [
            'total_errors' => count($errors),
            'analysis'     => $analysis,
        ];
    }

    /**
     * Fix a bug based on error report.
     *
     * @param array $error_report Error report with details.
     * @return string Fixed code.
     */
    public function fix_bug(array $error_report): string {
        $this->logger->log('Fixing bug: ' . json_encode($error_report), 'debug');

        $code = $error_report['code'] ?? '';
        $errors = $error_report['errors'] ?? [];

        $prompt = "Analyze the following code and errors, then provide the corrected code.\n\n";
        $prompt .= "Original Code:\n```php\n$code\n```\n\n";
        $prompt .= "Errors Found:\n" . json_encode($errors, JSON_PRETTY_PRINT) . "\n\n";
        $prompt .= "Provide only the corrected complete code without explanations.";

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are an expert code debugger and optimizer.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            $fixed_code = $response['message']['content'] ?? $code;

            // Extract code from markdown if present.
            if (preg_match('/```(?:php)?\s*(.*?)```/s', $fixed_code, $matches)) {
                $fixed_code = trim($matches[1]);
            }

            $this->logger->log('Bug fixed successfully', 'info');

            return $fixed_code;
        } catch (\Exception $e) {
            $this->logger->error('Bug fix failed: ' . $e->getMessage());
            return $code;
        }
    }

    /**
     * Optimize code for better performance.
     *
     * @param string $code Code to optimize.
     * @return string Optimized code.
     */
    public function optimize_code(string $code): string {
        $this->logger->log('Optimizing code', 'info');

        $prompt = "Optimize the following code for better performance, readability, and maintainability. " .
                  "Follow best practices and coding standards. Provide only the optimized code.\n\n";
        $prompt .= "```php\n$code\n```";

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a code optimization expert.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            $optimized = $response['message']['content'] ?? $code;

            // Extract code from markdown if present.
            if (preg_match('/```(?:php)?\s*(.*?)```/s', $optimized, $matches)) {
                $optimized = trim($matches[1]);
            }

            $this->logger->log('Code optimized successfully', 'info');

            return $optimized;
        } catch (\Exception $e) {
            $this->logger->error('Code optimization failed: ' . $e->getMessage());
            return $code;
        }
    }

    /**
     * Get the agent name.
     *
     * @return string
     */
    public function get_name(): string {
        return 'Self-Healing';
    }

    /**
     * Get required tools for this agent.
     *
     * @return array
     */
    public function get_required_tools(): array {
        return ['code_analysis', 'bug_fixing', 'optimization'];
    }
}
