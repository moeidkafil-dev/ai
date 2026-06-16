<?php
/**
 * Agent interface.
 *
 * Defines the contract for AI agents.
 *
 * @package WPAIAgent\Agents
 * @since 1.0.0
 */

namespace WPAIAgent\Agents;

/**
 * Interface Agent
 *
 * Contract for all AI agent implementations.
 */
interface Agent {

    /**
     * Process input and return result.
     *
     * @since 1.0.0
     * @param string|array $input Input data (string or array).
     * @return array Processed result.
     */
    public function process( $input ): array;

    /**
     * Get agent name.
     *
     * @since 1.0.0
     * @return string Agent name.
     */
    public function get_name(): string;

    /**
     * Get required tools for this agent.
     *
     * @since 1.0.0
     * @return array List of required tools.
     */
    public function get_required_tools(): array;
}
