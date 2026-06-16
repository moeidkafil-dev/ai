<?php
/**
 * Class Code_Exporter
 *
 * Exports generated code to files.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Export;

use WPAIAgent\Logs\Logger;

/**
 * Class Code_Exporter
 */
class Code_Exporter {
    /**
     * Logger instance.
     *
     * @var Logger|null
     */
    private ?Logger $logger = null;

    /**
     * Base directory for exports.
     *
     * @var string
     */
    private string $base_dir;

    /**
     * Constructor.
     *
     * @param Logger|null $logger Logger instance.
     */
    public function __construct(?Logger $logger = null) {
        $this->logger = $logger;
        $this->base_dir = wp_upload_dir()['basedir'] . '/wp-ai-agent-exports/';
        
        // Ensure directory exists.
        if (!file_exists($this->base_dir)) {
            wp_mkdir_p($this->base_dir);
        }
    }

    /**
     * Export code to a file.
     *
     * @param string $code      Code content.
     * @param string $file_type File type (php, js, css, html).
     * @return string File path.
     * @throws \Exception If export fails.
     */
    public function export(string $code, string $file_type = 'php'): string {
        $file_type = sanitize_key($file_type);
        $filename = 'export-' . time() . '-' . wp_generate_password(6, false) . '.' . $file_type;
        $file_path = $this->base_dir . $filename;

        if ($this->logger) {
            $this->logger->log('Exporting code to: ' . $file_path, 'info');
        }

        $result = file_put_contents($file_path, $code);

        if ($result === false) {
            throw new \Exception(__('Failed to write export file', 'wp-ai-agent-plugin'));
        }

        return $file_path;
    }

    /**
     * Export multiple files.
     *
     * @param array $files Array of ['path' => 'file.php', 'content' => '...'].
     * @return array Exported file paths.
     */
    public function export_multiple(array $files): array {
        $exported = [];

        foreach ($files as $file) {
            $path = $file['path'] ?? 'export.txt';
            $content = $file['content'] ?? '';
            
            $full_path = $this->base_dir . basename($path);
            
            if (file_put_contents($full_path, $content) !== false) {
                $exported[] = $full_path;
                
                if ($this->logger) {
                    $this->logger->log('Exported: ' . $full_path, 'info');
                }
            }
        }

        return $exported;
    }

    /**
     * Create ZIP archive of exported files.
     *
     * @param array  $files    Files to include.
     * @param string $zip_name Name of ZIP file.
     * @return string Path to ZIP file.
     */
    public function create_zip(array $files, string $zip_name = 'export.zip'): string {
        $zip_path = $this->base_dir . sanitize_file_name($zip_name);
        
        $zip = new \ZipArchive();
        
        if ($zip->open($zip_path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \Exception(__('Failed to create ZIP archive', 'wp-ai-agent-plugin'));
        }

        foreach ($files as $file) {
            if (is_array($file)) {
                // File with content and path.
                $content = $file['content'] ?? '';
                $path = $file['path'] ?? 'file.txt';
                
                // Create temporary file.
                $temp_file = tempnam(sys_get_temp_dir(), 'wp_ai_');
                file_put_contents($temp_file, $content);
                $zip->addFile($temp_file, basename($path));
            } else {
                // Existing file path.
                if (file_exists($file)) {
                    $zip->addFile($file, basename($file));
                }
            }
        }

        $zip->close();

        if ($this->logger) {
            $this->logger->log('ZIP created: ' . $zip_path, 'info');
        }

        return $zip_path;
    }

    /**
     * Download a file.
     *
     * @param string $file_path File path.
     */
    public function download(string $file_path): void {
        if (!file_exists($file_path)) {
            wp_die(__('File not found', 'wp-ai-agent-plugin'));
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
        header('Content-Length: ' . filesize($file_path));
        
        readfile($file_path);
        exit;
    }

    /**
     * Clean old exports.
     *
     * @param int $older_than Seconds.
     */
    public function clean_old_exports(int $older_than = 86400): void {
        $files = glob($this->base_dir . '*');
        $now = time();

        foreach ($files as $file) {
            if (filemtime($file) < ($now - $older_than)) {
                unlink($file);
                
                if ($this->logger) {
                    $this->logger->log('Cleaned old export: ' . $file, 'debug');
                }
            }
        }
    }
}
