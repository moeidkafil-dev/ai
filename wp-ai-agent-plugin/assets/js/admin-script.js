/**
 * Admin JavaScript for AI Agent Builder plugin.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

(function($) {
    'use strict';

    /**
     * AI Agent Builder Class
     */
    class AIAgentBuilder {
        constructor() {
            this.prompt = $('#ai-agent-prompt');
            this.submitBtn = $('#ai-agent-submit');
            this.clearBtn = $('#ai-agent-clear');
            this.responseDiv = $('#ai-agent-response');
            this.statusDiv = $('#status-indicator');
            this.actionsDiv = $('.wp-ai-agent-actions');
            this.logViewer = $('#log-viewer');
            this.loadingOverlay = $('#wp-ai-agent-loading');
            this.modelSelect = $('#ai-model-select');
            this.modeSelect = $('#ai-mode-select');
            
            this.init();
        }

        /**
         * Initialize event listeners
         */
        init() {
            this.submitBtn.on('click', () => this.handleSubmit());
            this.clearBtn.on('click', () => this.handleClear());
            $('#copy-code').on('click', () => this.copyCode());
            $('#export-code').on('click', () => this.exportCode());
            $('#download-zip').on('click', () => this.downloadZip());
            $('#refresh-logs').on('click', () => this.loadLogs());
            
            // Auto-load logs on page load
            this.loadLogs();
        }

        /**
         * Handle submit button click
         */
        async handleSubmit() {
            const promptText = this.prompt.val().trim();
            
            if (!promptText) {
                this.showNotification(__('Please enter a description', 'wp-ai-agent-plugin'), 'error');
                return;
            }

            this.updateStatus('running', __('Processing...', 'wp-ai-agent-plugin'));
            this.showLoading(true);
            this.updateAgentStatus('planner', 'running');

            try {
                const response = await $.ajax({
                    url: wpAiAgent.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'wp_ai_agent_generate',
                        nonce: wpAiAgent.nonce,
                        prompt: promptText,
                        model: this.modelSelect.val(),
                        mode: this.modeSelect.val()
                    }
                });

                if (response.success) {
                    this.displayResponse(response.data);
                    this.updateStatus('completed', __('Completed', 'wp-ai-agent-plugin'));
                    this.updateAgentStatus('all', 'completed');
                    this.actionsDiv.show();
                } else {
                    throw new Error(response.data?.message || __('Request failed', 'wp-ai-agent-plugin'));
                }
            } catch (error) {
                console.error('AI Generation Error:', error);
                this.updateStatus('error', __('Error: ', 'wp-ai-agent-plugin') + error.message);
                this.updateAgentStatus('all', 'error');
                this.showNotification(error.message, 'error');
            } finally {
                this.showLoading(false);
            }
        }

        /**
         * Display response in output panel
         */
        displayResponse(data) {
            let content = '';

            if (data.code) {
                content = '<pre><code>' + this.escapeHtml(data.code) + '</code></pre>';
            } else if (data.files && data.files.length > 0) {
                content = '<div class="files-list">';
                data.files.forEach(file => {
                    content += '<div class="file-item">';
                    content += '<strong>' + this.escapeHtml(file.path) + '</strong>';
                    content += '<pre><code>' + this.escapeHtml(file.content) + '</code></pre>';
                    content += '</div>';
                });
                content += '</div>';
            } else {
                content = '<p>' + __('No code generated', 'wp-ai-agent-plugin') + '</p>';
            }

            // Add logs if available
            if (data.logs && data.logs.length > 0) {
                content += '<div class="generation-logs">';
                content += '<h4>' + __('Generation Process', 'wp-ai-agent-plugin') + '</h4>';
                content += '<ul>';
                data.logs.forEach(log => {
                    content += '<li>' + this.escapeHtml(log) + '</li>';
                });
                content += '</ul></div>';
            }

            this.responseDiv.html(content);
            
            // Update log viewer with new logs
            if (data.logs) {
                this.appendLogs(data.logs);
            }
        }

        /**
         * Handle clear button click
         */
        handleClear() {
            this.prompt.val('');
            this.responseDiv.html(
                '<div class="placeholder-message">' +
                '<span class="dashicons dashicons-admin-code"></span>' +
                '<p>' + __('Your generated code will appear here', 'wp-ai-agent-plugin') + '</p>' +
                '</div>'
            );
            this.statusDiv.removeClass('status-running status-error status-completed').addClass('status-idle');
            this.statusDiv.html('<span class="dashicons dashicons-clock"></span> ' + __('Ready', 'wp-ai-agent-plugin'));
            this.actionsDiv.hide();
            this.updateAgentStatus('all', 'idle');
        }

        /**
         * Copy code to clipboard
         */
        copyCode() {
            const code = this.responseDiv.find('code').text();
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code).then(() => {
                    this.showNotification(__('Code copied to clipboard', 'wp-ai-agent-plugin'), 'success');
                }).catch(() => {
                    this.showNotification(__('Failed to copy', 'wp-ai-agent-plugin'), 'error');
                });
            } else {
                // Fallback for older browsers
                const textarea = $('<textarea></textarea>').val(code);
                $('body').append(textarea);
                textarea.select();
                document.execCommand('copy');
                textarea.remove();
                this.showNotification(__('Code copied to clipboard', 'wp-ai-agent-plugin'), 'success');
            }
        }

        /**
         * Export code
         */
        exportCode() {
            const code = this.responseDiv.find('code').text();
            const fileType = this.modeSelect.val() === 'design' ? 'css' : 'php';

            $.ajax({
                url: wpAiAgent.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'wp_ai_agent_export',
                    nonce: wpAiAgent.nonce,
                    code: code,
                    file_type: fileType
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification(__('Code exported successfully', 'wp-ai-agent-plugin'), 'success');
                    } else {
                        this.showNotification(response.data?.message || __('Export failed', 'wp-ai-agent-plugin'), 'error');
                    }
                }
            });
        }

        /**
         * Download ZIP
         */
        downloadZip() {
            // This would typically trigger a server-side ZIP generation
            this.showNotification(__('ZIP download initiated', 'wp-ai-agent-plugin'), 'info');
        }

        /**
         * Load activity logs
         */
        loadLogs() {
            $.ajax({
                url: wpAiAgent.ajaxUrl,
                type: 'GET',
                data: {
                    action: 'wp_ai_agent_get_logs',
                    nonce: wpAiAgent.nonce,
                    limit: 50
                },
                success: (response) => {
                    if (response.success && response.logs) {
                        this.displayLogs(response.logs);
                    }
                }
            });
        }

        /**
         * Display logs in log viewer
         */
        displayLogs(logs) {
            if (!logs || logs.length === 0) {
                this.logViewer.html('<div class="log-placeholder">' + __('No activity yet', 'wp-ai-agent-plugin') + '</div>');
                return;
            }

            let html = '';
            logs.forEach(log => {
                const levelClass = 'log-level-' + (log.level || 'info');
                html += '<div class="log-entry">';
                html += '<span class="log-time">' + log.timestamp + '</span>';
                html += '<span class="' + levelClass + '">[' + log.level.toUpperCase() + ']</span> ';
                html += '<span class="log-message">' + this.escapeHtml(log.message) + '</span>';
                html += '</div>';
            });

            this.logViewer.html(html);
            this.scrollToBottom();
        }

        /**
         * Append new logs
         */
        appendLogs(logs) {
            logs.forEach(log => {
                const levelClass = 'log-level-' + (log.level || 'info');
                const html = '<div class="log-entry">' +
                    '<span class="log-time">' + log.timestamp + '</span>' +
                    '<span class="' + levelClass + '">[' + log.level.toUpperCase() + ']</span> ' +
                    '<span class="log-message">' + this.escapeHtml(log.message) + '</span>' +
                    '</div>';
                this.logViewer.append(html);
            });
            this.scrollToBottom();
        }

        /**
         * Update status indicator
         */
        updateStatus(state, message) {
            this.statusDiv.removeClass('status-idle status-running status-error status-completed');
            this.statusDiv.addClass('status-' + state);
            
            let icon = 'dashicons-clock';
            if (state === 'running') icon = 'dashicons-admin-generic';
            if (state === 'error') icon = 'dashicons-warning';
            if (state === 'completed') icon = 'dashicons-yes';
            
            this.statusDiv.html('<span class="dashicons ' + icon + '"></span> ' + message);
        }

        /**
         * Update agent status
         */
        updateAgentStatus(agent, status) {
            if (agent === 'all') {
                ['planner', 'designer', 'developer', 'tester', 'selfhealing'].forEach(a => {
                    this.updateAgentStatus(a, status);
                });
                return;
            }

            const element = $('#' + agent + '-status');
            const dot = element.find('.status-dot');
            const text = element.find('.status-text');

            dot.removeClass('idle running error completed').addClass(status);
            
            const agentName = element.data('agent-name') || agent.charAt(0).toUpperCase() + agent.slice(1);
            const statusText = status.charAt(0).toUpperCase() + status.slice(1);
            text.text(agentName + ': ' + statusText);
        }

        /**
         * Show/hide loading overlay
         */
        showLoading(show) {
            if (show) {
                this.loadingOverlay.fadeIn(200);
            } else {
                this.loadingOverlay.fadeOut(200);
            }
        }

        /**
         * Show notification
         */
        showNotification(message, type = 'info') {
            // Remove existing notifications
            $('.wp-ai-agent-notification').remove();

            const notification = $('<div class="wp-ai-agent-notification notice notice-' + type + ' is-dismissible"><p>' + this.escapeHtml(message) + '</p></div>');
            $('.wp-ai-agent-wrap h1').after(notification);

            setTimeout(() => {
                notification.fadeOut(300, () => notification.remove());
            }, 5000);
        }

        /**
         * Scroll log viewer to bottom
         */
        scrollToBottom() {
            this.logViewer.scrollTop(this.logViewer[0].scrollHeight);
        }

        /**
         * Escape HTML
         */
        escapeHtml(str) {
            if (!str) return '';
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }
    }

    // Initialize when DOM is ready
    $(document).ready(() => {
        window.aiAgentBuilder = new AIAgentBuilder();
    });

})(jQuery);
