/**
 * Critical Loader - Defer heavy scripts until idle or interaction
 *
 * @package SpeedX
 * @since 1.0.0
 */

(function() {
    'use strict';

    /**
     * Load scripts when browser is idle
     */
    function loadOnIdle(scriptUrl, callback) {
        if ('requestIdleCallback' in window) {
            requestIdleCallback(function() {
                loadScript(scriptUrl, callback);
            });
        } else {
            // Fallback: load on setTimeout
            setTimeout(function() {
                loadScript(scriptUrl, callback);
            }, 500);
        }
    }

    /**
     * Dynamically load a script
     */
    function loadScript(src, callback) {
        if (document.querySelector('script[src="' + src + '"]')) {
            return; // Already loaded
        }

        var script = document.createElement('script');
        script.src = src;
        script.async = true;
        
        if (callback) {
            script.onload = callback;
        }

        document.body.appendChild(script);
    }

    /**
     * Load comments script only when user scrolls near comments section
     */
    function lazyLoadComments() {
        var commentsSection = document.getElementById('comments');
        if (!commentsSection) return;

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    loadOnIdle('/wp-includes/js/comment-reply.min.js');
                    observer.disconnect();
                }
            });
        }, { rootMargin: '200px' });

        observer.observe(commentsSection);
    }

    /**
     * Initialize lazy loading on DOM ready
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', lazyLoadComments);
    } else {
        lazyLoadComments();
    }

})();
