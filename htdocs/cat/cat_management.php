<?php require_once __DIR__ . '/../../_security/guard.php'; guard_require_admin(); if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { guard_require_post(); } ?>
CREATE TABLE catbreeds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_th VARCHAR(255) NOT NULL,
    name_en VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    characteristics TEXT,
    care_instructions TEXT,
    image_url VARCHAR(2083),
    is_visible TINYINT(1) NOT NULL DEFAULT 1
);

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cat_management";

$conn = new mysqli($servername, $username, $password, $dbname);

$conn->set_charset("utf8mb4");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == "add") {
        $name_th = $_POST['name_th'];
        $name_en = $_POST['name_en'];
        $description = $_POST['description'];
        $characteristics = $_POST['characteristics'];
        $care_instructions = $_POST['care_instructions'];
        $image_url = $_POST['image_url'];
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;

        $sql = "INSERT INTO catbreeds (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $name_th, $name_en, $description, $characteristics, $care_instructions, $image_url, $is_visible);
    }
    elseif ($action == "edit") {
        $id = $_POST['id'];
        $name_th = $_POST['name_th'];
        $name_en = $_POST['name_en'];
        $description = $_POST['description'];
        $characteristics = $_POST['characteristics'];
        $care_instructions = $_POST['care_instructions'];
        $image_url = $_POST['image_url'];
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;

        $sql = "UPDATE catbreeds SET name_th=?, name_en=?, description=?, characteristics=?, care_instructions=?, image_url=?, is_visible=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssii", $name_th, $name_en, $description, $characteristics, $care_instructions, $image_url, $is_visible, $id);
    }
    elseif ($action == "delete") {
        $id = $_POST['id'];
        $sql = "DELETE FROM catbreeds WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
    }

    if ($stmt->execute()) {
        echo "Action $action executed successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
