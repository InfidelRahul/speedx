/**
 * ACF Frontend JavaScript
 *
 * Handles interactive elements for ACF blocks.
 *
 * @package SpeedX
 * @since 1.0.0
 */

(function($) {
    'use strict';

    /**
     * Initialize ACF blocks functionality.
     */
    function initACFBlocks() {
        initHeroParallax();
        initFeatureAnimations();
        initTeamSocialToggle();
    }

    /**
     * Hero Block Parallax Effect.
     */
    function initHeroParallax() {
        var $hero = $('.speedx-hero');
        if ($hero.length === 0) return;

        $(window).on('scroll', function() {
            var scrolled = $(window).scrollTop();
            $hero.css('background-position-y', (scrolled * 0.5) + 'px');
        });
    }

    /**
     * Feature Cards Fade-in Animation.
     */
    function initFeatureAnimations() {
        var $features = $('.speedx-feature-card');
        if ($features.length === 0) return;

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        $features.each(function() {
            this.style.opacity = '0';
            this.style.transform = 'translateY(20px)';
            this.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(this);
        });
    }

    /**
     * Team Social Links Toggle (Mobile).
     */
    function initTeamSocialToggle() {
        var $teamCards = $('.speedx-team-card');
        
        $teamCards.on('click', function() {
            if ($(window).width() < 768) {
                var $social = $(this).find('.speedx-team-card__social');
                $social.slideToggle(300);
            }
        });
    }

    // Initialize on document ready.
    $(document).ready(initACFBlocks);

    // Re-initialize on Gutenberg editor updates (if applicable).
    if (wp && wp.hooks) {
        wp.hooks.addFilter('renderedBlock', 'speedx/acffrontend', function(el, blockType) {
            if (blockType.name.indexOf('speedx-') === 0) {
                setTimeout(initACFBlocks, 100);
            }
            return el;
        });
    }

})(jQuery);
