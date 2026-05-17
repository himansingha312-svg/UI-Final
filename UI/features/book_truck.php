<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

if (!isset($_SESSION['user_id'])) {

    header("Location: /UI/login&signup/log_sign.php");

    exit;
}

$truck_id = $_GET['truck_id'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Book Truck</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:'Inter',sans-serif;

background:
linear-gradient(
rgba(0,0,0,0.7),
rgba(0,0,0,0.7)
),
url('searchbg.jpg');

background-size:cover;
background-position:center;
background-attachment:fixed;

min-height:100vh;

display:flex;
justify-content:center;
align-items:center;
padding:40px;
}

.form-box{

width:100%;
max-width:520px;

background:rgba(17,24,39,0.88);

backdrop-filter:blur(14px);

padding:40px;

border-radius:22px;

box-shadow:
0 10px 40px rgba(0,0,0,0.45);

animation:fadeUp 0.5s ease;
}

.form-box h2{

font-size:38px;

margin-bottom:30px;

color:white;

text-align:center;
}

.form-group{

margin-bottom:22px;
}

.form-group label{

display:block;

margin-bottom:8px;

font-size:15px;

font-weight:600;

color:#e5e7eb;
}

.form-group input{

width:100%;

padding:15px 18px;

border:none;

outline:none;

border-radius:12px;

background:#f3f4f6;

font-size:15px;

transition:0.3s;
}

.form-group input:focus{

transform:scale(1.02);

box-shadow:
0 0 0 3px rgba(245,158,11,0.4);
}

button{

width:100%;

padding:15px;

border:none;

border-radius:12px;

background:#f59e0b;

color:white;

font-size:17px;

font-weight:700;

cursor:pointer;

transition:0.3s ease;
}

button:hover{

background:#d97706;

transform:translateY(-2px);
}

@keyframes fadeUp{

0%{

opacity:0;

transform:translateY(30px);
}

100%{

opacity:1;

transform:translateY(0);
}
}

</style>

</head>

<body>

<div class="form-box">

<h2>Book Truck</h2>

<form action="/UI/features/save_receipt.php" method="POST">

<input type="hidden"
name="truck_id"
value="<?= $truck_id ?>">

<div class="form-group">

<label>Pickup Location</label>

<input type="text"
name="pickup_location"
placeholder="Enter pickup location"
required>

</div>

<div class="form-group">

<label>Drop Location</label>

<input type="text"
name="dropoff_location"
placeholder="Enter drop location"
required>

</div>

<div class="form-group">

<label>Pickup Date</label>

<input type="date"
name="pickup_date"
required>

</div>

<button type="submit">

Confirm Booking

</button>

</form>

</div>

</body>

</html>