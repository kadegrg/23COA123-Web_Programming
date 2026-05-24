<!-- Search | Angelic Aisle Weddings -->
<?php
// Haversine Formula
function calculateDistance($lat1, $lon1, $lat2, $lon2)
{
    $earthRadius = 6371; // Radius of the earth in km

    // Convert to radians
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    // Haversine Formula
    $a = sin($dLat / 2) * sin($dLat / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLon / 2) * sin($dLon / 2);

    // Calculate the angle
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distanceInKm = $earthRadius * $c; // Distance in km
    // Convert to miles and return
    return $distanceInKm * 0.621371;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angelic Aisle Weddings</title>

    <!-- Dependencies -->
    <?php include 'wedding-hidden-dependencies.php'; ?>

    <?php
    // Check if the user has a dark mode cookie set, if so load page in dark mode
    $darkModeState = isset($_COOKIE['DarkModeCookie']) && $_COOKIE['DarkModeCookie'] === 'true' ? 'dark-' : 'light-';
    ?>

</head>

<!-- Body -->
<body class="d-flex flex-column min-vh-100 <?php echo $darkModeState ?>col-background">

<!-- Header -->
<?php include 'wedding-hidden-header.php'; ?>

<main class="flex-grow-1">

    <!-- Search Form -->
    <?php include 'wedding-hidden-searchform.php'; ?>

    <!-- Page Break -->
    <div class="container">
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <?php

        // Connect to database
        global $servername, $username, $password, $dbname;
        include "data-config.php";
        $conn = mysqli_connect($servername, $username, $password, $dbname);

        // Check connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Get the search parameters
        $venueLocation = (isset($_POST['location']) ? $_POST['location'] : "NULL");
        $venueLat = (isset($_POST['venueLat']) && is_numeric($_POST['venueLat'])) ? $_POST['venueLat'] : 0;
        $venueLong = (isset($_POST['venueLong']) && is_numeric($_POST['venueLong'])) ? $_POST['venueLong'] : 0;
        $venueRadius = (isset($_POST['radius']) && is_numeric($_POST['radius'])) ? $_POST['radius'] : 30;
        $venueCapacity = (isset($_POST['capacity']) && is_numeric($_POST['capacity'])) ? $_POST['capacity'] : 0;
        $venuePrice = (isset($_POST['vPrice']) && is_numeric($_POST['vPrice'])) ? $_POST['vPrice'] : 999999999;
        $venueDate = (isset($_POST['date']) ? $_POST['date'] : "NULL");
        $cateringGrade = (isset($_POST['cGrade']) && is_numeric($_POST['cGrade'])) ? $_POST['cGrade'] : 0;
        $cateringCost = (isset($_POST['cPrice']) && is_numeric($_POST['cPrice']) ? $_POST['cPrice'] : 999999999);
        $licensed = (isset($_POST['licensed']) ? ($_POST['licensed'] === "true" ? 1 : 0) : 0);
        $dateStart = (DateTime::createFromFormat("d/m/Y", explode(" - ", $_POST['date'])[0]))->format("Y-m-d");
        $dateEnd = (DateTime::createFromFormat("d/m/Y", explode(" - ", $_POST['date'])[1]))->format("Y-m-d");

        $numDays = (strtotime($dateEnd) - strtotime($dateStart)) / (60 * 60 * 24) + 1;

        $conn = mysqli_connect($servername, $username, $password, $dbname);

        // SQL Query
        $sql = "
Select *
from venue v
        join (SELECT t1.venue_id, t1.grade, t1.cost
               FROM catering AS t1
                        JOIN (SELECT venue_id, MAX(grade) AS max_grade
                              FROM catering
                              GROUP BY venue_id) AS t2 ON t1.venue_id = t2.venue_id AND t1.grade = t2.max_grade) as c
              On v.venue_id = c.venue_id
Where v.capacity >= $venueCapacity
    And v.weekend_price <= $venuePrice
    And v.weekday_price <= $venuePrice
    And c.grade >= $cateringGrade
    And c.cost <= $cateringCost
    And v.licensed >= $licensed
";
        $result = mysqli_query($conn, $sql);

        // Get all data
        $allDataArray = array();
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $allDataArray[] = $row;
        }

        // For every result get ID
        // Check if there are any free bookings for that venue between the dates
        // If there aren't, remove the venue from the array
        $allDataArray = array_filter($allDataArray, function ($venue) use ($conn, $dateStart, $dateEnd, $numDays) {
            $venueID = $venue['venue_id'];

            $bookingSql = "
        Select * from venue_booking vb
        where venue_id = $venueID
        and booking_date between '$dateStart' AND '$dateEnd'
        ";

            $bookingResult = mysqli_query($conn, $bookingSql);

            return !(mysqli_num_rows($bookingResult) >= $numDays);
        });

        // Filter by location
        // If the location is not NULL and the lat and long are not 0
        if ($venueLocation !== "NULL" && $venueLat !== 0 && $venueLong !== 0) {
            // For every venue, calculate the distance between the venue and the search location
            foreach ($allDataArray as $key => $venue) {
                $venueID = $venue['venue_id'];
                $lat = $venue['latitude'];
                $long = $venue['longitude'];

                $distance = calculateDistance($venueLat, $venueLong, $lat, $long);

                // If the distance is greater than the radius, remove the venue from the array
                if ($distance > $venueRadius) {
                    $index = array_search($venueID, array_column($allDataArray, 'venue_id'));
                    if ($index !== false) {
                        unset($allDataArray[$index]);
                        $allDataArray = array_values($allDataArray); // Reindex the array
                    }
                }
            }
        }

        // Display the results
        // If there are no results, display a message
        if (empty($allDataArray)) {
            echo "<div class='d-flex align-items-center justify-content-center " . $darkModeState . "col-text' style='height: 50vh'>";
            echo "    <h2 class='font-heading'>No Venues Found</h2>";
            echo "</div>";
        } else {

            // Display all the venues
            foreach ($allDataArray as $venue) {
                echo "<div class='d-flex align-items-start " . $darkModeState . "venue " . $darkModeState . "col-text'>";
                echo "    <img src='img-venue-" . $venue['venue_id'] . "-1.jpg' class='mr-3 mb-3' style='width:20vh; object-fit:cover; margin-right:1vh'>";
                echo "    <div class='container'>";
                echo "        <h2 class='font-heading'>" . $venue['name'] . "</h2>";
                echo "        <div class='row'>";
                echo "            <div class='col-md-6'><span class='title'>Location:</span> <span id='locStr" . $venue['venue_id'] . "'>...</span></div>";
                echo "            <div class='col-md-6'><span class='title'>Capacity:</span> " . $venue['capacity'] . "</div>";
                echo "        </div>";
                echo "        <div class='row'>";
                echo "            <div class='col-md-6'><span class='title'>Weekday Price:</span> £" . $venue['weekday_price'] . "</div>";
                echo "            <div class='col-md-6'><span class='title'>Weekend Price:</span> £" . $venue['weekend_price'] . "</div>";
                echo "        </div>";
                echo "        <div class='row'>";
                echo "            <div class='col-md-6'><span class='title'>Catering Grade:</span> " . $venue['grade'] . "</div>";
                echo "            <div class='col-md-6'><span class='title'>Catering Cost (Per Head):</span> £" . $venue['cost'] . "</div>";
                echo "        </div>";
                echo "        <div class='row'>";
                echo "            <div class='col-md-6'><span class='title'>Has Liquor License:</span> " . ($venue['licensed'] ? "Yes" : "No") . "</div>";
                echo "        </div>";
                echo "        <div class='row'>";
                echo "            <div class='col-md-8'></div>";
                echo "            <div class='col-md-4'>"; // Add a new row for the button
                echo "                <a href='wedding-venue.php?venue=" . $venue['venue_id'] . "' class='btn btn-primary " . $darkModeState . "btn'>View More Details</a>";
                echo "            </div>";
                echo "        </div>";
                echo "    </div>";
                echo "</div>";
                echo "<script>getLocationName(" . $venue['latitude'] . ", " . $venue['longitude'] . ", " . $venue['venue_id'] . ", " . "'search'" . ")</script>";
            }
        }

        ?>


</main>

<!-- Footer -->
<?php include 'wedding-hidden-footer.php'; ?>

</body>
</html>


