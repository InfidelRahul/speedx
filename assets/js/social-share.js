/**
 * Social Share Functionality
 *
 * Handles share popup windows, Web Share API, and copy-to-clipboard.
 */

(function() {
    'use strict';

    const shareButtons = document.querySelectorAll('.speedx-share-btn');
    const shareData = window.speedxShare || {};

    /**
     * Open share popup centered on screen.
     *
     * @param {string} url Share URL.
     * @param {number} width Popup width.
     * @param {number} height Popup height.
     */
    function openPopup(url, width, height) {
        const left = (screen.width / 2) - (width / 2);
        const top = (screen.height / 2) - (height / 2);
        
        window.open(
            url,
            'share',
            `width=${width},height=${height},left=${left},top=${top},toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes`
        );
    }

    /**
     * Handle share button click.
     *
     * @param {Event} event Click event.
     */
    function handleShareClick(event) {
        const button = event.currentTarget;
        const network = button.dataset.network;
        const url = button.closest('.speedx-share-buttons').dataset.url || shareData.url;
        const title = button.closest('.speedx-share-buttons').dataset.title || shareData.title;

        // Check for Web Share API support (mobile devices)
        if (navigator.share && /Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) {
            event.preventDefault();
            
            navigator.share({
                title: title,
                text: title,
                url: url,
            })
            .then(() => {
                console.log('Shared successfully');
            })
            .catch((error) => {
                console.log('Error sharing:', error);
                // Fallback to popup
                openPopup(button.href, 600, 400);
            });
            return;
        }

        // Default: open popup for desktop
        if (network === 'whatsapp' && /Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) {
            // WhatsApp mobile opens in app
            return;
        }

        openPopup(button.href, 600, 400);
    }

    /**
     * Copy URL to clipboard.
     *
     * @param {string} text Text to copy.
     */
    async function copyToClipboard(text) {
        try {
            await navigator.clipboard.writeText(text);
            
            // Show success feedback
            const toast = document.createElement('div');
            toast.className = 'speedx-copy-toast';
            toast.textContent = 'Link copied!';
            toast.style.cssText = `
                position: fixed;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: #10b981;
                color: white;
                padding: 0.75rem 1.5rem;
                border-radius: 4px;
                z-index: 9999;
                animation: fadeInOut 2s ease;
            `;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 2000);
        } catch (err) {
            console.error('Failed to copy:', err);
        }
    }

    /**
     * Add copy-to-clipboard functionality to buttons with data-copy attribute.
     */
    function initCopyFunctionality() {
        const copyButtons = document.querySelectorAll('[data-copy="url"]');
        
        copyButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                const url = button.dataset.href || window.location.href;
                copyToClipboard(url);
            });
        });
    }

    /**
     * Initialize share buttons.
     */
    function init() {
        shareButtons.forEach(button => {
            button.addEventListener('click', handleShareClick);
        });

        initCopyFunctionality();
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

/* Add CSS animation for toast */
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInOut {
        0% { opacity: 0; transform: translateX(-50%) translateY(10px); }
        20% { opacity: 1; transform: translateX(-50%) translateY(0); }
        80% { opacity: 1; transform: translateX(-50%) translateY(0); }
        100% { opacity: 0; transform: translateX(-50%) translateY(-10px); }
    }
`;
document.head.appendChild(style);
