<?php
/**
 * Autoloader for the plugin classes.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Autoloader
 *
 * Registers an autoloader for the plugin classes using PSR-4 standard.
 */
class Autoloader {
    /**
     * The namespace prefix.
     *
     * @since 1.0.0
     * @var string
     */
    private const NAMESPACE_PREFIX = __NAMESPACE__ . '\\';

    /**
     * Register the autoloader.
     *
     * @since 1.0.0
     */
    public static function register(): void {
        spl_autoload_register([new self(), 'autoload']);
    }

    /**
     * Autoload function.
     *
     * @since 1.0.0
     * @param string $class The class name to autoload.
     */
    public function autoload(string $class): void {
        // Check if the class uses our namespace prefix.
        if (strpos($class, self::NAMESPACE_PREFIX) !== 0) {
            return;
        }

        // Get the relative class name.
        $relative_class = substr($class, strlen(self::NAMESPACE_PREFIX));

        // Replace namespace separators with directory separators.
        $file_path = str_replace('\\', '/', $relative_class);

        // Build the full file path.
        $file = WP_AI_AGENT_PLUGIN_DIR . 'includes/' . strtolower($file_path) . '.php';

        // If the file exists, require it.
        if (file_exists($file)) {
            require_once $file;
        }
    }
}

// Register the autoloader.
Autoloader::register();
