/**
 * WP AI Agent Admin Script
 *
 * Handles admin page functionality for the AI Agent Builder.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

(function($) {
    'use strict';

    /**
     * AI Agent Builder Class
     *
     * Manages the AI code generation interface.
     */
    class AIAgentBuilder {

        /**
         * Constructor.
         */
        constructor() {
            this.prompt = $('#ai-agent-prompt');
            this.submitBtn = $('#ai-agent-submit');
            this.responseDiv = $('#ai-agent-response');
            this.statusDiv = $('#status-indicator');
            this.logViewer = $('#log-viewer');
            this.modelSelect = $('#ai-model-select');
            this.modeSelect = $('#ai-mode-select');
            this.isProcessing = false;

            this.init();
        }

        /**
         * Initialize event listeners.
         */
        init() {
            this.submitBtn.on('click', (e) => {
                e.preventDefault();
                this.handleSubmit();
            });

            // Keyboard shortcut: Ctrl+Enter to submit.
            this.prompt.on('keydown', (e) => {
                if (e.ctrlKey && e.key === 'Enter') {
                    e.preventDefault();
                    this.handleSubmit();
                }
            });

            // Apply code button.
            $('#apply-code').on('click', () => {
                this.applyCode();
            });

            // Export code button.
            $('#export-code').on('click', () => {
                this.exportCode();
            });

            // Download ZIP button.
            $('#download-zip').on('click', () => {
                this.downloadZip();
            });

            this.loadLogs();
        }

        /**
         * Handle form submission.
         */
        async handleSubmit() {
            const promptText = this.prompt.val().trim();

            if (!promptText) {
                this.updateStatus('error', wp.i18n.__('Please enter a prompt', 'wp-ai-agent-plugin'));
                return;
            }

            if (this.isProcessing) {
                return;
            }

            this.isProcessing = true;
            this.updateStatus('running', wp.i18n.__('Processing...', 'wp-ai-agent-plugin'));
            this.submitBtn.prop('disabled', true);
            this.responseDiv.html('<div class="loading">' + wp.i18n.__('Generating code, please wait...', 'wp-ai-agent-plugin') + '</div>');

            this.updateAgentStatus('planner', 'running');

            try {
                const response = await fetch(wpAiAgentConfig.ajaxUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'wp_ai_agent_generate',
                        nonce: wpAiAgentConfig.nonce,
                        prompt: promptText,
                        model: this.modelSelect.val(),
                        mode: this.modeSelect.val(),
                    }),
                });

                const data = await response.json();

                if (data.success) {
                    this.displayResponse(data.data);
                    this.addLog('Generation completed successfully', 'info');
                } else {
                    this.updateStatus('error', data.data?.message || wp.i18n.__('An error occurred', 'wp-ai-agent-plugin'));
                    this.addLog('Error: ' + (data.data?.message || 'Unknown error'), 'error');
                }
            } catch (error) {
                this.updateStatus('error', wp.i18n.__('Request failed', 'wp-ai-agent-plugin'));
                this.addLog('Request failed: ' + error.message, 'error');
            } finally {
                this.isProcessing = false;
                this.submitBtn.prop('disabled', false);
            }
        }

        /**
         * Display generated response.
         *
         * @param {Object} data Response data.
         */
        displayResponse(data) {
            let html = '';

            if (data.code) {
                html += '<h3>' + wp.i18n.__('Generated Code', 'wp-ai-agent-plugin') + '</h3>';
                html += '<pre><code>' + this.escapeHtml(data.code) + '</code></pre>';
            }

            if (data.steps && data.steps.length > 0) {
                html += '<h3>' + wp.i18n.__('Process Steps', 'wp-ai-agent-plugin') + '</h3>';
                html += '<ul class="steps-list">';
                data.steps.forEach((step) => {
                    const icon = step.status === 'completed' ? '✅' : '⏳';
                    html += '<li>' + icon + ' <strong>' + step.agent + '</strong>: ' + wp.i18n.__(step.status, 'wp-ai-agent-plugin') + '</li>';
                });
                html += '</ul>';
            }

            this.responseDiv.html(html);
            this.updateStatus('completed', wp.i18n.__('Completed', 'wp-ai-agent-plugin'));

            // Update agent statuses.
            if (data.steps) {
                data.steps.forEach((step) => {
                    this.updateAgentStatus(step.agent, step.status);
                });
            }
        }

        /**
         * Update status indicator.
         *
         * @param {string} state State name.
         * @param {string} message Status message.
         */
        updateStatus(state, message) {
            this.statusDiv.removeClass('status-idle status-running status-error status-completed');
            this.statusDiv.addClass('status-' + state);
            this.statusDiv.text(message);
        }

        /**
         * Update individual agent status.
         *
         * @param {string} agent Agent name.
         * @param {string} status Agent status.
         */
        updateAgentStatus(agent, status) {
            const element = $('#' + agent + '-status');
            element.removeClass('running error completed');

            if (status === 'running' || status === 'pending') {
                element.addClass('running');
            } else if (status === 'error') {
                element.addClass('error');
            } else if (status === 'completed') {
                element.addClass('completed');
            }
        }

        /**
         * Escape HTML to prevent XSS.
         *
         * @param {string} text Text to escape.
         * @returns {string} Escaped text.
         */
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        /**
         * Add log entry.
         *
         * @param {string} message Log message.
         * @param {string} level Log level.
         */
        addLog(message, level) {
            const timestamp = new Date().toLocaleTimeString();
            const entry = '<div class="log-entry ' + level + '">[' + timestamp + '] ' + this.escapeHtml(message) + '</div>';
            this.logViewer.prepend(entry);
        }

        /**
         * Load recent logs.
         */
        loadLogs() {
            $.ajax({
                url: wpAiAgentConfig.restUrl + '/logs',
                method: 'GET',
                headers: {
                    'X-WP-Nonce': wpAiAgentConfig.restNonce,
                },
                success: (response) => {
                    if (response.success && response.logs) {
                        response.logs.forEach((log) => {
                            this.addLog(log.log_message, log.log_level);
                        });
                    }
                },
            });
        }

        /**
         * Apply generated code.
         */
        applyCode() {
            alert(wp.i18n.__('Apply functionality coming soon', 'wp-ai-agent-plugin'));
        }

        /**
         * Export code.
         */
        exportCode() {
            alert(wp.i18n.__('Export functionality coming soon', 'wp-ai-agent-plugin'));
        }

        /**
         * Download as ZIP.
         */
        downloadZip() {
            alert(wp.i18n.__('Download ZIP functionality coming soon', 'wp-ai-agent-plugin'));
        }
    }

    // Initialize when DOM is ready.
    $(document).ready(function() {
        window.aiAgentBuilder = new AIAgentBuilder();
    });

})(jQuery);
