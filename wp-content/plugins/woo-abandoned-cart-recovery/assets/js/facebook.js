'use strict';
jQuery(document).ready(function ($) {
    console.log(wacv_fb_api.appId);
    window.fbAsyncInit = function () {
        FB.init({
            appId: wacv_fb_api.appId,
            xfbml: true,
            version: 'v3.3'
        });

        FB.Event.subscribe('messenger_checkbox', function (e) {
            console.log("messenger_checkbox event");
            console.log(e);

            if (e.event === 'rendered') {
                console.log("Plugin was rendered");
            } else if (e.event === 'checkbox') {
                var checkboxState = e.state;
                console.log("Checkbox state: " + checkboxState);
            } else if (e.event === 'not_you') {
                console.log("User clicked 'not you'");
            } else if (e.event === 'hidden') {
                console.log("Plugin was hidden");
            }

        });
    };
});
