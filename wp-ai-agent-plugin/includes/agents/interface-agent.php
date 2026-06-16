<?php
/**
 * Agent Interface
 *
 * Defines the interface for all AI agents.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

use WPAIAgent\AI\AI_Provider;
use WPAIAgent\Logs\Logger;

/**
 * Interface Agent
 */
interface Agent {
    /**
     * Process input and return results.
     *
     * @param string $input User input or request.
     * @return array Processing results.
     */
    public function process(string $input): array;

    /**
     * Get the agent name.
     *
     * @return string
     */
    public function get_name(): string;

    /**
     * Get required tools for this agent.
     *
     * @return array
     */
    public function get_required_tools(): array;
}
