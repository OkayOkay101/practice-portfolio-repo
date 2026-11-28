<?php require_once __DIR__ . '/../../_security/guard.php'; guard_require_admin(); if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { guard_require_post(); } ?>


<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
include('db.php'); // Include the database connection file

// Check if the user is an admin (you can improve this with a more secure login system)
$isAdmin = true;  // You can add authentication checks here (e.g., checking session variables)

// Fetch products from the database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Handle the delete action
if (isset($_POST['action']) && $_POST['action'] == 'delete' && isset($_POST['id'])) {
    $productId = (int)$_POST['id'];

    // Delete the product from the database
    $deleteSql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bind_param("i", $productId);
    $stmt->execute();

    // Redirect back to the admin page after deletion
    header("Location: admin.php");
    exit;
}

// Handle the add product action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $picture = $_POST['picture'];

    // Debugging: Check the captured data
    echo "<strong>Form Data:</strong><br>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Price: " . htmlspecialchars($price) . "<br>";
    echo "Picture Filename: " . htmlspecialchars($picture) . "<br>"; // Debugging output to see the picture filename

    // Check if picture is empty
    if (empty($picture)) {
        echo "Error: Picture filename is empty.<br>";
    }

    // Insert the new product into the database
    $insertSql = "INSERT INTO products (name, price, picture) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("ssd", $name, $price, $picture); // Bind string, decimal, string
    $stmt->execute();

    // Check if the insert was successful
    if ($stmt->affected_rows > 0) {
        echo "Product added successfully!<br>";
    } else {
        echo "Failed to add product.<br>";
    }

    // Redirect back to the admin page after adding the product
    header("Location: admin.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Products</title>
</head>
<body>
    <h1>Admin Panel - Manage Products</h1>

    <?php if ($isAdmin): ?>

    <h2>Add New Product</h2>
    <form action="admin.php" method="POST">
        <?= guard_csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <label for="name">Product Name:</label>
        <input type="text" id="name" name="name" required>
        <br>
        <label for="price">Price:</label>
        <input type="number" step="0.01" id="price" name="price" required>
        <br>
        <label for="picture">Image Filename:</label>
        <input type="text" id="picture" name="picture" required>
        <br>
        <button type="submit">Add Product</button>
    </form>

    <h2>Existing Products</h2>
    <ul>
        <?php while ($product = $result->fetch_assoc()): ?>
            <li>
                <?php echo htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8'); ?> - $<?php echo htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8'); ?>
                <br>
                <strong>Image:</strong> <?php echo htmlspecialchars((string)$product['picture'], ENT_QUOTES, 'UTF-8'); ?> <!-- Display image filename text -->
                <br>
                <img src="images/<?php echo htmlspecialchars((string)$product['picture'], ENT_QUOTES, 'UTF-8'); ?>" alt="Product Image" width="100"> <!-- Display image thumbnail -->
                <br>
                <a href="edit_product.php?id=<?php echo htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8'); ?>">Edit</a> | 
                <form method="post" action="admin.php" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this product?');"><?= guard_csrf_field() ?><input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="action" value="delete"><button type="submit">Delete</button></form>
            </li>
        <?php endwhile; ?>
    </ul>

    <?php endif; ?>

    <a href="index.php">Go Back to Homepage</a> <!-- Back to the homepage -->

</body>
</html>

<?php $conn->close(); // Close the connection ?>
