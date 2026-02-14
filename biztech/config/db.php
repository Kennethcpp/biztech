<?php
/**
 * Database Configuration File
 * 
 * INSTRUCTIONS:
 * 1. Update the values below with your actual database credentials
 * 2. Make sure your database and users table exist
 */

// Database credentials
$host = 'localhost';
$username = 'root';        // Change to your database username
$password = '';            // Change to your database password
$database = 'biztech';     // Change to your database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Optional: You can uncomment the line below for debugging
// echo "Connected successfully";
?>