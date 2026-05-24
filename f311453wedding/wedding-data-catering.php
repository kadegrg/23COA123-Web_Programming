<?php
// Store the venue ID
$venue = $_GET['venue'];

// Include the database configuration file
global $servername, $username, $password, $dbname;
include "data-config.php";

// Establish a connection to the database
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to fetch catering data for the given venue
$cateringSQL = "
    SELECT *
    FROM catering
    WHERE venue_id = $venue
    ORDER BY grade;
    ";

// Execute the SQL query
$cateringResult = mysqli_query($conn, $cateringSQL);

// Initialize an array to store the catering data
$cateringData = array();

// Fetch the rows from the result of the SQL query and store them in the array
while ($row = mysqli_fetch_array($cateringResult, MYSQLI_ASSOC)) {
    $cateringData[] = $row;
}

// Define the 5 different catering grades
$grades = ['1', '2', '3', '4', '5'];

// Start the HTML table
echo "<table>";
echo "<tr><th>Grade</th><th>Serviced</th><th>Cost Per Head</th></tr>";

// Loop through the grades
foreach ($grades as $grade) {
    echo "<tr>";
    echo "<td>" . $grade . "</td>";

    // Check if the venue supports the grade
    $supported = false;
    $costPerHead = ' - ';
    foreach ($cateringData as $catering) {
        if ($catering['grade'] == $grade) {
            $supported = true;
            $costPerHead = '£' . $catering['cost'];
            break;
        }
    }

    // Display if the grade is supported and the cost per head
    echo "<td>" . ($supported ? "Yes" : "No") . "</td>";
    echo "<td>" . $costPerHead . "</td>";

    echo "</tr>";
}

// End the HTML table
echo "</table>";