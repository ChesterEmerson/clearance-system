<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barangay_clearance_system"; // dapat match sa database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
?>