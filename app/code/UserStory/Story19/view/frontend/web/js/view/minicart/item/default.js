define([
    'uiComponent'
], function (Component) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'UserStory_Story19/minicart/item/default',
            cross_sell_products: []
        },

        getCrossSellProducts: function (item) {
            return item.cross_sell_products || [];
        }
    });
});
