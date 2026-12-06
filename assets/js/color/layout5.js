new WOW().init();

(function($) {
    "use strict";
    // colorpicker js
    var colorPicker1 = document.getElementById("ColorPicker1");
    if (colorPicker1) {
        var color_picker1 = colorPicker1.value;
        colorPicker1.onchange = function() {
            color_picker1 = this.value;
            document.documentElement.style.setProperty('--theme-default', color_picker1);
        };
    }

    var colorPicker2 = document.getElementById("ColorPicker2");
    if (colorPicker2) {
        var color_picker2 = colorPicker2.value;
        colorPicker2.onchange = function() {
            color_picker2 = this.value;
            document.documentElement.style.setProperty('--theme-default2', color_picker2);
        };
    }
})(jQuery);