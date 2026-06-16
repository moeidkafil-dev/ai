<?php
/**
 * Class Settings
 *
 * Handles plugin settings and admin menu registration.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Settings
 */
class Settings {
    /**
     * Initialize settings.
     *
     * @since 1.0.0
     */
    public function init(): void {
        register_setting('wp_ai_agent_settings', 'wp_ai_agent_ollama_url', [
            'type'              => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default'           => 'http://localhost:11434',
        ]);

        register_setting('wp_ai_agent_settings', 'wp_ai_agent_model', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'phi3',
        ]);

        register_setting('wp_ai_agent_settings', 'wp_ai_agent_timeout', [
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 300,
        ]);

        register_setting('wp_ai_agent_settings', 'wp_ai_agent_log_enabled', [
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => true,
        ]);

        register_setting('wp_ai_agent_settings', 'wp_ai_agent_log_level', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'info',
        ]);
    }

    /**
     * Add admin menu pages.
     *
     * @since 1.0.0
     */
    public function add_admin_menu(): void {
        add_menu_page(
            __('AI Agent Builder', 'wp-ai-agent-plugin'),
            __('AI Agent', 'wp-ai-agent-plugin'),
            'manage_options',
            'wp-ai-agent-builder',
            [$this, 'render_builder_page'],
            'dashicons-superhero',
            30
        );

        add_submenu_page(
            'wp-ai-agent-builder',
            __('Dashboard', 'wp-ai-agent-plugin'),
            __('Dashboard', 'wp-ai-agent-plugin'),
            'manage_options',
            'wp-ai-agent-builder',
            [$this, 'render_builder_page']
        );

        add_submenu_page(
            'wp-ai-agent-builder',
            __('Settings', 'wp-ai-agent-plugin'),
            __('Settings', 'wp-ai-agent-plugin'),
            'manage_options',
            'wp-ai-agent-settings',
            [$this, 'render_settings_page']
        );

        add_submenu_page(
            'wp-ai-agent-builder',
            __('Logs', 'wp-ai-agent-plugin'),
            __('Logs', 'wp-ai-agent-plugin'),
            'manage_options',
            'wp-ai-agent-logs',
            [$this, 'render_logs_page']
        );
    }

    /**
     * Register settings.
     *
     * @since 1.0.0
     */
    public function register_settings(): void {
        $this->init();
    }

    /**
     * Enqueue admin styles.
     *
     * @param string $hook Current admin page hook.
     * @since 1.0.0
     */
    public function enqueue_styles(string $hook): void {
        if (strpos($hook, 'wp-ai-agent') === false) {
            return;
        }

        wp_enqueue_style(
            'wp-ai-agent-admin',
            WP_AI_AGENT_PLUGIN_URL . 'assets/css/admin-style.css',
            [],
            WP_AI_AGENT_PLUGIN_VERSION
        );
    }

    /**
     * Enqueue admin scripts.
     *
     * @param string $hook Current admin page hook.
     * @since 1.0.0
     */
    public function enqueue_scripts(string $hook): void {
        if (strpos($hook, 'wp-ai-agent') === false) {
            return;
        }

        wp_enqueue_script(
            'wp-ai-agent-admin',
            WP_AI_AGENT_PLUGIN_URL . 'assets/js/admin-script.js',
            ['jquery'],
            WP_AI_AGENT_PLUGIN_VERSION,
            true
        );

        wp_localize_script('wp-ai-agent-admin', 'wpAiAgent', [
            'ajaxUrl'   => admin_url('admin-ajax.php'),
            'nonce'     => wp_create_nonce('wp_ai_agent_nonce'),
            'restUrl'   => rest_url('wp-ai-agent/v1/'),
            'restNonce' => wp_create_nonce('wp_rest'),
        ]);
    }

    /**
     * Render the builder page.
     *
     * @since 1.0.0
     */
    public function render_builder_page(): void {
        include WP_AI_AGENT_PLUGIN_DIR . 'templates/admin-page.php';
    }

    /**
     * Render the settings page.
     *
     * @since 1.0.0
     */
    public function render_settings_page(): void {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form action="options.php" method="post">
                <?php
                settings_fields('wp_ai_agent_settings');
                do_settings_sections('wp_ai_agent_settings');
                
                $ollama_url = get_option('wp_ai_agent_ollama_url', 'http://localhost:11434');
                $model = get_option('wp_ai_agent_model', 'phi3');
                $timeout = get_option('wp_ai_agent_timeout', 300);
                $log_enabled = get_option('wp_ai_agent_log_enabled', true);
                $log_level = get_option('wp_ai_agent_log_level', 'info');
                ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_ollama_url">
                                <?php _e('Ollama API URL', 'wp-ai-agent-plugin'); ?>
                            </label>
                        </th>
                        <td>
                            <input type="url" 
                                   id="wp_ai_agent_ollama_url" 
                                   name="wp_ai_agent_ollama_url" 
                                   value="<?php echo esc_url($ollama_url); ?>" 
                                   class="regular-text" />
                            <p class="description">
                                <?php _e('The URL of your local Ollama API (default: http://localhost:11434)', 'wp-ai-agent-plugin'); ?>
                            </p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_model">
                                <?php _e('AI Model', 'wp-ai-agent-plugin'); ?>
                            </label>
                        </th>
                        <td>
                            <select id="wp_ai_agent_model" name="wp_ai_agent_model">
                                <option value="phi3" <?php selected($model, 'phi3'); ?>>Phi-3</option>
                                <option value="phi3:mini" <?php selected($model, 'phi3:mini'); ?>>Phi-3 Mini</option>
                                <option value="phi3:medium" <?php selected($model, 'phi3:medium'); ?>>Phi-3 Medium</option>
                                <option value="phi3:small" <?php selected($model, 'phi3:small'); ?>>Phi-3 Small</option>
                            </select>
                            <p class="description">
                                <?php _e('Select the Phi-3 model variant to use.', 'wp-ai-agent-plugin'); ?>
                            </p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_timeout">
                                <?php _e('Request Timeout (seconds)', 'wp-ai-agent-plugin'); ?>
                            </label>
                        </th>
                        <td>
                            <input type="number" 
                                   id="wp_ai_agent_timeout" 
                                   name="wp_ai_agent_timeout" 
                                   value="<?php echo esc_attr($timeout); ?>" 
                                   class="small-text" 
                                   min="30" 
                                   max="600" />
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_log_enabled">
                                <?php _e('Enable Logging', 'wp-ai-agent-plugin'); ?>
                            </label>
                        </th>
                        <td>
                            <input type="checkbox" 
                                   id="wp_ai_agent_log_enabled" 
                                   name="wp_ai_agent_log_enabled" 
                                   value="1" 
                                   <?php checked($log_enabled, true); ?> />
                            <label for="wp_ai_agent_log_enabled">
                                <?php _e('Enable debug logging', 'wp-ai-agent-plugin'); ?>
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="wp_ai_agent_log_level">
                                <?php _e('Log Level', 'wp-ai-agent-plugin'); ?>
                            </label>
                        </th>
                        <td>
                            <select id="wp_ai_agent_log_level" name="wp_ai_agent_log_level">
                                <option value="debug" <?php selected($log_level, 'debug'); ?>><?php _e('Debug', 'wp-ai-agent-plugin'); ?></option>
                                <option value="info" <?php selected($log_level, 'info'); ?>><?php _e('Info', 'wp-ai-agent-plugin'); ?></option>
                                <option value="warning" <?php selected($log_level, 'warning'); ?>><?php _e('Warning', 'wp-ai-agent-plugin'); ?></option>
                                <option value="error" <?php selected($log_level, 'error'); ?>><?php _e('Error', 'wp-ai-agent-plugin'); ?></option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
            
            <hr />
            
            <h2><?php _e('Connection Test', 'wp-ai-agent-plugin'); ?></h2>
            <button id="test-connection" class="button button-secondary">
                <?php _e('Test Ollama Connection', 'wp-ai-agent-plugin'); ?>
            </button>
            <span id="connection-status"></span>
        </div>
        <?php
    }

    /**
     * Render the logs page.
     *
     * @since 1.0.0
     */
    public function render_logs_page(): void {
        include WP_AI_AGENT_PLUGIN_DIR . 'templates/logs-page.php';
    }
}
