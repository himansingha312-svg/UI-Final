<?php
session_start();
session_destroy();
header('Location: /UI/login&signup/log_sign.php');
exit;
?>
