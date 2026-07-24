/**
 * SpeedX Authentication Forms JavaScript
 *
 * Handles AJAX login, registration, and profile editing.
 */

(function($) {
    'use strict';

    const SpeedXAuth = {
        
        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            // Login Form
            $('#speedx-login-form').on('submit', (e) => this.handleLogin(e));
            
            // Register Form
            $('#speedx-register-form').on('submit', (e) => this.handleRegister(e));
            
            // Profile Form
            $('#speedx-profile-form').on('submit', (e) => this.handleProfileUpdate(e));
            
            // Password Form
            $('#speedx-password-form').on('submit', (e) => this.handlePasswordChange(e));
            
            // Password strength meter (if available)
            if (typeof wp !== 'undefined' && wp.passwordStrengthMeter) {
                $('#speedx-reg-password').on('keyup', () => {
                    const password = $('#speedx-reg-password').val();
                    const strength = wp.passwordStrengthMeter.strength(password, [], '', '');
                    this.updatePasswordStrength(strength);
                });
            }
        },

        handleLogin: function(e) {
            e.preventDefault();
            
            const form = $(e.target);
            const submitBtn = form.find('button[type="submit"]');
            const messageDiv = form.find('.form-messages');
            
            // Disable button and show loading
            submitBtn.prop('disabled', true).text(speedxAuthData.loadingText || 'Logging in...');
            messageDiv.removeClass('success error').hide();

            const formData = {
                action: 'speedx_process_login',
                security: form.find('#speedx_login_nonce').val(),
                log: form.find('#speedx-username').val(),
                pwd: form.find('#speedx-password').val(),
                rememberme: form.find('#speedx-rememberme').is(':checked') ? 1 : 0,
                redirect_to: form.find('input[name="redirect_to"]').val()
            };

            $.ajax({
                url: speedxAuthData.ajaxUrl,
                type: 'POST',
                data: formData,
                success: (response) => {
                    if (response.success) {
                        messageDiv.addClass('success').text(response.data.message).fadeIn();
                        setTimeout(() => {
                            window.location.href = response.data.redirect;
                        }, 1000);
                    } else {
                        messageDiv.addClass('error').text(response.data.message).fadeIn();
                        submitBtn.prop('disabled', false).text(speedxAuthData.loginText || 'Login');
                    }
                },
                error: () => {
                    messageDiv.addClass('error').text(speedxAuthData.errorText || 'An error occurred. Please try again.').fadeIn();
                    submitBtn.prop('disabled', false).text(speedxAuthData.loginText || 'Login');
                }
            });
        },

        handleRegister: function(e) {
            e.preventDefault();
            
            const form = $(e.target);
            const submitBtn = form.find('button[type="submit"]');
            const messageDiv = form.find('.form-messages');
            
            // Validate passwords match
            const pass1 = form.find('#speedx-reg-password').val();
            const pass2 = form.find('#speedx-reg-password-confirm').val();
            
            if (pass1 !== pass2) {
                messageDiv.addClass('error').text(speedxAuthData.passwordMismatchText || 'Passwords do not match.').fadeIn();
                return;
            }

            submitBtn.prop('disabled', true).text(speedxAuthData.registeringText || 'Registering...');
            messageDiv.removeClass('success error').hide();

            const formData = {
                action: 'speedx_process_register',
                security: form.find('#speedx_register_nonce').val(),
                user_login: form.find('#speedx-reg-username').val(),
                user_email: form.find('#speedx-reg-email').val(),
                user_pass: pass1,
                user_pass_confirm: pass2,
                terms: form.find('#speedx-reg-terms').is(':checked') ? 1 : 0
            };

            $.ajax({
                url: speedxAuthData.ajaxUrl,
                type: 'POST',
                data: formData,
                success: (response) => {
                    if (response.success) {
                        messageDiv.addClass('success').text(response.data.message).fadeIn();
                        setTimeout(() => {
                            window.location.href = response.data.redirect;
                        }, 2000);
                    } else {
                        messageDiv.addClass('error').text(response.data.message).fadeIn();
                        submitBtn.prop('disabled', false).text(speedxAuthData.registerText || 'Register');
                    }
                },
                error: () => {
                    messageDiv.addClass('error').text(speedxAuthData.errorText || 'An error occurred. Please try again.').fadeIn();
                    submitBtn.prop('disabled', false).text(speedxAuthData.registerText || 'Register');
                }
            });
        },

        handleProfileUpdate: function(e) {
            e.preventDefault();
            
            const form = $(e.target);
            const submitBtn = form.find('button[type="submit"]');
            const messageDiv = form.find('.form-messages');
            
            submitBtn.prop('disabled', true).text(speedxAuthData.updatingText || 'Updating...');
            messageDiv.removeClass('success error').hide();

            const formData = {
                action: 'speedx_update_profile',
                security: form.find('#speedx_profile_nonce').val(),
                first_name: form.find('#speedx-first-name').val(),
                last_name: form.find('#speedx-last-name').val(),
                display_name: form.find('#speedx-display-name').val(),
                user_email: form.find('#speedx-user-email').val(),
                description: form.find('#speedx-description').val()
            };

            $.ajax({
                url: speedxAuthData.ajaxUrl,
                type: 'POST',
                data: formData,
                success: (response) => {
                    if (response.success) {
                        messageDiv.addClass('success').text(response.data.message).fadeIn();
                        setTimeout(() => {
                            messageDiv.fadeOut();
                        }, 3000);
                    } else {
                        messageDiv.addClass('error').text(response.data.message).fadeIn();
                    }
                    submitBtn.prop('disabled', false).text(speedxAuthData.updateProfileText || 'Update Profile');
                },
                error: () => {
                    messageDiv.addClass('error').text(speedxAuthData.errorText || 'An error occurred. Please try again.').fadeIn();
                    submitBtn.prop('disabled', false).text(speedxAuthData.updateProfileText || 'Update Profile');
                }
            });
        },

        handlePasswordChange: function(e) {
            e.preventDefault();
            
            const form = $(e.target);
            const submitBtn = form.find('button[type="submit"]');
            const messageDiv = form.find('.form-messages');
            
            submitBtn.prop('disabled', true).text(speedxAuthData.changingText || 'Changing...');
            messageDiv.removeClass('success error').hide();

            const formData = {
                action: 'speedx_change_password',
                security: form.find('#speedx_password_nonce').val(),
                current_password: form.find('#speedx-current-password').val(),
                new_password: form.find('#speedx-new-password').val(),
                confirm_password: form.find('#speedx-confirm-password').val()
            };

            $.ajax({
                url: speedxAuthData.ajaxUrl,
                type: 'POST',
                data: formData,
                success: (response) => {
                    if (response.success) {
                        messageDiv.addClass('success').text(response.data.message).fadeIn();
                        form[0].reset();
                        setTimeout(() => {
                            messageDiv.fadeOut();
                        }, 3000);
                    } else {
                        messageDiv.addClass('error').text(response.data.message).fadeIn();
                    }
                    submitBtn.prop('disabled', false).text(speedxAuthData.changePasswordText || 'Change Password');
                },
                error: () => {
                    messageDiv.addClass('error').text(speedxAuthData.errorText || 'An error occurred. Please try again.').fadeIn();
                    submitBtn.prop('disabled', false).text(speedxAuthData.changePasswordText || 'Change Password');
                }
            });
        },

        updatePasswordStrength: function(strength) {
            const meter = $('.password-strength-meter');
            const labels = ['bad', 'weak', 'medium', 'strong', 'short'];
            const colors = ['#f87171', '#fbbf24', '#fbbf24', '#34d399', '#9ca3af'];
            
            meter.css({
                height: '4px',
                width: strength >= 0 ? '100%' : '0%',
                backgroundColor: colors[strength] || '#ccc',
                marginTop: '0.5rem',
                borderRadius: '2px'
            });
        }
    };

    // Initialize when DOM is ready
    $(document).ready(() => {
        SpeedXAuth.init();
    });

})(jQuery);
