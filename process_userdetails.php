<?php
session_start();

$_SESSION['full_name'] = $_POST['full_name'];
$_SESSION['address'] = $_POST['address'];
$_SESSION['city'] = $_POST['city'];
$_SESSION['state'] = $_POST['state'];
$_SESSION['zip'] = $_POST['zip'];
$_SESSION['booking_date'] = $_POST['booking_date'];
$_SESSION['booking_time'] = $_POST['booking_time'];

header("Location: process_booking.php");
exit();
?>
