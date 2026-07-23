<?php
/**
 * Search Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * Search Element Class
 */
class Search implements ElementInterface {
    
    public function get_type() {
        return 'search';
    }
    
    public function get_label() {
        return __( 'Search', 'speedx' );
    }
    
    public function get_icon() {
        return 'dashicons-search';
    }
    
    public function get_default_settings() {
        return [
            'placeholder' => __( 'Search...', 'speedx' ),
            'postType'    => 'any',
            'buttonText'  => '',
        ];
    }
    
    public function get_settings_fields() {
        return [
            [
                'id'      => 'placeholder',
                'type'    => 'text',
                'label'   => __( 'Placeholder Text', 'speedx' ),
                'default' => __( 'Search...', 'speedx' ),
            ],
            [
                'id'      => 'postType',
                'type'    => 'select',
                'label'   => __( 'Post Type', 'speedx' ),
                'options' => [
                    'any'      => __( 'Any', 'speedx' ),
                    'post'     => __( 'Posts', 'speedx' ),
                    'page'     => __( 'Pages', 'speedx' ),
                    'product'  => __( 'Products', 'speedx' ),
                ],
                'default' => 'any',
            ],
            [
                'id'      => 'buttonText',
                'type'    => 'text',
                'label'   => __( 'Button Text (optional)', 'speedx' ),
                'default' => '',
            ],
        ];
    }
    
    public function render( $settings = [] ) {
        $defaults = $this->get_default_settings();
        $settings = wp_parse_args( $settings, $defaults );
        
        $placeholder = esc_attr( $settings['placeholder'] );
        $button_text = ! empty( $settings['buttonText'] ) ? esc_html( $settings['buttonText'] ) : '<span class="screen-reader-text">' . __( 'Search', 'speedx' ) . '</span>';
        
        ob_start();
        ?>
        <form role="search" method="get" class="speedx-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <label class="screen-reader-text" for="speedx-search-field"><?php echo esc_html__( 'Search for:', 'speedx' ); ?></label>
            <input type="search" id="speedx-search-field" class="speedx-search-field" placeholder="<?php echo $placeholder; ?>" value="<?php echo get_search_query(); ?>" name="s" />
            <?php if ( $settings['postType'] !== 'any' ) : ?>
                <input type="hidden" name="post_type" value="<?php echo esc_attr( $settings['postType'] ); ?>" />
            <?php endif; ?>
            <button type="submit" class="speedx-search-submit"><?php echo $button_text; ?></button>
        </form>
        <?php
        return ob_get_clean();
    }
}
