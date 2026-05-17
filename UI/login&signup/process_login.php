<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['password'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, email, role, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Password is correct, set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect to dashboard or homepage based on role
            if ($user['role'] === 'admin') {
                header("Location: /UI/admin/dashboard.php");
            } else {
                header("Location: /UI/homepage/");
            }
            exit();
        } else {
            // Password is incorrect
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: /UI/login&signup/log_sign.php");
            exit();
        }
    } else {
        // User not found
        $_SESSION['error'] = "Invalid email or password.";
        header("Location: /UI/login&signup/log_sign.php");
        exit();
    }
    
    $stmt->close();
}

$conn->close();
?>
