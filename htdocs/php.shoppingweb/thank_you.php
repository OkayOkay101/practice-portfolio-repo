<?php
session_start();

// Clear the cart after successful checkout
$_SESSION['cart'] = [];

// Show a thank-you message or confirmation
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You!</title>
</head>
<body>
    <h1>Thank You for Your Order!</h1>
    <p>Your order has been successfully placed. You will receive a confirmation email shortly.</p>
    <a href="index.php">Go Back to Shopping</a>
</body>
</html>
