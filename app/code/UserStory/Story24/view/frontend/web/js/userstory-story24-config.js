define([], function () {
    'use strict';

    return function (config) {
        console.log('Sales Email:', config.sales_email);
        console.log('Payment Methods:', config.payment_methods);
    };
});
