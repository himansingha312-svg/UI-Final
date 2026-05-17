<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

if(!isset($_SESSION['user_id'])){

header("Location: /UI/login&signup/log_sign.php");

exit;
}

$user_id = $_SESSION['user_id'];

$status = $_GET['status'] ?? 'active';

$stmt = $conn->prepare("

SELECT
bookings.*,
trucks.model,
trucks.truck_type

FROM bookings

JOIN trucks
ON bookings.truck_id = trucks.id

WHERE bookings.user_id=?
AND bookings.booking_status=?

ORDER BY bookings.id DESC

");

$stmt->bind_param("is",$user_id,$status);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>My Bookings</title>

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

color:white;

padding:50px;
}

.home-link{

position:fixed;

top:25px;

left:25px;

padding:12px 22px;

background:
rgba(255,255,255,0.08);

backdrop-filter:blur(10px);

border:
1px solid rgba(255,255,255,0.1);

border-radius:12px;

text-decoration:none;

color:white;

font-weight:600;

transition:0.3s ease;

z-index:999;
}

.home-link:hover{

background:#f59e0b;

transform:
translateY(-2px)
scale(1.05);

box-shadow:
0 8px 25px rgba(0,0,0,0.3);
}

.page-title{

text-align:center;

font-size:45px;

margin-bottom:40px;
}

.booking-container{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(350px,1fr));

gap:30px;
}

.filter-buttons{

display:flex;

justify-content:center;

gap:20px;

margin-bottom:40px;
}

.filter-buttons a{

padding:12px 24px;

border-radius:12px;

text-decoration:none;

background:
rgba(255,255,255,0.08);

color:white;

font-weight:600;

transition:0.3s;
}

.filter-buttons a:hover{

background:#f59e0b;
}

.active-tab{

background:#f59e0b !important;
}

.booking-card{

background:
rgba(255,255,255,0.08);

backdrop-filter:blur(14px);

padding:30px;

border-radius:20px;

box-shadow:
0 10px 30px rgba(0,0,0,0.35);

animation:fadeUp 0.5s ease;
}

.booking-card h2{

margin-top:0;

color:#f59e0b;
}

.booking-card{

background:
rgba(255,255,255,0.08);

backdrop-filter:blur(12px);

border:
1px solid rgba(255,255,255,0.1);

border-radius:22px;

padding:30px;

transition:
transform 0.4s ease,
box-shadow 0.4s ease,
border 0.4s ease;

animation:fadeUp 0.7s ease;

position:relative;

overflow:hidden;

box-shadow:
0 8px 25px rgba(0,0,0,0.25);
}
/* hover effect */

.booking-card:hover{

transform:
translateY(-10px)
scale(1.02);

box-shadow:
0 15px 40px rgba(0,0,0,0.35);

border:
1px solid #f59e0b;
}

/* animated shine */

.booking-card::before{

content:'';

position:absolute;

top:-100%;

left:-100%;

width:250%;

height:250%;

background:
linear-gradient(
120deg,
transparent,
rgba(255,255,255,0.08),
transparent
);

transform:rotate(25deg);

transition:0.8s;
}

.booking-card:hover::before{

top:100%;
left:100%;
}

.status{

display:inline-block;

padding:8px 16px;

border-radius:30px;

font-weight:600;

margin-top:10px;
}

.active{

background:#16a34a;
}

.cancelled{

background:#dc2626;
}

.cancel-btn{

display:inline-block;

margin-top:15px;

padding:10px 18px;

background:#dc2626;

color:white;

text-decoration:none;

border-radius:8px;

font-weight:600;

font-size:14px;

transition:0.3s ease;
}

.cancel-btn:hover{

background:#b91c1c;

transform:scale(1.05);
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

.replace-btn{

display:inline-block;

margin-top:12px;

padding:10px 18px;

background:#2563eb;

color:white;

text-decoration:none;

border-radius:10px;

font-size:14px;

font-weight:600;

transition:0.3s ease;
}

.replace-btn:hover{

background:#1d4ed8;

transform:translateY(-2px);
}

</style>

</head>

<body>

<h1 class="page-title">

My Bookings

</h1>

<div class="filter-buttons">

<a href="/UI/homepage/" class="home-link">

Home

</a>

<a
href="?status=active"

class="<?= $status=='active' ? 'active-tab' : '' ?>">

Active Trips

</a>

<a
href="?status=cancelled"

class="<?= $status=='cancelled' ? 'active-tab' : '' ?>">

Cancelled Trips

</a>

</div>

<div class="booking-container">

<?php while($booking = $result->fetch_assoc()): ?>

<div class="booking-card">

<h2>
<?= htmlspecialchars($booking['model']) ?>
</h2>

<p>
Truck Type:
<?= htmlspecialchars($booking['truck_type']) ?>
</p>

<p>
Pickup:
<?= htmlspecialchars($booking['pickup_location']) ?>
</p>

<p>
Drop:
<?= htmlspecialchars($booking['dropoff_location']) ?>
</p>

<p>
Date:
<?= htmlspecialchars($booking['pickup_date']) ?>
</p>

<p>
Amount:
₹<?= number_format($booking['amount'] ?? 0,2) ?>
</p>

<div class="status <?= $booking['booking_status'] ?>">

<?= ucfirst($booking['booking_status']) ?>

</div>

<?php if($booking['booking_status']=="active"): ?>

    <a href="/UI/features/replace_truck.php?booking_id=<?= $booking['id'] ?>"

class="replace-btn">

Request Alternate Truck

</a>

<br>

<a
class="cancel-btn"

href="/UI/features/cancel_booking.php?id=<?= $booking['id'] ?>">

Cancel Booking

</a>

<?php endif; ?>

</div>

<?php endwhile; ?>

</div>

</body>

</html>