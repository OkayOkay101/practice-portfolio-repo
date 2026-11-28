<?php
// Replace these with your actual InfinityFree MySQL credentials
$servername = "sql209.infinityfree.com"; // From your control panel
$username = "if0_38605799";
$password = "your_secret_here";
$dbname = "if0_38605799_test";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
echo "✅ Connected successfully to the database!";
$conn->close();
?>
