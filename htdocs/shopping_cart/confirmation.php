<?php
session_start();
include('db.php'); // Include the database connection file

// Check if cart exists in the session (via checkout)
if (!isset($_SESSION['checkout_cart']) || empty($_SESSION['checkout_cart'])) {
    // Redirect to checkout if no cart found
    header('Location: checkout.php');
    exit;
}

// Get cart items from session
$checkoutCart = $_SESSION['checkout_cart'];

// Fetch product details from the database
$productIds = array_keys($checkoutCart);
if (!empty($productIds)) {
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param(str_repeat('i', count($productIds)), ...$productIds);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $products = [];
}

// Total amount
$totalAmount = 0;
foreach ($products as $product) {
    $quantity = $checkoutCart[$product['id']];
    $totalAmount += $product['price'] * $quantity;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Order Confirmation</h1>

    <h2>Your Cart</h2>
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['price']); ?></td>
                    <td><?php echo $checkoutCart[$product['id']]; ?></td>
                    <td><?php echo htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') * $checkoutCart[$product['id']]; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Total: $<?php echo number_format($totalAmount, 2); ?></h3>

    <!-- Confirm Order Form -->
    <form method="POST" action="thank_you.php">
        <button type="submit" name="confirm_order">Confirm Order</button>
    </form>

    <br>
    <a href="checkout.php">Go Back to Checkout</a>

</body>
</html>

<?php $conn->close(); // Close the connection ?>
