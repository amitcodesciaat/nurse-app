<?php
require "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

/* Validate required fields */
$fields = ['name','email','mobile','password','degree','experience','proficiency','address'];
foreach ($fields as $field) {
    if (empty($_POST[$field])) {
        die("Missing field: $field");
    }
}

$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$degree = $_POST['degree'];
$experience = (int)$_POST['experience'];
$proficiency = $_POST['proficiency'];
$address = $_POST['address'];

/* Insert nurse */
$stmt = $conn->prepare(
    "INSERT INTO nurses 
    (name,email,mobile,password,degree,experience,proficiency,address)
    VALUES (?,?,?,?,?,?,?,?)"
);

$stmt->bind_param(
    "ssssisss",
    $name,
    $email,
    $mobile,
    $password,
    $degree,
    $experience,
    $proficiency,
    $address
);

// if ($stmt->execute()) {
//     // ✅ Redirect to login page with success flag
//     header("Location: ../nurse-login.html?signup=success");
//     exit;
// } 
if ($stmt->execute()) {
    echo "
    <script>
      alert('Signup successful!');
      window.location.href = '../nurse-login.html';
    </script>
    ";
    exit;
}else {
    echo "Error: " . $stmt->error;
}
// if ($stmt->execute()) {
//     echo "Signup successful";
// } else {
//     echo "Error: " . $stmt->error;
// }
?>
