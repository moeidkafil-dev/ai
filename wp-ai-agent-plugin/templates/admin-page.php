<?php
/**
 * Admin page template for AI Agent Builder.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap wp-ai-agent-wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="wp-ai-agent-container">
        <!-- Left panel: Input area -->
        <div class="wp-ai-agent-input-panel">
            <h2><?php _e('Describe Your Website', 'wp-ai-agent-plugin'); ?></h2>
            
            <textarea 
                id="ai-agent-prompt" 
                placeholder="<?php esc_attr_e('Describe your website or plugin requirements...', 'wp-ai-agent-plugin'); ?>"
                rows="8"></textarea>
            
            <div class="wp-ai-agent-options">
                <div class="option-group">
                    <label for="ai-model-select"><?php _e('AI Model', 'wp-ai-agent-plugin'); ?></label>
                    <select id="ai-model-select">
                        <option value="phi3"><?php _e('Phi-3', 'wp-ai-agent-plugin'); ?></option>
                        <option value="phi3:mini"><?php _e('Phi-3 Mini', 'wp-ai-agent-plugin'); ?></option>
                        <option value="phi3:medium"><?php _e('Phi-3 Medium', 'wp-ai-agent-plugin'); ?></option>
                        <option value="phi3:small"><?php _e('Phi-3 Small', 'wp-ai-agent-plugin'); ?></option>
                    </select>
                </div>
                
                <div class="option-group">
                    <label for="ai-mode-select"><?php _e('Mode', 'wp-ai-agent-plugin'); ?></label>
                    <select id="ai-mode-select">
                        <option value="full"><?php _e('Full Stack', 'wp-ai-agent-plugin'); ?></option>
                        <option value="design"><?php _e('Design Only', 'wp-ai-agent-plugin'); ?></option>
                        <option value="development"><?php _e('Development', 'wp-ai-agent-plugin'); ?></option>
                    </select>
                </div>
            </div>
            
            <button id="ai-agent-submit" class="button button-primary button-large">
                <span class="dashicons dashicons-superhero"></span>
                <?php _e('Generate Website', 'wp-ai-agent-plugin'); ?>
            </button>
            
            <button id="ai-agent-clear" class="button button-secondary">
                <?php _e('Clear', 'wp-ai-agent-plugin'); ?>
            </button>
        </div>

        <!-- Right panel: Output area -->
        <div class="wp-ai-agent-output-panel">
            <h2><?php _e('Generated Result', 'wp-ai-agent-plugin'); ?></h2>
            
            <div id="ai-agent-response">
                <div class="placeholder-message">
                    <span class="dashicons dashicons-admin-code"></span>
                    <p><?php _e('Your generated code will appear here', 'wp-ai-agent-plugin'); ?></p>
                </div>
            </div>
            
            <div class="wp-ai-agent-actions" style="display: none;">
                <button id="apply-code" class="button">
                    <span class="dashicons dashicons-yes"></span>
                    <?php _e('Apply Code', 'wp-ai-agent-plugin'); ?>
                </button>
                <button id="copy-code" class="button">
                    <span class="dashicons dashicons-clipboard"></span>
                    <?php _e('Copy', 'wp-ai-agent-plugin'); ?>
                </button>
                <button id="export-code" class="button">
                    <span class="dashicons dashicons-download"></span>
                    <?php _e('Export', 'wp-ai-agent-plugin'); ?>
                </button>
                <button id="download-zip" class="button button-primary">
                    <span class="dashicons dashicons-archive"></span>
                    <?php _e('Download ZIP', 'wp-ai-agent-plugin'); ?>
                </button>
            </div>
            
            <div id="status-indicator" class="status-idle">
                <span class="dashicons dashicons-clock"></span>
                <?php _e('Ready', 'wp-ai-agent-plugin'); ?>
            </div>
        </div>
    </div>

    <!-- Agent status panel -->
    <div class="wp-ai-agent-status">
        <h3><?php _e('Agent Status', 'wp-ai-agent-plugin'); ?></h3>
        <div class="agent-status-list">
            <div class="agent-status" id="planner-status">
                <span class="status-dot idle"></span>
                <span class="status-text"><?php _e('Planner: Idle', 'wp-ai-agent-plugin'); ?></span>
            </div>
            <div class="agent-status" id="designer-status">
                <span class="status-dot idle"></span>
                <span class="status-text"><?php _e('Designer: Idle', 'wp-ai-agent-plugin'); ?></span>
            </div>
            <div class="agent-status" id="developer-status">
                <span class="status-dot idle"></span>
                <span class="status-text"><?php _e('Developer: Idle', 'wp-ai-agent-plugin'); ?></span>
            </div>
            <div class="agent-status" id="tester-status">
                <span class="status-dot idle"></span>
                <span class="status-text"><?php _e('Tester: Idle', 'wp-ai-agent-plugin'); ?></span>
            </div>
            <div class="agent-status" id="selfhealing-status">
                <span class="status-dot idle"></span>
                <span class="status-text"><?php _e('Self-Healing: Idle', 'wp-ai-agent-plugin'); ?></span>
            </div>
        </div>
    </div>

    <!-- Log viewer -->
    <div class="wp-ai-agent-logs">
        <h3>
            <?php _e('Activity Logs', 'wp-ai-agent-plugin'); ?>
            <button id="refresh-logs" class="button button-small">
                <span class="dashicons dashicons-update"></span>
                <?php _e('Refresh', 'wp-ai-agent-plugin'); ?>
            </button>
        </h3>
        <div id="log-viewer">
            <div class="log-placeholder">
                <?php _e('No activity yet', 'wp-ai-agent-plugin'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Loading overlay -->
<div id="wp-ai-agent-loading" class="wp-ai-agent-loading" style="display: none;">
    <div class="loading-spinner"></div>
    <p><?php _e('AI is working on your request...', 'wp-ai-agent-plugin'); ?></p>
</div>
