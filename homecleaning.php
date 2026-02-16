<?php 
session_start(); 
if (!isset($_SESSION['username'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'includes/header.php'; ?>

<head>
    <style>
        body {
            background: radial-gradient(#fff, #f5e1fd);
            margin-top: 0px;
            padding: 0px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php include 'includes/navbar.php'; ?>
    </div>

    <!-- Step 1: Home Cleaning Booking -->
    <div class="small-container">
        <div class="row row-2">
            <h2>Home Cleaning Booking</h2>
        </div>

        <form action="collectuserdetails.php" method="POST">
            <h3>Select the type of cleaning service you need:</h3>

            <!-- Cleaning service options -->
            <div class="cleaning-options">
                <label>
                    <input type="radio" name="service_type" value="Basic Cleaning - 1 Cleaner" required> 
                    <h3>Basic Cleaning - 1 Cleaner</h3>
                    <h4>Starting from Php 500.00 (3 hours)</h4>
                    <h4>Inclusions:</h4><br>
                    <p>
                        Sweeping and mopping of all floors<br>
                        Dusting of all surfaces (tables, shelves, counters, etc.)<br>
                        Cleaning of windows and mirrors<br>
                        Tidying up common areas (living room, bedrooms, etc.)<br>
                        Removal of trash from all rooms<br>
                    </p>
                </label><br>

                <label>
                    <input type="radio" name="service_type" value="Basic Cleaning - 2 Cleaners" required> 
                    <h3>Basic Cleaning - 2 Cleaners</h3>
                    <h4>Starting from Php 1000.00 (3 hours)</h4>
                    <h4>Inclusions:</h4><br>
                    <p>
                        Sweeping and mopping of all floors<br>
                        Dusting of all surfaces (tables, shelves, counters, etc.)<br>
                        Cleaning of windows and mirrors<br>
                        Cleaning of kitchen counters, stovetops, and sinks<br>
                        Tidying up common areas (living room, bedrooms, etc.)<br>
                        Cleaning of bathroom surfaces (sink, mirror, shower, and toilet)<br>
                        Removal of trash from all rooms<br>
                        Cleaning under furniture<br>
                    </p>
                </label><br>

                <label>
                    <input type="radio" name="service_type" value="Deep Cleaning - 4 Cleaners" required> 
                    <h3>Deep Cleaning - 4 Cleaners</h3>
                    <h4>Starting from Php 1,500.00 (3 hours)</h4>
                    <h4>Includes all basic cleaning tasks, plus:</h4><br>
                    <p>
                        Scrubbing of bathroom tiles<br>
                        Cleaning and disinfecting behind appliances<br>
                        Cleaning under furniture<br>
                        Detailed dusting of baseboards, light fixtures, and vents<br>
                        Washing of walls<br>
                        Carpet cleaning or vacuuming of upholstered furniture<br>
                        Window and glass door washing (inside and out)<br>
                    </p>
                </label><br><br>
            </div>

            <!-- Custom styled Next Button -->
            <input type="submit" value="Next" class="btn-custom-next">
        </form>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

</body>
</html>
