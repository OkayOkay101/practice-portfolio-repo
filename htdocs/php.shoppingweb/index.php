<?php
session_start();
include('db.php'); // Include the database connection file

// Fetch products from the database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Add to cart logic
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $productId = $_GET['id'];
    $quantity = 1;

    // Add to cart
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

// Remove item from cart logic
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $productId = $_GET['id'];

    // Check if product exists in the cart before trying to remove
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);  // Remove the item from the session
    }
}

// Update cart item quantity logic
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $quantity) {
        if ($quantity == 0) {
            unset($_SESSION['cart'][$id]);  // Remove the item if quantity is zero
        } else {
            $_SESSION['cart'][$id] = $quantity;  // Update the quantity
        }
    }
}

// Check if there are any items in the cart before displaying
$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <style>
        .product-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        .product {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>Welcome to the Shopping Cart</h1>
    
    <h2>Products</h2>
    <ul>
        <?php while ($product = $result->fetch_assoc()): ?>
            <li class="product">
                <!-- Display Product Image -->
                <img src="images/<?php echo htmlspecialchars($product['picture']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">

                <?php echo htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8'); ?> - $<?php echo htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8'); ?> 
                <a href="index.php?action=add&id=<?php echo htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8'); ?>">Add to Cart</a>
            </li>
        <?php endwhile; ?>
    </ul>
    
    <h2>Your Cart</h2>
    <form method="POST">
        <ul>
            <?php
            if (!empty($cartItems)): // Only display the cart if it is not empty
                $total = 0;
                foreach ($cartItems as $id => $quantity):
                    // Fetch product info from the database
                    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $product = $result->fetch_assoc();
                    if ($product):  // Ensure the product exists in the database
                        $total += $product['price'] * $quantity;
            ?>
            <li>
                <img src="images/<?php echo htmlspecialchars($product['picture']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>"> <!-- Product image -->
                <?php echo htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8'); ?> x 
                <input type="number" name="quantity[<?php echo htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8'); ?>]" value="<?php echo $quantity; ?>" min="1">
                - $<?php echo htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') * $quantity; ?>
                <a href="index.php?action=remove&id=<?php echo htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8'); ?>">Remove</a> <!-- Remove button -->
            </li>
            <?php 
                    endif;
                endforeach;
                ?>
                <li><strong>Total: $<?php echo $total; ?></strong></li>
                <button type="submit" name="update_cart">Update Cart</button>
            <?php else: ?>
                <li>Your cart is empty.</li>
            <?php endif; ?>
        </ul>
    </form>
    
    <a href="checkout.php">Proceed to Checkout</a>
    
    <!-- Admin Link -->
    <br><br>
    <a href="admin.php">Go to Admin Panel</a>

</body>
</html>

<?php $conn->close(); // Close the connection ?>
