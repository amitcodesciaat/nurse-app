<?php
session_start();
require "../config/db.php";

if(!isset($_SESSION['admin_id'])) exit;

$name=$_POST['name'];
$mobile=$_POST['mobile'];

$stmt=$conn->prepare("INSERT INTO nurses (name,mobile) VALUES (?,?)");
$stmt->bind_param("ss",$name,$mobile);
$stmt->execute();

echo "added";
?>