/**
 * Customizer Live Preview JavaScript
 * 
 * Handles real-time updates in the WordPress Customizer preview.
 *
 * @package SpeedX
 * @since 1.0.0
 */

(function($) {
    'use strict';

    // Check if customizer preview is enabled
    if ( ! window.wp || ! wp.customize ) {
        return;
    }

    /**
     * Update primary color live
     */
    wp.customize( 'speedx_live_primary_color', function( value ) {
        value.bind( function( to ) {
            const style = document.getElementById( 'speedx-live-colors' ) || 
                          document.createElement( 'style' );
            style.id = 'speedx-live-colors';
            style.textContent = `
                :root {
                    --speedx-primary: ${to};
                    --speedx-primary-hover: ${adjustColorBrightness( to, -20 )};
                }
            `;
            document.head.appendChild( style );
        });
    });

    /**
     * Update body font size live
     */
    wp.customize( 'speedx_live_body_font_size', function( value ) {
        value.bind( function( to ) {
            document.documentElement.style.setProperty( '--speedx-body-font-size', to + 'px' );
        });
    });

    /**
     * Toggle sticky header live
     */
    wp.customize( 'speedx_live_sticky_header', function( value ) {
        value.bind( function( to ) {
            const header = document.querySelector( '.site-header' );
            if ( header ) {
                header.classList.toggle( 'header-sticky', to );
            }
        });
    });

    /**
     * Update copyright text via selective refresh (handled by PHP)
     * This is a fallback for instant preview before AJAX completes
     */
    wp.customize( 'speedx_live_copyright', function( value ) {
        value.bind( function( to ) {
            const copyright = document.querySelector( '.site-footer .copyright' );
            if ( copyright ) {
                copyright.innerHTML = to;
            }
        });
    });

    /**
     * Helper: Adjust color brightness
     * 
     * @param {string} hex - Hex color code
     * @param {number} percent - Percentage to adjust (-100 to 100)
     * @return {string} Adjusted hex color
     */
    function adjustColorBrightness( hex, percent ) {
        let r = parseInt( hex.substring( 1, 3 ), 16 );
        let g = parseInt( hex.substring( 3, 5 ), 16 );
        let b = parseInt( hex.substring( 5, 7 ), 16 );

        r = Math.max( 0, Math.min( 255, r + Math.round( 255 * ( percent / 100 ) ) ) );
        g = Math.max( 0, Math.min( 255, g + Math.round( 255 * ( percent / 100 ) ) ) );
        b = Math.max( 0, Math.min( 255, b + Math.round( 255 * ( percent / 100 ) ) ) );

        return '#' + [r, g, b].map( x => {
            const hex = x.toString( 16 );
            return hex.length === 1 ? '0' + hex : hex;
        }).join( '' );
    }

    /**
     * Smooth scroll to section when changing controls
     */
    $( document ).on( 'wp-customizer-section-activated', function( event, section ) {
        if ( section && section.container ) {
            section.container[0].scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }
    });

})( jQuery );
