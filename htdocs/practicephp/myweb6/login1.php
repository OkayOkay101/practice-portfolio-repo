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
    
</body>

<?php
    $user = "user";
    $pass = "your_secret_here";

    
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $pass1 = $_POST['pass'];
    if ($user == $name and $pass == $pass1){
        echo "yay";
        $_SESSION["login"] = "true";
        header("Location: main.php"); // Redirect after login
        exit;

    } else {
        echo "nay";
    }
}
?>
</html>