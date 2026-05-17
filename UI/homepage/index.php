<?php 
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TruckPro | Reliable Logistics Solutions</title>
    <link rel="stylesheet" href="/UI/assets/style.css">
    <!-- Using Inter font to match the professional UI in the images -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
                        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/UI/assets/index.css">
    <style>

.search-container{

margin-top:30px;
}

.glass-search{

display:flex;

gap:15px;

align-items:center;

padding:20px;

background:
rgba(255,255,255,0.15);

backdrop-filter:blur(18px);

-webkit-backdrop-filter:blur(18px);

border-radius:20px;

border:
1px solid rgba(255,255,255,0.2);

box-shadow:
0 8px 32px rgba(0,0,0,0.3);

width:fit-content;
}

.glass-search input,
.glass-search select{

padding:14px 16px;

border:none;

outline:none;

border-radius:10px;

background:
rgba(255,255,255,0.9);

font-size:15px;

width:200px;
}

.search-btn{

padding:14px 30px;

border:none;

border-radius:10px;

background:#f59e0b;

color:white;

font-size:15px;

font-weight:700;

cursor:pointer;
}

.search-btn:hover{

background:#d97706;
}

</style>
</head>
<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/UI/includes/header.php'); ?>
    <!--bg-->
     


    <!-- Hero Section (Ref: Homepage & Search-export.jpg) -->
    <section class="hero"><style>
    .hero{
        min-height:90vh;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('bg.png');
        background-repeat:no-repeat;
        background-position:center;
        background-size:cover;
        display:flex;
        align-items:center;
        padding-left:5%;
    }
    </style>
        
        
        <div class="hero-content" style="max-width: 800px;">
            <h1 class="hero-title">
        <span>R</span>
        <span>e</span>
        <span>l</span>
        <span>i</span>
        <span>a</span>
        <span>b</span>
        <span>l</span>
        <span>e</span>

        <span>&nbsp;</span>

        <span>L</span>
        <span>o</span>
        <span>g</span>
        <span>i</span>
        <span>s</span>
        <span>t</span>
        <span>i</span>
        <span>c</span>
        <span>s</span>

        <span>&nbsp;</span>

        <span>S</span>
        <span>o</span>
        <span>l</span>
        <span>u</span>
        <span>t</span>
        <span>i</span>
        <span>o</span>
        <span>n</span>
        <span>s</span>
    </h1>
            <h2 style="font-size: 3rem; color: var(--primary-orange); margin-top: 0; text-decoration: none;">
Across the Continent
</h2>
            <p style="font-size: 1.1rem; color: black; margin-bottom: 30px; opacity: 0.9;">
                Manage your fleet, book heavy-duty transport, and track shipments with our enterprise-grade management system.
            </p>

            <!-- Search Bar Container -->
            <div class="search-container">

<form
action="/UI/features/search_results.php"
method="GET"
class="glass-search">

<input
type="text"
name="pickup"
placeholder="Pickup Location">

<input
type="text"
name="drop"
placeholder="Drop Location">

<select name="truck_type">

<option value="">
Select Truck Type
</option>

<option value="Heavy Duty">
Heavy Duty
</option>

<option value="Flatbed">
Flatbed
</option>

<option value="Refrigerated">
Refrigerated
</option>

</select>

<button
type="submit"
class="search-btn">

Search

</button>

</form>

</div>
        
    </section>


    <!-- Services Section (Ref: Homepage & Search-export.jpg) -->
    <section class="services" style="padding: 80px 5%; text-align: center; background-color: #fff;">
        <h2 style="font-size: 2rem; margin-bottom: 40px;">Our Fleet Services</h2>
        <div style="height: 3px; width: 60px; background: var(--primary-orange); margin: -30px auto 50px;"></div>

        <div class="services-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
            <!-- Service 1 -->
            <div class="service-card"
                style="padding: 40px; border: 1px solid #eee;
                border-radius: 15px; text-align: left;
                box-shadow: 0 10px 30px rgba(0,0,0,0.03);">

            <div style="width: 50px; height: 50px;
                background: #f0f2f5;
                border-radius: 8px;
                margin-bottom: 20px;

                display:flex;
                justify-content:center;
                align-items:center;">

                <i class="fa-solid fa-calendar-check"
                style="color:#f59e0b; font-size:22px;"></i>

            </div>

            <h3 style="margin-bottom: 15px;">
                Real-time Booking
            </h3>

            <p style="color: #666; line-height: 1.6;">

                Schedule your transport needs instantly with our automated booking system available 24/7.

            </p>

</div>

            <!-- Service 2 -->
            <div class="service-card" style="padding: 40px; border: 1px solid #eee; border-radius: 15px; text-align: left; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                <div style="width: 50px; height: 50px; background: #f0f2f5; border-radius: 8px; margin-bottom: 20px; display:flex; justify-content:center; align-items:center;">

                    <i class="fa-solid fa-shield-halved"
                    style="color:#f59e0b; font-size:22px;"></i>

                </div>
                <h3 style="margin-bottom: 15px;">Verified Drivers</h3>
                <p style="color: #666; line-height: 1.6;">Every driver in our network undergoes rigorous background checks and safety training.</p>
            </div>

            <!-- Service 3 -->
            <div class="service-card" style="padding: 40px; border: 1px solid #eee; border-radius: 15px; text-align: left; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                <div style="width: 50px; height: 50px; background: #f0f2f5; border-radius: 8px; margin-bottom: 20px; display:flex; justify-content:center; align-items:center;">

                    <i class="fa-solid fa-location-dot"
                     style="color:#f59e0b; font-size:22px;"></i>

                </div>
                <h3 style="margin-bottom: 15px;">Fleet Tracking</h3>
                <p style="color: #666; line-height: 1.6;">Track your cargo movements with real-time status updates and live location visibility.</p>
            </div>
        </div>
    </section>

    <!-- Footer Section (Ref: Homepage & Search-export.jpg) -->
    <footer style="background: #1c252e; color: white; padding: 80px 5% 40px; font-size: 0.9rem;">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 50px; margin-bottom: 60px;">
            <div>
                <!-- <h3 style="color: var(--primary-orange); margin-bottom: 20px;">TRUCKPRO</h3> -->
                 <nav>
                    <img src="logo.png" alt="TruckPro Logo" style="width: 120px; margin-bottom: 20px;">
                 </nav>
                <p style="opacity: 0.7; line-height: 1.8;">The leading industrial truck management platform for enterprise logistics and individual shipping needs.</p>
            </div>
            <div>
                <h4 style="margin-bottom: 20px;">Quick Links</h4>
                <ul style="list-style: none; padding: 0; opacity: 0.7; line-height: 2;">
                    <li>About Us</li>
                    <li>Our Fleet</li>
                    <li>Pricing</li>
                    <li>Contact</li>
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 20px;">Support</h4>
                <ul style="list-style: none; padding: 0; opacity: 0.7; line-height: 2;">
                    <li>Help Center</li>
                    <li>Privacy Policy</li>
                    <li>Terms of Service</li>
                    <li>Driver Portal</li>
                </ul>
            </div>
        </div>
        <div style="text-align: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 30px; opacity: 0.5;">
            © 2026 TruckPro Management System. All rights reserved.
        </div>
    </footer>

</body>
</html>