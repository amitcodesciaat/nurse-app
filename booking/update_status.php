<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['nurse_id'])) {
    die("Unauthorized");
}

$id = $_GET['id'] ?? null;
$status = $_GET['status'] ?? null;

$allowed = ['accepted','rejected','completed'];

if (!$id || !in_array($status, $allowed)) {
    die("Invalid request");
}

$stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=? AND nurse_id=?");
$stmt->bind_param("sii", $status, $id, $_SESSION['nurse_id']);
$stmt->execute();

header("Location: ../dashboard/nurse_dashboard.php");
exit;