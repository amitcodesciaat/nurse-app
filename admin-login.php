<?php
session_start();
require "config/db.php";

if ($_SERVER["REQUEST_METHOD"]=="POST") {

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM admins WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows==1){
  $admin=$result->fetch_assoc();

  if(password_verify($password,$admin['password'])){
    $_SESSION['admin_id']=$admin['id'];
    $_SESSION['admin_name']=$admin['name'];
    header("Location: dashboard/admin_dashboard.php");
    exit;
  }
}

$error="Invalid Login";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{font-family:Arial;background:linear-gradient(135deg,#1e88e5,#26c6da);display:flex;justify-content:center;align-items:center;height:100vh}
.box{background:#fff;padding:40px;border-radius:12px;width:350px}
input{width:100%;padding:10px;margin:10px 0;border:1px solid #ccc;border-radius:6px}
button{width:100%;padding:12px;background:#1e88e5;color:#fff;border:none;border-radius:6px}
</style>
</head>
<body>
<div class="box">
<h2>Admin Login</h2>
<form method="POST">
<input type="email" name="email" required placeholder="Email">
<input type="password" name="password" required placeholder="Password">
<button>Login</button>
</form>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</div>
</body>
</html>