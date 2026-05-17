<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['user_id'];

    $truck_id = $_POST['truck_id'];

    $pickup_location = $_POST['pickup_location'];

    $dropoff_location = $_POST['dropoff_location'];

    $pickup_date = $_POST['pickup_date'];

    // Save booking

    $stmt = $conn->prepare("
    
    INSERT INTO bookings (
    
    user_id,
    truck_id,
    pickup_location,
    dropoff_location,
    pickup_date
    
    )

    VALUES (?, ?, ?, ?, ?)
    
    ");

    $stmt->bind_param(

        "iisss",

        $user_id,
        $truck_id,
        $pickup_location,
        $dropoff_location,
        $pickup_date
    );

    if ($stmt->execute()) {

        // Make truck unavailable

        $update = $conn->prepare("
        
        UPDATE trucks
        
        SET availability='unavailable'
        
        WHERE id=?
        
        ");

        $update->bind_param("i", $truck_id);

        $update->execute();

        echo '

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Booking Successful</title>

<style>

body{

margin:0;

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:
linear-gradient(
rgba(0,0,0,0.65),
rgba(0,0,0,0.65)
),
url("searchbg.jpg");

background-size:cover;

font-family:Arial,sans-serif;
}

.success-box{

background:
rgba(255,255,255,0.08);

backdrop-filter:blur(14px);

padding:45px;

border-radius:22px;

text-align:center;

color:white;

animation:pop 0.5s ease;

box-shadow:
0 10px 40px rgba(0,0,0,0.4);
}

.success-icon{

font-size:75px;

margin-bottom:18px;

color:#22c55e;
}

.success-text{

font-size:32px;

font-weight:700;
}

.redirect{

margin-top:12px;

font-size:15px;

opacity:0.8;
}

@keyframes pop{

0%{

transform:scale(0.6);

opacity:0;
}

100%{

transform:scale(1);

opacity:1;
}
}

</style>

</head>

<body>

<div class="success-box">

<div class="success-icon">

✅

</div>

<div class="success-text">

Truck Booked Successfully!

</div>

<div class="redirect">

Redirecting to homepage...

</div>

</div>

<script>

setTimeout(function(){

window.location.href="/UI/homepage/";

},4000);

</script>

</body>

</html>

';
    }

    else {

        echo 'Booking Failed';
    }
}
?>