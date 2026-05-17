<?php
// Session is already started in the main page
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? 'guest';
?>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="logo"><img src="logo.png" alt="TruckPro Logo" style="height: 75px; width:auto;"></div>
    <div class="nav-links">
        <a href="/UI/features/my_bookings.php">Trips</a>
        <a href="/UI/features/register_truck.php">Register Truck</a>
        <?php if(basename($_SERVER['PHP_SELF']) != 'payment.php') { ?>

<a href="/UI/features/payment.php">

Payments

</a>

<?php } ?>
        <?php if ($userRole === 'admin'): ?>
            <a href="/UI/admin/dashboard.php">Dashboard</a>
        <?php endif; ?>

        <?php if ($isLoggedIn): ?>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?></span>
            <a href="/UI/login&signup/logout.php" class="btn-dark">Logout</a>
        <?php else: ?>
            <a href="/UI/login&signup/log_sign.php" class="btn-primary">Login</a>
        <?php endif; ?>
    </div>
    <style>/*Animation*/
/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    background: #111827;
}

/* LOGO ANIMATION */
.logo img {
    height: 75px;
    width: auto;

    animation: floatLogo 3s ease-in-out infinite;
    transition: 0.3s ease;
}

.logo img:hover {
    transform: scale(1.08);
}

/* NAV LINKS */
.nav-links a {
    color: white;
    text-decoration: none;
    margin-left: 30px;
    position: relative;
    transition: all 0.3s ease;
}

/* HOVER EFFECT */
.nav-links a:hover {
    color: orange;
    transform: translateY(-3px);
}

/* UNDERLINE ANIMATION */
.nav-links a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -6px;

    width: 0%;
    height: 2px;

    background: orange;
    transition: 0.3s ease;
}

.nav-links a:hover::after {
    width: 100%;
}

/* WELCOME TEXT */
.welcome-text {
    color: white;
    margin-left: 30px;
    animation: fadeIn 1.5s ease;
}

/* BUTTON ANIMATION */
.btn-dark,
.btn-primary {
    transition: 0.3s ease;
}

.btn-dark:hover,
.btn-primary:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(255,165,0,0.6);
}

/* FLOAT LOGO */
@keyframes floatLogo {
    0% {
        transform: translateY(0px);
    }

    50% {
        transform: translateY(-5px);
    }

    100% {
        transform: translateY(0px);
    }
}

/* FADE TEXT */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0px);
    }
}
    </style>
</nav>
