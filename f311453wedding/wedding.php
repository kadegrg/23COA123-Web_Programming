<!-- Homepage | Angelic Aisle Weddings -->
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

<!-- Main Content -->
<main class="flex-grow-1">
    <!-- Carousel -->
    <div id="carousel-title">
        <div class="carousel-text <?php echo $darkModeState ?>col-transparent">
            <h1 class="font-heading <?php echo $darkModeState ?>col-text text-center">Welcome to Angelic Aisle
                Weddings</h1>
            <p class="font-body <?php echo $darkModeState ?>col-text text-center">Your Only Stop for Wedding Venues!</p>
        </div>
        <div class="container carousel-container full-width">

            <div class="row col-12">
                <div id="myCarousel" class="carousel slide carousel-fade col-12" data-bs-ride="carousel">
                    <!-- Slides -->
                    <div class="carousel-inner">
                        <div class="carousel-item <?php echo $darkModeState ?>carousel-border active">
                            <img src="img-carousel-1.jpg" alt="Wedding Rings on hands" class="d-block w-100">
                        </div>
                        <div class="carousel-item <?php echo $darkModeState ?>carousel-border">
                            <img src="img-carousel-2.jpg" alt="Wedding Rings on Flowers" class="d-block w-100">
                        </div>
                        <div class="carousel-item <?php echo $darkModeState ?>carousel-border">
                            <img src="img-carousel-3.jpg" alt="Couple at Wedding" class="d-block w-100">
                        </div>

                        <!-- Indicators -->
                        <ul class="carousel-indicators">
                            <li data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></li>
                            <li data-bs-target="#myCarousel" data-bs-slide-to="1"></li>
                            <li data-bs-target="#myCarousel" data-bs-slide-to="2"></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Break -->
    <div class="container">
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Explain what the service is -->
        <div class="row">
            <div class="col-12">
                <h2 class="font-heading <?php echo $darkModeState ?>col-text text-center">What We Offer</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <p class="font-body <?php echo $darkModeState ?>col-text text-center">We offer a wide range of wedding
                    venues
                    for you to choose from. Whether you are looking for a small, intimate venue or a large, grand venue,
                    we
                    have something for everyone. Our venues are located all over the UK, so you are sure to find the
                    perfect
                    location for your special day.</p>
            </div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>

        <!-- Show the user how to search -->
        <div class="row">
            <div class="col-12">
                <h2 class="font-heading <?php echo $darkModeState ?>col-text text-center">How to Search</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <p class="font-body <?php echo $darkModeState ?>col-text text-center">To find the perfect venue for your
                    special
                    day, simply enter your search criteria in the form below and click search. You can search within a
                    radius of a location, venue capacity, price, and date range. Once you have entered your search
                    criteria, you will be
                    presented with a list of venues that match your requirements. You can then view more information
                    about
                    each venue</p>

                <p class="font-body <?php echo $darkModeState ?>col-text text-center">If you are unsure of what you are
                    looking for, you can browse all venues by clicking the search button without entering any
                    criteria.</p>

                <p class="font-body <?php echo $darkModeState ?>col-text text-center">Unfortunately we do not handle
                    bookings on this website, so you may need to contact the venue directly.</p>
            </div>
        </div>

        <!-- Page Break -->
        <div class="row">
            <div class="col-12">
                <hr>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <?php include 'wedding-hidden-searchform.php'; ?>
</main>

<!-- Footer -->
<?php include 'wedding-hidden-footer.php'; ?>

</body>
</html>


