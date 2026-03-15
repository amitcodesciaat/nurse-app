<?php
session_start();
require "config/db.php";

if (!isset($_SESSION['customer_id'])) {
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$lat = $data['lat'];
$lng = $data['lng'];

$stmt = $conn->prepare(
  "UPDATE customers SET latitude=?, longitude=? WHERE id=?"
);
$stmt->bind_param("ddi", $lat, $lng, $_SESSION['customer_id']);
$stmt->execute();
