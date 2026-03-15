<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../customer-login.html");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'];
$search = $_GET['search'] ?? '';

/* ================= CANCEL BOOKING ================= */
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $stmt = $conn->prepare("UPDATE bookings SET status='Cancelled' WHERE id=? AND customer_id=?");
    $stmt->bind_param("ii", $cancel_id, $customer_id);
    $stmt->execute();
    header("Location: customer_dashboard.php");
    exit;
}

/* ================= SEARCH NURSES ================= */
if ($search != '') {
    $stmt = $conn->prepare("SELECT * FROM nurses WHERE available = 1 AND proficiency LIKE ?");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $nurses = $stmt->get_result();
} else {
    $nurses = $conn->query("SELECT * FROM nurses WHERE available = 1");
}

/* ================= BOOKING COUNT ================= */
$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE customer_id=?");
$count_stmt->bind_param("i", $customer_id);
$count_stmt->execute();
$total_bookings = $count_stmt->get_result()->fetch_assoc()['total'];

/* ================= UPCOMING BOOKINGS ================= */
$upcoming_stmt = $conn->prepare("SELECT COUNT(*) as upcoming FROM bookings WHERE customer_id=? AND status IN ('Pending','Approved')");
$upcoming_stmt->bind_param("i", $customer_id);
$upcoming_stmt->execute();
$upcoming = $upcoming_stmt->get_result()->fetch_assoc()['upcoming'];

/* ================= BOOKING HISTORY ================= */
$history_stmt = $conn->prepare("
    SELECT bookings.*, nurses.name 
    FROM bookings 
    JOIN nurses ON bookings.nurse_id = nurses.id 
    WHERE bookings.customer_id=? 
    ORDER BY booking_date DESC
");
$history_stmt->bind_param("i", $customer_id);
$history_stmt->execute();
$booking_history = $history_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f4f8fb;
}

/* HEADER */
.header {
    background: linear-gradient(90deg, #007bff, #00c6ff);
    color: white;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header h2 { margin: 0; }

.logout {
    color: white;
    text-decoration: none;
    font-weight: 500;
}

/* CONTAINER */
.container {
    width: 90%;
    margin: 30px auto;
}

/* SUMMARY CARDS */
.summary {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.summary-card {
    flex: 1;
    min-width: 200px;
    background: linear-gradient(90deg,#28a745,#20c997);
    color: white;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
}

.summary-card h2 {
    margin: 0;
    font-size: 30px;
}

/* SEARCH */
.search-box {
    margin-bottom: 30px;
}

.search-box input {
    padding: 10px;
    width: 250px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.search-box button {
    padding: 10px 15px;
    border-radius: 6px;
    border: none;
    background: #007bff;
    color: white;
    cursor: pointer;
}

.search-box button:hover {
    background: #0056b3;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.card h3 {
    margin-top: 0;
    color: #007bff;
}

/* BADGE */
.badge {
    display: inline-block;
    padding: 5px 10px;
    background: #28a745;
    color: white;
    border-radius: 20px;
    font-size: 12px;
    margin-bottom: 10px;
}

/* STATUS */
.status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status.pending { background: #ffc107; color: black; }
.status.approved { background: #17a2b8; color: white; }
.status.completed { background: #28a745; color: white; }
.status.cancelled { background: #dc3545; color: white; }

/* BUTTON */
.btn {
    background: linear-gradient(90deg,#28a745,#20c997);
    color: white;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    margin-top: 10px;
}

.btn-danger {
    background: #dc3545;
}

.btn:hover { opacity: 0.9; }

/* RESPONSIVE */
@media(max-width:768px){
    .header { flex-direction: column; gap:10px; }
    .search-box input { width: 100%; margin-bottom: 10px; }
}
</style>

</head>
<body>

<div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($customer_name); ?></h2>
    <a class="logout" href="../auth/logout.php">Logout</a>
</div>

<div class="container">

<!-- SUMMARY -->
<div class="summary">
    <div class="summary-card">
        <h2><?php echo $total_bookings; ?></h2>
        <p>Total Bookings</p>
    </div>
    <div class="summary-card">
        <h2><?php echo $upcoming; ?></h2>
        <p>Upcoming Bookings</p>
    </div>
</div>

<h3>Search Nurse by Specialization</h3>
<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="ICU, General, Emergency..." value="<?php echo htmlspecialchars($search); ?>">
    <button>Search</button>
</form>

<h3>Available Nurses</h3>

<div class="grid">
<?php if ($nurses->num_rows == 0): ?>
    <p>No nurses available.</p>
<?php endif; ?>

<?php while ($nurse = $nurses->fetch_assoc()): ?>
<div class="card">
    <div class="badge">Available</div>
    <h3><?php echo $nurse['name']; ?></h3>
    <p><b>Degree:</b> <?php echo $nurse['degree']; ?></p>
    <p><b>Experience:</b> <?php echo $nurse['experience']; ?> years</p>
    <p><b>Specialization:</b> <?php echo $nurse['proficiency']; ?></p>
    <p><b>Location:</b> <?php echo $nurse['address']; ?></p>
    <a href="../booking/booking_form.php?nurse_id=<?php echo $nurse['id']; ?>">
        <button class="btn">Book Now</button>
    </a>
</div>
<?php endwhile; ?>
</div>

<h3 style="margin-top:50px;">Your Booking History</h3>

<div class="grid">
<?php if ($booking_history->num_rows == 0): ?>
    <p>You have not booked any nurse yet.</p>
<?php endif; ?>

<?php while ($row = $booking_history->fetch_assoc()): ?>
<div class="card">
    <h3><?php echo $row['name']; ?></h3>
    <p><b>Date:</b> <?php echo date("d M Y, h:i A", strtotime($row['booking_date'])); ?></p>
    <p>
        <b>Status:</b>
        <span class="status <?php echo strtolower($row['status']); ?>">
            <?php echo $row['status']; ?>
        </span>
    </p>

    <?php if ($row['status'] == 'Pending'): ?>
        <a href="?cancel_id=<?php echo $row['id']; ?>">
            <button class="btn btn-danger">Cancel Booking</button>
        </a>
    <?php endif; ?>

</div>
<?php endwhile; ?>
</div>

</div>

</body>
</html>