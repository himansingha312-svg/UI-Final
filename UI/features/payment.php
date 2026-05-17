<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

$distance = $_GET['distance'] ?? 5;

$base_amount = 500;

$per_km_charge = 100;

$distance_charge = $distance * $per_km_charge;

$subtotal = $base_amount + $distance_charge;

$vat = $subtotal * 0.05;

$total = $subtotal + $vat;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /UI/login&signup/log_sign.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | TruckPro</title>
    <link rel="stylesheet" href="/UI/assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <a href="/UI/homepage/" class="home-link">

     Home

    </a>
</head>
<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/UI/includes/header.php'); ?>

    <!--bg-->
    <style>
  body {
    background-image: url('paymentbg.jpg');
    background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('paymentbg.jpg');
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: cover;
  }

  .home-link {

color: white;

text-decoration: none;

font-weight: 500;

position: absolute;

top: 48px;

left: 300px;

z-index: 999;

transition: 0.3s ease;
}

/* HOVER EFFECT */
.home-link:hover {
    color: orange;
    transform: translateY(-2px);
}

/* UNDERLINE ANIMATION */
.home-link::after {
    content: "";
    position: absolute;

    left: 0;
    bottom: -5px;

    width: 0%;
    height: 2px;

    background: orange;

    transition: width 0.3s ease;
}

/* SHOW UNDERLINE */
.home-link:hover::after {
    width: 100%;
}
  
</style>

    <div style="padding: 70px 5%; max-width: 1200px; margin: 0 auto;">
        <div class="payment-grid" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; color: white;padding: 60px; background: rgba(0,0,0,0.6); border-radius: 12px;">
            <div class="method-selection">
                <h3 style="margin-bottom:15px;">Payment Method</h3>

                <form action="/UI/features/process_payment.php" method="POST">
                    <!--credit card option -->
<div class="card-option selected" style="margin-bottom:20px;">
    <input type="radio"name="payment_method" value="card" checked> Credit / Debit Card
</div>
                    <input type="text" name="cardholder" placeholder="Cardholder Name" required style="margin: bottom 20px; border-radius: 5px;">
                    <input type="text" name="cardnumber" placeholder="0000 0000 0000 0000" required style="margin-bottom:20px;border-radius: 5px;">
                    <input type="text" name="expiry" placeholder="MM/YY" required style="margin-bottom:20px;border-radius: 5px;">
                    <input type="text" name="cvv" placeholder="CVV" required style="margin-bottom:20px;border-radius: 5px;">
                    
<!-- UPI Option -->
<div class="card-option" style="margin-bottom:15px;">
    <input type="radio" name="payment_method" value="upi"> UPI Payment
</div>            
                    <input type="text" name="upi_id" placeholder="Enter UPI ID (example@upi)" required style="margin-bottom:20px;border-radius:5px;">
          
                    <button type="submit" class="btn-primary w-100" style="margin-top: 15px;">Pay Now</button>
                </form>
            </div>
  
            <div class="payment-summary">

<h3>Payment Summary</h3>

<p>
Booking #BK-<?= rand(10000,99999) ?>
</p>

<hr>

<div class="row">

<span>Base Fare</span>

<span>
₹<?= number_format($base_amount,2) ?>
</span>

</div>

<div class="row">

<span>
Distance Charge
(<?= $distance ?> KM × ₹<?= $per_km_charge ?>)
</span>

<span>
₹<?= number_format($distance_charge,2) ?>
</span>

</div>

<div class="row">

<span>Subtotal</span>

<span>
₹<?= number_format($subtotal,2) ?>
</span>

</div>

<div class="row">

<span>VAT (5%)</span>

<span>
₹<?= number_format($vat,2) ?>
</span>

</div>

<h2 style="color: var(--primary-orange); margin-top:20px;">

Amount Due:
₹<?= number_format($total,2) ?>

</h2>

</div>
        </div>
    </div>
</body>
</html>