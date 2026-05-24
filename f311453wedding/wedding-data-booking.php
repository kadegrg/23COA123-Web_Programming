<?php
// Store the venue ID from the GET request
$venue = $_GET['venue'];
// Store the start date from the GET request
$start = $_GET['start'];
// Store the end date from the GET request
$end = $_GET['end'];

// Include the database configuration file
// This file contains the server name, username, password, and database name
global $servername, $username, $password, $dbname;
include "data-config.php";

// Establish a connection to the database
// The connection is made using the server name, username, password, and database name
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection was successful
// If the connection failed, terminate the script and display an error message
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to fetch booking data for the given venue ID and date range
$bookingSQL = "
    SELECT *
    FROM venue_booking
    WHERE venue_id = $venue
    AND booking_date BETWEEN '$start' AND '$end'
    ORDER BY booking_date;
    ";

// Execute the SQL query
$bookingResult = mysqli_query($conn, $bookingSQL);

// Initialize an array to store the booking data
$bookingData = array();

// Fetch the rows from the result of the SQL query and store them in the array
while ($row = mysqli_fetch_array($bookingResult, MYSQLI_ASSOC)) {
    $bookingData[] = $row;
}

// Close the database connection
mysqli_close($conn);

// Convert the booking data array to JSON format and echo it
// This will be the response of the PHP script
echo json_encode($bookingData);