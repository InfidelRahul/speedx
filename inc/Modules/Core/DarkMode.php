<?php
/**
 * Dark Mode Module
 * 
 * Handles dark mode functionality including:
 * - User preference storage via cookies/localStorage
 * - System preference detection (prefers-color-scheme)
 * - Frontend toggle button
 * - Admin settings integration
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Core;

class DarkMode {
    
    /**
     * Option name for default dark mode setting
     *
     * @var string
     */
    const OPTION_NAME = 'speedx_dark_mode_default';
    
    /**
     * Cookie name for user preference
     *
     * @var string
     */
    const COOKIE_NAME = 'speedx_dark_mode';
    
    /**
     * Initialize the module
     *
     * @return void
     */
    public function init(): void {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'wp_footer', [ $this, 'render_toggle_button' ], 9999 );
        add_action( 'wp_head', [ $this, 'inline_script' ], 1 );
        add_filter( 'body_class', [ $this, 'add_body_class' ] );
        
        // Admin settings
        add_filter( 'redux/options/speedx_options/sections', [ $this, 'add_settings_section' ] );
    }
    
    /**
     * Enqueue dark mode scripts and styles
     *
     * @return void
     */
    public function enqueue_assets(): void {
        wp_enqueue_script(
            'speedx-dark-mode',
            SPEEDX_THEME_URI . '/assets/js/dark-mode.js',
            [],
            SPEEDX_VERSION,
            true
        );
        
        wp_localize_script( 'speedx-dark-mode', 'speedxDarkMode', [
            'defaultMode' => $this->get_default_mode(),
            'cookieName'  => self::COOKIE_NAME,
            'nonce'       => wp_create_nonce( 'speedx_dark_mode_nonce' ),
        ] );
    }
    
    /**
     * Get default dark mode setting from Redux options
     *
     * @return string Default mode ('light', 'dark', or 'system')
     */
    public function get_default_mode(): string {
        if ( function_exists( 'redux' ) ) {
            $options = redux()->get_option( 'speedx_options', self::OPTION_NAME, 'system' );
            return $options ?: 'system';
        }
        return 'system';
    }
    
    /**
     * Inline script to prevent FOUC (Flash of Unstyled Content)
     * Must be in head before CSS loads
     *
     * @return void
     */
    public function inline_script(): void {
        ?>
        <script>
        (function() {
            var cookieName = '<?php echo esc_js( self::COOKIE_NAME ); ?>';
            var defaultMode = '<?php echo esc_js( $this->get_default_mode() ); ?>';
            
            function getCookie(name) {
                var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
                return match ? match[2] : null;
            }
            
            function getSystemPreference() {
                return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            
            function getCurrentMode() {
                var userPref = getCookie(cookieName);
                if (userPref) {
                    return userPref;
                }
                
                if (defaultMode === 'system') {
                    return getSystemPreference();
                }
                
                return defaultMode;
            }
            
            var mode = getCurrentMode();
            if (mode === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.documentElement.classList.add('dark-mode');
            }
        })();
        </script>
        <?php
    }
    
    /**
     * Render dark mode toggle button in footer
     *
     * @return void
     */
    public function render_toggle_button(): void {
        if ( ! $this->is_enabled() ) {
            return;
        }
        ?>
        <button 
            id="speedx-dark-mode-toggle" 
            class="speedx-dark-mode-toggle" 
            aria-label="<?php esc_attr_e( 'Toggle dark mode', 'speedx' ); ?>"
            type="button"
        >
            <span class="speedx-icon sun">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
            </span>
            <span class="speedx-icon moon">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </span>
        </button>
        <?php
    }
    
    /**
     * Add dark mode class to body
     *
     * @param array $classes Existing body classes
     * @return array Modified body classes
     */
    public function add_body_class( array $classes ): array {
        if ( $this->is_dark_mode_active() ) {
            $classes[] = 'dark-mode';
        }
        return $classes;
    }
    
    /**
     * Check if dark mode is currently active
     *
     * @return bool
     */
    public function is_dark_mode_active(): bool {
        if ( isset( $_COOKIE[ self::COOKIE_NAME ] ) ) {
            return $_COOKIE[ self::COOKIE_NAME ] === 'dark';
        }
        
        $default = $this->get_default_mode();
        if ( $default === 'dark' ) {
            return true;
        }
        
        if ( $default === 'system' && function_exists( 'wp_is_mobile' ) ) {
            // Server-side system detection is limited, rely on JS
            return false;
        }
        
        return false;
    }
    
    /**
     * Check if dark mode feature is enabled
     *
     * @return bool
     */
    public function is_enabled(): bool {
        if ( function_exists( 'redux' ) ) {
            $enabled = redux()->get_option( 'speedx_options', 'dark_mode_enable', true );
            return (bool) $enabled;
        }
        return true;
    }
    
    /**
     * Add dark mode settings section to Redux Framework
     *
     * @param array $sections Existing sections
     * @return array Modified sections
     */
    public function add_settings_section( array $sections ): array {
        $sections[] = [
            'id'     => 'dark_mode_section',
            'title'  => __( 'Dark Mode', 'speedx' ),
            'icon'   => 'el el-moon',
            'fields' => [
                [
                    'id'       => 'dark_mode_enable',
                    'type'     => 'switch',
                    'title'    => __( 'Enable Dark Mode', 'speedx' ),
                    'default'  => true,
                ],
                [
                    'id'       => self::OPTION_NAME,
                    'type'     => 'button_set',
                    'title'    => __( 'Default Mode', 'speedx' ),
                    'options'  => [
                        'light'  => __( 'Light', 'speedx' ),
                        'dark'   => __( 'Dark', 'speedx' ),
                        'system' => __( 'System Preference', 'speedx' ),
                    ],
                    'default'  => 'system',
                    'required' => [ 'dark_mode_enable', '=', true ],
                ],
                [
                    'id'       => 'dark_mode_toggle_position',
                    'type'     => 'select',
                    'title'    => __( 'Toggle Button Position', 'speedx' ),
                    'options'  => [
                        'fixed-bottom-right' => __( 'Fixed Bottom Right', 'speedx' ),
                        'fixed-bottom-left'  => __( 'Fixed Bottom Left', 'speedx' ),
                        'header'             => __( 'In Header', 'speedx' ),
                        'footer'             => __( 'In Footer', 'speedx' ),
                    ],
                    'default'  => 'fixed-bottom-right',
                    'required' => [ 'dark_mode_enable', '=', true ],
                ],
            ],
        ];
        
        return $sections;
    }
}
