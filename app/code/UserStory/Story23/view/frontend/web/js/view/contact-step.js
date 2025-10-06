define(
    [
        'ko',
        'uiComponent',
        'underscore',
        'Magento_Checkout/js/model/step-navigator'
    ],
    function (
        ko,
        Component,
        _,
        stepNavigator
    ) {
        'use strict';

        return Component.extend({
            defaults: {
                template: 'UserStory_Story23/contact-step'
            },

            isVisible: ko.observable(true),
            
            initialize: function () {
                this._super();
                stepNavigator.registerStep(
                    'contact-step',
                    null,
                    'Contact Step',
                    this.isVisible,
                    _.bind(this.navigate, this),
                    10
                );

                return this;
            },

            navigate: function () {

            },

            navigateToNextStep: function () {
                stepNavigator.next();
            }
        });
    }
);
