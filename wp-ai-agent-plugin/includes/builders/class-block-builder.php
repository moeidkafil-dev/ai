<?php
/**
 * Class Block_Builder
 *
 * Builds Gutenberg blocks from specifications.
 *
 * @package WP_AIAgent_Plugin
 * @since 1.0.0
 */

namespace WPAIAgent\Builders;

/**
 * Class Block_Builder
 */
class Block_Builder {
    /**
     * Create a block from type and attributes.
     *
     * @param string $type Block type.
     * @param array  $atts Block attributes.
     * @return string Block HTML.
     */
    public function create_block(string $type, array $atts): string {
        $block_name = 'wp-ai-agent/' . sanitize_key($type);
        
        switch ($type) {
            case 'hero':
                return $this->create_hero_block($atts);
            case 'features':
                return $this->create_features_block($atts);
            case 'gallery':
                return $this->create_gallery_block($atts);
            case 'contact':
                return $this->create_contact_block($atts);
            default:
                return $this->create_generic_block($type, $atts);
        }
    }

    /**
     * Create hero block.
     *
     * @param array $atts Attributes.
     * @return string HTML.
     */
    private function create_hero_block(array $atts): string {
        $title = $atts['title'] ?? 'Welcome';
        $subtitle = $atts['subtitle'] ?? '';
        $image = $atts['image'] ?? '';
        
        $output = '<div class="wp-block-hero">' . "\n";
        if (!empty($image)) {
            $output .= '<img src="' . esc_url($image) . '" alt="' . esc_attr($title) . '" class="hero-image" />' . "\n";
        }
        $output .= '<h1 class="hero-title">' . esc_html($title) . '</h1>' . "\n";
        if (!empty($subtitle)) {
            $output .= '<p class="hero-subtitle">' . esc_html($subtitle) . '</p>' . "\n";
        }
        $output .= '</div>' . "\n";
        
        return $output;
    }

    /**
     * Create features block.
     *
     * @param array $atts Attributes.
     * @return string HTML.
     */
    private function create_features_block(array $atts): string {
        $features = $atts['features'] ?? [];
        
        $output = '<div class="wp-block-features">' . "\n";
        foreach ($features as $feature) {
            $output .= '<div class="feature-item">' . "\n";
            $output .= '<span class="feature-icon">' . esc_html($feature['icon'] ?? '★') . '</span>' . "\n";
            $output .= '<h3 class="feature-title">' . esc_html($feature['title'] ?? '') . '</h3>' . "\n";
            $output .= '<p class="feature-description">' . esc_html($feature['description'] ?? '') . '</p>' . "\n";
            $output .= '</div>' . "\n";
        }
        $output .= '</div>' . "\n";
        
        return $output;
    }

    /**
     * Create gallery block.
     *
     * @param array $atts Attributes.
     * @return string HTML.
     */
    private function create_gallery_block(array $atts): string {
        $images = $atts['images'] ?? [];
        $columns = $atts['columns'] ?? 3;
        
        $output = '<div class="wp-block-gallery columns-' . absint($columns) . '">' . "\n";
        foreach ($images as $image) {
            $output .= '<figure class="gallery-item">' . "\n";
            $output .= '<img src="' . esc_url($image['url'] ?? '') . '" alt="' . esc_attr($image['alt'] ?? '') . '" />' . "\n";
            if (!empty($image['caption'])) {
                $output .= '<figcaption class="gallery-caption">' . esc_html($image['caption']) . '</figcaption>' . "\n";
            }
            $output .= '</figure>' . "\n";
        }
        $output .= '</div>' . "\n";
        
        return $output;
    }

    /**
     * Create contact block.
     *
     * @param array $atts Attributes.
     * @return string HTML.
     */
    private function create_contact_block(array $atts): string {
        $email = $atts['email'] ?? '';
        $phone = $atts['phone'] ?? '';
        $address = $atts['address'] ?? '';
        
        $output = '<div class="wp-block-contact">' . "\n";
        if (!empty($email)) {
            $output .= '<p class="contact-email">📧 <a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></p>' . "\n";
        }
        if (!empty($phone)) {
            $output .= '<p class="contact-phone">📞 ' . esc_html($phone) . '</p>' . "\n";
        }
        if (!empty($address)) {
            $output .= '<p class="contact-address">📍 ' . esc_html($address) . '</p>' . "\n";
        }
        $output .= '</div>' . "\n";
        
        return $output;
    }

    /**
     * Create generic block.
     *
     * @param string $type Block type.
     * @param array  $atts Attributes.
     * @return string HTML.
     */
    private function create_generic_block(string $type, array $atts): string {
        $content = $atts['content'] ?? '';
        
        return '<div class="wp-block-' . esc_attr(sanitize_key($type)) . '">' . 
               wp_kses_post($content) . 
               '</div>' . "\n";
    }

    /**
     * Register Gutenberg block.
     *
     * @param string $name       Block name.
     * @param array  $attributes Block attributes.
     * @param string $render_cb  Render callback.
     */
    public function register_gutenberg_block(string $name, array $attributes, string $render_cb): void {
        register_block_type('wp-ai-agent/' . sanitize_key($name), [
            'attributes'      => $attributes,
            'render_callback' => $render_cb,
        ]);
    }
}
