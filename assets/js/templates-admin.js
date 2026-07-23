/**
 * SpeedX Templates Admin JavaScript
 * 
 * Handles template browsing, preview, and import functionality
 */

(function($) {
    'use strict';

    const SpeedXTemplates = {
        currentTemplate: null,
        
        init: function() {
            this.cacheElements();
            this.bindEvents();
            this.loadTemplates();
        },

        cacheElements: function() {
            this.$grid = $('#speedx-templates-grid');
            this.$filters = $('.speedx-templates-filters .button');
            this.$modal = $('#speedx-template-modal');
            this.$modalIframe = this.$modal.find('iframe');
            this.$modalClose = this.$modal.find('.speedx-modal-close');
            this.$importBtn = this.$modal.find('.button-import');
            this.$progress = $('#speedx-import-progress');
            this.$progressFill = this.$progress.find('.progress-fill');
            this.$importStatus = this.$progress.find('.import-status');
        },

        bindEvents: function() {
            // Filter buttons
            this.$filters.on('click', (e) => {
                e.preventDefault();
                const category = $(e.currentTarget).data('category');
                this.filterTemplates(category);
            });

            // Template card click (delegate)
            this.$grid.on('click', '.speedx-template-card', (e) => {
                if (!$(e.target).closest('.button').length) {
                    const templateId = $(e.currentTarget).data('id');
                    this.openPreview(templateId);
                }
            });

            // Modal close
            this.$modalClose.on('click', () => this.closeModal());
            this.$modal.find('.speedx-modal-overlay').on('click', () => this.closeModal());

            // Import button
            this.$importBtn.on('click', () => this.importTemplate());

            // Escape key closes modal
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape' && this.$modal.is(':visible')) {
                    this.closeModal();
                }
            });
        },

        loadTemplates: function() {
            $.ajax({
                url: speedxTemplates.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'speedx_fetch_templates',
                    nonce: speedxTemplates.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.renderTemplates(response.data);
                    } else {
                        this.showError(response.data?.message || 'Failed to load templates');
                    }
                },
                error: () => {
                    this.showError('Network error. Please try again.');
                }
            });
        },

        renderTemplates: function(templates) {
            if (!templates || templates.length === 0) {
                this.$grid.html('<p class="no-templates">No templates available.</p>');
                return;
            }

            let html = '';
            templates.forEach(template => {
                html += `
                    <div class="speedx-template-card" data-id="${template.id}" data-category="${template.category}">
                        <div class="speedx-template-thumbnail">
                            <img src="${template.screenshot_url}" alt="${template.name}" loading="lazy">
                            <div class="speedx-template-overlay">
                                <button class="button button-primary btn-preview">${speedxTemplates.strings.preview}</button>
                                <button class="button btn-import-direct">${speedxTemplates.strings.import}</button>
                            </div>
                        </div>
                        <div class="speedx-template-info">
                            <h3 class="speedx-template-title">${template.name}</h3>
                            <span class="speedx-template-category">${template.category}</span>
                            <p class="speedx-template-description">${template.description}</p>
                        </div>
                    </div>
                `;
            });

            this.$grid.html(html);
        },

        filterTemplates: function(category) {
            this.$filters.removeClass('active');
            $(`.speedx-templates-filters .button[data-category="${category}"]`).addClass('active');

            const $cards = this.$grid.find('.speedx-template-card');
            
            if (category === 'all') {
                $cards.fadeIn(300);
            } else {
                $cards.each(function() {
                    const cardCategory = $(this).data('category');
                    if (cardCategory === category) {
                        $(this).fadeIn(300);
                    } else {
                        $(this).fadeOut(300);
                    }
                });
            }
        },

        openPreview: function(templateId) {
            const template = this.getTemplateById(templateId);
            if (!template) return;

            this.currentTemplate = template;
            this.$modalIframe.attr('src', template.preview_url);
            this.$modal.fadeIn(300);
            $('body').css('overflow', 'hidden');
        },

        closeModal: function() {
            this.$modal.fadeOut(300);
            this.$modalIframe.attr('src', '');
            this.currentTemplate = null;
            $('body').css('overflow', '');
        },

        importTemplate: function() {
            if (!this.currentTemplate) return;

            if (!confirm(speedxTemplates.strings.confirmImport)) {
                return;
            }

            this.closeModal();
            this.showProgress();

            $.ajax({
                url: speedxTemplates.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'speedx_import_template',
                    nonce: speedxTemplates.nonce,
                    template_id: this.currentTemplate.id
                },
                xhr: () => {
                    const xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', (e) => {
                        if (e.lengthComputable) {
                            const percent = (e.loaded / e.total) * 100;
                            this.updateProgress(percent);
                        }
                    });
                    return xhr;
                },
                success: (response) => {
                    this.updateProgress(100);
                    if (response.success) {
                        this.$importStatus
                            .removeClass('error')
                            .addClass('success')
                            .text(speedxTemplates.strings.completed);
                        
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        this.$importStatus
                            .removeClass('success')
                            .addClass('error')
                            .text(response.data?.message || speedxTemplates.strings.error);
                    }
                },
                error: () => {
                    this.$importStatus
                        .removeClass('success')
                        .addClass('error')
                        .text(speedxTemplates.strings.error);
                }
            });
        },

        showProgress: function() {
            this.$progress.fadeIn(300);
            this.updateProgress(0);
            this.$importStatus.text(speedxTemplates.strings.importing);
        },

        updateProgress: function(percent) {
            this.$progressFill.css('width', percent + '%');
        },

        getTemplateById: function(id) {
            // In a real scenario, we'd fetch from stored data
            // For now, this is a placeholder
            return null;
        },

        showError: function(message) {
            this.$grid.html(`
                <div class="notice notice-error">
                    <p>${message}</p>
                </div>
            `);
        }
    };

    $(document).ready(() => {
        SpeedXTemplates.init();
    });

})(jQuery);
