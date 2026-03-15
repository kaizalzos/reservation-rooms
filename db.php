<?php
// Database configuration
$host = "localhost";      // Usually localhost
$dbName = "forum_reservations";     // Your database name
$username = "root";       // MySQL username (default: root)
$password = "";           // MySQL password (default: empty in XAMPP)

// Create connection
$conn = new mysqli($host, $username, $password, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully"; // Uncomment to test
?>