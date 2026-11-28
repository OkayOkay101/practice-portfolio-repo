<?php
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM catbreeds WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Error deleting record.";
}
?>
