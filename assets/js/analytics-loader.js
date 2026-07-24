/**
 * Analytics Loader Script
 * 
 * Handles asynchronous loading of analytics scripts after user consent.
 */

(function() {
    'use strict';

    const SpeedXAnalytics = {
        config: window.speedxAnalytics || {},
        
        init: function() {
            this.bindEvents();
            this.checkConsent();
        },

        bindEvents: function() {
            // Consent banner buttons
            document.addEventListener('click', (e) => {
                if (e.target.id === 'speedx-consent-accept') {
                    this.saveConsent(true);
                } else if (e.target.id === 'speedx-consent-decline') {
                    this.saveConsent(false);
                }
            });
        },

        checkConsent: function() {
            const consentCookie = this.getCookie('speedx_consent');
            
            if (consentCookie === '1') {
                this.loadAnalytics();
            } else if (consentCookie === '0') {
                console.log('Analytics declined by user');
            }
            // If no cookie, wait for user action via banner
        },

        saveConsent: function(consent) {
            const formData = new FormData();
            formData.append('action', 'speedx_save_consent');
            formData.append('consent', consent.toString());
            formData.append('nonce', window.speedxConsent?.nonce || '');

            fetch(window.speedxConsent?.ajax_url || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('speedx-consent-banner').style.display = 'none';
                    if (consent) {
                        this.loadAnalytics();
                    }
                }
            })
            .catch(error => console.error('Error saving consent:', error));
        },

        loadAnalytics: function() {
            // Load Google Analytics if configured
            if (this.config.ga_id && typeof gtag === 'function') {
                gtag('consent', 'update', {
                    'ad_storage': 'granted',
                    'analytics_storage': 'granted'
                });
                gtag('event', 'page_view', {
                    send_page_view: true
                });
            }

            // Load Facebook Pixel if configured
            if (typeof fbq === 'function') {
                fbq('consent', 'grant');
            }

            console.log('Analytics loaded with consent');
        },

        getCookie: function(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
            return null;
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => SpeedXAnalytics.init());
    } else {
        SpeedXAnalytics.init();
    }
})();
