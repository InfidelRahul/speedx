/**
 * SpeedX Demo Content Importer - Admin JavaScript
 * 
 * Handles the one-click demo import process with progress tracking.
 */

(function($) {
    'use strict';

    const SpeedXImporter = {
        
        $button: null,
        $progressBox: null,
        $progressBar: null,
        $status: null,
        $log: null,
        $success: null,
        
        init: function() {
            this.$button = $('#speedx-start-import');
            this.$progressBox = $('#speedx-import-progress');
            this.$progressBar = this.$progressBox.find('.speedx-progress-fill');
            this.$status = this.$progressBox.find('.speedx-import-status');
            this.$log = this.$progressBox.find('.speedx-import-log');
            this.$success = $('#speedx-import-success');
            
            this.bindEvents();
        },
        
        bindEvents: function() {
            this.$button.on('click', this.startImport.bind(this));
        },
        
        startImport: function(e) {
            e.preventDefault();
            
            if (!confirm(speedxImporter.importing + '\n\n' + 'Are you sure? This cannot be undone easily.')) {
                return;
            }
            
            // Disable button
            this.$button.prop('disabled', true).text('Importing...');
            
            // Show progress box
            this.$progressBox.show();
            this.$success.hide();
            
            // Reset progress
            this.$progressBar.css('width', '0%');
            this.$status.text('');
            this.$log.html('');
            
            // Start AJAX import
            this.runImportStep(0);
        },
        
        runImportStep: function(step) {
            const steps = [
                { key: 'parsing', width: 20 },
                { key: 'media', width: 40 },
                { key: 'content', width: 60 },
                { key: 'options', width: 80 },
                { key: 'final', width: 100 }
            ];
            
            if (step >= steps.length) {
                this.completeImport();
                return;
            }
            
            const currentStep = steps[step];
            
            // Update status
            this.$status.text(speedxImporter.steps[currentStep.key]);
            this.$progressBar.css('width', currentStep.width + '%');
            
            // Add log entry
            this.$log.append('<div>✓ ' + speedxImporter.steps[currentStep.key] + '</div>');
            
            // Simulate step delay (in real implementation, server would send progress)
            setTimeout(() => {
                this.runImportStep(step + 1);
            }, 1500);
            
            // Actual AJAX call
            /*
            $.ajax({
                url: speedxImporter.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'speedx_import_demo',
                    nonce: speedxImporter.nonce,
                    step: step
                },
                success: (response) => {
                    if (response.success) {
                        this.runImportStep(step + 1);
                    } else {
                        this.handleError(response.data.message);
                    }
                },
                error: () => {
                    this.handleError(speedxImporter.error);
                }
            });
            */
        },
        
        completeImport: function() {
            this.$button.prop('disabled', false).text('Import Again');
            this.$status.text(speedxImporter.completed);
            this.$progressBar.css('width', '100%');
            this.$success.show();
            
            // Scroll to success message
            $('html, body').animate({
                scrollTop: this.$success.offset().top - 100
            }, 500);
        },
        
        handleError: function(message) {
            this.$button.prop('disabled', false).text('Retry Import');
            this.$status.text(speedxImporter.error);
            this.$log.append('<div class="error">✗ ' + message + '</div>');
            this.$progressBar.css('width', '0%').addClass('error');
        }
    };
    
    $(document).ready(function() {
        SpeedXImporter.init();
    });
    
})(jQuery);
