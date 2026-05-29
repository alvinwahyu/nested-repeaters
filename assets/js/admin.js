/**
 * Admin Scripts
 */

(function($) {
    'use strict';

    // Initialize on Elementor editor load
    elementor.on('view:render', function(view) {
        var control = view.model.get('control');
        
        if (control && control.type === 'nested-repeater') {
            // Initialize nested repeater control
            if (typeof elementorNestedRepeater !== 'undefined') {
                elementorNestedRepeater.init();
            }
        }
    });

})(jQuery);
