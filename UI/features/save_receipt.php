<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['user_id'];

    $truck_id = $_POST['truck_id'];

    $pickup_location = $_POST['pickup_location'];

    $dropoff_location = $_POST['dropoff_location'];

    $pickup_date = $_POST['pickup_date'];

    // pricing

    $distance = 5;

    $base_amount = 500;

    $per_km_charge = 100;

    $distance_charge = $distance * $per_km_charge;

    $subtotal = $base_amount + $distance_charge;

    $vat = $subtotal * 0.05;

    $total = $subtotal + $vat;

    // save booking

    $stmt = $conn->prepare("

    INSERT INTO bookings (

    user_id,
    truck_id,
    pickup_location,
    dropoff_location,
    pickup_date,
    booking_status

    )

    VALUES (?, ?, ?, ?, ?, 'active')

    ");

    $stmt->bind_param(

        "iisss",

        $user_id,
        $truck_id,
        $pickup_location,
        $dropoff_location,
        $pickup_date,
    );

    if ($stmt->execute()) {

        $booking_id = $conn->insert_id;

        // make truck unavailable

        $update = $conn->prepare("

        UPDATE trucks

        SET availability='unavailable'

        WHERE id=?

        ");

        $update->bind_param("i", $truck_id);

        $update->execute();

        // redirect to receipt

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
}

.success-box h1{

font-size:42px;

color:#22c55e;

margin-bottom:15px;
}

.success-box p{

font-size:18px;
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
'/UI/features/receipt.php?booking_id=$booking_id';

},2500);

</script>

</head>

<body>

<div class='success-box'>

<h1>✓</h1>

<h2>Truck Booked Successfully!</h2>

<p>Generating Receipt...</p>

</div>

</body>

</html>

";
    }

    else {

        echo "Booking Failed";
    }
}
?>