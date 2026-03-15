<?php include("config/db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HealthCare Connect</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif}
body{background:#f3f6f9;color:#1f2937}

/* ================= NAVBAR ================= */
nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 8%;
background:#fff;
box-shadow:0 2px 15px rgba(0,0,0,0.05);
position:relative;
}

.logo{
font-weight:700;
color:#16a085;
font-size:20px;
}

nav ul{
display:flex;
gap:25px;
list-style:none;
}

nav ul li a{
text-decoration:none;
color:#555;
font-weight:500;
}

.nav-btns a{
margin-left:15px;
text-decoration:none;
font-weight:600;
}

.login{color:#16a085}

.signup{
background:#16a085;
color:#fff;
padding:8px 14px;
border-radius:8px;
}

/* Hamburger */
.menu-toggle{
display:none;
font-size:28px;
cursor:pointer;
}

/* ================= HERO ================= */
.hero{
display:flex;
align-items:center;
justify-content:space-between;
padding:80px 8%;
flex-wrap:wrap;
}

.hero-left{flex:1;min-width:320px}

.badge{
display:inline-block;
background:#e6f7f4;
color:#16a085;
padding:6px 14px;
border-radius:20px;
font-size:13px;
margin-bottom:20px
}

.hero-left h1{
font-size:42px;
margin-bottom:20px;
}

.hero-left span{color:#16a085}

.hero-left p{
color:#6b7280;
margin-bottom:25px
}

.hero-buttons a{
padding:12px 22px;
border-radius:8px;
text-decoration:none;
font-weight:600;
margin-right:15px
}

.primary{background:#16a085;color:#fff}
.secondary{border:2px solid #16a085;color:#16a085}

.rating{
margin-top:20px;
font-size:14px;
color:#777
}

.hero-right{
flex:1;
text-align:center;
min-width:300px
}

.hero-right img{
width:90%;
border-radius:18px;
box-shadow:0 20px 50px rgba(0,0,0,0.15);
}

/* ================= ROLE CARDS ================= */
.roles{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
padding:0 8%;
margin-top:20px;
}

.role-card{
background:#fff;
padding:25px;
border-radius:14px;
box-shadow:0 10px 25px rgba(0,0,0,0.07);
}

.role-card h4{margin-bottom:8px}
.role-card p{font-size:14px;color:#6b7280;margin-bottom:10px}
.role-card a{color:#16a085;font-weight:600;text-decoration:none;font-size:14px}

/* ================= SERVICES ================= */
.services{
padding:80px 8%;
text-align:center
}

.services h2{margin-bottom:10px}
.services p{color:#6b7280;margin-bottom:40px}

.service-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
}

.service-card{
background:#fff;
padding:25px;
border-radius:14px;
box-shadow:0 10px 25px rgba(0,0,0,0.07);
}

.service-card h4{margin-bottom:8px}
.service-card p{font-size:14px;color:#6b7280;margin-bottom:8px} 

.tag{
display:inline-block;
background:#e6f7f4;
color:#16a085;
padding:4px 10px;
border-radius:20px;
font-size:12px
}

/* ================= STATS ================= */
.stats{
background:#0f172a;
color:#fff;
margin:60px 8%;
border-radius:18px;
display:flex;
justify-content:space-around;
padding:40px 20px;
text-align:center;
flex-wrap:wrap;
}

.stats div{margin:10px}
.stats h3{font-size:26px}

/* ================= TESTIMONIALS ================= */
.testimonials{
padding:80px 8%;
text-align:center
}

.testimonial-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-top:40px;
}

.testimonial{
background:#fff;
padding:25px;
border-radius:14px;
box-shadow:0 8px 20px rgba(0,0,0,0.07);
}

.testimonial p{font-size:14px;color:#555;margin-bottom:10px}
.testimonial h4{font-size:14px}

/* ================= CTA ================= */
.cta{
background:#16a085;
color:#fff;
margin:60px 8%;
padding:60px 20px;
border-radius:18px;
text-align:center;
}

.cta a{
display:inline-block;
margin-top:20px;
background:#fff;
color:#16a085;
padding:12px 25px;
border-radius:8px;
text-decoration:none;
font-weight:600;
}

/* ================= FOOTER ================= */
footer{
background:#0f172a;
color:#d1d5db;
padding:60px 8%;
}

.footer-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:30px;
}

footer h4{margin-bottom:15px;color:#fff}
footer ul{list-style:none}
footer ul li{margin-bottom:8px;font-size:14px}
footer ul li a{text-decoration:none;color:#d1d5db}

.copy{
text-align:center;
margin-top:30px;
font-size:13px
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){

.menu-toggle{display:block;}

nav ul{
position:absolute;
top:70px;
left:0;
width:100%;
background:#fff;
flex-direction:column;
align-items:center;
gap:20px;
padding:20px 0;
display:none;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

nav ul.active{display:flex;}

.nav-btns{display:none;}

.hero{
flex-direction:column;
text-align:center
}

.hero-right img{
width:100%;
margin-top:30px
}

.stats{flex-direction:column}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
<div class="logo">HealthCareConnect</div>

<div class="menu-toggle" id="menu-toggle">☰</div>

<ul id="nav-links">
<li><a href="#">Home</a></li>
<li><a href="#">Services</a></li>
<li><a href="#">Find a Nurse</a></li>
<li><a href="#">Ambulance</a></li>
<li><a href="#">Contact</a></li>
<li><a href="#" class="login">Login</a></li>
<li><a href="#" class="signup">Sign Up</a></li>
</ul>

<div class="nav-btns">
<a href="#" class="login">Login</a>
<a href="#" class="signup">Sign Up</a>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="hero-left">
<div class="badge">#1 Trusted Healthcare Platform</div>
<h1>Expert Healthcare <br><span>at Your Doorstep</span></h1>
<p>Book professional nurses, ambulance services, and pharmacy delivery instantly.</p>
<div class="hero-buttons">
<a href="#" class="primary">Book a Service</a>
<a href="#" class="secondary">Explore Services</a>
</div>
<div class="rating">⭐ Trusted by 10,000+ patients</div>
</div>

<div class="hero-right">
<img src="images/dr_home.png" alt="">
</div>
</section>

<!-- ROLE CARDS -->
<div class="roles">
<div class="role-card">
<h4>Customer</h4>
<p>Book nurses, medicines & ambulance</p>
<a href="#">Get Started →</a>
</div>
<div class="role-card">
<h4>Nurse</h4>
<p>Join & provide care services</p>
<a href="#">Get Started →</a>
</div>
<div class="role-card">
<h4>Admin</h4>
<p>Manage platform operations</p>
<a href="#">Get Started →</a>
</div>
</div>

<!-- SERVICES -->
<section class="services">
<h2>Comprehensive Healthcare Services</h2>
<p>Choose from our wide range of professional services</p>

<div class="service-grid">
<div class="service-card">
<h4>Nursing Care</h4>
<p>Professional home nursing</p>
<span class="tag">24/7 Available</span>
</div>
<div class="service-card">
<h4>Ambulance</h4>
<p>Emergency response within 10 mins</p>
<span class="tag">From ₹799</span>
</div>
<div class="service-card">
<h4>Pharmacy</h4>
<p>Express medicine delivery</p>
<span class="tag">Free Delivery</span>
</div>
<div class="service-card">
<h4>Lab Tests</h4>
<p>Home sample collection</p>
<span class="tag">From ₹299</span>
</div>
</div>
</section>

<!-- STATS -->
<div class="stats">
<div><h3>10k+</h3><p>Happy Patients</p></div>
<div><h3>500+</h3><p>Qualified Nurses</p></div>
<div><h3>12</h3><p>Cities Covered</p></div>
<div><h3>10 min</h3><p>Avg Response</p></div>
</div>

<!-- TESTIMONIALS -->
<section class="testimonials">
<h2>What Our Patients Say</h2>
<div class="testimonial-grid">
<div class="testimonial">
<p>"The nurse arrived within 30 minutes. Exceptional care!"</p>
<h4>— Anjali Sharma</h4>
</div>
<div class="testimonial">
<p>"Ambulance booking was seamless and fast."</p>
<h4>— Vikram Singh</h4>
</div>
<div class="testimonial">
<p>"Medicine delivery was faster than promised."</p>
<h4>— Neha Gupta</h4>
</div>
</div>
</section>

<!-- CTA -->
<div class="cta">
<h2>Ready to prioritize your health?</h2>
<p>Join thousands of satisfied users today.</p>
<a href="#">Get Started Now</a>
</div>

<!-- FOOTER -->
<footer>
<div class="footer-grid">
<div>
<h4>HealthCare Connect</h4>
<p>Professional healthcare services at your doorstep.</p>
</div>
<div>
<h4>Quick Links</h4>
<ul>
<li><a href="#">Home</a></li>
<li><a href="#">Services</a></li>
<li><a href="#">Ambulance</a></li>
</ul>
</div>
<div>
<h4>Contact</h4>
<ul>
<li>Mumbai, India</li>
<li>+91 9876543210</li>
<li>support@healthcare.com</li>
</ul>
</div>
</div>
<div class="copy">© <?php echo date("Y"); ?> HealthCare Connect</div>
</footer>

<script>
const toggle = document.getElementById("menu-toggle");
const navLinks = document.getElementById("nav-links");

toggle.addEventListener("click", () => {
navLinks.classList.toggle("active");
});
</script>

</body>
</html>
