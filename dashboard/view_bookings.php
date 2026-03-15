<?php
require "../config/db.php";

if(isset($_GET['customer_id'])){
$id=(int)$_GET['customer_id'];
$q=$conn->query("SELECT b.*, n.name as nurse FROM bookings b 
JOIN nurses n ON n.id=b.nurse_id 
WHERE b.customer_id=$id");
}

if(isset($_GET['nurse_id'])){
$id=(int)$_GET['nurse_id'];
$q=$conn->query("SELECT b.*, c.name as customer FROM bookings b 
JOIN customers c ON c.id=b.customer_id 
WHERE b.nurse_id=$id");
}

echo "<h3>Booking Details</h3><table border='1' width='100%'><tr>
<th>Date</th><th>Status</th></tr>";

while($row=$q->fetch_assoc()){
echo "<tr>
<td>".$row['booking_date']."</td>
<td>".$row['status']."</td>
</tr>";
}

echo "</table>";
?>