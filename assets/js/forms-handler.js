/**
 * Forms Handler - Frontend form interaction script
 *
 * @package SpeedX
 * @since 1.0.0
 */

(function() {
    'use strict';

    // Select all forms with speedx-form class
    const forms = document.querySelectorAll('.speedx-form');

    forms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn ? submitBtn.innerHTML : '';
            const formData = new FormData(form);
            const formType = formData.get('form_type') || 'contact';

            // Add nonce
            formData.append('nonce', speedxForms.nonce);

            // UI: Loading state
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="speedx-loading-spinner"></span> ' + speedxForms.loadingText;
            }

            // Remove previous messages
            const prevMessage = form.querySelector('.form-message');
            if (prevMessage) {
                prevMessage.remove();
            }

            try {
                const response = await fetch(speedxForms.ajaxUrl, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });

                const result = await response.json();

                // Create message element
                const messageEl = document.createElement('div');
                messageEl.className = `form-message ${result.success ? 'form-success' : 'form-error'}`;
                messageEl.textContent = result.data?.message || result.message;

                // Insert message after form
                form.insertAdjacentElement('afterend', messageEl);

                // Success: Reset form and hide message after delay
                if (result.success) {
                    form.reset();
                    setTimeout(() => {
                        messageEl.remove();
                    }, 5000);
                }

            } catch (error) {
                console.error('Form submission error:', error);
                
                const messageEl = document.createElement('div');
                messageEl.className = 'form-message form-error';
                messageEl.textContent = speedxForms.errorText;
                form.insertAdjacentElement('afterend', messageEl);
            } finally {
                // UI: Restore button
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            }
        });
    });
})();
