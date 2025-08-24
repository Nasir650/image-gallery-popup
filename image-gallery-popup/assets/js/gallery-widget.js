// Image Gallery Widget JavaScript
(function($) {
    'use strict';
    
    // Make handler function
    var ImageGalleryPopupHandler = function($scope, $) {
        var $widget = $scope.find('.image-gallery-widget');
        var widgetId = $scope.data('id');
        
        // Handle more images click
        $widget.on('click', '.more-images', function() {
            var $popup = $('#galleryPopup_' + widgetId);
            $popup.css('display', 'flex');
            $('body').css('overflow', 'hidden');
        });
        
        // Handle close button click
        $(document).on('click', '#galleryPopup_' + widgetId + ' .close-btn', function() {
            var $popup = $('#galleryPopup_' + widgetId);
            $popup.css('display', 'none');
            $('body').css('overflow', 'auto');
        });
        
        // Handle click outside popup content
        $(document).on('click', '#galleryPopup_' + widgetId, function(e) {
            if (e.target === this) {
                $(this).css('display', 'none');
                $('body').css('overflow', 'auto');
            }
        });
        
        // Handle escape key
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                var $popup = $('#galleryPopup_' + widgetId);
                if ($popup.css('display') === 'flex') {
                    $popup.css('display', 'none');
                    $('body').css('overflow', 'auto');
                }
            }
        });
    };
    
    // Make sure you run this code under Elementor
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/image-gallery-popup.default', ImageGalleryPopupHandler);
    });
    
})(jQuery);