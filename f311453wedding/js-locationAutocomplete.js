// When the document is ready
$(document).ready(function () {
    // Add autocomplete functionality to the venueLocation input field
    $('#venueLocation').autocomplete({
        // The source of the autocomplete suggestions is a function
        source: async function (request, response) {
            // Initially set the autoFlag class to false
            $('#autoFlag').removeClass().addClass('false')
            try {
                // Define the URL for the OpenStreetMap API
                const url = 'https://nominatim.openstreetmap.org/search';
                // Fetch the data from the API
                const res = await fetch(`${url}?format=json&q=${request.term}`);
                // Parse the data as JSON
                const data = await res.json();
                // Map the data to the format needed for the autocomplete
                const items = data.map(item => ({
                    label: item.display_name,
                    value: item.display_name,
                    lat: item.lat,
                    lon: item.lon
                }));
                // Send the items to the autocomplete
                response(items);
            } catch (error) {
                // Log any errors to the console
                console.error('Error:', error);
            }
        },
        // The minimum number of characters a user must type before a search is performed
        minLength: 2,
        // Event triggered when an item from the menu is selected
        select: function (event, ui) {
            // Set the autoFlag class to true
            $('#autoFlag').removeClass().addClass('true')
            // Set the value of the venueLocation input field to the selected item
            $('#venueLocation').val(ui.item.value);

            // Set the latitude and longitude hidden fields to the selected item's latitude and longitude
            $('#hiddenVenueLat').val(ui.item.lat);
            $('#hiddenVenueLon').val(ui.item.lon);
        },
        // Event triggered when the search completes and the menu is to be shown
        response: function (event, ui) {
            // If no results were found
            if (!ui.content.length) {
                // Create a no results found item
                let noResult = {value: "", label: "No results found"};
                // Add the no results found item to the menu
                ui.content.push(noResult);
            }
        }
    });
});