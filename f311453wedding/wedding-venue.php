<!-- Venue | Angelic Aisle Weddings -->
<?php
// 404 Error
function error404()
{
    echo '
    <div style="display: flex; justify-content: center; align-items: center; height: 50vh; font-size: 3em; color: red;">
        404 Error: Page Not Found
    </div>
    ';
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angelic Aisle Weddings</title>

    <?php include 'wedding-hidden-dependencies.php'; ?>

    <!-- Map Dependencies -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/gh/openlayers/openlayers.github.io@master/en/v6.5.0/css/ol.css"
          type="text/css">
    <script src="https://cdn.jsdelivr.net/gh/openlayers/openlayers.github.io@master/en/v6.5.0/build/ol.js"></script>

    <!-- Chart.js Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom JS -->
    <script src="js-searchMisc.js"></script>
    <script src="js-map.js"></script>
    <script src="js-chart.js"></script>

    <?php
    // Check if the user has a dark mode cookie set, if so load page in dark mode
    $darkModeState = isset($_COOKIE['DarkModeCookie']) && $_COOKIE['DarkModeCookie'] === 'true' ? 'dark-' : 'light-';
    ?>

</head>

<!-- Body -->
<body class="d-flex flex-column min-vh-100 <?php echo $darkModeState ?>col-background">

<?php include 'wedding-hidden-header.php'; ?>

<!-- Main Content -->
<main class="flex-grow-1">

    <?php
    if (!isset($_GET['venue'])) {
        error404();
    }
    // Main content
    $venue = $_GET['venue'];
    echo "<div id=vid style='display: none;'>$venue</div>";

    ?>

    <!-- Venue Info -->
    <div class="container <?php echo $darkModeState ?>col-text">
        <div class="row">
            <div class="col-12 col">
                <h1 class="font-heading"><span id="venue-name">...</span></h1>
            </div>

            <div class="col-6 col">
                <p class="font-body" style="padding: 0; margin: 0">Venue Capacity: <span id="venue-capacity"></span></p>
            </div>

            <div class="col-6 col">
                <p class="font-body" style="padding: 0; margin: 0">Licensed: <span id="venue-licenced"></span></p>
            </div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Carousel -->
        <div>
            <div class="container carousel-container full-width">

                <div class="row col-12">
                    <div id="myCarousel" class="carousel slide carousel-fade col-12" data-bs-ride="carousel">
                        <!-- Slides -->
                        <div class="carousel-inner">
                            <?php
                            // Carousel images
                            // find every file in the directory like "img-venue-{id}-*.jpg"
                            $files = glob("img-venue-$venue-*.jpg");

                            // Loop through the files and add them to the carousel
                            for ($i = 0; $i < count($files); $i++) {
                                $active = $i === 0 ? 'active' : '';
                                echo "<div class='carousel-item carousel-item-small $active'>";
                                echo "<img src='$files[$i]' alt='Venue Image' class='d-block w-100'>";
                                echo "</div>";
                            }

                            // Add indicators
                            echo "<ul class='carousel-indicators'>";
                            for ($i = 0; $i < count($files); $i++) {
                                $active = $i === 0 ? 'active' : '';
                                echo "<li data-bs-target='#myCarousel' data-bs-slide-to='$i' class='$active'></li>";
                            }
                            echo "</ul>";

                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Price info -->

        <div class="row">
            <div class="col-12 col">
                <h2 class="font-heading">Pricing</h2>
            </div>
            <div class="col-6 col">
                <p class="font-body">Weekend Price: <span id="venue-weekend"></span></p>
            </div>
            <div class="col-6 col">
                <p class="font-body">Weekday Price: <span id="venue-weekday"></span></p>
            </div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Catering info -->
        <div class="row">
            <div class="col-12 col">
                <h2 class="font-heading">Catering</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <p class="font-body">Catering options available:</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <div id="cateringInfo" class="<?php echo $darkModeState ?>catering">
                    <div id="cateringData"></div>
                    <script>
                        $(document).ready(async function () {
                            try {
                                const response = await fetch('wedding-data-catering.php?venue=<?php echo $venue; ?>');
                                const cateringData = await response.text();
                                $('#cateringData').html(cateringData);
                            } catch (error) {
                                console.error('Error:', error);
                            }
                        });
                    </script>
                </div>
                <br>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <p class="font-body">For more information on the catering grades, please <a
                            href="wedding-info.php#cateringGrades">click here</a></p></div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Location info -->
        <div class="row">
            <div class="col-12 col">
                <h2 class="font-heading">Location</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <p class="font-body">The venue is located at:</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <p class="font-body">Address: <span id="venue-location"></span></p>
            </div>
        </div>

        <div class="row">
            <div class="col-6 col">
                <p class="font-body">Latitude: <span id="venue-lat"></span></p>
            </div>
            <div class="col-6 col">
                <p class="font-body">Longitude: <span id="venue-lon"></span></p>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <div id="locMap" class="map"></div>
            </div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Availability info -->
        <div class="row">
            <div class="col-12 col">
                <h2 class="font-heading">Venue Availability</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <div id="calendar">
                    <script src="js-calendar.js"></script>
                    <div id="calendarContainer" class="<?php echo $darkModeState ?>cal">
                        <div id="calendarHeader">
                            <button id="prevMonth" class="btn <?php echo $darkModeState ?>btn btn-secondary">Previous
                                Month
                            </button>
                            <h2 id="calendarTitle" class="font-heading" style="margin: 0; padding: 0">...</h2>
                            <button id="nextMonth" class="btn <?php echo $darkModeState ?>btn btn-secondary">Next
                                Month
                            </button>
                        </div>
                        <div id="calendarGrid"></div>
                        <table id="cal">
                            <tr>
                                <th>Sun</th>
                                <th>Mon</th>
                                <th>Tue</th>
                                <th>Wed</th>
                                <th>Thu</th>
                                <th>Fri</th>
                                <th>Sat</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <p class="font-body">Any days highlighted in red are unavailable.</p>
            </div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Review info -->
        <div class="row">
            <div class="col-12 col">
                <h2 class="font-heading">Reviews</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col">
                <p class="font-body">Average review score: <span id="avgRev"></span></p>
            </div>
        </div>

        <script>
            $(document).ready(async function () {
                const reviewData = await fetch('wedding-data-review.php?venue=<?php echo $venue; ?>');
                const reviewDataJSON = await reviewData.json();
                const average = reviewDataJSON[0]['avg'];
                $('#avgRev').text(average);
            });
        </script>

        <div class="row">
            <div class="col-12 col">
                <div id="reviewTable">
                    <!-- Create a canvas element -->
                    <canvas id="reviewChart"></canvas>
                    <script>
                        $(document).ready(async function () {
                            const reviewData = await fetch('wedding-data-review.php?venue=<?php echo $venue; ?>');
                            const reviewDataJSON = await reviewData.json();

                            // Prepare the data
                            let labels = [];
                            let data = [];

                            for (const [key, value] of Object.entries(reviewDataJSON[0])) {
                                if (key.startsWith('s')) {
                                    labels.push(key.slice(1));
                                    data.push(value);
                                }
                            }

                            await getChart(labels, data, 'reviewChart');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(async function () {
            const data = await fetch('wedding-data-venue.php?venue=<?php echo $venue; ?>');
            const venueData = await data.json();
            $('#venue-name').text(venueData[0]['name']);
            $('#venue-capacity').text(venueData[0]['capacity']);
            $('#venue-weekend').text('£' + venueData[0]['weekend_price']);
            $('#venue-weekday').text('£' + venueData[0]['weekday_price']);
            $('#venue-licenced').text(venueData[0]['licensed'] ? 'Yes' : 'No');
            $('#venue-lat').text(venueData[0]['latitude']);
            $('#venue-lon').text(venueData[0]['longitude']);
            await getMap(venueData[0]['latitude'], venueData[0]['longitude'], 'locMap')
            await getLocationName(venueData[0]['latitude'], venueData[0]['longitude'], 'venue-location', 'venue');
        });
    </script>

</main>


<?php include 'wedding-hidden-footer.php'; ?>

</body>
</html>


