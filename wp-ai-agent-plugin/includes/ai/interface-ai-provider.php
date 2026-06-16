<?php
/**
 * AI Provider Interface
 *
 * Defines the interface for AI model providers.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\AI;

/**
 * Interface AI_Provider
 */
interface AI_Provider {
    /**
     * Send a request to the AI model.
     *
     * @param array $messages Array of message objects with role and content.
     * @param array $options  Additional options for the request.
     * @return array Response from the AI model.
     */
    public function send_request(array $messages, array $options = []): array;

    /**
     * Stream a request to the AI model.
     *
     * @param array $messages Array of message objects with role and content.
     * @return \Generator Yields response chunks.
     */
    public function stream_request(array $messages): \Generator;

    /**
     * Get the model name.
     *
     * @return string
     */
    public function get_model_name(): string;

    /**
     * Get the maximum tokens allowed.
     *
     * @return int
     */
    public function get_max_tokens(): int;
}
