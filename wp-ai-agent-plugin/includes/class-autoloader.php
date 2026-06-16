<?php
/**
 * Autoloader for WP AI Agent plugin.
 *
 * Registers an autoloader for PSR-4 compatible classes.
 *
 * @package WPAIAgent
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Autoloader
 *
 * Handles automatic loading of plugin classes based on PSR-4 standard.
 */
class Autoloader {

    /**
     * The namespace prefix.
     *
     * @since 1.0.0
     * @var string
     */
    private static $prefix = 'WPAIAgent\\';

    /**
     * The base directory for the namespace prefix.
     *
     * @since 1.0.0
     * @var string
     */
    private static $base_dir;

    /**
     * Register the autoloader.
     *
     * @since 1.0.0
     * @return void
     */
    public static function register(): void {
        self::$base_dir = WP_AI_AGENT_PLUGIN_DIR . 'includes/';
        spl_autoload_register( array( __CLASS__, 'autoload' ) );
    }

    /**
     * Autoload a class.
     *
     * @since 1.0.0
     * @param string $class The fully qualified class name.
     * @return void
     */
    public static function autoload( string $class ): void {
        // Check if the class uses our namespace prefix.
        $prefix_length = strlen( self::$prefix );
        if ( strncmp( self::$prefix, $class, $prefix_length ) !== 0 ) {
            return;
        }

        // Get the relative class name.
        $relative_class = substr( $class, $prefix_length );

        // Replace namespace separators with directory separators.
        $file = self::$base_dir . str_replace( '\\', '/', strtolower( str_replace( '_', '-', $relative_class ) ) ) . '.php';

        // If the file exists, require it.
        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
}
