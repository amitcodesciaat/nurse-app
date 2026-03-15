<?php
session_start();
require "../config/db.php";

$login    = trim($_POST['login']);
$password = $_POST['password']; 
$stmt = $conn->prepare(
  "SELECT * FROM customers WHERE email = ? OR mobile = ?"
);
$stmt->bind_param("ss", $login, $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Customer not found");
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    die("Wrong password");
}

$_SESSION['customer_id']   = $user['id'];
$_SESSION['customer_name'] = $user['name'];

header("Location: ../dashboard/customer_dashboard.php");
exit;
