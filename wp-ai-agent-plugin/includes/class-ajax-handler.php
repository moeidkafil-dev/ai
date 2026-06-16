<?php
/**
 * Class Ajax_Handler
 *
 * Handles AJAX requests for the plugin.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

use WPAIAgent\AI\Phi3_Connector;
use WPAIAgent\Agents\Agent;
use WPAIAgent\Logs\Logger;

/**
 * Class Ajax_Handler
 */
class Ajax_Handler {
    /**
     * AI Connector instance.
     *
     * @var Phi3_Connector
     */
    private Phi3_Connector $ai_connector;

    /**
     * Array of agents.
     *
     * @var array
     */
    private array $agents;

    /**
     * Logger instance.
     *
     * @var Logger
     */
    private Logger $logger;

    /**
     * Constructor.
     *
     * @param Phi3_Connector $ai_connector AI connector instance.
     * @param array          $agents       Array of agent instances.
     * @param Logger         $logger       Logger instance.
     */
    public function __construct(Phi3_Connector $ai_connector, array $agents, Logger $logger) {
        $this->ai_connector = $ai_connector;
        $this->agents = $agents;
        $this->logger = $logger;
    }

    /**
     * Handle generate request.
     *
     * @since 1.0.0
     */
    public function handle_generate(): void {
        check_ajax_referer('wp_ai_agent_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Unauthorized', 'wp-ai-agent-plugin')]);
        }

        $prompt = sanitize_text_field($_POST['prompt'] ?? '');
        $model = sanitize_text_field($_POST['model'] ?? 'phi3');
        $mode = sanitize_text_field($_POST['mode'] ?? 'full');

        if (empty($prompt)) {
            wp_send_json_error(['message' => __('Prompt is required', 'wp-ai-agent-plugin')]);
        }

        try {
            $this->logger->info("Generate request: mode=$mode, prompt=" . substr($prompt, 0, 50));

            // Process through agent pipeline based on mode.
            $result = $this->process_agent_pipeline($prompt, $mode);

            wp_send_json_success($result);
        } catch (\Exception $e) {
            $this->logger->error('Generate failed: ' . $e->getMessage());
            wp_send_json_error(['message' => $e->getMessage()]);
        }
    }

    /**
     * Handle export request.
     *
     * @since 1.0.0
     */
    public function handle_export(): void {
        check_ajax_referer('wp_ai_agent_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Unauthorized', 'wp-ai-agent-plugin')]);
        }

        $code = wp_unslash($_POST['code'] ?? '');
        $file_type = sanitize_text_field($_POST['file_type'] ?? 'php');

        if (empty($code)) {
            wp_send_json_error(['message' => __('No code to export', 'wp-ai-agent-plugin')]);
        }

        try {
            $exporter = new Export\Code_Exporter();
            $file_path = $exporter->export($code, $file_type);

            $this->logger->info("Code exported: $file_path");

            wp_send_json_success([
                'file_path' => $file_path,
                'download_url' => wp_get_attachment_url($file_path),
            ]);
        } catch (\Exception $e) {
            $this->logger->error('Export failed: ' . $e->getMessage());
            wp_send_json_error(['message' => $e->getMessage()]);
        }
    }

    /**
     * Handle get logs request.
     *
     * @since 1.0.0
     */
    public function handle_get_logs(): void {
        check_ajax_referer('wp_ai_agent_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Unauthorized', 'wp-ai-agent-plugin')]);
        }

        $limit = absint($_GET['limit'] ?? 100);
        $level = sanitize_text_field($_GET['level'] ?? 'info');

        try {
            $logs = $this->logger->get_logs($limit, $level);
            wp_send_json_success(['logs' => $logs]);
        } catch (\Exception $e) {
            wp_send_json_error(['message' => $e->getMessage()]);
        }
    }

    /**
     * Process input through agent pipeline.
     *
     * @param string $prompt User prompt.
     * @param string $mode   Processing mode.
     * @return array Results from pipeline.
     */
    private function process_agent_pipeline(string $prompt, string $mode): array {
        $results = [
            'planner' => null,
            'designer' => null,
            'developer' => null,
            'tester' => null,
            'self_healing' => null,
            'code' => '',
            'files' => [],
            'logs' => [],
        ];

        // Planner Agent - analyze and break down.
        if ($this->agents['planner'] instanceof Agent) {
            $this->logger->info('Planner Agent processing...');
            $results['planner'] = $this->agents['planner']->process($prompt);
            $results['logs'][] = 'Planner: Analysis complete';
        }

        // Designer Agent - generate design.
        if (in_array($mode, ['design', 'full'], true) && $this->agents['designer'] instanceof Agent) {
            $this->logger->info('Designer Agent processing...');
            $input = $prompt;
            if ($results['planner']) {
                $input .= ' Architecture: ' . json_encode($results['planner']);
            }
            $results['designer'] = $this->agents['designer']->process($input);
            $results['logs'][] = 'Designer: Design complete';
        }

        // Developer Agent - generate code.
        if (in_array($mode, ['development', 'full'], true) && $this->agents['developer'] instanceof Agent) {
            $this->logger->info('Developer Agent processing...');
            $input = $prompt;
            if ($results['designer']) {
                $input .= ' Design: ' . json_encode($results['designer']);
            }
            $results['developer'] = $this->agents['developer']->process($input);
            $results['code'] = $results['developer']['code'] ?? '';
            $results['files'] = $results['developer']['files'] ?? [];
            $results['logs'][] = 'Developer: Code generation complete';
        }

        // Tester Agent - validate code.
        if (!empty($results['code']) && $this->agents['tester'] instanceof Agent) {
            $this->logger->info('Tester Agent processing...');
            $results['tester'] = $this->agents['tester']->process($results['code']);
            $results['logs'][] = 'Tester: Validation complete';
        }

        // Self-Healing Agent - fix issues if found.
        if (!empty($results['tester']['errors']) && $this->agents['self_healing'] instanceof Agent) {
            $this->logger->info('Self-Healing Agent processing...');
            $results['self_healing'] = $this->agents['self_healing']->process(json_encode($results['tester']));
            if (!empty($results['self_healing']['fixed_code'])) {
                $results['code'] = $results['self_healing']['fixed_code'];
            }
            $results['logs'][] = 'Self-Healing: Optimization complete';
        }

        return $results;
    }
}
