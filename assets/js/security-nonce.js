/**
 * Security Nonce Handler
 *
 * Handles AJAX nonce refreshals to prevent session expiration
 * during long user sessions.
 *
 * @package SpeedX
 * @since 1.0.0
 */

(function() {
    'use strict';

    // Refresh nonce every 15 minutes
    setInterval(function() {
        if (typeof wp !== 'undefined' && wp.api) {
            // Fetch fresh nonce from REST API
            fetch(wp.api.root + 'speedx/v1/refresh-nonce', {
                method: 'POST',
                headers: {
                    'X-WP-Nonce': wp.api.settings.nonce,
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.nonce) {
                    // Update global nonce if needed
                    console.log('SpeedX Security: Nonce refreshed successfully');
                }
            })
            .catch(error => {
                console.error('SpeedX Security: Nonce refresh failed', error);
            });
        }
    }, 900000); // 15 minutes

})();
