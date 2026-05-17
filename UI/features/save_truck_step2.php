<?php

session_start();

// Save step 2 data

$_SESSION['truck_step2'] = [

    'registration_number' => $_POST['registration_number'],

    'model' => $_POST['model']

];

// Redirect to step 3

header("Location: /UI/features/register_truck_step3.php");

exit;

?>