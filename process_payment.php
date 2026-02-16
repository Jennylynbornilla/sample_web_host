<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bookingservices");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user details and booking details from the session
$address = $_SESSION['address'];
$city = $_SESSION['city'];
$state = $_SESSION['state'];
$zip = $_SESSION['zip'];
$booking_date = $_SESSION['booking_date'];
$booking_time = $_SESSION['booking_time'];
$selected_service = $_SESSION['service_type']; // Assuming the service details are stored in session
$total_amount = $_SESSION['total_amount'];

// Insert payment into the database
$stmt = $conn->prepare("INSERT INTO payments (booking_id, payment_method, payment_status) VALUES (?, ?, ?)");
$payment_method = 'GCash';
$payment_status = 'Pending';
$stmt->bind_param("iss", $_SESSION['booking_id'], $payment_method, $payment_status);
$stmt->execute();

header("Location: process_booking.php");
exit(); // Make sure to exit after the redirect
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'includes/header.php'; ?>

<body>  
    <div class="header">
        <div class="container">
        <?php include 'includes/navbar.php'; ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #6200ea;
        }
        .details, .payment-options {
            margin-bottom: 20px;
        }
        .qr-code img {
            max-width: 200px;
            margin: 10px 0;
        }
        .button {
            background: #6200ea;
            color: #fff;
            border: none;
            padding: 10px 20px;
            text-align: center;
            display: inline-block;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 10px;
        }
        .button:hover {
            background: #3700b3;
        }
        input[type="file"], input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Payment Confirmation</h2>
        
        <!-- User Details -->
        <div class="details">
            <h3>Booking Details</h3>

            <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
            <p><strong>City:</strong> <?php echo htmlspecialchars($city); ?></p>
            <p><strong>State:</strong> <?php echo htmlspecialchars($state); ?></p>
            <p><strong>Zip Code:</strong> <?php echo htmlspecialchars($zip); ?></p>
            <p><strong>Booking Date:</strong> <?php echo htmlspecialchars($booking_date); ?></p>
            <p><strong>Booking Time:</strong> <?php echo htmlspecialchars($booking_time); ?></p>
            <p><strong>Service:</strong> <?php echo htmlspecialchars($selected_service); ?></p>
            <p><strong>Total Amount:</strong> Php <?php echo htmlspecialchars($total_amount); ?></p>
        </div>
        
        <!-- Payment Method -->
        <div class="payment-options">
    <h3>Payment Method</h3>
    <form id="payment-form">
        <!-- Radio buttons for selecting payment method -->
        <label for="gcash">GCash</label>
        <input type="radio" id="gcash" name="payment_method" value="GCash" onclick="showPaymentOption('gcash')" checked>
        <label for="bank">Bank</label>
        <input type="radio" id="bank" name="payment_method" value="Bank" onclick="showPaymentOption('bank')">

        <!-- GCash Payment Section (Initially displayed) -->
        <div id="gcash-section" style="display: block;">
            <p>You selected <strong>GCash</strong>.</p>
            <!-- GCash QR code (example) -->
            <img src="images/gcash.png" alt="GCash QR Code" width="200">
            <br><br>
            <!-- Upload proof of payment and enter reference number -->
            <label for="gcash-image">Upload Half Payment Screenshot:</label>
            <input type="file" id="gcash-image" name="gcash_image">
            <br><br>
        </div>

        <!-- Bank Payment Section (Initially hidden) -->
        <div id="bank-section" style="display: none;">
            <p>You selected <strong>Bank Transfer</strong>.</p>
            <!-- Bank transfer details -->
            <p>Bank Details:</p>
            <ul>
                <li>Account Name: ABC Corporation</li>
                <li>Account Number: 1234567890</li>
                <li>Bank: Example Bank</li>
            </ul>
            <br><br>
            <!-- Upload proof of payment and enter reference number -->
            <label for="bank-image">Upload Bank Transfer Screenshot:</label>
            <input type="file" id="bank-image" name="bank_image">
            <br><br>

        </div>

        <button type="submit">Submit Payment</button>
    </form>
</div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

<script>
// JavaScript function to toggle between GCash and Bank payment sections
function showPaymentOption(paymentMethod) {
    if (paymentMethod === 'gcash') {
        document.getElementById('gcash-section').style.display = 'block';
        document.getElementById('bank-section').style.display = 'none';
    } else if (paymentMethod === 'bank') {
        document.getElementById('gcash-section').style.display = 'none';
        document.getElementById('bank-section').style.display = 'block';
    }
}
</script> 

</body>
</html>
