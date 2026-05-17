<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Signup | TruckPro</title>
    <link rel="stylesheet" href="/UI/assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container { display: flex; height: 100vh; align-items: center; justify-content: center; background: #f8f9fa; }
        .auth-card { display: flex; width: 900px; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .auth-sidebar { flex: 1; background: #242e3a; color: white; padding: 50px; }
        .auth-form { flex: 1; padding: 50px; }
        .tabs { display: flex; gap: 20px; margin-bottom: 30px; border-bottom: 2px solid #eee; }
        .tabs button { background: none; border: none; padding: 10px 0; cursor: pointer; font-size: 1rem; border-bottom: 3px solid transparent; }
        .tabs button.active { border-bottom-color: #f39c12; color: #f39c12; }
        .form-control { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; }
    </style>
</head>
<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/UI/includes/header.php'); ?>
    
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-sidebar">
                <h2>Manage your fleet with precision.</h2>
                <p>Join thousands of logistics professionals today.</p>
            </div>
            <div class="auth-form">
                <!-- Error/Success Messages -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div style="padding: 12px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['success'])): ?>
                    <div style="padding: 12px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="tabs">
                    <button id="loginTab" class="tab-btn active" onclick="showTab('login')">Login</button>
                    <button id="signupTab" class="tab-btn" onclick="showTab('signup')">Sign Up</button>
                </div>
                
                <!-- Login Form -->
                <div id="login" class="tab-content">
                    <h3>Welcome Back</h3>
                    <form action="/UI/login&signup/process_login.php" method="POST">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                        <button type="submit" class="btn-dark w-100" style="width: 100%; padding: 12px; margin-top: 20px;">Sign In</button>
                    </form>
                </div>
                
                <!-- Sign Up Form -->
                <div id="signup" class="tab-content" style="display: none;">
                    <h3>Create Your Account</h3>
                    <form action="/UI/login&signup/process_signup.php" method="POST">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                        <button type="submit" class="btn-dark w-100" style="width: 100%; padding: 12px; margin-top: 20px;">Create Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            
            // Show selected tab
            document.getElementById(tabName).style.display = 'block';
            event.target.classList.add('active');
        }
    </script>
</body>
</html>