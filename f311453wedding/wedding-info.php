<!-- Info | Angelic Aisle Weddings -->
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

<main>

    <!-- Main Content -->
    <div class="container"

    <!-- Title -->
    <div class="row">
        <div class="col-12">
            <h1 class="font-heading <?php echo $darkModeState ?>col-text text-center">More Information</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <p class="font-body <?php echo $darkModeState ?>col-text text-center">Find out more about Angelic Aisle
                Weddings</p>
        </div>
    </div>

    <!-- Page Break -->
    <div class="row">
        <div class="col-12">
            <hr>
        </div>
    </div>

    <!-- About Us -->
    <div class="row">
        <div class="col-12">
            <h2 class="font-heading <?php echo $darkModeState ?>col-text">About Us</h2>
            <p class="font-body <?php echo $darkModeState ?>col-text">Angelic Aisle Weddings is a wedding venue
                search engine that allows you to find the perfect venue for your special day. We have a wide range
                of venues available to suit all tastes and budgets. Our easy-to-use search form allows you to search
                for venues based on location, capacity, price and date range. We hope you find the perfect venue for
                your special day!</p>
        </div>
    </div>

    <!-- Page Break -->
    <div class="row">
        <div class="col-12">
            <hr>
        </div>
    </div>

    <!-- Catering Grades Explanation -->
    <div class="row" id="cateringGrades">
        <div class="col-12">
            <h2 class="font-heading <?php echo $darkModeState ?>col-text">Catering Grades</h2>
            <p class="font-body <?php echo $darkModeState ?>col-text">Our venues offer a range of catering options
                to suit all tastes and budgets. These are split into five grades:</p>
            <ul class="font-body <?php echo $darkModeState ?>col-text">
                <li>Grade 1: Basic catering options such as buffets and canapes</li>
                <li>Grade 2: Standard catering options such as a three-course meal</li>
                <li>Grade 3: Premium catering options such as a five-course meal</li>
                <li>Grade 4: Luxury catering options such as a seven-course meal</li>
                <li>Grade 5: Bespoke catering options such as a personalised menu</li>
            </ul>
            <p class="font-body <?php echo $darkModeState ?>col-text">Please be aware that not all venues offer all
                grades of catering. Please check the venue page for more information.</p>
        </div>
    </div>

    <!-- Page Break -->
    <div class="row">
        <div class="col-12">
            <hr>
        </div>
    </div>

    <!-- Venue Locations -->
    <div class="row">
        <div class="col-12">
            <h2 class="font-heading <?php echo $darkModeState ?>col-text">Venue Locations</h2>
            <p class="font-body <?php echo $darkModeState ?>col-text">Our venues are located all over the UK, from
                the rolling hills of the countryside to the bustling streets of the city. We have venues to suit all
                tastes and budgets, so you're sure to find the perfect venue for your special day.</p>

            <p class="font-body <?php echo $darkModeState ?>col-text">To find a venue near you, simply use our
                search
                form to enter your location and search radius. You can also filter venues by capacity, price and
                date
                range to find the perfect venue for your special day.</p>

            <br>

            <p class="font-body"
               style="background: lightpink; color: black; padding: 10px; border-radius: 5px;">Please note that all
                venue information is taken from the COA123WDB database, and as such some information may be wrong.
                Locations displayed on the Search and Venue pages are derived from the latitude and longitude using
                a geo-lookup API. </p>
        </div>
    </div>

    <!-- Page Break -->
    <div class="row">
        <div class="col-12">
            <hr>
        </div>
    </div>

    <!-- Notes for Marker -->
    <div class="row" style="border: solid lightpink 3px; border-radius: 5px;">
        <div class="col-12">
            <h2 class="font-heading <?php echo $darkModeState ?>col-text">Notes for Coursework</h2>
            <p class="font-body <?php echo $darkModeState ?>col-text">This website was created as part of the COA123
                Web Database module at Loughborough University. </p>

            <p class="font-body <?php echo $darkModeState ?>col-text">In line with the coursework requirements, Only
                javascript libraries that can be directly imported from a CDN are used. These include Bootstrap and
                jQuery </p>

            <p class="font-body <?php echo $darkModeState ?>col-text">The website is fully responsive and uses a
                combination of Bootstrap and custom CSS to ensure that it looks good on all devices. </p>

            <p class="font-body <?php echo $darkModeState ?>col-text">Cookies are used to store the user's dark mode
                preference. This preference is then used to load the website in dark mode if the user has selected
                this option. </p>

            <p class="font-body <?php echo $darkModeState ?>col-text">The website also uses the OpenLayers library
                with Open Street Maps to display venue locations on a map. This library allows users to see the
                location of venues on a map and get directions to the venue from their current location. </p>

            <p class="font-body <?php echo $darkModeState ?>col-text">The website also uses the Chart.js library to
                display the review scores for each venue, the daterangepicker library to allow users to select a
                date range when searching for venues, and the jQuery-Geocoding-Plugin, along with the Nominatim API,
                to convert a location into latitude and longitude coordinates. </p>

            <p class="font-body <?php echo $darkModeState ?>col-text">Google fonts are used to style the text on the
                website. </p>

            <br>

            <div class="font-body text-center fst-italic"
                 style="background: lightpink; color: black; padding: 5px; border-radius: 5px;  margin-top: 5px; margin-bottom: 5px">

                <p style="margin-bottom: 5px">At time of writing, the website is fully functional and meets all the
                    requirements of the
                    coursework brief. </p>

                <p style="margin-bottom: 0">F311453 - 12/05/24 @ 17:00</p>
            </div>
        </div>
    </div>
</main>

<!-- Footer -->
<?php include 'wedding-hidden-footer.php'; ?>

</body>
</html>


