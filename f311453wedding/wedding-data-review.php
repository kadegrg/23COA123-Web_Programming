<?php
// Store the venue ID from the GET request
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

// SQL query to fetch review data for the given venue ID
$reviewSQL = "
    SELECT venue_review_score.venue_id as ID,
           COUNT(score)                as Total,
           AVG(score)                  as avg,
           SUM(IF(score = 1, 1, 0))    as s1,
           SUM(IF(score = 2, 1, 0))    as s2,
           SUM(IF(score = 3, 1, 0))    as s3,
           SUM(IF(score = 4, 1, 0))    as s4,
           SUM(IF(score = 5, 1, 0))    as s5,
           SUM(IF(score = 6, 1, 0))    as s6,
           SUM(IF(score = 7, 1, 0))    as s7,
           SUM(IF(score = 8, 1, 0))    as s8,
           SUM(IF(score = 9, 1, 0))    as s9,
           SUM(IF(score = 10, 1, 0))   as s10

    FROM venue_review_score
    WHERE venue_id = $venue
    GROUP BY ID
    ORDER BY ID;
    ";

// Execute the SQL query
$reviewResult = mysqli_query($conn, $reviewSQL);

// Initialize an array to store the review data
$reviewData = array();

// Fetch the rows from the result of the SQL query and store them in the array
while ($row = mysqli_fetch_array($reviewResult, MYSQLI_ASSOC)) {
    $reviewData[] = $row;
}

// Convert the review data array to JSON format and echo it
// This will be the response of the PHP script
echo json_encode($reviewData);