<?php
/**
 * Test bootstrap for WP AI Agent plugin.
 *
 * Initializes WordPress test environment for PHPUnit tests.
 *
 * @package WPAIAgent\Tests
 * @since 1.0.0
 */

namespace WPAIAgent\Tests;

// Define test constants.
define( 'WP_AI_AGENT_TEST', true );

/**
 * Bootstrap class for tests.
 */
class Bootstrap {

    /**
     * Instance of the class.
     *
     * @var Bootstrap|null
     */
    private static ?Bootstrap $instance = null;

    /**
     * Path to WordPress test suite.
     *
     * @var string
     */
    private string $wp_tests_dir;

    /**
     * Get singleton instance.
     *
     * @return Bootstrap
     */
    public static function get_instance(): Bootstrap {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        $this->wp_tests_dir = getenv( 'WP_TESTS_DIR' ) ?: '/tmp/wordpress-tests-lib';
        $this->load_wordpress_tests();
    }

    /**
     * Load WordPress test suite.
     *
     * @return void
     */
    private function load_wordpress_tests(): void {
        // Give access to tests_add_filter() function.
        require_once $this->wp_tests_dir . '/includes/functions.php';

        // Manually load the plugin being tested.
        tests_add_filter(
            'muplugins_loaded',
            function () {
                require_once dirname( __DIR__, 2 ) . '/wp-ai-agent-plugin.php';
            }
        );

        // Start up the WP testing environment.
        require_once $this->wp_tests_dir . '/includes/bootstrap.php';
    }

    /**
     * Run additional setup.
     *
     * @return void
     */
    public function setup(): void {
        // Additional setup can go here.
    }
}

// Initialize the bootstrap.
Bootstrap::get_instance();
