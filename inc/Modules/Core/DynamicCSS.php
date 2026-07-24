/**
 * SpeedX Theme - Dynamic CSS Generator
 * 
 * Generates custom CSS based on Redux Framework options.
 * Handles Typography, Colors, Spacing, and Custom CSS.
 * 
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Core;

if (!defined('ABSPATH')) {
    exit;
}

class DynamicCSS
{
    /**
     * Instance of Redux framework options.
     */
    private $options;

    /**
     * Constructor.
     */
    public function __construct()
    {
        // Ensure Redux is loaded
        if (class_exists('\ReduxFramework')) {
            global $redux_demo; // Default global variable name for Redux
            $this->options = isset($redux_demo) ? $redux_demo : [];
        } else {
            $this->options = [];
        }

        add_action('wp_enqueue_scripts', [$this, 'enqueue_dynamic_css'], 20);
    }

    /**
     * Enqueue the dynamic CSS.
     */
    public function enqueue_dynamic_css()
    {
        wp_register_style('speedx-dynamic-css', false);
        wp_enqueue_style('speedx-dynamic-css');
        
        $css = $this->generate_css();
        
        if (!empty($css)) {
            wp_add_inline_style('speedx-dynamic-css', $css);
        }
    }

    /**
     * Generate the full dynamic CSS string.
     * 
     * @return string The generated CSS.
     */
    public function generate_css()
    {
        $css = '';

        // 1. Typography
        $css .= $this->generate_typography_css();

        // 2. Colors
        $css .= $this->generate_colors_css();

        // 3. Layout/Spacing
        $css .= $this->generate_layout_css();

        // 4. Custom CSS from options
        $css .= $this->generate_custom_css();

        // Minify basic whitespace (optional, simple version)
        $css = preg_replace('/\s+/', ' ', $css);
        $css = preg_replace('/\s*([{}:;,])\s*/', '$1', $css);

        return $css;
    }

    /**
     * Generate Typography CSS based on Redux options.
     * 
     * Expected Option IDs:
     * - typography_body (array: font-family, font-weight, font-size, line-height, color)
     * - typography_headings (array: font-family, font-weight, color)
     * - typography_h1 ... typography_h6 (overrides)
     */
    private function generate_typography_css()
    {
        $css = '';
        
        // Body Typography
        if (!empty($this->options['typography_body'])) {
            $body = $this->options['typography_body'];
            $css .= 'body {';
            
            if (!empty($body['font-family'])) {
                $css .= 'font-family: ' . esc_attr($body['font-family']) . ';';
            }
            if (!empty($body['font-weight'])) {
                $css .= 'font-weight: ' . esc_attr($body['font-weight']) . ';';
            }
            if (!empty($body['font-size'])) {
                $css .= 'font-size: ' . esc_attr($body['font-size']) . ';';
            }
            if (!empty($body['line-height'])) {
                $css .= 'line-height: ' . esc_attr($body['line-height']) . ';';
            }
            if (!empty($body['color'])) {
                $css .= 'color: ' . esc_attr($body['color']) . ';';
            }
            
            $css .= '}';
        }

        // Headings Typography
        $heading_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
        $global_heading_opts = !empty($this->options['typography_headings']) ? $this->options['typography_headings'] : [];

        foreach ($heading_tags as $tag) {
            $opts = $global_heading_opts;
            
            // Check for specific override e.g., typography_h1
            $specific_opt_id = 'typography_' . $tag;
            if (!empty($this->options[$specific_opt_id])) {
                $opts = array_merge($opts, $this->options[$specific_opt_id]);
            }

            if (!empty($opts)) {
                $css .= $tag . ' {';
                
                if (!empty($opts['font-family'])) {
                    $css .= 'font-family: ' . esc_attr($opts['font-family']) . ';';
                }
                if (!empty($opts['font-weight'])) {
                    $css .= 'font-weight: ' . esc_attr($opts['font-weight']) . ';';
                }
                if (!empty($opts['font-size'])) {
                    $css .= 'font-size: ' . esc_attr($opts['font-size']) . ';';
                }
                if (!empty($opts['line-height'])) {
                    $css .= 'line-height: ' . esc_attr($opts['line-height']) . ';';
                }
                if (!empty($opts['color'])) {
                    $css .= 'color: ' . esc_attr($opts['color']) . ';';
                }
                
                $css .= '}';
            }
        }

        return $css;
    }

    /**
     * Generate Color Scheme CSS based on Redux options.
     * 
     * Expected Option IDs:
     * - color_primary (hex)
     * - color_secondary (hex)
     * - color_background (hex)
     * - color_text (hex)
     * - color_links (hex)
     */
    private function generate_colors_css()
    {
        $css = ':root {';

        // Primary Color
        if (!empty($this->options['color_primary'])) {
            $css .= '--sx-color-primary: ' . esc_attr($this->options['color_primary']) . ';';
            // Generate hover (simple darken logic could be added here, using raw value for now)
        }

        // Secondary Color
        if (!empty($this->options['color_secondary'])) {
            $css .= '--sx-color-secondary: ' . esc_attr($this->options['color_secondary']) . ';';
        }

        // Background Color
        if (!empty($this->options['color_background'])) {
            $css .= '--sx-bg-body: ' . esc_attr($this->options['color_background']) . ';';
            $css .= '--sx-bg-surface: ' . esc_attr($this->options['color_background']) . ';';
        }

        // Text Color
        if (!empty($this->options['color_text'])) {
            $css .= '--sx-text-main: ' . esc_attr($this->options['color_text']) . ';';
        }

        // Link Color
        if (!empty($this->options['color_links'])) {
            $css .= '--sx-text-link: ' . esc_attr($this->options['color_links']) . ';';
        }

        $css .= '}';

        return $css;
    }

    /**
     * Generate Layout/Spacing CSS based on Redux options.
     * 
     * Expected Option IDs:
     * - layout_container_width (number)
     * - layout_content_spacing (number)
     */
    private function generate_layout_css()
    {
        $css = '';

        // Container Width
        if (!empty($this->options['layout_container_width'])) {
            $width = esc_attr($this->options['layout_container_width']);
            // Ensure it has a unit
            if (is_numeric($width)) {
                $width .= 'px';
            }
            $css .= '.sx-container { max-width: ' . $width . '; }';
        }

        // Content Spacing (Gap)
        if (!empty($this->options['layout_content_spacing'])) {
            $spacing = esc_attr($this->options['layout_content_spacing']);
             if (is_numeric($spacing)) {
                $spacing .= 'px';
            }
            $css .= '.sx-grid { gap: ' . $spacing . '; }';
            $css .= '.sx-card { padding: ' . $spacing . '; }';
        }

        return $css;
    }

    /**
     * Generate Custom CSS from textarea option.
     * 
     * Expected Option ID:
     * - custom_css (textarea)
     */
    private function generate_custom_css()
    {
        $css = '';
        
        if (!empty($this->options['custom_css'])) {
            // Sanitize by stripping tags but allowing CSS characters
            $custom = strip_tags($this->options['custom_css']);
            $css .= $custom;
        }

        return $css;
    }
}
