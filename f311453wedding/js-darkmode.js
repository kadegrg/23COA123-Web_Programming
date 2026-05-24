// Wait until the document is fully loaded
$(document).ready(function () {
    // Attach a click event handler to the dark mode switch
    $('#darkModeSwitch').click(function () {
        // Call the darkMode function with the checked state of the switch
        darkMode(this.checked);
    });

    // If the DarkModeCookie is set to true, set the switch to checked and enable dark mode
    if ($.cookie('DarkModeCookie') === 'true') {
        $('#darkModeSwitch').prop('checked', true);
        darkMode(true);
    }
});

// Function to enable or disable dark mode
function darkMode(isDarkMode) {
    if (isDarkMode) {
        $('body').addClass('dark-mode');
    } else {
        $('body').removeClass('dark-mode');
    }
    // Iterate over all elements in the document
    $('*').each(function () {
        let element = $(this);
        let classesToChange = [];
        // Iterate over all classes of the current element
        $.each(this.classList, function (index, className) {
            // If dark mode is enabled and the class starts with 'light-', replace 'light-' with 'dark-'
            if (isDarkMode && className.startsWith('light-')) {
                classesToChange.push({oldClass: className, newClass: className.replace('light-', 'dark-')});
            }
            // If dark mode is disabled and the class starts with 'dark-', replace 'dark-' with 'light-'
            else if (!isDarkMode && className.startsWith('dark-')) {
                classesToChange.push({oldClass: className, newClass: className.replace('dark-', 'light-')});
            }
        });
        // Replace the old classes with the new ones
        $.each(classesToChange, function (index, classPair) {
            element.removeClass(classPair.oldClass).addClass(classPair.newClass);
        });
    });

    // Change the logo image based on the dark mode state
    if (isDarkMode) {
        $('#logo-Img').attr('src', 'img-logo-dark.png');
    } else {
        $('#logo-Img').attr('src', 'img-logo-light.png');
    }

    // Set a cookie to remember the dark mode state
    $.cookie('DarkModeCookie', isDarkMode, {expires: 180, path: '/'});
}