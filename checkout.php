<?php
session_start();

// Make sure the booking_id is set in the session
if (!isset($_SESSION['booking_id'])) {
    echo "Invalid access. Please complete the payment process first.";
    exit();
}

$conn = new mysqli("localhost", "root", "", "bookingservices");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get payment details
$booking_id = $_SESSION['booking_id'];
$result = $conn->query("SELECT * FROM payments WHERE booking_id = $booking_id");
$payment = $result->fetch_assoc();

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
           <h3>Payment Summary</h3>
        </div>
<body>
    <p>Payment Method: <?php echo htmlspecialchars($payment['payment_method']); ?></p>
    <p>Payment Status: <?php echo htmlspecialchars($payment['payment_status']); ?></p>
    <br>
    <br>
    <?php if ($payment['payment_status'] == 'Pending') { ?>
        <p><strong>Important Reminder:</strong> Services will not be booked unless the 50% down payment is made. <br>
        The booking will only be confirmed once the 50% down payment is received, and a confirmation will be sent to your Gmail.</p>
    <?php } else { ?>
        <p><strong>Confirmation:</strong> Your booking has been confirmed! You will receive a confirmation message via email and text shortly.</p>
    <?php } ?><br><br>    <br>

    <?php
    if ($payment['payment_method'] == 'Bank') {
        echo "Bank Reference " . htmlspecialchars($payment['bank_ref']) . "<br>";
    }
    ?>
    </div>
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- javascript -->
    <script>
        var MenuItems = document.getElementById("MenuItems");
        MenuItems.style.maxHeight = "0px";
        function menutoggle() {
            if (MenuItems.style.maxHeight == "0px") {
                MenuItems.style.maxHeight = "200px"
            }
            else {
                MenuItems.style.maxHeight = "0px"
            }
        }
    </script>
</body>
</html>
