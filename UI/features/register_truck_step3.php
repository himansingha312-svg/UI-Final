<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /UI/login&signup/log_sign.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Truck Documents | TruckPro</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/UI/assets/register.css">

<style>

:root{
--primary-color:#d3973c;
--accent-color:#2563eb;
--border-color:#e2e8f0;
--text-dark:#1e293b;
--text-muted:#ffffff;
}

body{
font-family:'Inter',sans-serif;
margin:0;
background:#f8fafc;
}

/* Header */

.header-nav{
background:#2f3737;
padding:15px 5%;
display:flex;
justify-content:space-between;
align-items:center;
}

.nav-left{
display:flex;
align-items:center;
gap:20px;
}

.home-link{
color:white;
text-decoration:none;
}

.btn-logout{
background:var(--primary-color);
color:white;
padding:8px 16px;
border-radius:6px;
text-decoration:none;
}

/* Container */

.container{
padding:60px 5%;
max-width:900px;
margin:auto;
}

.stepper{
display:flex;
gap:20px;
margin-bottom:30px;
}

.stepper span{
    color: white;
font-size:0.9rem;
}

.stepper .active{
color: white;
border-bottom:2px solid var(--accent-color);
padding-bottom:4px;
}

.form-card,
        .card{

            background:
            rgba(255,255,255,0.08);

            backdrop-filter:blur(16px);

        -webkit-backdrop-filter:blur(16px);

        border:
        1px solid rgba(255,255,255,0.15);

        border-radius:24px;

        padding:35px;

        box-shadow:
        0 10px 40px rgba(0,0,0,0.35);

        animation:fadeUp 0.7s ease;

        transition:
        transform 0.4s ease,
        box-shadow 0.4s ease,
        border 0.4s ease;

        position:relative;

        overflow:hidden;

        color:white;
 }

/* Inputs */

.input-row{
margin-bottom:20px;
}

label{
display:block;
font-weight:600;
margin-bottom:6px;
}

input{
width:100%;
padding:10px;
border:1px solid var(--border-color);
border-radius:6px;
}

/* Button */

.btn-submit{
background:#1e293b;
color:white;
padding:12px 24px;
border:none;
border-radius:6px;
cursor:pointer;
}

</style>

<style>
body{
background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('dezalb-canada-784392.jpg');
background-size:cover;
background-attachment:fixed;
}
</style>

</head>

<body>

<header class="header-nav">

<div class="nav-left">
<img src="logo.png" style="height:75px;">
<a href="/UI/homepage/" class="home-link">Home</a>
</div>

<div>
<a href="/UI/login&signup/logout.php" class="btn-logout">Logout</a>
</div>

</header>

<div class="container">

<h2 style="color: white;">Register New Truck</h2>
<div class="stepper">
<span>Specifications</span>
<span>Basic Info</span>
<span class="active">Documents</span>
</div>

<div class="form-card">

<h3>Upload Truck Documents</h3>

<form action="/UI/features/save_truck_step3.php" method="POST" enctype="multipart/form-data">

<div class="input-row">
<label>Truck Photo</label>
<input type="file" name="truck_photo" required>
</div>

<div class="input-row">
<label>Registration Certificate (RC)</label>
<input type="file" name="rc_document" required>
</div>

<div class="input-row">
<label>Insurance Document</label>
<input type="file" name="insurance_document" required>
</div>

<button type="submit" class="btn-submit">Submit Truck</button>

</form>


</body>
</html>