<?php
$servername = "localhost";
$username = "its66040233114";  // Your phpMyAdmin username, usually "root"
$password = "your_secret_here";      // Your phpMyAdmin password, usually blank for local setups
$dbname = "its66040233114"; // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
