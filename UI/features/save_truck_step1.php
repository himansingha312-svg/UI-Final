<?php

session_start();

// Save step 1 data into session

$_SESSION['truck_step1'] = [

    'truck_type' => $_POST['truck_type'],

    'fuel_type' => $_POST['fuel_type']

];

// Redirect to step 2

header("Location: /UI/features/register_truck_step1.php");

exit;

?>