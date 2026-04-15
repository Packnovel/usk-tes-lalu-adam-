<?php
// Database Configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'cashier_db';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

// Start session for cart functionality
session_start();
?>
