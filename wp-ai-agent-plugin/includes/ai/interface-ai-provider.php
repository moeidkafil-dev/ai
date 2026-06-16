<?php
/**
 * AI Provider interface.
 *
 * Defines the contract for AI model providers.
 *
 * @package WPAIAgent\AI
 * @since 1.0.0
 */

namespace WPAIAgent\AI;

/**
 * Interface AI_Provider
 *
 * Contract for AI provider implementations.
 */
interface AI_Provider {

    /**
     * Send a request to the AI model.
     *
     * @since 1.0.0
     * @param array $messages Array of message objects.
     * @param array $options  Additional options.
     * @return array Response from the AI model.
     */
    public function send_request( array $messages, array $options = array() ): array;

    /**
     * Stream a request to the AI model.
     *
     * @since 1.0.0
     * @param array $messages Array of message objects.
     * @return \Generator Streaming response.
     */
    public function stream_request( array $messages ): \Generator;

    /**
     * Get the model name.
     *
     * @since 1.0.0
     * @return string Model name.
     */
    public function get_model_name(): string;

    /**
     * Get maximum tokens allowed.
     *
     * @since 1.0.0
     * @return int Maximum tokens.
     */
    public function get_max_tokens(): int;
}
