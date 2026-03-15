<?php
session_start();
require "../config/db.php";

$login = trim($_POST['login']);
$password = $_POST['password'];

$stmt = $conn->prepare(
    "SELECT * FROM nurses
     WHERE LOWER(TRIM(email)) = LOWER(?) 
        OR TRIM(mobile) = ?"
);

$stmt->bind_param("ss", $login, $login);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("User not found");
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    die("Invalid password");
}

$_SESSION['nurse_id'] = $user['id'];
$_SESSION['nurse_name'] = $user['name'];

header("Location: ../dashboard/nurse_dashboard.php");
exit;
?>
