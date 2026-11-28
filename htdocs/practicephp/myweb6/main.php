<?php
session_start();
if (!isset($_SESSION['login'])) {
    echo "<p><a href='index.php'>Go back to the main page</a></p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Welcome</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>