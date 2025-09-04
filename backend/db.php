<?php
// backend/db.php

$servername = "localhost";
$username = "root"; // Use 'beauty_user' if you created one
$password = ""; // Use 'your_secure_password'
$dbname = "beauty_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>