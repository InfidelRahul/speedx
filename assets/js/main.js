/**
 * SpeedX Theme - Main JavaScript
 * 
 * Core functionality for the SpeedX Neomorphic WordPress Theme.
 * Uses jQuery 4.x
 * 
 * @package SpeedX
 * @since 1.0.0
 */

(function($) {
    'use strict';

    /**
     * SpeedX Main Object
     */
    const SpeedX = {
        
        /**
         * Initialize all modules
         */
        init: function() {
            this.darkMode.init();
            this.mobileMenu.init();
            this.smoothScroll.init();
            this.searchModal.init();
            this.ajaxComments.init();
            this.frontendEdit.init();
            this.builderPreview.init();
            console.log('SpeedX Theme Loaded');
        },

        /**
         * Dark Mode Toggle
         */
        darkMode: {
            init: function() {
                const toggle = $('[data-dark-mode-toggle]');
                const html = $('html');
                
                // Check localStorage for saved preference
                const savedTheme = localStorage.getItem('speedx-theme');
                if (savedTheme === 'dark') {
                    html.attr('data-theme', 'dark');
                    toggle.addClass('active');
                }

                // Toggle click handler
                toggle.on('click', function(e) {
                    e.preventDefault();
                    const currentTheme = html.attr('data-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    
                    html.attr('data-theme', newTheme);
                    localStorage.setItem('speedx-theme', newTheme);
                    $(this).toggleClass('active');
                    
                    // Dispatch custom event for other components
                    $(document).trigger('speedx:theme-changed', [newTheme]);
                });
            }
        },

        /**
         * Mobile Menu Toggle
         */
        mobileMenu: {
            init: function() {
                const menuToggle = $('[data-mobile-menu-toggle]');
                const menuContainer = $('[data-mobile-menu]');
                const body = $('body');
                
                menuToggle.on('click', function(e) {
                    e.preventDefault();
                    menuContainer.toggleClass('open');
                    body.toggleClass('mobile-menu-open');
                    $(this).toggleClass('active');
                });

                // Close on escape key
                $(document).on('keydown', function(e) {
                    if (e.key === 'Escape' && menuContainer.hasClass('open')) {
                        menuContainer.removeClass('open');
                        body.removeClass('mobile-menu-open');
                        menuToggle.removeClass('active');
                    }
                });

                // Close on outside click
                $(document).on('click', function(e) {
                    if (!$(e.target).closest(menuContainer).length && 
                        !$(e.target).closest(menuToggle).length) {
                        menuContainer.removeClass('open');
                        body.removeClass('mobile-menu-open');
                        menuToggle.removeClass('active');
                    }
                });
            }
        },

        /**
         * Smooth Scroll for Anchor Links
         */
        smoothScroll: {
            init: function() {
                $('a[href^="#"]').not('[href="#"]').not('[data-no-smooth]').on('click', function(e) {
                    const targetId = $(this).attr('href');
                    const target = $(targetId);
                    
                    if (target.length) {
                        e.preventDefault();
                        $('html, body').animate({
                            scrollTop: target.offset().top - 100
                        }, 800);
                    }
                });
            }
        },

        /**
         * Search Modal
         */
        searchModal: {
            init: function() {
                const searchToggle = $('[data-search-toggle]');
                const searchModal = $('[data-search-modal]');
                const searchClose = $('[data-search-close]');
                const searchInput = $('[data-search-input]');

                searchToggle.on('click', function(e) {
                    e.preventDefault();
                    searchModal.addClass('open');
                    setTimeout(() => searchInput.focus(), 300);
                });

                searchClose.on('click', function(e) {
                    e.preventDefault();
                    searchModal.removeClass('open');
                });

                // Close on escape
                $(document).on('keydown', function(e) {
                    if (e.key === 'Escape' && searchModal.hasClass('open')) {
                        searchModal.removeClass('open');
                    }
                });
            }
        },

        /**
         * AJAX Comments (Basic Structure)
         */
        ajaxComments: {
            init: function() {
                const commentForm = $('#commentform');
                
                if (commentForm.length) {
                    commentForm.on('submit', function(e) {
                        // Basic validation
                        const submitBtn = $(this).find('input[type="submit"]');
                        submitBtn.prop('disabled', true).addClass('loading');
                        
                        // Default submit (can be enhanced with full AJAX later)
                        // This is a placeholder for the full AJAX implementation
                    });
                }
            }
        },

        /**
         * Frontend Edit Mode (Placeholder)
         */
        frontendEdit: {
            init: function() {
                // Check if user has edit capabilities
                if ($('body').hasClass('logged-in')) {
                    // Add edit buttons to editable elements
                    $('.sx-card, .sx-neo-flat').each(function() {
                        const editBtn = $('<button class="sx-edit-btn" title="Edit"><i class="bi-pencil"></i></button>');
                        $(this).append(editBtn);
                    });

                    // Edit button click handler
                    $(document).on('click', '.sx-edit-btn', function(e) {
                        e.preventDefault();
                        console.log('Frontend edit triggered');
                        // Trigger frontend edit mode via Redux/API
                    });
                }
            }
        },

        /**
         * Builder Preview Mode (Admin Only)
         */
        builderPreview: {
            init: function() {
                // Only in admin or preview mode
                if ($('body').hasClass('admin-bar') || window.location.search.includes('preview=true')) {
                    console.log('Builder preview mode active');
                    // Add live preview hooks here
                }
            }
        }
    };

    // Initialize when DOM is ready
    $(document).ready(function() {
        SpeedX.init();
    });

    // Expose to global scope for external access
    window.SpeedX = SpeedX;

})(jQuery);
