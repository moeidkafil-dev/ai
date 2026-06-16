<?php
/**
 * Phi-3 Connector class.
 *
 * Handles communication with the Ollama API for Phi-3 model.
 *
 * @package WPAIAgent\AI
 * @since 1.0.0
 */

namespace WPAIAgent\AI;

use WPAIAgent\Logs\Logger;

/**
 * Class Phi3_Connector
 *
 * Connects to Ollama API for Phi-3 model interactions.
 */
class Phi3_Connector implements AI_Provider {

    /**
     * Default API URL.
     *
     * @since 1.0.0
     * @var string
     */
    private string $api_url = 'http://localhost:11434/api';

    /**
     * Model name.
     *
     * @since 1.0.0
     * @var string
     */
    private string $model_name = 'phi3';

    /**
     * Request timeout in seconds.
     *
     * @since 1.0.0
     * @var int
     */
    private int $timeout = 300;

    /**
     * Last response from API.
     *
     * @since 1.0.0
     * @var array|null
     */
    private ?array $last_response = null;

    /**
     * Logger instance.
     *
     * @since 1.0.0
     * @var Logger
     */
    private Logger $logger;

    /**
     * Constructor.
     *
     * @since 1.0.0
     * @param string      $model  Model name.
     * @param array|null  $config Configuration options.
     */
    public function __construct( string $model = 'phi3', ?array $config = array() ) {
        $this->model_name = $model;
        $this->logger     = new Logger();

        if ( isset( $config['url'] ) ) {
            $this->api_url = trailingslashit( esc_url_raw( $config['url'] ) ) . 'api';
        }

        if ( isset( $config['timeout'] ) ) {
            $this->timeout = intval( $config['timeout'] );
        }
    }

    /**
     * Send a request to the AI model.
     *
     * @since 1.0.0
     * @param array $messages Array of message objects.
     * @param array $options  Additional options.
     * @return array Response from the AI model.
     * @throws \Exception If API request fails.
     */
    public function send_request( array $messages, array $options = array() ): array {
        $cache_key = 'wp_ai_agent_response_' . md5( wp_json_encode( $messages ) );

        // Check cache if enabled.
        if ( get_option( 'wp_ai_agent_cache_enabled', true ) ) {
            $cached = get_transient( $cache_key );
            if ( false !== $cached ) {
                $this->logger->debug( 'Cache hit for request' );
                return $cached;
            }
        }

        $payload = array(
            'model'    => $this->model_name,
            'messages' => $messages,
            'stream'   => false,
            'options'  => array(
                'temperature' => $options['temperature'] ?? 0.7,
                'top_p'       => $options['top_p'] ?? 0.9,
                'num_predict' => $options['max_tokens'] ?? 2048,
            ),
        );

        $response = wp_remote_post(
            $this->api_url . '/chat',
            array(
                'headers'     => array(
                    'Content-Type' => 'application/json',
                ),
                'body'        => wp_json_encode( $payload ),
                'timeout'     => $this->timeout,
                'blocking'    => true,
                'sslverify'   => false,
            )
        );

        if ( is_wp_error( $response ) ) {
            $error_message = $response->get_error_message();
            $this->logger->error( 'API request failed: ' . $error_message );
            throw new \Exception( __( 'Failed to connect to AI service: ', 'wp-ai-agent-plugin' ) . $error_message );
        }

        $status_code = wp_remote_retrieve_response_code( $response );
        $body        = wp_remote_retrieve_body( $response );

        if ( 200 !== $status_code ) {
            $this->logger->error( 'API returned status code: ' . $status_code );
            throw new \Exception( __( 'AI service returned error code: ', 'wp-ai-agent-plugin' ) . $status_code );
        }

        $data = json_decode( $body, true );

        if ( JSON_ERROR_NONE !== json_last_error() ) {
            $this->logger->error( 'Invalid JSON response: ' . json_last_error_msg() );
            throw new \Exception( __( 'Invalid response from AI service', 'wp-ai-agent-plugin' ) );
        }

        $this->last_response = $data;

        // Cache successful response.
        if ( get_option( 'wp_ai_agent_cache_enabled', true ) ) {
            $cache_duration = get_option( 'wp_ai_agent_cache_duration', 86400 );
            set_transient( $cache_key, $data, $cache_duration );
        }

        return $data;
    }

    /**
     * Stream a request to the AI model.
     *
     * @since 1.0.0
     * @param array $messages Array of message objects.
     * @return \Generator Streaming response.
     */
    public function stream_request( array $messages ): \Generator {
        $payload = array(
            'model'    => $this->model_name,
            'messages' => $messages,
            'stream'   => true,
        );

        $response = wp_remote_post(
            $this->api_url . '/chat',
            array(
                'headers'     => array(
                    'Content-Type' => 'application/json',
                ),
                'body'        => wp_json_encode( $payload ),
                'timeout'     => $this->timeout,
                'blocking'    => false,
                'sslverify'   => false,
            )
        );

        if ( is_wp_error( $response ) ) {
            yield array( 'error' => $response->get_error_message() );
            return;
        }

        // Note: WordPress doesn't support streaming responses natively.
        // This is a placeholder for future implementation.
        yield array( 'message' => 'Streaming not fully supported yet' );
    }

    /**
     * Generate code based on a prompt.
     *
     * @since 1.0.0
     * @param string $prompt   The code generation prompt.
     * @param string $language Programming language.
     * @return string Generated code.
     */
    public function generate_code( string $prompt, string $language = 'php' ): string {
        $system_prompt = sprintf(
            "You are an expert %s developer. Generate clean, well-documented code. Only output the code without explanations.",
            ucfirst( $language )
        );

        $messages = array(
            array(
                'role'    => 'system',
                'content' => $system_prompt,
            ),
            array(
                'role'    => 'user',
                'content' => $prompt,
            ),
        );

        try {
            $response = $this->send_request( $messages );
            return $response['message']['content'] ?? '';
        } catch ( \Exception $e ) {
            $this->logger->error( 'Code generation failed: ' . $e->getMessage() );
            return '';
        }
    }

    /**
     * Test connection to Ollama API.
     *
     * @since 1.0.0
     * @return bool True if connection successful.
     */
    public function test_connection(): bool {
        try {
            $response = wp_remote_get(
                rtrim( $this->api_url, '/' ) . '/tags',
                array(
                    'timeout'   => 10,
                    'sslverify' => false,
                )
            );

            if ( is_wp_error( $response ) ) {
                return false;
            }

            $status_code = wp_remote_retrieve_response_code( $response );
            return 200 === $status_code;
        } catch ( \Exception $e ) {
            return false;
        }
    }

    /**
     * Get the last response.
     *
     * @since 1.0.0
     * @return array|null Last response data.
     */
    public function get_last_response(): ?array {
        return $this->last_response;
    }

    /**
     * Get the model name.
     *
     * @since 1.0.0
     * @return string Model name.
     */
    public function get_model_name(): string {
        return $this->model_name;
    }

    /**
     * Get maximum tokens allowed.
     *
     * @since 1.0.0
     * @return int Maximum tokens.
     */
    public function get_max_tokens(): int {
        return 4096; // Phi-3 default max tokens.
    }
}
