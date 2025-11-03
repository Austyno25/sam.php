<?php
// Database connection settings
$host = "localhost";
$user = "root";       // Default for XAMPP
$pass = "";           // Default for XAMPP (no password)
$dbname = "samsung_promo";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
