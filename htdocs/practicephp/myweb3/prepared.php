<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); ?>
<?php
include 'config.php';

// Build SQL with proper semicolons

$stmt = $conn->prepare("INSERT INTO myweb.users (username, password, email, magicnumber) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $username, $password, $email, $magicnumber);

$username = 'prepareduser';
$password = 'your_secret_here';
$email = '
' . 'preparedemail' . '@example.com';
$magicnumber = 12345;
if ($stmt->execute()) {
    echo "New record created successfully. Last inserted ID is: " . $conn->insert_id;
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?> 