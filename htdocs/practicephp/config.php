<?php
$host = "sql209.infinityfree.com"; // From your control panel
$user = "if0_38605799";
$pass = "your_secret_here";
$db = "if0_38605799_test";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>