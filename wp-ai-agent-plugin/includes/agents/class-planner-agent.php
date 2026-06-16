<?php
/**
 * Planner Agent
 *
 * Analyzes user requests and breaks them down into subtasks.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\AI\AI_Provider;
use WPAIAgent\Logs\Logger;

/**
 * Class Planner_Agent
 */
class Planner_Agent implements Agent {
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
        $this->logger->log('Planner Agent processing: ' . substr($input, 0, 100), 'info');

        $prompt = "Analyze the following request and break it down into specific subtasks. " .
                  "Return a JSON array of tasks with 'title', 'description', and 'priority' fields.\n\n" .
                  "Request: " . $input;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a project planner assistant.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            $tasks = json_decode($response['message']['content'] ?? '[]', true);

            $this->logger->log('Planner Agent completed successfully', 'info');

            return [
                'success' => true,
                'tasks'   => is_array($tasks) ? $tasks : [],
            ];
        } catch (\Exception $e) {
            $this->logger->error('Planner Agent failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate architecture for a project.
     *
     * @param string $input Project requirements.
     * @return array Architecture details.
     */
    public function generate_architecture(string $input): array {
        $this->logger->log('Generating architecture for: ' . substr($input, 0, 100), 'info');

        $prompt = "Based on the following requirements, generate a software architecture. " .
                  "Return JSON with 'components', 'database_schema', and 'api_endpoints'.\n\n" .
                  "Requirements: " . $input;

        try {
            $response = $this->ai_provider->send_request([
                ['role' => 'system', 'content' => 'You are a software architect.'],
                ['role' => 'user', 'content' => $prompt],
            ]);

            $architecture = json_decode($response['message']['content'] ?? '{}', true);

            $this->logger->log('Architecture generated successfully', 'info');

            return [
                'success'      => true,
                'architecture' => is_array($architecture) ? $architecture : [],
            ];
        } catch (\Exception $e) {
            $this->logger->error('Architecture generation failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Create a task list from input.
     *
     * @param string $input User request.
     * @return array Task list.
     */
    public function create_task_list(string $input): array {
        return $this->process($input);
    }

    /**
     * Get the agent name.
     *
     * @return string
     */
    public function get_name(): string {
        return 'Planner';
    }

    /**
     * Get required tools for this agent.
     *
     * @return array
     */
    public function get_required_tools(): array {
        return ['task_management', 'analysis'];
    }
}
