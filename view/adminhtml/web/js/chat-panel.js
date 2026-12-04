define([
    'MagoAssistant_Mago/js/chat/create-chat'
], function (createChat) {
    'use strict';

    // The admin side panel: one chat over the whole page, so its elements are found in the document.
    // window.MagoUI is set by panel.phtml before this module is required.
    createChat({
        root: document,
        config: window.MAGO_CONFIG,
        ui: window.MagoUI
    });
});
