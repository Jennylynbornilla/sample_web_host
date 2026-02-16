<?php session_start(); ?>


<!DOCTYPE html>
<html lang="en">
<?php include 'includes/header.php'; ?>

<head>
    <style>
        body {
            background: radial-gradient(#fff, #f5e1fd);
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php include 'includes/navbar.php'; ?>
    </div>

    <div class="small-container">
        <div class="row row-2">
            <h2>Enter Your Details</h2>
        </div>

        <form action="process_userdetails.php" method="POST">
            <h3>Booking Details</h3>
            <p>Name: <input type="text" name="name" required /></p>
            <p>Address: <input type="text" name="address" required /></p>
            <p>City: <input type="text" name="city" required /></p>
            <p>State: <input type="text" name="state" required /></p>
            <p>Zip Code: <input type="text" name="zip" required /></p>
            <label for="booking_date">Select Date:</label>
            <input type="date" id="booking_date" name="booking_date" required><br>
            <label for="booking_time">Select Time:</label>
            <input type="time" id="booking_time" name="booking_time" required><br>

            <div class="button-container">
                <button type="submit" class="check-out">Check Out</button>
            </div>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>
