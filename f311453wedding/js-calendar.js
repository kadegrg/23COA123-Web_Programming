// Get the current date
let date = new Date();
// Extract the month from the date
let month = date.getMonth();
// Extract the year from the date
let year = date.getFullYear();
// Get the venue ID from the hidden div
let venue = $('#vid').text();

// Define an asynchronous function to update the calendar
async function update() {
    // Construct the start date string in the format 'YYYY-MM-DD'
    let startDate = `${year}-${(month + 1).toString().padStart(2, '0')}-01`;

    // Get the last day of the current month
    let lastDay = new Date(year, month + 1, 0).getDate();

    // Construct the end date string in the format 'YYYY-MM-DD'
    let endDate = `${year}-${(month + 1).toString().padStart(2, '0')}-${lastDay}`;

    // Fetch the booking data for the given venue and date range
    let bookingData = await fetch('wedding-data-booking.php?venue=' + venue + "&start=" + startDate + "&end=" + endDate);
    // Convert the response to JSON
    bookingData = await bookingData.json();

    // Update the month and year display
    $('#calendarTitle').text(new Date(year, month).toLocaleString('en-uk', {month: 'long', year: 'numeric'}));

    // Get the first day of the month
    let firstDay = (new Date(year, month)).getDay();

    // Get the number of days in the month
    let daysInMonth = 32 - new Date(year, month, 32).getDate();

    // Get the table element
    let $table = $('#cal');

    // Clear the table
    $table.empty();

    // Create day names
    let $row = $('<tr>');
    let days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    for (let i = 0; i < 7; i++) {
        let $cell = $('<td>').text(days[i]);
        $row.append($cell);
    }
    $table.append($row); // Append the row to the table

    // Create the table rows and data
    let day = 1;
    for (let i = 0; i < 6; i++) {
        let $row = $('<tr>');

        // Create 7 days for each week
        for (let j = 0; j < 7; j++) {
            if (i === 0 && j < firstDay) {
                let $cell = $('<td>').text('');
                $row.append($cell);
            } else if (day > daysInMonth) {
                break;
            } else {
                let $cell = $('<td>').text(day);

                // Check if the current day is in the booking data
                let currentDate = `${year}-${(month + 1).toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`; // Format the date as 'YYYY-MM-DD'
                for (let k = 0; k < bookingData.length; k++) {
                    if (currentDate === bookingData[k].booking_date) {
                        $cell.css('background-color', 'red');
                    }
                }

                $row.append($cell);
                day++;
            }
        }

        $table.append($row); // Append each row to the table
    }
}

// When the document is ready, update the calendar
$(document).ready(function () {
    update();

    // When the 'Previous Month' button is clicked, decrement the month (or year if necessary) and update the calendar
    $('#prevMonth').click(function () {
        if (month === 0) {
            month = 11;
            year--;
        } else {
            month--;
        }
        update();
    });

    // When the 'Next Month' button is clicked, increment the month (or year if necessary) and update the calendar
    $('#nextMonth').click(function () {
        if (month === 11) {
            month = 0;
            year++;
        } else {
            month++;
        }
        update();
    });
});