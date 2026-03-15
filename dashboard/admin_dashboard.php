<?php
session_start();
require "../config/db.php";

if(!isset($_SESSION['admin_id'])){
header("Location: ../admin-login.php");
exit;
}

/* DASHBOARD STATS */

$totalCustomers = $conn->query("SELECT COUNT(*) as total FROM customers")->fetch_assoc()['total'];

$totalNurses = $conn->query("SELECT COUNT(*) as total FROM nurses")->fetch_assoc()['total'];

$totalBookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];

$totalCompleted = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='completed'")->fetch_assoc()['total'];

$revenue = $totalCompleted * 100;


/* CUSTOMER DATA */

$customers = $conn->query("
SELECT c.id,c.name,c.mobile,
COUNT(b.id) as total_bookings
FROM customers c
LEFT JOIN bookings b ON b.customer_id = c.id
GROUP BY c.id
ORDER BY c.id DESC
");


/* NURSE DATA */

// $nurses = $conn->query("
// SELECT n.id,n.name,n.mobile,n.experience,n.specialization,
// COUNT(b.id) as total_bookings,
// COUNT(CASE WHEN b.status='completed' THEN 1 END) as completed_bookings
// FROM nurses n
// LEFT JOIN bookings b ON b.nurse_id = n.id
// GROUP BY n.id
// ORDER BY n.id DESC
// ");
$nurses = $conn->query("
SELECT n.id,n.name,n.mobile,
COUNT(b.id) as total_bookings,
COUNT(CASE WHEN b.status='completed' THEN 1 END) as completed_bookings
FROM nurses n
LEFT JOIN bookings b ON b.nurse_id = n.id
GROUP BY n.id
ORDER BY n.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

body{
font-family:'Segoe UI';
background:#f4f6fb;
margin:0;
}

/* HEADER */

header{
background:linear-gradient(90deg,#1976d2,#26c6da);
color:white;
padding:18px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}

header a{
color:white;
text-decoration:none;
font-weight:500;
}

/* CONTAINER */

.container{
padding:30px;
}

/* STATS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
margin-bottom:30px;
}

.stat-card{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 4px 10px rgba(0,0,0,0.06);
text-align:center;
}

.stat-card h2{
margin:0;
color:#1976d2;
font-size:28px;
}

/* MAIN GRID */

.main-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:25px;
}

/* CARDS */

.card{
background:white;
border-radius:12px;
padding:18px;
margin-bottom:15px;
box-shadow:0 3px 10px rgba(0,0,0,0.06);
transition:.2s;
}

.card:hover{
transform:translateY(-3px);
}

.name{
font-weight:600;
font-size:18px;
margin-bottom:6px;
}

.meta{
color:#666;
font-size:14px;
margin-top:4px;
}

/* BUTTONS */

.actions{
margin-top:10px;
}

.btn{
border:none;
padding:6px 12px;
border-radius:6px;
cursor:pointer;
font-size:13px;
margin-right:5px;
}

.view{background:#1976d2;color:white;}
.delete{background:#e53935;color:white;}
.pdf{background:#43a047;color:white;}

/* DARK MODE */

.dark{
background:#121212;
color:white;
}

.dark .card,
.dark .stat-card{
background:#1f1f1f;
color:white;
}

.dark header{
background:#000;
}

/* MODAL */

.modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,.6);
justify-content:center;
align-items:center;
}

.modal-box{
background:white;
padding:25px;
border-radius:10px;
width:70%;
max-height:80%;
overflow:auto;
}

</style>

</head>

<body>

<header>

<h2>Admin Panel</h2>

<div>
<button onclick="toggleDark()">Dark Mode</button>
<a href="../auth/logout.php">Logout</a>
</div>

</header>

<div class="container">

<!-- STATS -->

<div class="stats">

<div class="stat-card">
<h2><?php echo $totalCustomers ?></h2>
<p>Total Customers</p>
</div>

<div class="stat-card">
<h2><?php echo $totalNurses ?></h2>
<p>Total Nurses</p>
</div>

<div class="stat-card">
<h2><?php echo $totalBookings ?></h2>
<p>Total Bookings</p>
</div>

<div class="stat-card">
<h2>₹<?php echo $revenue ?></h2>
<p>Total Revenue</p>
</div>

</div>

<!-- GRID -->

<div class="main-grid">

<!-- CUSTOMERS -->

<div>

<h3>Customers</h3>

<?php while($c=$customers->fetch_assoc()): ?>

<div class="card">

<div class="name"><?php echo $c['name']; ?></div>

<div class="meta">📞 <?php echo $c['mobile']; ?></div>

<div class="meta">Bookings: <?php echo $c['total_bookings']; ?></div>

<div class="actions">

<button class="btn view"
onclick="viewBookings(<?php echo $c['id']; ?>)">
View
</button>

<button class="btn delete"
onclick="deleteUser('customer',<?php echo $c['id']; ?>)">
Delete
</button>

</div>

</div>

<?php endwhile; ?>

</div>

<!-- NURSES -->

<div>

<h3>Nurses</h3>

<?php while($n=$nurses->fetch_assoc()): 

$specialization = $n['specialization'] ?? 'General';
$experience = $n['experience'] ?? 0;
$revenueNurse = $n['completed_bookings'] * 100;

?>

<div class="card">

<div class="name"><?php echo $n['name']; ?></div>

<div class="meta">Experience: <?php echo $experience ?> yrs</div>

<div class="meta">Specialization: <?php echo $specialization ?></div>

<div class="meta">Bookings: <?php echo $n['total_bookings']; ?></div>

<div class="meta">Revenue: ₹<?php echo $revenueNurse; ?></div>

<div class="actions">

<button class="btn view"
onclick="viewNurseBookings(<?php echo $n['id']; ?>)">
View
</button>

<button class="btn delete"
onclick="deleteUser('nurse',<?php echo $n['id']; ?>)">
Delete
</button>

<button class="btn pdf"
onclick="exportPDF('nurse',<?php echo $n['id']; ?>)">
PDF
</button>

</div>

</div>

<?php endwhile; ?>

</div>

</div>

</div>

<!-- MODAL -->

<div class="modal" id="modal">
<div class="modal-box" id="modalContent"></div>
</div>

<script>

function toggleDark(){
document.body.classList.toggle("dark");
}

/* VIEW BOOKINGS */

function viewBookings(id){

fetch("view_bookings.php?customer_id="+id)
.then(res=>res.text())
.then(data=>{
document.getElementById("modalContent").innerHTML=data;
document.getElementById("modal").style.display="flex";
});

}

/* VIEW NURSE BOOKINGS */

function viewNurseBookings(id){

fetch("view_bookings.php?nurse_id="+id)
.then(res=>res.text())
.then(data=>{
document.getElementById("modalContent").innerHTML=data;
document.getElementById("modal").style.display="flex";
});

}

/* DELETE */

function deleteUser(type,id){

if(confirm("Delete this user?")){

fetch("delete_user.php",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:"type="+type+"&id="+id
})
.then(()=>location.reload());

}

}

/* EXPORT PDF */

function exportPDF(type,id){
window.open("export_pdf.php?type="+type+"&id="+id,"_blank");
}

/* CLOSE MODAL */

document.getElementById("modal").onclick=function(){
this.style.display="none";
}

</script>

</body>
</html>