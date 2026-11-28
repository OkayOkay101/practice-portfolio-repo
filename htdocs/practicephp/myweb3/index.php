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
echo "Connected successfully<br>";

$sql = "CREATE DATABASE IF NOT EXISTS myweb";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error;
}

$sql = "CREATE TABLE IF NOT EXISTS myweb.users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(30) NOT NULL,
    email VARCHAR(50),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    magicnumber INT(11) NOT NULL DEFAULT 0
)";


if ($conn->query($sql) === TRUE) {
    echo "Table created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error;
}


$sql = "SELECT * FROM myweb.users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "ID: " . htmlspecialchars((string)$row["id"], ENT_QUOTES, 'UTF-8'). " - Username: " . htmlspecialchars((string)$row["username"], ENT_QUOTES, 'UTF-8'). " - Password: " . htmlspecialchars((string)$row["password"], ENT_QUOTES, 'UTF-8'). " - Email: " . htmlspecialchars((string)$row["email"], ENT_QUOTES, 'UTF-8'). " - Magic Number: " . htmlspecialchars((string)$row["magicnumber"], ENT_QUOTES, 'UTF-8'). "<br>";
  }
} else {
  echo "0 results";
}

?> 
<a href="insert.php">Insert Data</a>
<a href="chaininsert.php">Chain Insert Data</a>
<a href="prepared.php">Prepared Statement Insert Data</a>
<a href="emailsend.php">Send Email</a>