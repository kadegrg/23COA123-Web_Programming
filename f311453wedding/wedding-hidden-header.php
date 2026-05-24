<?php
// Access the global variable for dark mode state
global $darkModeState;
?>

<!-- Header Section -->
<header>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg <?php echo $darkModeState ?>nav <?php echo $darkModeState ?>col-background">
        <div class="container-fluid">
            <!-- Navbar Brand -->
            <a class="navbar-brand font-heading <?php echo $darkModeState ?>col-text h4" href="wedding.php">
                <!-- Logo Image -->
                <img id="logo-Img" src="img-logo-light.png" alt="Angelic Aisle Weddings" height="70">
                <!-- Brand Name -->
                Angelic Aisle <br> Weddings
            </a>
            <!-- Navbar Toggler for smaller screens -->
            <button class="navbar-toggler <?php echo $darkModeState ?>navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <!-- Toggler Icon -->
                <span class="navbar-toggler-icon <?php echo $darkModeState ?>navbar-toggler-icon"></span>
            </button>
            <!-- Navbar Collapse containing the navigation links -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Navigation Links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- Home Link -->
                    <li class="nav-item">
                        <a class="nav-link font-heading <?php echo $darkModeState ?>col-text h6 <?php echo $darkModeState ?><?php echo basename($_SERVER['PHP_SELF']) == 'wedding.php' ? 'active' : ''; ?>"
                           href="wedding.php">Home</a>
                    </li>
                    <!-- Search Link -->
                    <li class="nav-item">
                        <a class="nav-link font-heading <?php echo $darkModeState ?>col-text h6 <?php echo $darkModeState ?><?php echo basename($_SERVER['PHP_SELF']) == 'wedding-search.php' ? 'active' : ''; ?>"
                           href="wedding-search.php">Search</a>
                    </li>
                    <!-- More Info Link -->
                    <li class="nav-item">
                        <a class="nav-link font-heading <?php echo $darkModeState ?>col-text h6 <?php echo $darkModeState ?><?php echo basename($_SERVER['PHP_SELF']) == 'wedding-info.php' ? 'active' : ''; ?>"
                           href="wedding-info.php">More Info</a>
                    </li>
                </ul>
                <!-- Dark Mode Switch -->
                <div class="form-check form-switch">
                    <!-- Switch Input -->
                    <input class="form-check-input" type="checkbox" id="darkModeSwitch">
                    <!-- Switch Label -->
                    <label class="form-check-label font-body <?php echo $darkModeState ?>col-text" for="darkModeSwitch">Dark
                        Mode</label>
                </div>
            </div>
        </div>
    </nav>
</header>