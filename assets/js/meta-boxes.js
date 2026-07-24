(function($) {
    'use strict';

    $(document).ready(function() {
        // Handle conditional logic in meta boxes
        var $layoutSelect = $('#speedx_layout');
        var $sidebarRow = $layoutSelect.closest('tr').next();

        function toggleSidebarOption() {
            var layout = $layoutSelect.val();
            if (layout === 'full-width') {
                $sidebarRow.hide();
            } else {
                $sidebarRow.show();
            }
        }

        // Initial check
        toggleSidebarOption();

        // On change
        $layoutSelect.on('change', toggleSidebarOption);

        // Auto-resize textarea for custom CSS
        var $cssTextarea = $('#speedx_custom_css');
        if ($cssTextarea.length) {
            $cssTextarea.on('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }
    });

})(jQuery);
