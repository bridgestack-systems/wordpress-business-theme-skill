/**
 * ProBusiness Theme — Customizer Live Preview (postMessage transport)
 */

(function ($) {
    'use strict';

    if (typeof wp === 'undefined' || !wp.customize) return;

    const updateCSSVar = (varName, value) => {
        document.documentElement.style.setProperty(varName, value);
    };

    wp.customize('primary_color',   (val) => val.bind((v) => updateCSSVar('--primary-color', v)));
    wp.customize('secondary_color', (val) => val.bind((v) => updateCSSVar('--secondary-color', v)));
    wp.customize('accent_color',    (val) => val.bind((v) => updateCSSVar('--accent-color', v)));

}(jQuery));
