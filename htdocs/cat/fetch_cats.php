<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cat_management";

$conn = new mysqli($servername, $username, $password, $dbname);

$conn->set_charset("utf8mb4");
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$sql = "SELECT id, name_th, name_en, description, image_url FROM catbreeds WHERE is_visible = 1";
$result = $conn->query($sql);

$cats = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cats[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($cats, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
$conn->close();
?>
