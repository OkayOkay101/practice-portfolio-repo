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
    <h1>Do you have the cookie?</h1>
<form method="POST">
    Cookie: <input type="text" name="mycookie" required>
    <button type="submit" name="cookie">Add</button>
</form>

    <form method="POST">
    <button type="submit" name="cookie">Set Cookie</button>
    <button type="submit" name="deletecookie">Delete Cookie</button>
    </form>

<p><a href="login.php">Login</a></p>

<?php

function setTestCookie() {
    $cookie_name =  "user";
    $cookie_value =  $_POST['mycookie'] ?? "DO THINGS THAT MATTER!";
    setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); 
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

function checkCookie() {
    
if (isset($_COOKIE['user'])) {
    echo "Cookie 'user' is set!<br>";
    echo "Value is: " . $_COOKIE['user'] . "<br>";
} else {
    echo "Cookie 'user' is not set!<br>";
}
}

if (isset($_POST['cookie'])) {
    setTestCookie();
}

if (isset($_POST['deletecookie'])) {
    setcookie("user", "", time() - 3600, "/");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

checkCookie();

$_SESSION["thing"] = "123";
echo "123 is set in the session.<br>";
?>

</body>
</html>