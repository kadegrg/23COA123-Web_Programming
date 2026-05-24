async function getLocationName(latitude, longitude, id, type) {
    // Construct the Nominatim API URL
    const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latitude}&lon=${longitude}`;

    try {
        // Use fetch to make the API request
        const response = await fetch(url);
        const data = await response.json();

        // Extract the address components
        const address = data.address;

        // Set the text of the element with the given id to the full address
        if (type === 'search') {
            $('#locStr' + id).text(`${address.city}, ${address.state}`)
        }
        // Set the text of the element with the given id to the full address
        else {
            let fullAddress = `${address.road}, ${address.city}, ${address.state}, ${address.postcode}`;
            $('#' + id).text(fullAddress);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

$(document).ready(function () {
    $('#clearButton').click(function () {
        // Clear all the fields
        $('#venueLocation').val('');
        $('#hiddenVenueLat').val('');
        $('#hiddenVenueLon').val('');
        $('#venueRadius').val('30');
        $('#venueCapacity').val('');
        $('#venuePrice').val('');
        $('#cateringGrade').val('1');
        $('#cateringCost').val('');
        $('#liquorLicense').val('false');
        // Set the date picker to today-next month
        let today = moment();
        let nextMonth = moment().add(1, 'months');
        $('#venueDate').data('daterangepicker').setStartDate(today);
        $('#venueDate').data('daterangepicker').setEndDate(nextMonth);
    });
});