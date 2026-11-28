<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); ?>
<?php
// ✅ Replace with your actual InfinityFree MySQL credentials
$servername = "sql209.infinityfree.com"; // From your control panel
$username = "if0_38605799";
$password = "your_secret_here";
$dbname = "if0_38605799_test";

// 🔌 Connect to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// 🛑 Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// 🧾 SQL to update all users
$sql = "UPDATE users SET email='new@example.com'";

// 🚀 Run SQL
if ($conn->query($sql) === TRUE) {
    echo "✅ All user emails updated to new@example.com";
} else {
    echo "❌ Error updating records: " . $conn->error;
}

// 🔒 Close connection
$conn->close();
?>
