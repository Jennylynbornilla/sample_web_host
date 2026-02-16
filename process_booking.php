<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bookingservices");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Calculate total_amount
$total_amount = 0;

// Check service type and set total amount based on selected service
if ($_SESSION['service_type'] == "Basic Cleaning - 1 Cleaner") {
    $total_amount += 500;
} elseif ($_SESSION['service_type'] == "Basic Cleaning - 2 Cleaners") {
    $total_amount += 1000;
} elseif ($_SESSION['service_type'] == "Deep Cleaning - 4 Cleaners") {
    $total_amount += 1500;
}

// Add extra charge for cleaning products
if ($_SESSION['cleaning_products'] == "Yes") {
    $total_amount += 250;
}

// Insert into bookings table
$stmt = $conn->prepare("INSERT INTO bookings (user_id, service_type, booking_date, booking_time, cleaning_products, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
$user_id = 1; // Example user ID (replace with actual user ID if needed)
$stmt->bind_param("issssi", $user_id, $_SESSION['service_type'], $_SESSION['booking_date'], $_SESSION['booking_time'], $_SESSION['cleaning_products'], $total_amount);
$stmt->execute();
$booking_id = $stmt->insert_id;

// Save booking ID in session for payment
$_SESSION['booking_id'] = $booking_id;

header("Location: process_payment.php");
exit();
?>
