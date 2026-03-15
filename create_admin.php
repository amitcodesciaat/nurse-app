<?php
require "config/db.php";

$name = "Super Admin";
$email = "admin@healthcare.com";
$password = password_hash("Admin@123", PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admins (name,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$name,$email,$password);
$stmt->execute();

echo "Admin Created";
?>