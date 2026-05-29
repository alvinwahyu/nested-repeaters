(function() {
    'use strict';

    /**
     * Nested Repeater Control
     */
    window.elementorNestedRepeater = {
        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            var self = this;

            // Add item button
            jQuery(document).on('click', '.elementor-add-nested-item', function(e) {
                e.preventDefault();
                self.addItem(jQuery(this));
            });

            // Remove item button
            jQuery(document).on('click', '.elementor-nested-repeater-remove-item', function(e) {
                e.preventDefault();
                self.removeItem(jQuery(this));
            });

            // Edit item
            jQuery(document).on('click', '.elementor-nested-repeater-item-title', function(e) {
                e.preventDefault();
                var item = jQuery(this).closest('.elementor-nested-repeater-item');
                self.toggleItem(item);
            });
        },

        addItem: function(button) {
            var container = button.prev('.elementor-nested-repeater-items');
            var itemIndex = container.find('.elementor-nested-repeater-item').length;
            var itemHTML = this.getItemTemplate(itemIndex);

            container.append(itemHTML);
        },

        removeItem: function(button) {
            var item = button.closest('.elementor-nested-repeater-item');
            if (confirm('Are you sure you want to remove this item?')) {
                item.fadeOut(function() {
                    jQuery(this).remove();
                });
            }
        },

        toggleItem: function(item) {
            item.toggleClass('open');
        },

        getItemTemplate: function(index) {
            return '<div class="elementor-nested-repeater-item">' +
                '<h4 class="elementor-nested-repeater-item-title">Item ' + (index + 1) + '</h4>' +
                '<div class="elementor-nested-repeater-item-controls">' +
                '<button type="button" class="elementor-nested-repeater-remove-item" title="Remove">×</button>' +
                '</div>' +
                '<div class="elementor-nested-repeater-fields"></div>' +
                '</div>';
        }
    };

    // Initialize when document is ready
    jQuery(function() {
        elementorNestedRepeater.init();
    });
})();
