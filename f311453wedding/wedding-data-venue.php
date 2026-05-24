<?php
// Store the venue ID
$venue = $_GET['venue'];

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

// SQL query to fetch venue data for the given venue ID
$venueSQL = "
    SELECT *
    FROM venue
    WHERE venue_id = $venue;
    ";

// Execute the SQL query
$venueResult = mysqli_query($conn, $venueSQL);

// Initialize an array to store the venue data
$venueData = array();

// Fetch the rows from the result of the SQL query and store them in the array
while ($row = mysqli_fetch_array($venueResult, MYSQLI_ASSOC)) {
    $venueData[] = $row;
}

// Convert the venue data array to JSON format and echo it
// This will be the response of the PHP script
echo json_encode($venueData);