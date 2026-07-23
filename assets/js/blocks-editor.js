/**
 * SpeedX Blocks Editor Script
 * 
 * Enhances the Gutenberg editor with custom block categories and previews.
 * 
 * @package SpeedX
 * @since 1.0.0
 */

(function(wp) {
    'use strict';

    // Register custom block category
    if (wp.blocks && wp.blocks.registerBlockCategory) {
        wp.blocks.registerBlockCategory('speedx', {
            title: 'SpeedX Theme',
            icon: 'layout',
        });
    }

    // Add custom block styles or variations here
    if (wp.blocks && wp.blocks.registerBlockStyle) {
        // Example: Register style variations for existing blocks
        wp.blocks.registerBlockStyle('core/button', {
            name: 'speedx-primary',
            label: 'Primary Style',
        });
    }

    // Extend block inspector controls if needed
    if (wp.plugins && wp.plugins.registerPlugin) {
        wp.plugins.registerPlugin('speedx-block-plugin', {
            render: function() {
                return wp.element.createElement(
                    wp.components.PluginDocumentSettingPanel,
                    {
                        name: 'speedx-settings',
                        title: 'SpeedX Settings',
                    },
                    'Custom panel content for SpeedX blocks.'
                );
            },
        });
    }

    // Console log for debugging
    console.log('SpeedX Blocks Editor loaded successfully');

})(window.wp);
