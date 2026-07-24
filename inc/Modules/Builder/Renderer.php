<?php
/**
 * Builder Renderer - Frontend rendering engine
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder;

/**
 * Renderer Class
 * 
 * Renders header/footer builder layouts on the frontend
 */
class Renderer {
    
    /**
     * Initialize the renderer
     */
    public function init() {
        add_action( 'speedx_render_header', [ $this, 'render_header' ] );
        add_action( 'speedx_render_footer', [ $this, 'render_footer' ] );
    }

    /**
     * Render a builder location (header, footer, etc.)
     * Static method for DRY usage in template files.
     *
     * @param string $location Location to render (header, footer).
     * @since 1.0.0
     */
    public static function render_location( string $location ): void {
        $renderer = new self();

        if ( 'header' === $location ) {
            $renderer->render_header();
        } elseif ( 'footer' === $location ) {
            $renderer->render_footer();
        } else {
            // Allow extensibility for other locations
            do_action( 'speedx_render_' . $location );
        }
    }
    
    /**
     * Render header based on builder layout
     */
    public function render_header() {
        $layout = Builder::get_layout( 'header' );
        
        if ( empty( $layout ) ) {
            $this->render_default_header();
            return;
        }
        
        echo '<header class="speedx-header speedx-builder-header">' . "\n";
        
        foreach ( $layout as $location => $rows ) {
            echo '<div class="speedx-header-section speedx-header-' . esc_attr( $location ) . '">' . "\n";
            
            foreach ( $rows as $row ) {
                $this->render_row( $row, 'header' );
            }
            
            echo '</div>' . "\n";
        }
        
        echo '</header>' . "\n";
    }
    
    /**
     * Render footer based on builder layout
     */
    public function render_footer() {
        $layout = Builder::get_layout( 'footer' );
        
        if ( empty( $layout ) ) {
            $this->render_default_footer();
            return;
        }
        
        echo '<footer class="speedx-footer speedx-builder-footer">' . "\n";
        
        foreach ( $layout as $location => $rows ) {
            echo '<div class="speedx-footer-section speedx-footer-' . esc_attr( $location ) . '">' . "\n";
            
            foreach ( $rows as $row ) {
                $this->render_row( $row, 'footer' );
            }
            
            echo '</div>' . "\n";
        }
        
        echo '</footer>' . "\n";
    }
    
    /**
     * Render a row
     */
    private function render_row( $row, $context = 'header' ) {
        $row_id    = esc_attr( $row['id'] ?? '' );
        $settings  = $row['settings'] ?? [];
        $columns   = $row['columns'] ?? [];
        
        $classes = [ 'speedx-row', 'speedx-row-' . $row_id ];
        
        if ( ! empty( $settings['verticalAlign'] ) ) {
            $classes[] = 'speedx-valign-' . sanitize_html_class( $settings['verticalAlign'] );
        }
        
        if ( ! empty( $settings['horizontalAlign'] ) ) {
            $classes[] = 'speedx-halign-' . sanitize_html_class( $settings['horizontalAlign'] );
        }
        
        if ( ! empty( $settings['cssClass'] ) ) {
            $classes[] = esc_attr( $settings['cssClass'] );
        }
        
        $style = $this->build_row_style( $settings );
        
        echo '<div class="' . esc_attr( implode( ' ', $classes ) ) . '"';
        if ( $style ) {
            echo ' style="' . esc_attr( $style ) . '"';
        }
        echo '>' . "\n";
        
        echo '<div class="speedx-container">' . "\n";
        echo '<div class="speedx-row-inner">' . "\n";
        
        foreach ( $columns as $column ) {
            $this->render_column( $column );
        }
        
        echo '</div>' . "\n";
        echo '</div>' . "\n";
        echo '</div>' . "\n";
    }
    
    /**
     * Render a column
     */
    private function render_column( $column ) {
        $width    = absint( $column['width'] ?? 12 );
        $elements = $column['elements'] ?? [];
        
        $col_class = 'speedx-col-' . $width;
        
        echo '<div class="' . esc_attr( $col_class ) . '">' . "\n";
        echo '<div class="speedx-column-inner">' . "\n";
        
        foreach ( $elements as $element ) {
            $this->render_element( $element );
        }
        
        echo '</div>' . "\n";
        echo '</div>' . "\n";
    }
    
    /**
     * Render an element
     */
    private function render_element( $element ) {
        $type     = sanitize_text_field( $element['type'] ?? '' );
        $id       = esc_attr( $element['id'] ?? '' );
        $settings = $element['settings'] ?? [];
        
        if ( empty( $type ) ) {
            return;
        }
        
        $element_class = '\\SpeedX\\Modules\\Builder\\Elements\\' . ucfirst( $type );
        
        if ( class_exists( $element_class ) ) {
            $instance = new $element_class();
            echo '<div class="speedx-element speedx-element-' . esc_attr( $type ) . '" id="' . $id . '">';
            echo $instance->render( $settings );
            echo '</div>' . "\n";
        }
    }
    
    /**
     * Build row inline styles
     */
    private function build_row_style( $settings ) {
        $styles = [];
        
        if ( ! empty( $settings['height'] ) ) {
            $styles[] = 'min-height: ' . esc_attr( $settings['height'] );
        }
        
        if ( ! empty( $settings['backgroundColor'] ) ) {
            $styles[] = 'background-color: ' . esc_attr( $settings['backgroundColor'] );
        }
        
        if ( ! empty( $settings['textColor'] ) ) {
            $styles[] = 'color: ' . esc_attr( $settings['textColor'] );
        }
        
        if ( ! empty( $settings['padding'] ) ) {
            $styles[] = 'padding: ' . esc_attr( $settings['padding'] );
        }
        
        if ( ! empty( $settings['margin'] ) ) {
            $styles[] = 'margin: ' . esc_attr( $settings['margin'] );
        }
        
        if ( ! empty( $settings['border'] ) ) {
            $styles[] = 'border: ' . wp_strip_all_tags( $settings['border'] );
        }
        
        return implode( '; ', $styles );
    }
    
    /**
     * Render default header if no builder layout exists
     */
    private function render_default_header() {
        ?>
        <header class="speedx-header speedx-default-header">
            <div class="speedx-container">
                <div class="speedx-header-inner">
                    <div class="speedx-site-branding">
                        <?php
                        if ( has_custom_logo() ) {
                            the_custom_logo();
                        } else {
                            ?>
                            <h1 class="site-title">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                    <?php bloginfo( 'name' ); ?>
                                </a>
                            </h1>
                            <?php
                        }
                        ?>
                    </div>
                    
                    <nav class="speedx-main-navigation">
                        <?php
                        wp_nav_menu( [
                            'theme_location' => 'primary',
                            'menu_class'     => 'primary-menu',
                            'container'      => false,
                        ] );
                        ?>
                    </nav>
                </div>
            </div>
        </header>
        <?php
    }
    
    /**
     * Render default footer if no builder layout exists
     */
    private function render_default_footer() {
        ?>
        <footer class="speedx-footer speedx-default-footer">
            <div class="speedx-container">
                <div class="speedx-footer-inner">
                    <div class="speedx-copyright">
                        <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'speedx' ); ?></p>
                    </div>
                </div>
            </div>
        </footer>
        <?php
    }
}
