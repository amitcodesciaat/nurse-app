<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../customer-login.html");
    exit;
}

$nurse_id = $_GET['nurse_id'] ?? null;
if (!$nurse_id) {
    die("Invalid nurse selection");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Nurse</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f8fb;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.card {
    background: white;
    padding: 30px;
    width: 400px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

h2 {
    margin-bottom: 20px;
    color: #007bff;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #28a745, #20c997);
    border: none;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    opacity: 0.9;
}
</style>

<script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById("latitude").value = position.coords.latitude;
            document.getElementById("longitude").value = position.coords.longitude;
        });
    } else {
        alert("Geolocation not supported");
    }
}

window.onload = getLocation;
</script>

</head>
<body>

<div class="card">
<h2>Book Nurse</h2>

<form action="../booking/book_nurse.php" method="POST">

<input type="hidden" name="nurse_id" value="<?php echo $nurse_id; ?>">
<input type="hidden" name="latitude" id="latitude">
<input type="hidden" name="longitude" id="longitude">

<label>Select Date & Time</label>
<input type="datetime-local" name="booking_datetime" required>

<label>Patient Problem (Optional)</label>
<textarea name="notes" rows="3"></textarea>

<button type="submit">Confirm Booking</button>

</form>
</div>

</body>
</html>