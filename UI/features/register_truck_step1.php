<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: /UI/login&signup/log_sign.php');
    exit;
}

$reg_no_val = $_SESSION['truck_reg']['reg_no'] ?? '';
$model_val  = $_SESSION['truck_reg']['model'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Truck | TruckPro</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/UI/assets/register.css">

<style>

:root{
--primary:#d3973c;
--accent:#2563eb;
--border:#e2e8f0;
--dark:#1e293b;
}

body{
font-family:'Inter',sans-serif;
margin:0;
background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
url('dezalb-canada-784392.jpg');
background-size:cover;
background-attachment:fixed;
}

/* HEADER */

.header{
background:#2f3737;
padding:15px 5%;
display:flex;
justify-content:space-between;
align-items:center;
}

.header-left{
display:flex;
align-items:center;
gap:20px;
}

.header-left img{
height:70px;
}

.header a{
color:white;
text-decoration:none;
}

.logout{
background:var(--primary);
padding:8px 16px;
border-radius:6px;
}

/* MAIN */

.container{
padding:60px 5%;
max-width:900px;
margin:auto;
color:white;
}

.stepper{
display:flex;
gap:20px;
margin-bottom:25px;
}

.stepper span{
opacity:.7;
}

.stepper .active{
opacity:1;
border-bottom:2px solid var(--accent);
}

/* CARD */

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

label{
font-size:13px;
font-weight:600;
}

input{
width:100%;
padding:12px;
border:1px solid var(--border);
border-radius:8px;
box-sizing: border-box;
}

button{
background:#1e293b;
color:white;
padding:12px 22px;
border:none;
border-radius:6px;
cursor:pointer;
font-weight:600;
margin-top:20px;
}

</style>

</head>

<body>

<header class="header">

<div class="header-left">
<img src="logo.png">
<a href="/UI/homepage/" class="home-link">Home</a>
</div>

<div>
<span style="color:white;">Welcome, <?php echo $_SESSION['email']; ?></span>
<a class="btn-logout" href="/UI/login&signup/logout.php">Logout</a>
</div>

</header>


<div class="container">

<h2>Register New Truck</h2>

<div class="stepper">
<span>Specifications</span>
<span class="active">Basic Info</span>

<span>Documents</span>
</div>

<div class="card">

<h3>Vehicle Information</h3>

<form action="/UI/features/save_truck_step2.php" method="POST">

<div class="input-row">

<div>
<label>Registration Number</label>
<input type="text" name="registration_number"
value="<?= htmlspecialchars($reg_no_val) ?>"
placeholder="e.g. ABC-1234" required>
</div>

<div>
<label>Truck Model</label>
<input type="text" name="model"
value="<?= htmlspecialchars($model_val) ?>"
placeholder="e.g. Volvo FH16" required>
</div>

</div>

<button type="submit">Next Step</button>

</form>

</div>

</div>

</body>
</html>