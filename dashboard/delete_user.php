<?php
session_start();
require "../config/db.php";

if(!isset($_SESSION['admin_id'])) exit;

$type=$_POST['type'] ?? '';
$id=(int)$_POST['id'];

if($type=="customer"){
$stmt=$conn->prepare("DELETE FROM customers WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
}

if($type=="nurse"){
$stmt=$conn->prepare("DELETE FROM nurses WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
}

echo "success";
?>