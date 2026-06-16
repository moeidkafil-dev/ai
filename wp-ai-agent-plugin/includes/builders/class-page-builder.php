<?php
/**
 * Class Page_Builder
 *
 * Builds WordPress pages from specifications.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Builders;

/**
 * Class Page_Builder
 */
class Page_Builder {
    /**
     * Array of sections to render.
     *
     * @var array
     */
    private array $sections = [];

    /**
     * Page title.
     *
     * @var string
     */
    private string $title = '';

    /**
     * Page slug.
     *
     * @var string
     */
    private string $slug = '';

    /**
     * Create a page from specification.
     *
     * @param array $spec Page specification.
     * @return string Generated page content.
     */
    public function create_page(array $spec): string {
        $this->title = $spec['title'] ?? '';
        $this->slug = $spec['slug'] ?? '';
        $this->sections = $spec['sections'] ?? [];

        return $this->render();
    }

    /**
     * Add a section to the page.
     *
     * @param array $section Section data.
     */
    public function add_section(array $section): void {
        $this->sections[] = $section;
    }

    /**
     * Render the page.
     *
     * @return string Rendered HTML.
     */
    public function render(): string {
        $output = '<div class="wp-ai-agent-page">' . "\n";

        if (!empty($this->title)) {
            $output .= '<h1 class="page-title">' . esc_html($this->title) . '</h1>' . "\n";
        }

        foreach ($this->sections as $section) {
            $output .= $this->render_section($section);
        }

        $output .= '</div>' . "\n";

        return $output;
    }

    /**
     * Render a single section.
     *
     * @param array $section Section data.
     * @return string Section HTML.
     */
    private function render_section(array $section): string {
        $type = $section['type'] ?? 'default';
        $content = $section['content'] ?? '';
        $classes = $section['classes'] ?? [];
        $classes[] = 'wp-section';
        $classes[] = 'wp-section-' . sanitize_html_class($type);

        $output = '<section class="' . esc_attr(implode(' ', $classes)) . '">' . "\n";
        $output .= '<div class="section-content">' . wp_kses_post($content) . '</div>' . "\n";
        $output .= '</section>' . "\n";

        return $output;
    }

    /**
     * Register page with WordPress.
     *
     * @return int|WP_Error Post ID or error.
     */
    public function register_page() {
        $post_data = [
            'post_title'   => $this->title,
            'post_content' => $this->render(),
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ];

        return wp_insert_post($post_data);
    }
}
