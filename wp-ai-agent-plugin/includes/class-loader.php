<?php
/**
 * Register all actions and filters for the plugin.
 *
 * Maintain a list of all hooks that are registered throughout
 * the plugin. Register hooks with WordPress to be fired at runtime.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent;

/**
 * Class Loader
 */
class Loader {
    /**
     * The array of actions registered with WordPress.
     *
     * @since 1.0.0
     * @var array
     */
    protected array $actions = [];

    /**
     * The array of filters registered with WordPress.
     *
     * @since 1.0.0
     * @var array
     */
    protected array $filters = [];

    /**
     * Add an action to the collection.
     *
     * @since 1.0.0
     * @param string $hook          The name of the action to register.
     * @param object $component     The object with the callback method.
     * @param string $callback      The callback method to call.
     * @param int    $priority      The priority (default: 10).
     * @param int    $accepted_args Number of arguments (default: 1).
     */
    public function add_action(
        string $hook,
        object $component,
        string $callback,
        int $priority = 10,
        int $accepted_args = 1
    ): void {
        $this->actions[] = [
            'hook'          => $hook,
            'component'     => $component,
            'callback'      => $callback,
            'priority'      => $priority,
            'accepted_args' => $accepted_args,
        ];
    }

    /**
     * Add a filter to the collection.
     *
     * @since 1.0.0
     * @param string $hook          The name of the filter to register.
     * @param object $component     The object with the callback method.
     * @param string $callback      The callback method to call.
     * @param int    $priority      The priority (default: 10).
     * @param int    $accepted_args Number of arguments (default: 1).
     */
    public function add_filter(
        string $hook,
        object $component,
        string $callback,
        int $priority = 10,
        int $accepted_args = 1
    ): void {
        $this->filters[] = [
            'hook'          => $hook,
            'component'     => $component,
            'callback'      => $callback,
            'priority'      => $priority,
            'accepted_args' => $accepted_args,
        ];
    }

    /**
     * Run the loader to execute all registered hooks with WordPress.
     *
     * @since 1.0.0
     */
    public function run(): void {
        foreach ($this->filters as $hook) {
            add_filter(
                $hook['hook'],
                [$hook['component'], $hook['callback']],
                $hook['priority'],
                $hook['accepted_args']
            );
        }

        foreach ($this->actions as $hook) {
            add_action(
                $hook['hook'],
                [$hook['component'], $hook['callback']],
                $hook['priority'],
                $hook['accepted_args']
            );
        }
    }
}
