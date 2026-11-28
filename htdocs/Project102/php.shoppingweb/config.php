<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$base_url = $protocol . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

$db_host = "localhost"; // [guess] InfinityFree: เปลี่ยนเป็น sqlXXX.infinityfree.com
$db_user = "root"; // [guess] InfinityFree: เปลี่ยนเป็น if0_XXXXXXXX
$db_pass = "your_secret_here"; // [guess] InfinityFree: ใส่รหัสผ่าน DB บนโฮสต์
$db_name = "shoppingcart"; // [guess] InfinityFree: เปลี่ยนเป็น if0_XXXXXXXX_...

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name) or die("Connection Failed");
?>