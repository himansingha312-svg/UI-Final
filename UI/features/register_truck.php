<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

// Security Check
if (!isset($_SESSION['user_id'])) {
    header('Location: /UI/login&signup/log_sign.php');
    exit;
}

// Pre-fill logic for sticky form
$reg_no_val = $_SESSION['truck_reg']['reg_no'] ?? '';
$model_val  = $_SESSION['truck_reg']['model'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Truck | TruckPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #d3973c;
            --accent-color: #2563eb;
            --bg-gray: #f8fafc;
            --border-color: #e2e8f0;
            --text-dark: #1e293b;
            --text-muted: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            margin: 0;
            color: var(--text-dark);
        }

        /* --- Header Styles (Matching Screenshot 2026-05-12 202453.png) --- */
        .header-nav {
            background: #111827;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .brand-logo {
            color: var(--primary-color);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .home-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .welcome-text {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .btn-logout {
            background: var(--primary-color);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* --- Main Content Layout --- */
        .container {
            padding: 60px 5%;
            max-width: 900px;
            margin: 0 auto;
        }

        h2 { font-weight: 700; margin-bottom: 8px; }

        .stepper {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .stepper .active {
            color: white;
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 4px;
        }

        .form-card,
        .card{

            background:
            rgba(255,255,255,0.08);

            backdrop-filter:blur(16px);

        -webkit-backdrop-filter:blur(16px);

        border:
        1px solid rgba(255,255,255,0.15);

        border-radius:24px;

        padding:35px;

        box-shadow:
        0 10px 40px rgba(0,0,0,0.35);

        animation:fadeUp 0.7s ease;

        transition:
        transform 0.4s ease,
        box-shadow 0.4s ease,
        border 0.4s ease;

        position:relative;

        overflow:hidden;

        color:white;
 }

        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-sizing: border-box;

            font-size: 15px;
               }

        select {
            width: 100%;
            height: 46.5px;
            padding: 7px 9px;

            border: 1px solid var(--border-color);

            border-radius: 8px;

            box-sizing: border-box;

            font-size: 6px;

            background: white;

            appearance: none;

            -webkit-appearance: none;

            -moz-appearance: none;
        }

        .btn-next {
            background: var(--text-dark);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
    <style>
  body {
    background-image: url('dezalb-canada-784392.jpg');
    background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('dezalb-canada-784392.jpg');
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: cover;
  }
</style>
<link rel="stylesheet" href="/UI/assets/register.css">
</head>
<body>

    <!-- Simplified Header based on your request -->
    <header class="header-nav">
        <div class="nav-left">
            <img src="logo.png" alt="TruckPro Logo" style="height: 75px; width:auto;">
            <a href="/UI/homepage/" class="home-link">Home</a>

        </div>
        <div class="nav-right">
            <?php if(isset($_SESSION['email'])): ?>
                <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?></span>
            <?php endif; ?>
            <a href="/UI/login&signup/logout.php" class="btn-logout">Logout</a>
        </div>
    </header>

    <div class="container" color="white">
        <h2 style="color: white;">Register New Truck</h2>
        <div class="stepper">
            <span class="active">Specifications</span>
            <span>Basic Info</span>
            
            <span>Documents</span>
        </div>
        
        <div class="form-card">
            <h3>Vehicle Specifications</h3>
            <form action="/UI/features/save_truck_step1.php" method="POST">
                <div class="input-row">
                    <div class="form-group">

    <label for="truck_type">Truck Type</label>

    <select id="truck_type" name="truck_type" required>

        <option value="">Select Truck Type</option>

        <option value="Heavy Duty">Heavy Duty</option>

        <option value="Flatbed">Flatbed</option>

        <option value="Refrigerated">Refrigerated</option>

    </select>

</div>
                    <div>
                        <label>Fuel Type</label>
                        <input type="text" name="fuel_type" value="<?= htmlspecialchars($model_val) ?>" placeholder="Fuel Type" required>
                    </div>
                </div>
                <button type="submit" class="btn-next">Next Step</button>
            </form>
        </div>
    </div>

</body>
</html>