<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

if(!isset($_GET['booking_id'])){

die("Booking ID Missing");
}

$booking_id = $_GET['booking_id'];

$stmt = $conn->prepare("

SELECT
bookings.*,
trucks.model

FROM bookings

JOIN trucks
ON bookings.truck_id = trucks.id

WHERE bookings.id=?

");

$stmt->bind_param("i",$booking_id);

$stmt->execute();

$result = $stmt->get_result();

$booking = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Booking Receipt</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>

body{

margin:0;

font-family:'Inter',sans-serif;

background:
linear-gradient(
rgba(0,0,0,0.7),
rgba(0,0,0,0.7)
),
url('searchbg.jpg');

background-size:cover;

min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

padding:40px;
}

.receipt-card{

width:600px;

background:
rgba(255,255,255,0.08);

backdrop-filter:blur(14px);

border:
1px solid rgba(255,255,255,0.1);

border-radius:24px;

padding:40px;

color:white;

box-shadow:
0 10px 40px rgba(0,0,0,0.4);

animation:fadeUp 0.7s ease;
}

.receipt-card h1{

margin-top:0;

text-align:center;

color:#f59e0b;

margin-bottom:30px;
}

.receipt-row{

margin:18px 0;

font-size:18px;
}

.print-btn{

display:block;

width:fit-content;

margin:35px auto 0;

padding:14px 28px;

background:#f59e0b;

color:white;

border:none;

border-radius:12px;

font-size:16px;

font-weight:700;

cursor:pointer;

transition:0.3s ease;
}

.print-btn:hover{

background:#d97706;

transform:
translateY(-2px)
scale(1.03);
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

@media print{

body{

background:white;
}

.print-btn{

display:none;
}

.receipt-card{

box-shadow:none;

border:1px solid #ccc;

color:black;
}
}

</style>

</head>

<body>

<div class="receipt-card">

<h1>

Booking Confirmation

</h1>

<div class="receipt-row">

<b>Truck Name:</b>

<?= htmlspecialchars($booking['model']) ?>

</div>

<div class="receipt-row">

<b>Pickup Location:</b>

<?= htmlspecialchars($booking['pickup_location']) ?>

</div>

<div class="receipt-row">

<b>Delivery Location:</b>

<?= htmlspecialchars($booking['dropoff_location']) ?>

</div>

<div class="receipt-row">

<b>Date of Pickup:</b>

<?= htmlspecialchars($booking['pickup_date']) ?>

</div>

<div class="receipt-row">

<b>Amount:</b>

₹0.00

</div>

<button
onclick="window.print()"
class="print-btn">

Print Receipt

</button>

</div>

</body>

</html>