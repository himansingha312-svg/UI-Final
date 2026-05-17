<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

$booking_id = $_GET['id'];

$stmt = $conn->prepare("

SELECT truck_id

FROM bookings

WHERE id=?

");

$stmt->bind_param("i",$booking_id);

$stmt->execute();

$result = $stmt->get_result();

$booking = $result->fetch_assoc();

$truck_id = $booking['truck_id'];


// cancel booking

$cancel = $conn->prepare("

UPDATE bookings

SET booking_status='cancelled'

WHERE id=?

");

$cancel->bind_param("i",$booking_id);

$cancel->execute();


// make truck available again

$updateTruck = $conn->prepare("

UPDATE trucks

SET availability='available'

WHERE id=?

");

$updateTruck->bind_param("i",$truck_id);

$updateTruck->execute();

header("Location: /UI/features/my_bookings.php");

exit;

?>