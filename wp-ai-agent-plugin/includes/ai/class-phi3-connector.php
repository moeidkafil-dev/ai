<?php
/**
 * Phi-3 Connector for Ollama API
 *
 * Handles communication with the local Ollama API running Phi-3 model.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\AI;

use WPAIAgent\Logs\Logger;

/**
 * Class Phi3_Connector
 */
class Phi3_Connector implements AI_Provider {
    /**
     * Default API URL for Ollama.
     */
    private const DEFAULT_API_URL = 'http://localhost:11434/api';

    /**
     * API URL.
     *
     * @var string
     */
    private string $api_url;

    /**
     * Model name.
     *
     * @var string
     */
    private string $model_name;

    /**
     * Request timeout in seconds.
     *
     * @var int
     */
    private int $timeout;

    /**
     * Last response received.
     *
     * @var array|null
     */
    private ?array $last_response = null;

    /**
     * Logger instance.
     *
     * @var Logger|null
     */
    private ?Logger $logger = null;

    /**
     * Constructor.
     *
     * @param string $model  Model name.
     * @param array  $config Configuration options.
     */
    public function __construct(string $model = 'phi3', array $config = []) {
        $this->model_name = $model;
        $this->api_url = $config['api_url'] ?? self::DEFAULT_API_URL;
        $this->timeout = $config['timeout'] ?? 300;

        if (isset($config['logger']) && $config['logger'] instanceof Logger) {
            $this->logger = $config['logger'];
        }
    }

    /**
     * Send a request to the AI model.
     *
     * @param array $messages Array of message objects with role and content.
     * @param array $options  Additional options for the request.
     * @return array Response from the AI model.
     */
    public function send_request(array $messages, array $options = []): array {
        $endpoint = $this->api_url . '/chat';

        $payload = [
            'model'    => $this->model_name,
            'messages' => $messages,
            'stream'   => false,
            'options'  => [
                'temperature' => $options['temperature'] ?? 0.7,
                'top_p'       => $options['top_p'] ?? 0.9,
                'num_predict' => $options['max_tokens'] ?? $this->get_max_tokens(),
            ],
        ];

        if ($this->logger) {
            $this->logger->debug('Sending request to Phi-3: ' . json_encode($payload));
        }

        $response = $this->make_request($endpoint, $payload);

        $this->last_response = $response;

        if ($this->logger) {
            $this->logger->debug('Received response from Phi-3');
        }

        return $response;
    }

    /**
     * Stream a request to the AI model.
     *
     * @param array $messages Array of message objects with role and content.
     * @return \Generator Yields response chunks.
     */
    public function stream_request(array $messages): \Generator {
        $endpoint = $this->api_url . '/chat';

        $payload = [
            'model'    => $this->model_name,
            'messages' => $messages,
            'stream'   => true,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);

        // Write function to handle streaming.
        $buffer = '';
        curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($curl, $data) use (&$buffer) {
            $buffer .= $data;
            
            // Process complete lines.
            while (($pos = strpos($buffer, "\n")) !== false) {
                $line = substr($buffer, 0, $pos);
                $buffer = substr($buffer, $pos + 1);
                
                if (!empty(trim($line))) {
                    $json_data = json_decode($line, true);
                    if ($json_data && isset($json_data['message'])) {
                        yield $json_data;
                    }
                }
            }
            
            return strlen($data);
        });

        curl_exec($ch);
        curl_close($ch);

        // Process any remaining data.
        if (!empty(trim($buffer))) {
            $json_data = json_decode($buffer, true);
            if ($json_data && isset($json_data['message'])) {
                yield $json_data;
            }
        }
    }

    /**
     * Generate code using the AI model.
     *
     * @param string $prompt   The code generation prompt.
     * @param string $language Programming language.
     * @return string Generated code.
     */
    public function generate_code(string $prompt, string $language = 'php'): string {
        $system_prompt = sprintf(
            'You are an expert %s developer. Generate clean, well-documented code following best practices. Output only the code without explanations.',
            $language
        );

        $messages = [
            ['role' => 'system', 'content' => $system_prompt],
            ['role' => 'user', 'content' => $prompt],
        ];

        $response = $this->send_request($messages);

        return $response['message']['content'] ?? '';
    }

    /**
     * Test connection to Ollama API.
     *
     * @return bool True if connection is successful.
     */
    public function test_connection(): bool {
        $endpoint = $this->api_url . '/tags';

        $response = wp_remote_get($endpoint, [
            'timeout' => 10,
        ]);

        if (is_wp_error($response)) {
            if ($this->logger) {
                $this->logger->error('Connection test failed: ' . $response->get_error_message());
            }
            return false;
        }

        $status_code = wp_remote_retrieve_response_code($response);

        if ($status_code === 200) {
            if ($this->logger) {
                $this->logger->info('Ollama connection test successful');
            }
            return true;
        }

        if ($this->logger) {
            $this->logger->error('Ollama connection test failed with status: ' . $status_code);
        }

        return false;
    }

    /**
     * Get the last response.
     *
     * @return array|null
     */
    public function get_last_response(): ?array {
        return $this->last_response;
    }

    /**
     * Get the model name.
     *
     * @return string
     */
    public function get_model_name(): string {
        return $this->model_name;
    }

    /**
     * Get the maximum tokens allowed.
     *
     * @return int
     */
    public function get_max_tokens(): int {
        // Phi-3 context window varies by variant.
        $token_limits = [
            'phi3'        => 4096,
            'phi3:mini'   => 4096,
            'phi3:medium' => 4096,
            'phi3:small'  => 4096,
        ];

        return $token_limits[$this->model_name] ?? 4096;
    }

    /**
     * Make HTTP request to Ollama API.
     *
     * @param string $endpoint API endpoint.
     * @param array  $payload  Request payload.
     * @return array Response data.
     */
    private function make_request(string $endpoint, array $payload): array {
        $response = wp_remote_post($endpoint, [
            'body'    => json_encode($payload),
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'timeout' => $this->timeout,
        ]);

        if (is_wp_error($response)) {
            throw new \Exception('API request failed: ' . $response->get_error_message());
        }

        $status_code = wp_remote_retrieve_response_code($response);

        if ($status_code !== 200) {
            throw new \Exception('API request failed with status: ' . $status_code);
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON response from API');
        }

        return $data;
    }
}
