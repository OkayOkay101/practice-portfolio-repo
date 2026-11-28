<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); guard_require_post(); ?>
<?php
// Replace these with your actual InfinityFree MySQL credentials
$servername = "sql209.infinityfree.com"; // From your control panel
$username = "if0_38605799";
$password = "your_secret_here";
$dbname = "if0_38605799_test";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from form
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Insert data safely using prepared statement
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    if ($stmt->execute()) {
        echo "Data saved successfully!";
    } else {
        echo "Error saving data.";
    }
    $stmt->close();
}

$conn->close();
?>
