<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); guard_require_post(); ?>
<?php
include 'config.php';
$id = (int)($_POST['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
header("Location: index.php");
?>
