<?php
/**
 * Helper Functions for SpeedX Theme
 *
 * Provides the speedx() container accessor and basic helper functions.
 *
 * @package SpeedX
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get the SpeedX container instance or call helper methods
 *
 * Usage:
 * - speedx() - Returns the container instance
 * - speedx('helper_method', $arg1, $arg2) - Calls a helper method
 *
 * @param string|null $method Optional method to call on the container.
 * @param mixed ...$args      Optional arguments to pass to the method.
 * @return mixed The container instance or method result
 */
function speedx( $method = null, ...$args ) {
    static $container = null;

    if ( null === $container ) {
        $container = new \SpeedX\Container();
    }

    if ( null === $method ) {
        return $container;
    }

    if ( method_exists( $container, $method ) ) {
        return call_user_func_array( [ $container, $method ], $args );
    }

    // Fallback: try to get a service from the container
    return $container->get( $method );
}

/**
 * Get theme asset URL
 *
 * @param string $path Relative path to the asset.
 * @return string Full URL to the asset
 */
function speedx_asset( $path = '' ) {
    return SPEEDX_URI . '/' . ltrim( $path, '/' );
}

/**
 * Get theme directory path
 *
 * @param string $path Relative path within the theme directory.
 * @return string Full path to the file/directory
 */
function speedx_path( $path = '' ) {
    return SPEEDX_DIR . '/' . ltrim( $path, '/' );
}

/**
 * Check if a feature is enabled in theme options
 *
 * @param string $feature The feature name to check.
 * @return bool True if enabled, false otherwise
 */
function speedx_is_feature_enabled( $feature ) {
    $enabled_features = apply_filters( 'speedx_enabled_features', [] );
    return in_array( $feature, $enabled_features, true );
}

/**
 * Get SVG icon from sprite or inline
 *
 * @param string $name Icon name (e.g., 'search', 'menu', 'cart').
 * @param array  $args Optional arguments for the icon.
 * @return string SVG markup
 */
function speedx_icon( $name, $args = [] ) {
    $defaults = [
        'class' => '',
        'title' => '',
        'desc'  => '',
        'width' => 24,
        'height' => 24,
        'aria_hidden' => true,
    ];

    $args = wp_parse_args( $args, $defaults );
    
    // Sanitize icon name
    $name = sanitize_key( $name );
    $icon_id = 'sx-icon-' . $name;
    
    // Build class attribute
    $classes = trim( 'sx-icon sx-icon--' . $name . ' ' . $args['class'] );
    
    // Build title and description for accessibility
    $title_html = '';
    $desc_html = '';
    
    if ( ! empty( $args['title'] ) ) {
        $title_html = '<title>' . esc_html( $args['title'] ) . '</title>';
        $args['aria_hidden'] = false;
    }
    
    if ( ! empty( $args['desc'] ) ) {
        $desc_html = '<desc>' . esc_html( $args['desc'] ) . '</desc>';
        $args['aria_hidden'] = false;
    }
    
    // Aria attributes
    $aria_attrs = '';
    if ( $args['aria_hidden'] ) {
        $aria_attrs = ' aria-hidden="true"';
    } else {
        $aria_attrs = ' role="img"';
    }
    
    // Use SVG sprite system (inline reference)
    $svg = sprintf(
        '<svg class="%s" width="%d" height="%d"%s>%s%s<use href="#%s"></use></svg>',
        esc_attr( $classes ),
        intval( $args['width'] ),
        intval( $args['height'] ),
        $aria_attrs,
        $title_html,
        $desc_html,
        esc_attr( $icon_id )
    );
    
    /**
     * Filter SVG icon output
     *
     * @param string $svg  The SVG markup
     * @param string $name The icon name
     * @param array  $args Icon arguments
     */
    return apply_filters( 'speedx_icon_' . $name, $svg, $name, $args );
}

/**
 * Escape HTML attributes
 *
 * @param array $attributes Array of attribute key-value pairs.
 * @return string Escaped attributes string
 */
function speedx_escape_attrs( $attributes ) {
    $output = [];

    foreach ( $attributes as $key => $value ) {
        if ( null === $value || false === $value ) {
            continue;
        }

        $key   = esc_attr( $key );
        $value = esc_attr( $value );

        $output[] = $key . '="' . $value . '"';
    }

    return implode( ' ', $output );
}

/**
 * Get post meta with default fallback
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param mixed  $default Default value if meta doesn't exist.
 * @return mixed Meta value or default
 */
function speedx_get_meta( $post_id, $key, $default = '' ) {
    $value = get_post_meta( $post_id, $key, true );
    return '' !== $value ? $value : $default;
}

/**
 * Check if we're on a mobile device
 *
 * @return bool True if mobile, false otherwise
 */
function speedx_is_mobile() {
    return wp_is_mobile();
}

/**
 * Get current year for copyright
 *
 * @return int Current year
 */
function speedx_current_year() {
    return date_i18n( 'Y' );
}

/**
 * Container class for theme services
 */
class Container {

    /**
     * Array of registered services
     *
     * @var array
     */
    private $services = [];

    /**
     * Register a service
     *
     * @param string $name Service name.
     * @param mixed  $service Service instance or callback.
     * @return void
     */
    public function set( $name, $service ) {
        $this->services[ $name ] = $service;
    }

    /**
     * Get a service
     *
     * @param string $name Service name.
     * @return mixed|null Service instance or null if not found
     */
    public function get( $name ) {
        if ( isset( $this->services[ $name ] ) ) {
            return $this->services[ $name ];
        }

        return null;
    }

    /**
     * Check if a service exists
     *
     * @param string $name Service name.
     * @return bool True if exists, false otherwise
     */
    public function has( $name ) {
        return isset( $this->services[ $name ] );
    }
}
