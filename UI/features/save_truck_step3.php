<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $owner_id = $_SESSION['user_id'];

    $truck_type = $_SESSION['truck_step1']['truck_type'];
    $fuel_type = $_SESSION['truck_step1']['fuel_type'];

    $registration_number = $_SESSION['truck_step2']['registration_number'];
    $model = $_SESSION['truck_step2']['model'];

    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/UI/uploads/';

    // Truck Photo
    $truck_photo = $_FILES['truck_photo']['name'];

    move_uploaded_file(
        $_FILES['truck_photo']['tmp_name'],
        $upload_dir . 'truck_photos/' . $truck_photo
    );

    // RC Document
    $rc_document = $_FILES['rc_document']['name'];

    move_uploaded_file(
        $_FILES['rc_document']['tmp_name'],
        $upload_dir . 'rc_documents/' . $rc_document
    );

    // Insurance Document
    $insurance_document = $_FILES['insurance_document']['name'];

    move_uploaded_file(
        $_FILES['insurance_document']['tmp_name'],
        $upload_dir . 'insurance_documents/' . $insurance_document
    );

    // Save into database
    $stmt = $conn->prepare("
        INSERT INTO trucks (
            owner_id,
            registration_number,
            model,
            truck_type,
            fuel_type,
            truck_photo,
            rc_document,
            insurance_document,
            availability
        )

        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'available')
    ");

    $stmt->bind_param(
        "isssssss",
        $owner_id,
        $registration_number,
        $model,
        $truck_type,
        $fuel_type,
        $truck_photo,
        $rc_document,
        $insurance_document
    );

    if ($stmt->execute()) {

        echo '

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Success</title>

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

background:rgba(255,255,255,0.08);

backdrop-filter:blur(14px);

padding:40px;

border-radius:20px;

text-align:center;

color:white;

animation:pop 0.5s ease;

box-shadow:0 10px 40px rgba(0,0,0,0.4);
}

.success-icon{

font-size:70px;

margin-bottom:15px;

color:#22c55e;
}

.success-text{

font-size:28px;

font-weight:700;
}

.redirect{

margin-top:10px;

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
Truck Registered Successfully!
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

        echo 'Database Error: ' . $stmt->error;
    }
}
?>