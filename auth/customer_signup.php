<?php
require "../config/db.php";

$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$mobile   = trim($_POST['mobile']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$lat      = isset($_POST['latitude']) ? floatval($_POST['latitude']) : 0;
$lng      = isset($_POST['longitude']) ? floatval($_POST['longitude']) : 0;

/* ===================================
   1️⃣ CHECK IF MOBILE ALREADY EXISTS
=================================== */

$checkStmt = $conn->prepare("SELECT verified FROM customers WHERE mobile = ?");
$checkStmt->bind_param("s", $mobile);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    
    $row = $result->fetch_assoc();

    // If already verified, user already signed up
    if ($row['verified'] == 1) {
        die("Mobile number already registered.");
    } else {
        die("Please verify mobile number first.");
    }
}

/* ===================================
   2️⃣ INSERT NEW CUSTOMER (verified = 0 initially)
=================================== */

$stmt = $conn->prepare(
  "INSERT INTO customers (name, email, mobile, password, latitude, longitude, verified)
   VALUES (?, ?, ?, ?, ?, ?, 0)"
);

$stmt->bind_param("ssssdd", $name, $email, $mobile, $password, $lat, $lng);

if ($stmt->execute()) {
    header("Location: ../customer_login.html");
    exit;
} else {
    die("Signup failed: " . $conn->error);
}
?>