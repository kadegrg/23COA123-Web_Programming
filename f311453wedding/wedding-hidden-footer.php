<?php
// Access the global variable for dark mode state
global $darkModeState;
?>

<!-- Footer Section -->
<footer class="<?php echo $darkModeState ?>foot d-flex align-items-center">
    <!-- Container to align items in the center -->
    <div class="container align-items-center">
        <!-- Row for the footer text -->
        <div class="row">
            <!-- Footer text -->
            <div id="footerText" class="col-12 text-center">
                <!-- Company name and copyright -->
                <p class="font-body <?php echo $darkModeState ?>col-text font-heading">Angelic Aisle Weddings &copy;
                    2024</p>
                <!-- Developer information -->
                <p class="font-body <?php echo $darkModeState ?>col-text font-heading">F311453 - 23COA123 - Loughborough
                    University</p>
            </div>
        </div>
    </div>
</footer>