<?php
/**
 * Class Zip_Exporter
 *
 * Creates ZIP archives of generated files.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Export;

use WPAIAgent\Logs\Logger;

/**
 * Class Zip_Exporter
 */
class Zip_Exporter {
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
        $this->base_dir = wp_upload_dir()['basedir'] . '/wp-ai-agent-zips/';
        
        // Ensure directory exists.
        if (!file_exists($this->base_dir)) {
            wp_mkdir_p($this->base_dir);
        }
    }

    /**
     * Create ZIP from file contents.
     *
     * @param array  $files    Array of ['path' => 'file.php', 'content' => '...'].
     * @param string $zip_name Name for ZIP file.
     * @return string Path to created ZIP.
     * @throws \Exception If creation fails.
     */
    public function create_from_contents(array $files, string $zip_name = 'export.zip'): string {
        $zip_path = $this->base_dir . sanitize_file_name($zip_name);
        
        if (!class_exists('ZipArchive')) {
            throw new \Exception(__('ZipArchive extension not available', 'wp-ai-agent-plugin'));
        }

        $zip = new \ZipArchive();
        
        if ($zip->open($zip_path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \Exception(__('Failed to create ZIP archive', 'wp-ai-agent-plugin'));
        }

        foreach ($files as $file) {
            $content = $file['content'] ?? '';
            $path = $file['path'] ?? 'file.txt';
            
            // Add file to ZIP.
            $zip->addFromString($path, $content);
            
            if ($this->logger) {
                $this->logger->log('Added to ZIP: ' . $path, 'debug');
            }
        }

        $zip->close();

        if ($this->logger) {
            $this->logger->log('ZIP created: ' . $zip_path, 'info');
        }

        return $zip_path;
    }

    /**
     * Create ZIP from existing files.
     *
     * @param array  $file_paths Array of file paths.
     * @param string $zip_name   Name for ZIP file.
     * @return string Path to created ZIP.
     */
    public function create_from_files(array $file_paths, string $zip_name = 'export.zip'): string {
        $zip_path = $this->base_dir . sanitize_file_name($zip_name);
        
        $zip = new \ZipArchive();
        $zip->open($zip_path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        foreach ($file_paths as $file_path) {
            if (file_exists($file_path)) {
                $zip->addFile($file_path, basename($file_path));
                
                if ($this->logger) {
                    $this->logger->log('Added to ZIP: ' . basename($file_path), 'debug');
                }
            }
        }

        $zip->close();

        return $zip_path;
    }

    /**
     * Download ZIP file.
     *
     * @param string $zip_path Path to ZIP file.
     */
    public function download(string $zip_path): void {
        if (!file_exists($zip_path)) {
            wp_die(__('ZIP file not found', 'wp-ai-agent-plugin'));
        }

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . basename($zip_path) . '"');
        header('Content-Length: ' . filesize($zip_path));
        header('Cache-Control: no-cache, must-revalidate');
        
        readfile($zip_path);
        exit;
    }

    /**
     * Get ZIP download URL.
     *
     * @param string $zip_name ZIP file name.
     * @return string Download URL.
     */
    public function get_download_url(string $zip_name): string {
        $upload_dir = wp_upload_dir();
        return $upload_dir['baseurl'] . '/wp-ai-agent-zips/' . sanitize_file_name($zip_name);
    }
}
