<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /UI/login&signup/log_sign.php');
    exit;
}

// Fetch stats from database
$fleetResult = $conn->query("SELECT COUNT(*) as total FROM trucks");
$fleetRow = $fleetResult->fetch_assoc();
$totalFleet = $fleetRow['total'] ?? 0;

$bookingsResult = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='active'");
$bookingsRow = $bookingsResult->fetch_assoc();
$activeBookings = $bookingsRow['total'] ?? 0;

$revenueResult = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status='completed'");
$revenueRow = $revenueResult->fetch_assoc();
$revenue = $revenueRow['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TruckPro</title>
    <link rel="stylesheet" href="/UI/assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-wrapper" style="display: flex;">
        <aside class="sidebar" style="width: 250px; background: #222a34; height: 100vh; position: fixed; left: 0; top: 0;">
            <div class="logo" style="color: #f39c12; padding: 20px; font-weight: bold; font-size: 1.5rem;">TRUCKPRO</div>
            <nav style="display: flex; flex-direction: column;">
                <a href="/UI/admin/dashboard.php" class="active" style="padding: 15px 20px; color: white; text-decoration: none; background: #333;">Dashboard</a>
                <a href="/UI/admin/fleet_management.php" style="padding: 15px 20px; color: white; text-decoration: none;">Fleet Management</a>
                <a href="/UI/admin/bookings.php" style="padding: 15px 20px; color: white; text-decoration: none;">Bookings</a>
                <a href="/UI/admin/reports.php" style="padding: 15px 20px; color: white; text-decoration: none;">Reports</a>
                <a href="/UI/login&signup/logout.php" style="padding: 15px 20px; color: #f39c12; text-decoration: none; border-top: 1px solid #333;">Logout</a>
            </nav>
        </aside>

        <main class="content" style="flex: 1; padding: 30px; margin-left: 250px;">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h1>Admin Overview</h1>
                <button class="btn-dark">+ New Entry</button>
            </header>

            <div class="stats-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                <div class="stat-card" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <small style="color: #666;">Total Fleet</small>
                    <h3 style="margin: 10px 0;"><?php echo $totalFleet; ?></h3>
                    <span class="trend" style="color: #27ae60; font-size: 0.8rem;">+12%</span>
                </div>
                
                <div class="stat-card" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <small style="color: #666;">Active Bookings</small>
                    <h3 style="margin: 10px 0;"><?php echo $activeBookings; ?></h3>
                    <span class="trend" style="color: #27ae60; font-size: 0.8rem;">+8%</span>
                </div>
                
                <div class="stat-card" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <small style="color: #666;">Total Revenue</small>
                    <h3 style="margin: 10px 0;">$<?php echo number_format($revenue, 2); ?></h3>
                    <span class="trend" style="color: #27ae60; font-size: 0.8rem;">+15%</span>
                </div>
                
                <div class="stat-card" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <small style="color: #666;">Active Drivers</small>
                    <h3 style="margin: 10px 0;">45</h3>
                    <span class="trend" style="color: #27ae60; font-size: 0.8rem;">+5%</span>
                </div>
            </div>
            
            <div class="chart-section" style="margin-top: 30px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <h3>Revenue Overview</h3>
                <canvas id="revenueChart" style="max-height: 300px;"></canvas>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue ($)',
                    data: [12000, 15000, 18000, 21000, 19000, 25000],
                    borderColor: '#f39c12',
                    backgroundColor: 'rgba(243, 156, 18, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    </script>
</body>
</html>