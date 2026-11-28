<?php
$host = "localhost";  // เซิร์ฟเวอร์ MySQL
$dbname = "its66040233114";   // ชื่อฐานข้อมูล
$username = "its66040233114";   // ชื่อผู้ใช้ MySQL (ค่าเริ่มต้นคือ root)
$password = "your_secret_here";       // รหัสผ่าน (ค่าเริ่มต้นของ XAMPP คือว่างเปล่า)

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
