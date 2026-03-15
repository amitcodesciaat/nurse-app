<?php
session_start();
require "../config/db.php";



// Check if nurse already booked at same time
$check = $conn->prepare("
SELECT id FROM bookings 
WHERE nurse_id = ? 
AND booking_date = ? 
AND status IN ('pending','accepted')
");

$check->bind_param("is", $nurse_id, $booking_date);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("This nurse is already booked at this time. Please choose another time.");
}

if (!isset($_SESSION['customer_id'])) {
    die("Please login first");
}

$customer_id = $_SESSION['customer_id'];
$nurse_id    = $_POST['nurse_id'] ?? null;
$lat         = $_POST['latitude'] ?? 0;
$lng         = $_POST['longitude'] ?? 0;
$booking_dt  = $_POST['booking_datetime'] ?? null;

if (!$nurse_id || !$booking_dt) {
    die("Invalid booking request");
}

/* Convert datetime-local to MySQL format */
$booking_date = date("Y-m-d H:i:s", strtotime($booking_dt));

$stmt = $conn->prepare("
INSERT INTO bookings 
(customer_id, nurse_id, customer_lat, customer_lng, status, booking_date, created_at) 
VALUES (?, ?, ?, ?, 'pending', ?, NOW())
");

$stmt->bind_param("iidds", $customer_id, $nurse_id, $lat, $lng, $booking_date);

if ($stmt->execute()) {
    header("Location: ../dashboard/customer_dashboard.php?success=1");
    exit;
} else {
    die("Booking failed: " . $conn->error);
}