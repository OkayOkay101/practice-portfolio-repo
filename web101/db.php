<?php
$host = "localhost";  // MySQL server
$dbname = "its66040233114";   // Database name
$username = "its66040233114"; // MySQL username
$password = "your_secret_here"; // MySQL password

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Run standalone test query only when db.php is opened directly
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'db.php') {
    $sql = "SELECT * FROM catbreeds";
    $result = $conn->query($sql);

    if (!$result) {
        die("Query failed: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8') . " - Name (TH): " . htmlspecialchars((string)$row['name_th'], ENT_QUOTES, 'UTF-8') . "<br>";
        }
    } else {
        echo "No data found in the table.";
    }

    $conn->close();
}
?>