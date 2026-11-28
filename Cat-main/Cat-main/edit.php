<?php require_once __DIR__ . '/../../_security/guard.php'; guard_require_admin(); if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { guard_require_post(); } ?>
<?php
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM catbreeds WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name_th = $_POST['name_th'] ?? '';
    $name_en = $_POST['name_en'] ?? '';
    $description = $_POST['description'] ?? '';
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;

    $upd = $conn->prepare("UPDATE catbreeds SET name_th = ?, name_en = ?, description = ?, is_visible = ? WHERE id = ?");
    $upd->bind_param("sssii", $name_th, $name_en, $description, $is_visible, $id);

    if ($upd->execute()) {
        header("Location: index.php");
    } else {
        echo "Error updating record.";
    }
}
?>

<form method="post">
    <?= guard_csrf_field() ?>
    ชื่อไทย: <input type="text" name="name_th" value="<?= htmlspecialchars($row['name_th'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required><br>
    ชื่ออังกฤษ: <input type="text" name="name_en" value="<?= htmlspecialchars($row['name_en'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required><br>
    คำอธิบาย: <textarea name="description"><?= htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea><br>
    แสดงผล? <input type="checkbox" name="is_visible" <?= !empty($row['is_visible']) ? 'checked' : ''; ?>><br>
    <button type="submit">บันทึก</button>
</form>
