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
    
<h1>Login</h1>
<form method="POST">
    <button type="submit" name="delete">Delete</button>
</form>



<?php
if (isset($_COOKIE['user'])) {
    if ($_COOKIE['user'] == "DO THINGS THAT MATTER!") {
        echo "Welcome back!<br>";
    } else {
        echo "You need to log in again!<br>";
        echo "<p><a href='index.php'>Go back to the main page</a></p>";
    }

} else {
    echo "Cookie 'user' is not set!<br>";
}

echo "The session is" . $_SESSION["thing"] . "<br>";

$_SESSION ["thing"] = "yes";

if (isset($_POST['delete'])) {
    session_unset();

// destroy the session
session_destroy(); 
}


print_r($_SESSION);
?>
</body>
</html>