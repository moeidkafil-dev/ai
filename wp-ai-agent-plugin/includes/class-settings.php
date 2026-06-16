<?php
/**
 * Settings class for WP AI Agent plugin.
 *
 * Handles plugin settings page and options.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Settings
 *
 * Manages plugin configuration options.
 */
class Settings {

    /**
     * Initialize settings.
     *
     * @since 1.0.0
     * @return void
     */
    public function init(): void {
        register_setting(
            'wp_ai_agent_settings',
            'wp_ai_agent_ollama_url',
            array(
                'type'              => 'string',
                'sanitize_callback' => 'esc_url_raw',
                'default'           => 'http://localhost:11434',
            )
        );

        register_setting(
            'wp_ai_agent_settings',
            'wp_ai_agent_model',
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default'           => 'phi3',
            )
        );

        register_setting(
            'wp_ai_agent_settings',
            'wp_ai_agent_timeout',
            array(
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
                'default'           => 300,
            )
        );

        register_setting(
            'wp_ai_agent_settings',
            'wp_ai_agent_log_enabled',
            array(
                'type'              => 'boolean',
                'sanitize_callback' => 'rest_sanitize_boolean',
                'default'           => true,
            )
        );

        register_setting(
            'wp_ai_agent_settings',
            'wp_ai_agent_log_level',
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_key',
                'default'           => 'info',
            )
        );

        register_setting(
            'wp_ai_agent_settings',
            'wp_ai_agent_cache_enabled',
            array(
                'type'              => 'boolean',
                'sanitize_callback' => 'rest_sanitize_boolean',
                'default'           => true,
            )
        );

        register_setting(
            'wp_ai_agent_settings',
            'wp_ai_agent_cache_duration',
            array(
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
                'default'           => 86400,
            )
        );
    }

    /**
     * Render the settings page.
     *
     * @since 1.0.0
     * @return void
     */
    public function render(): void {
        // Check user permissions.
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        // Save settings if form submitted.
        if ( isset( $_POST['submit'] ) ) {
            check_admin_referer( 'wp_ai_agent_settings_nonce', 'wp_ai_agent_settings_nonce' );
            $this->init();
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__( 'AI Agent Settings', 'wp-ai-agent-plugin' ); ?></h1>

            <form method="post" action="options.php">
                <?php settings_fields( 'wp_ai_agent_settings' ); ?>
                <?php do_settings_sections( 'wp_ai_agent_settings' ); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_ollama_url">
                                <?php echo esc_html__( 'Ollama URL', 'wp-ai-agent-plugin' ); ?>
                            </label>
                        </th>
                        <td>
                            <input type="url"
                                   id="wp_ai_agent_ollama_url"
                                   name="wp_ai_agent_ollama_url"
                                   value="<?php echo esc_attr( get_option( 'wp_ai_agent_ollama_url', 'http://localhost:11434' ) ); ?>"
                                   class="regular-text"/>
                            <p class="description">
                                <?php echo esc_html__( 'URL of your Ollama instance', 'wp-ai-agent-plugin' ); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_model">
                                <?php echo esc_html__( 'Model Name', 'wp-ai-agent-plugin' ); ?>
                            </label>
                        </th>
                        <td>
                            <input type="text"
                                   id="wp_ai_agent_model"
                                   name="wp_ai_agent_model"
                                   value="<?php echo esc_attr( get_option( 'wp_ai_agent_model', 'phi3' ) ); ?>"
                                   class="regular-text"/>
                            <p class="description">
                                <?php echo esc_html__( 'Phi-3 model name (e.g., phi3, phi3:mini)', 'wp-ai-agent-plugin' ); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_timeout">
                                <?php echo esc_html__( 'Timeout (seconds)', 'wp-ai-agent-plugin' ); ?>
                            </label>
                        </th>
                        <td>
                            <input type="number"
                                   id="wp_ai_agent_timeout"
                                   name="wp_ai_agent_timeout"
                                   value="<?php echo esc_attr( get_option( 'wp_ai_agent_timeout', 300 ) ); ?>"
                                   class="small-text"/>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <?php echo esc_html__( 'Logging', 'wp-ai-agent-plugin' ); ?>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox"
                                       name="wp_ai_agent_log_enabled"
                                       value="1"
                                    <?php checked( get_option( 'wp_ai_agent_log_enabled', true ), true ); ?>/>
                                <?php echo esc_html__( 'Enable logging', 'wp-ai-agent-plugin' ); ?>
                            </label>
                            <br/>
                            <label for="wp_ai_agent_log_level">
                                <?php echo esc_html__( 'Log Level:', 'wp-ai-agent-plugin' ); ?>
                            </label>
                            <select id="wp_ai_agent_log_level" name="wp_ai_agent_log_level">
                                <option value="debug" <?php selected( get_option( 'wp_ai_agent_log_level', 'info' ), 'debug' ); ?>>
                                    <?php echo esc_html__( 'Debug', 'wp-ai-agent-plugin' ); ?>
                                </option>
                                <option value="info" <?php selected( get_option( 'wp_ai_agent_log_level', 'info' ), 'info' ); ?>>
                                    <?php echo esc_html__( 'Info', 'wp-ai-agent-plugin' ); ?>
                                </option>
                                <option value="warning" <?php selected( get_option( 'wp_ai_agent_log_level', 'info' ), 'warning' ); ?>>
                                    <?php echo esc_html__( 'Warning', 'wp-ai-agent-plugin' ); ?>
                                </option>
                                <option value="error" <?php selected( get_option( 'wp_ai_agent_log_level', 'info' ), 'error' ); ?>>
                                    <?php echo esc_html__( 'Error', 'wp-ai-agent-plugin' ); ?>
                                </option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <?php echo esc_html__( 'Caching', 'wp-ai-agent-plugin' ); ?>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox"
                                       name="wp_ai_agent_cache_enabled"
                                       value="1"
                                    <?php checked( get_option( 'wp_ai_agent_cache_enabled', true ), true ); ?>/>
                                <?php echo esc_html__( 'Enable response caching', 'wp-ai-agent-plugin' ); ?>
                            </label>
                            <br/>
                            <label for="wp_ai_agent_cache_duration">
                                <?php echo esc_html__( 'Cache Duration (seconds):', 'wp-ai-agent-plugin' ); ?>
                            </label>
                            <input type="number"
                                   id="wp_ai_agent_cache_duration"
                                   name="wp_ai_agent_cache_duration"
                                   value="<?php echo esc_attr( get_option( 'wp_ai_agent_cache_duration', 86400 ) ); ?>"
                                   class="small-text"/>
                        </td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>

            <hr/>

            <h2><?php echo esc_html__( 'Connection Test', 'wp-ai-agent-plugin' ); ?></h2>
            <div id="connection-test-result"></div>
            <button type="button"
                    id="test-connection-btn"
                    class="button button-secondary">
                <?php echo esc_html__( 'Test Connection', 'wp-ai-agent-plugin' ); ?>
            </button>
        </div>

        <script>
        jQuery(document).ready(function($) {
            $('#test-connection-btn').on('click', function() {
                var btn = $(this);
                btn.prop('disabled', true).text('<?php echo esc_js( __( 'Testing...', 'wp-ai-agent-plugin' ) ); ?>');

                $.ajax({
                    url: wpAiAgentConfig.restUrl + '/test-connection',
                    method: 'GET',
                    headers: {
                        'X-WP-Nonce': wpAiAgentConfig.restNonce
                    },
                    success: function(response) {
                        $('#connection-test-result').html(
                            '<span style="color: green;">✓ ' + '<?php echo esc_js( __( 'Connection successful!', 'wp-ai-agent-plugin' ) ); ?>' + '</span>'
                        );
                    },
                    error: function(xhr) {
                        $('#connection-test-result').html(
                            '<span style="color: red;">✗ ' + '<?php echo esc_js( __( 'Connection failed. Check Ollama is running.', 'wp-ai-agent-plugin' ) ); ?>' + '</span>'
                        );
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('<?php echo esc_js( __( 'Test Connection', 'wp-ai-agent-plugin' ) ); ?>');
                    }
                });
            });
        });
        </script>
        <?php
    }
}
