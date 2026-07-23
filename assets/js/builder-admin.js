/**
 * Builder Admin JavaScript
 * 
 * @package SpeedX
 * @since 1.0.0
 */

(function($) {
    'use strict';
    
    const SpeedXBuilder = {
        
        init: function() {
            this.cacheElements();
            this.bindEvents();
            this.initSortable();
            this.loadExistingLayout();
        },
        
        cacheElements: function() {
            this.$container = $('.speedx-builder-container');
            this.$canvas = $('.speedx-builder-canvas');
            this.$saveBtn = $('.speedx-builder-save-btn');
            this.$elementsList = $('.speedx-elements-list');
        },
        
        bindEvents: function() {
            this.$saveBtn.on('click', $.proxy(this.saveLayout, this));
            this.$canvas.on('click', '.speedx-add-row-btn', $.proxy(this.addRow, this));
            this.$canvas.on('click', '.speedx-add-column-btn', $.proxy(this.addColumn, this));
            this.$canvas.on('click', '.speedx-element-action-btn.delete', $.proxy(this.removeElement, this));
            this.$canvas.on('click', '.speedx-row-action-btn.delete', $.proxy(this.removeRow, this));
        },
        
        initSortable: function() {
            // Sortable elements list to canvas
            this.$elementsList.sortable({
                connectWith: '.speedx-column-inner',
                helper: 'clone',
                placeholder: 'ui-sortable-placeholder',
                revert: true,
                opacity: 0.7,
            });
            
            // Sortable columns within rows
            this.$canvas.on('sortcreate', '.speedx-row-inner', function() {
                $(this).sortable({
                    placeholder: 'ui-sortable-placeholder',
                    tolerance: 'pointer',
                });
            });
            
            // Sortable rows within sections
            $('.speedx-builder-section .speedx-rows-container').sortable({
                placeholder: 'ui-sortable-placeholder',
                handle: '.speedx-row-header',
            });
        },
        
        loadExistingLayout: function() {
            const postId = speedxBuilder.postId || null;
            
            if (!postId) {
                return;
            }
            
            $.ajax({
                url: speedxBuilder.apiUrl + '/' + postId,
                method: 'GET',
                headers: {
                    'X-WP-Nonce': speedxBuilder.nonce
                },
                success: $.proxy(function(response) {
                    if (response && response.meta) {
                        this.renderLayout(response.meta);
                    }
                }, this),
                error: function(xhr) {
                    console.log('No existing layout found or error loading');
                }
            });
        },
        
        renderLayout: function(layoutData) {
            // Render layout from saved data
            $.each(layoutData, $.proxy(function(location, rows) {
                const $section = $('.speedx-builder-section[data-location="' + location + '"]');
                const $rowsContainer = $section.find('.speedx-rows-container');
                
                $.each(rows, $.proxy(function(index, row) {
                    this.appendRow(row, $rowsContainer);
                }, this));
            }, this));
        },
        
        addRow: function(e) {
            e.preventDefault();
            
            const $btn = $(e.currentTarget);
            const $section = $btn.closest('.speedx-builder-section');
            const $rowsContainer = $section.find('.speedx-rows-container');
            
            const rowId = 'row-' + Date.now();
            const rowHtml = this.getRowTemplate(rowId);
            
            $rowsContainer.append(rowHtml);
        },
        
        addColumn: function(e) {
            e.preventDefault();
            
            const $btn = $(e.currentTarget);
            const $rowInner = $btn.closest('.speedx-row-inner');
            
            const colWidth = 6; // Default width
            const colHtml = this.getColumnTemplate(colWidth);
            
            $rowInner.append(colHtml);
            this.updateColumnClasses($rowInner);
        },
        
        removeElement: function(e) {
            e.preventDefault();
            
            if (confirm(speedxBuilder.strings.removeElement)) {
                $(e.currentTarget).closest('.speedx-element-wrapper').remove();
            }
        },
        
        removeRow: function(e) {
            e.preventDefault();
            
            if (confirm('Are you sure you want to remove this row?')) {
                $(e.currentTarget).closest('.speedx-row').remove();
            }
        },
        
        saveLayout: function(e) {
            e.preventDefault();
            
            const postId = speedxBuilder.postId;
            
            if (!postId) {
                alert('Error: No post ID found');
                return;
            }
            
            const layoutData = this.collectLayoutData();
            
            this.$saveBtn.addClass('saving').text(speedxBuilder.strings.saving);
            
            $.ajax({
                url: speedxBuilder.apiUrl + '/' + postId,
                method: 'POST',
                headers: {
                    'X-WP-Nonce': speedxBuilder.nonce,
                    'Content-Type': 'application/json'
                },
                data: JSON.stringify({ data: layoutData }),
                success: $.proxy(function(response) {
                    this.$saveBtn.removeClass('saving').text(speedxBuilder.strings.saved);
                    
                    setTimeout($.proxy(function() {
                        this.$saveBtn.text(speedxBuilder.strings.saveLayout);
                    }, this), 2000);
                }, this),
                error: $.proxy(function(xhr) {
                    this.$saveBtn.removeClass('saving').text(speedxBuilder.strings.error);
                    alert(speedxBuilder.strings.error);
                }, this)
            });
        },
        
        collectLayoutData: function() {
            const layoutData = {};
            
            $('.speedx-builder-section').each(function() {
                const location = $(this).data('location');
                const rows = [];
                
                $(this).find('.speedx-row').each(function() {
                    const $row = $(this);
                    const rowId = $row.data('row-id');
                    const columns = [];
                    
                    $row.find('.speedx-col').each(function() {
                        const $col = $(this);
                        const width = parseInt($col.attr('class').match(/speedx-col-(\d+)/)[1]);
                        const elements = [];
                        
                        $col.find('.speedx-element-wrapper').each(function() {
                            const $el = $(this);
                            const type = $el.data('element-type');
                            const id = $el.data('element-id');
                            
                            elements.push({
                                id: id,
                                type: type,
                                settings: {}
                            });
                        });
                        
                        columns.push({
                            width: width,
                            elements: elements
                        });
                    });
                    
                    rows.push({
                        id: rowId,
                        columns: columns,
                        settings: {}
                    });
                });
                
                if (rows.length > 0) {
                    layoutData[location] = rows;
                }
            });
            
            return layoutData;
        },
        
        getRowTemplate: function(rowId) {
            return `
                <div class="speedx-row" data-row-id="${rowId}">
                    <div class="speedx-row-header">
                        <span class="speedx-row-title">Row</span>
                        <button class="speedx-row-action-btn delete">&times;</button>
                    </div>
                    <div class="speedx-row-inner ui-sortable">
                        <div class="speedx-col speedx-col-6">
                            <div class="speedx-column-inner ui-sortable"></div>
                        </div>
                        <div class="speedx-col speedx-col-6">
                            <div class="speedx-column-inner ui-sortable"></div>
                        </div>
                        <button class="speedx-add-column-btn">${speedxBuilder.strings.addColumn}</button>
                    </div>
                </div>
            `;
        },
        
        getColumnTemplate: function(width) {
            return `
                <div class="speedx-col speedx-col-${width}">
                    <div class="speedx-column-inner ui-sortable"></div>
                </div>
            `;
        },
        
        updateColumnClasses: function($rowInner) {
            const $cols = $rowInner.find('.speedx-col');
            const totalCols = $cols.length;
            const newWidth = Math.floor(12 / totalCols);
            
            $cols.removeClass(function(index, className) {
                return (className.match(/speedx-col-\d+/g) || []).join(' ');
            }).addClass('speedx-col-' + newWidth);
        }
    };
    
    $(document).ready(function() {
        SpeedXBuilder.init();
    });
    
})(jQuery);
