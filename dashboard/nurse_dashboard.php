<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['nurse_id'])) {
    header("Location: ../nurse-login.html");
    exit;
}

$nurse_id = $_SESSION['nurse_id'];

// Fetch nurse location
$nurseData = $conn->query("SELECT latitude, longitude FROM nurses WHERE id=$nurse_id")->fetch_assoc();
$nurse_lat = $nurseData['latitude'];
$nurse_lng = $nurseData['longitude'];

$sql = "
SELECT bookings.*, customers.name, customers.mobile
FROM bookings
JOIN customers ON bookings.customer_id = customers.id
WHERE nurse_id = $nurse_id
ORDER BY booking_date DESC
";

$result = $conn->query($sql);

function distance($lat1,$lon1,$lat2,$lon2){
    $earth=6371;
    $dLat=deg2rad($lat2-$lat1);
    $dLon=deg2rad($lon2-$lon1);
    $a=sin($dLat/2)*sin($dLat/2)+cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin($dLon/2)*sin($dLon/2);
    return $earth*(2*atan2(sqrt($a),sqrt(1-$a)));
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nurse Dashboard</title>

<style>
body {margin:0;font-family:Poppins;background:#f4f8fb;}
header {
background:linear-gradient(90deg,#007bff,#00c6ff);
color:white;padding:15px 30px;
display:flex;justify-content:space-between;align-items:center;
}
.container {padding:30px;}
.card {
background:white;padding:20px;border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
margin-bottom:20px;
}
table {width:100%;border-collapse:collapse;}
th,td {padding:12px;border-bottom:1px solid #ddd;text-align:left;}
th {background:#007bff;color:white;}
.status {padding:5px 10px;border-radius:20px;color:white;font-size:12px;}
.pending{background:orange;}
.accepted{background:green;}
.rejected{background:red;}
.completed{background:blue;}
.btn{padding:5px 10px;background:#28a745;color:white;text-decoration:none;border-radius:6px;}
</style>

<script>
setInterval(function(){
location.reload();
},10000);
</script>

</head>
<body>

<header>
<h3>Welcome, <?php echo $_SESSION['nurse_name']; ?></h3>
<a href="../auth/logout.php" style="color:white;">Logout</a>
</header>

<div class="container">

<div class="card">
<h2>Your Bookings</h2>

<table>
<tr>
<th>Customer</th>
<th>Mobile</th>
<th>Service Time</th>
<th>Distance</th>
<th>Map</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()): 
$dist = distance($nurse_lat,$nurse_lng,$row['customer_lat'],$row['customer_lng']);
?>

<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['mobile'] ?></td>
<td><?= date("d M Y h:i A",strtotime($row['booking_date'])) ?></td>
<td><?= round($dist,2) ?> KM</td>
<td>
<a target="_blank"
href="https://www.google.com/maps?q=<?= $row['customer_lat'] ?>,<?= $row['customer_lng'] ?>">
View Map
</a>
</td>
<td><span class="status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
<td>
<?php if($row['status']=="pending"): ?>
<a class="btn" href="../booking/update_status.php?id=<?= $row['id'] ?>&status=accepted">Accept</a>
<a class="btn" href="../booking/update_status.php?id=<?= $row['id'] ?>&status=rejected">Reject</a>
<?php elseif($row['status']=="accepted"): ?>
<a class="btn" href="../booking/update_status.php?id=<?= $row['id'] ?>&status=completed">Complete</a>
<?php else: ?>—
<?php endif; ?>
</td>
</tr>

<?php endwhile; ?>

</table>
</div>
</div>
</body>
</html>