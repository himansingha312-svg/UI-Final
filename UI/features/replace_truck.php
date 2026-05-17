<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

$booking_id = $_GET['booking_id'];

// current booking

$stmt = $conn->prepare("

SELECT *

FROM bookings

WHERE id=?

");

$stmt->bind_param("i",$booking_id);

$stmt->execute();

$result = $stmt->get_result();

$booking = $result->fetch_assoc();

$current_truck_id = $booking['truck_id'];

// mark old truck maintenance

$old = $conn->prepare("

UPDATE trucks

SET
availability='unavailable',
truck_status='maintenance'

WHERE id=?

");

$old->bind_param("i",$current_truck_id);

$old->execute();

// find new truck

$newTruck = $conn->prepare("

SELECT *

FROM trucks

WHERE
availability='available'

AND truck_status='active'

LIMIT 1

");

$newTruck->execute();

$newResult = $newTruck->get_result();

$newTruckData = $newResult->fetch_assoc();

if($newTruckData){

$new_truck_id = $newTruckData['id'];

// update booking

$updateBooking = $conn->prepare("

UPDATE bookings

SET truck_id=?

WHERE id=?

");

$updateBooking->bind_param(

"ii",

$new_truck_id,
$booking_id

);

$updateBooking->execute();

// make new truck unavailable

$updateTruck = $conn->prepare("

UPDATE trucks

SET availability='unavailable'

WHERE id=?

");

$updateTruck->bind_param(

"i",

$new_truck_id

);

$updateTruck->execute();

echo "

<!DOCTYPE html>

<html>

<head>

<style>

body{

margin:0;

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:
linear-gradient(
rgba(0,0,0,0.75),
rgba(0,0,0,0.75)
),
url('searchbg.jpg');

background-size:cover;

font-family:Arial;
}

.success-box{

background:
rgba(255,255,255,0.08);

backdrop-filter:blur(14px);

padding:50px;

border-radius:24px;

text-align:center;

color:white;

animation:popUp 0.6s ease;

box-shadow:
0 10px 40px rgba(0,0,0,0.4);

width:400px;
}

.success-box h1{

font-size:50px;

color:#22c55e;

margin-bottom:15px;
}

.success-box h2{

margin-bottom:10px;
}

.success-box p{

font-size:16px;

color:#d1d5db;
}

@keyframes popUp{

0%{

opacity:0;

transform:scale(0.7);
}

100%{

opacity:1;

transform:scale(1);
}
}

</style>

<script>

setTimeout(function(){

window.location.href=
'/UI/features/my_bookings.php';

},2500);

</script>

</head>

<body>

<div class='success-box'>

<h1>✓</h1>

<h2>Alternate Truck Assigned!</h2>

<p>
A new truck has been assigned
for your active trip.
</p>

</div>

</body>

</html>

";

}

else{

echo "

<script>

alert('No Alternate Trucks Available!');

window.location.href='/UI/features/my_bookings.php';

</script>

";

}
?>