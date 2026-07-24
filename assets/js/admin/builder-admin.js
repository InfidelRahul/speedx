/**
 * SpeedX Theme - Builder Admin JavaScript
 * 
 * Handles drag-and-drop functionality for Header/Footer Builder
 * 
 * @package SpeedX
 * @since 1.0.0
 */

(function($) {
    'use strict';

    const SpeedXBuilder = {
        
        init: function() {
            this.initSortable();
            this.bindEvents();
        },

        /**
         * Initialize jQuery UI Sortable
         */
        initSortable: function() {
            const $lists = $('.speedx-elements-list.connected');
            
            $lists.sortable({
                connectWith: '.speedx-elements-list',
                placeholder: 'ui-sortable-placeholder',
                forcePlaceholderSize: true,
                tolerance: 'pointer',
                cursor: 'move',
                opacity: 0.7,
                scroll: true,
                scrollSpeed: 10,
                update: function(event, ui) {
                    // Enable save button when layout changes
                    $('#save-header-layout').prop('disabled', false);
                }
            });
        },

        /**
         * Bind event handlers
         */
        bindEvents: function() {
            // Save layout button
            $(document).on('click', '#save-header-layout', this.saveLayout.bind(this));
            
            // Remove element button
            $(document).on('click', '.remove-element', this.removeElement.bind(this));
            
            // Keyboard accessibility for elements
            $(document).on('keydown', '.speedx-element', this.handleKeyboard.bind(this));
        },

        /**
         * Save the current layout via AJAX
         */
        saveLayout: function(e) {
            e.preventDefault();
            
            const $btn = $('#save-header-layout');
            const $spinner = $btn.next('.spinner');
            const $message = $btn.siblings('.save-message');
            
            // Get current layout from connected list
            const layout = [];
            $('#header-layout-list .speedx-element').each(function() {
                layout.push($(this).data('element'));
            });
            
            if (layout.length === 0) {
                $message.text(speedxBUILDER.strings.confirmDelete)
                    .removeClass('success').addClass('error').show();
                return;
            }
            
            // Disable button and show spinner
            $btn.prop('disabled', true);
            $spinner.addClass('is-active');
            $message.hide();
            
            // AJAX request
            $.ajax({
                url: speedxBUILDER.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'speedx_save_header_layout',
                    nonce: speedxBUILDER.nonce,
                    layout: layout
                },
                success: function(response) {
                    if (response.success) {
                        $message.text(response.data.message)
                            .removeClass('error').addClass('success').fadeIn();
                        
                        // Update available elements panel
                        SpeedXBuilder.updateAvailableElements(layout);
                        
                        setTimeout(function() {
                            $message.fadeOut();
                        }, 3000);
                    } else {
                        $message.text(response.data.message || 'Error saving layout')
                            .removeClass('success').addClass('error').fadeIn();
                    }
                },
                error: function() {
                    $message.text('Connection error. Please try again.')
                        .removeClass('success').addClass('error').fadeIn();
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $spinner.removeClass('is-active');
                }
            });
        },

        /**
         * Remove an element from the layout
         */
        removeElement: function(e) {
            e.preventDefault();
            
            if (!confirm(speedxBUILDER.strings.confirmDelete)) {
                return;
            }
            
            const $element = $(e.target).closest('.speedx-element');
            const elementId = $element.data('element');
            
            // Animate removal
            $element.fadeOut(300, function() {
                $(this).remove();
                
                // Enable save button
                $('#save-header-layout').prop('disabled', false);
            });
        },

        /**
         * Update available elements panel after save
         */
        updateAvailableElements: function(currentLayout) {
            const $availableList = $('.speedx-builder-panel.available .speedx-elements-list');
            const allElements = {
                'logo': { icon: 'bi-image', label: 'Logo' },
                'primary_menu': { icon: 'bi-list', label: 'Menu' },
                'search': { icon: 'bi-search', label: 'Search' },
                'dark_mode_toggle': { icon: 'bi-moon', label: 'Dark Mode' },
                'cart': { icon: 'bi-cart', label: 'Cart' },
                'social': { icon: 'bi-share', label: 'Social' },
                'cta_button': { icon: 'bi-hand-index-thumb', label: 'CTA' }
            };
            
            $availableList.empty();
            
            $.each(allElements, function(key, data) {
                if (!currentLayout.includes(key)) {
                    const $el = $('<div class="speedx-element" data-element="' + key + '">' +
                        '<i class="bi ' + data.icon + '"></i>' +
                        '<span>' + data.label + '</span>' +
                        '</div>');
                    $availableList.append($el);
                }
            });
        },

        /**
         * Handle keyboard navigation
         */
        handleKeyboard: function(e) {
            const $current = $(e.target).closest('.speedx-element');
            
            switch(e.key) {
                case 'Delete':
                case 'Backspace':
                    if ($(e.target).hasClass('remove-element')) {
                        return;
                    }
                    e.preventDefault();
                    $current.find('.remove-element').trigger('click');
                    break;
                    
                case 'Enter':
                case ' ':
                    e.preventDefault();
                    $current.trigger('click');
                    break;
            }
        }
    };

    // Initialize when DOM is ready
    $(document).ready(function() {
        if ($('.speedx-builder-container').length) {
            SpeedXBuilder.init();
        }
    });

})(jQuery);
