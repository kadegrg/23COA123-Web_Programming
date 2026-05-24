<?php
// Access the global variable $darkModeState to determine the current state of the dark mode
global $darkModeState;
?>

<!-- Custom Dependencies -->
<script src="js-locationAutocomplete.js"></script>
<script src="js-searchMisc.js"></script>

<!-- date range picker dependencies -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>

<!-- Search Form -->
<form method="POST" action="wedding-search.php">
    <div class="container">

        <!-- Search Form Title -->
        <div class="row">
            <div class="col-md-12 col">
                <h3 class="font-heading <?php echo $darkModeState ?>col-text text-center">Search</h3>
                <p class="font-body <?php echo $darkModeState ?>col-text text-center">Find the perfect venue for your
                    special day</p>
                <p class="font-body <?php echo $darkModeState ?>col-text text-center font-small">(All Search Fields are
                    Optional, For all
                    Venues Just Click Search!)</p>
            </div>
        </div>

        <!-- Search Form Fields -->
        <div class="row">
            <!-- Location Input -->
            <div class="col-md-6 col">
                <div id="autoFlag" class="false"></div>
                <label for="venueLocation" class="font-body <?php echo $darkModeState ?>col-text">Venue
                    Location:</label>
                <input type="text" id="venueLocation" name="location"
                       class="form-control <?php echo $darkModeState ?>input"
                       value="<?php echo(isset($_POST['location']) ? $_POST['location'] : ""); ?>">
                <input type="hidden" id="hiddenVenueLat" name="venueLat"
                       value="<?php echo(isset($_POST['venueLat']) ? $_POST['venueLat'] : ""); ?>">
                <input type="hidden" id="hiddenVenueLon" name="venueLong"
                       value="<?php echo(isset($_POST['venueLong']) ? $_POST['venueLong'] : ""); ?>">
            </div>

            <!-- Radius Input -->
            <div class="col-md-6 col">
                <label for="venueRadius" class="font-body <?php echo $darkModeState ?>col-text">Radius (in
                    miles):</label>
                <input type="number" id="venueRadius" name="radius"
                       class="form-control <?php echo $darkModeState ?>input"
                       value="<?php echo(isset($_POST['radius']) ? $_POST['radius'] : "30"); ?>" min="30">
            </div>
        </div>

        <div class="row">

            <!-- Capacity Input -->
            <div class="col-md-6 col">
                <label for="venueCapacity" class="font-body <?php echo $darkModeState ?>col-text">Minimum Venue
                    Capacity:</label>
                <input type="number" id="venueCapacity" name="capacity"
                       class="form-control <?php echo $darkModeState ?>input"
                       value="<?php echo(isset($_POST['capacity']) ? $_POST['capacity'] : ""); ?>">
            </div>

            <!-- Price Input -->
            <div class="col-md-6 col">
                <label for="venuePrice" class="font-body <?php echo $darkModeState ?>col-text">Maximum Venue Price
                    (£):</label>
                <input type="number" id="venuePrice" name="vPrice"
                       class="form-control <?php echo $darkModeState ?>input"
                       value="<?php echo(isset($_POST['vPrice']) ? $_POST['vPrice'] : ""); ?>">
            </div>
        </div>

        <!-- Date Range Input -->
        <div class="row">
            <div class="col-md-6 col">
                <label for="venueDate" class="font-body <?php echo $darkModeState ?>col-text">Date Range:</label>
                <input id="venueDate" name="date" class="form-control <?php echo $darkModeState ?>input"
                       value="<?php echo(isset($_POST['date']) ? $_POST['date'] : ""); ?>">
                <script>$(document).ready(function () {
                        $('input[name="date"]').daterangepicker({
                            locale: {
                                format: 'DD/MM/YYYY'
                            },
                            startDate: moment(), // set start date to today
                            endDate: moment().add(1, 'months') // set end date to next month
                        });
                    });</script>
            </div>

            <!-- Licensed Input -->
            <div class="col-md-6 col">
                <label for="isLicensed" class="font-body <?php echo $darkModeState ?>col-text">Licensed:</label>
                <select id="isLicensed" name="licensed" class="form-select <?php echo $darkModeState ?>input">
                    <option value="true" <?php echo(isset($_POST['licensed']) && $_POST['licensed'] === "true" ? "selected" : "") ?>>
                        Yes
                    </option>
                    <option value="false" <?php echo(!isset($_POST['licensed']) || $_POST['licensed'] === "false" ? "selected" : "") ?>>
                        No
                    </option>
                </select>
            </div>
        </div>

        <!-- Search Form Buttons -->
        <div class="row" style="padding-top: 1vh">
            <!-- "Catering" search options -->
            <div class="col-md-3 col">
                <button class="btn <?php echo $darkModeState ?>btn btn-primary w-100" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#cateringFilters" aria-expanded="false" aria-controls="cateringFilters">
                    Catering Filters
                </button>
            </div>

            <!-- Clear Filters Button -->
            <div class="col-md-3 col">
                <button type="button" id="clearButton" class="btn <?php echo $darkModeState ?>btn btn-primary w-100">
                    Clear Filters
                </button>
            </div>

            <!-- Submit button -->
            <div class="col-md-6 col">
                <div class="col-12 col">
                    <button class="btn <?php echo $darkModeState ?>btn btn-primary w-100" id="searchButton"
                            type="submit">Search
                    </button>
                </div>
            </div>

            <!-- Catering Filters -->
            <div class="collapse" id="cateringFilters">
                <div class="card card-body <?php echo $darkModeState ?>col-background <?php echo $darkModeState ?>col-text">
                    <!-- Catering Grade Input -->
                    <label for="cateringGrade" class="font-body <?php echo $darkModeState ?>col-text">Minimum Catering
                        Grade:</label>
                    <input type="number" id="cateringGrade" name="cGrade"
                           class="form-control <?php echo $darkModeState ?>input"
                           value="<?php echo(isset($_POST['cGrade']) ? $_POST['cGrade'] : "1"); ?>" min="1" max="5">

                    <!-- Catering Cost Input -->
                    <label for="cateringCost" class="font-body <?php echo $darkModeState ?>col-text">Maximum Catering
                        Cost (£/Head):</label>
                    <input type="number" id="cateringCost" name="cPrice"
                           class="form-control <?php echo $darkModeState ?>input"
                           value="<?php echo(isset($_POST['cPrice']) ? $_POST['cPrice'] : ""); ?>">
                </div>
            </div>
        </div>
        <div class="row" style="padding-top: 1vh">
        </div>
    </div>
</form>