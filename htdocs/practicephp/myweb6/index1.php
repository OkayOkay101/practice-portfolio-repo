<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="login.php" method="POST">
    Username: <input type="text" name="name" required><br>
    Password: <input type="text" name="pass" required><br>
    <button type="submit" name="submit">Login</button>
    </form>
</body>


</html>