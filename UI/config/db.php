<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'truck_management_db';

// Create connection without database first
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    // Database created successfully or already exists
} else {
    die("Error creating database: " . $conn->error);
}

// Now connect to the database
$conn->select_db($dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>