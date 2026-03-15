<?php
require "../config/db.php";

$nurse_id = $_SESSION['nurse_id'];

/* Total appointments today */
$today = date("Y-m-d");

$appointments = $conn->query(
    "SELECT COUNT(*) AS total 
     FROM appointments 
     WHERE nurse_id = $nurse_id AND appointment_date = '$today'"
)->fetch_assoc();

/* Completed patients */
$patients = $conn->query(
    "SELECT COUNT(*) AS done 
     FROM appointments 
     WHERE nurse_id = $nurse_id AND status='completed'"
)->fetch_assoc();

/* Upcoming appointments */
$upcoming = $conn->query(
    "SELECT p.name, a.appointment_time, a.service
     FROM appointments a
     JOIN patients p ON p.id = a.patient_id
     WHERE a.nurse_id = $nurse_id
     ORDER BY a.appointment_time ASC
     LIMIT 5"
);
?>

<h3>Today's Appointments: <?php echo $appointments['total']; ?></h3>
<h3>Patients Attended: <?php echo $patients['done']; ?></h3>

<table border="1">
<tr>
  <th>Patient</th>
  <th>Time</th>
  <th>Service</th>
</tr>

<?php while ($row = $upcoming->fetch_assoc()) { ?>
<tr>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['appointment_time']; ?></td>
  <td><?php echo $row['service']; ?></td>
</tr>
<?php } ?>
</table>
