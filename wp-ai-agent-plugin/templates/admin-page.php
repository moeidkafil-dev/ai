<?php
/**
 * Admin page template for WP AI Agent.
 *
 * Displays the main AI Builder interface.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap wp-ai-agent-wrap">
    <h1><?php echo esc_html__( 'AI Agent Builder', 'wp-ai-agent-plugin' ); ?></h1>

    <div class="wp-ai-agent-container">
        <!-- Left panel: Input area -->
        <div class="wp-ai-agent-input-panel">
            <h2><?php echo esc_html__( 'Enter Your Request', 'wp-ai-agent-plugin' ); ?></h2>
            
            <textarea 
                id="ai-agent-prompt" 
                placeholder="<?php echo esc_attr__( 'Describe your website or feature request...', 'wp-ai-agent-plugin' ); ?>"
            ></textarea>
            
            <button id="ai-agent-submit" class="button button-primary button-large">
                <?php echo esc_html__( 'Generate Website', 'wp-ai-agent-plugin' ); ?>
            </button>
            
            <div class="options">
                <div>
                    <label for="ai-model-select"><?php echo esc_html__( 'Model:', 'wp-ai-agent-plugin' ); ?></label>
                    <select id="ai-model-select">
                        <option value="phi3"><?php echo esc_html__( 'Phi-3', 'wp-ai-agent-plugin' ); ?></option>
                        <option value="phi3:mini"><?php echo esc_html__( 'Phi-3 Mini', 'wp-ai-agent-plugin' ); ?></option>
                        <option value="phi3:medium"><?php echo esc_html__( 'Phi-3 Medium', 'wp-ai-agent-plugin' ); ?></option>
                    </select>
                </div>
                
                <div>
                    <label for="ai-mode-select"><?php echo esc_html__( 'Mode:', 'wp-ai-agent-plugin' ); ?></label>
                    <select id="ai-mode-select">
                        <option value="design"><?php echo esc_html__( 'Design Only', 'wp-ai-agent-plugin' ); ?></option>
                        <option value="development"><?php echo esc_html__( 'Development', 'wp-ai-agent-plugin' ); ?></option>
                        <option value="full"><?php echo esc_html__( 'Full Stack', 'wp-ai-agent-plugin' ); ?></option>
                    </select>
                </div>
            </div>
            
            <p class="description">
                <?php echo esc_html__( 'Tip: Press Ctrl+Enter to submit quickly', 'wp-ai-agent-plugin' ); ?>
            </p>
        </div>

        <!-- Right panel: Output area -->
        <div class="wp-ai-agent-output-panel">
            <h2><?php echo esc_html__( 'Generated Output', 'wp-ai-agent-plugin' ); ?></h2>
            
            <div id="ai-agent-response">
                <p class="description">
                    <?php echo esc_html__( 'Your generated code will appear here...', 'wp-ai-agent-plugin' ); ?>
                </p>
            </div>
            
            <div class="actions">
                <button id="apply-code" class="button">
                    <?php echo esc_html__( 'Apply Code', 'wp-ai-agent-plugin' ); ?>
                </button>
                <button id="export-code" class="button">
                    <?php echo esc_html__( 'Export', 'wp-ai-agent-plugin' ); ?>
                </button>
                <button id="download-zip" class="button">
                    <?php echo esc_html__( 'Download ZIP', 'wp-ai-agent-plugin' ); ?>
                </button>
            </div>
            
            <div id="status-indicator" class="status-idle">
                <?php echo esc_html__( 'Ready', 'wp-ai-agent-plugin' ); ?>
            </div>
        </div>
    </div>

    <!-- Agent status panel -->
    <div class="wp-ai-agent-status">
        <div class="agent-status" id="planner-status">
            <?php echo esc_html__( 'Planner: Idle', 'wp-ai-agent-plugin' ); ?>
        </div>
        <div class="agent-status" id="designer-status">
            <?php echo esc_html__( 'Designer: Idle', 'wp-ai-agent-plugin' ); ?>
        </div>
        <div class="agent-status" id="developer-status">
            <?php echo esc_html__( 'Developer: Idle', 'wp-ai-agent-plugin' ); ?>
        </div>
        <div class="agent-status" id="tester-status">
            <?php echo esc_html__( 'Tester: Idle', 'wp-ai-agent-plugin' ); ?>
        </div>
        <div class="agent-status" id="selfhealing-status">
            <?php echo esc_html__( 'Self-Healing: Idle', 'wp-ai-agent-plugin' ); ?>
        </div>
    </div>

    <!-- Log viewer -->
    <div class="wp-ai-agent-logs">
        <h3><?php echo esc_html__( 'Activity Logs', 'wp-ai-agent-plugin' ); ?></h3>
        <div id="log-viewer"></div>
    </div>
</div>
