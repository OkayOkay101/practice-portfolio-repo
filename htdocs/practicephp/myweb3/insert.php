<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); ?>
 <?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";

$hashed_password = password_hash('testpass', PASSWORD_DEFAULT);

$sql = "INSERT INTO myweb.users (username, password, email, magicnumber) VALUES ('testuser', '$hashed_password', 'testuser@example.com', 123)";


if ($conn->query($sql) === TRUE) {
  $last_id = $conn->insert_id;
  echo "New record created successfully. Last inserted ID is: " . $last_id;
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

?> 