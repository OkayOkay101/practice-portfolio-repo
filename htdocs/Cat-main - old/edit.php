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

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลสายพันธุ์แมว</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">✏️ แก้ไขข้อมูลสายพันธุ์แมว</h2>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post">
                <?= guard_csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">ชื่อสายพันธุ์ (ภาษาไทย)</label>
                    <input type="text" class="form-control" name="name_th" value="<?= htmlspecialchars($row['name_th']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ชื่อสายพันธุ์ (ภาษาอังกฤษ)</label>
                    <input type="text" class="form-control" name="name_en" value="<?= htmlspecialchars($row['name_en']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">คำอธิบาย</label>
                    <textarea class="form-control" name="description" rows="4" required><?= htmlspecialchars($row['description']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">ลักษณะเฉพาะ</label>
                    <textarea class="form-control" name="characteristics" rows="3" required><?= htmlspecialchars($row['characteristics']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">คำแนะนำการดูแล</label>
                    <textarea class="form-control" name="care_instructions" rows="3" required><?= htmlspecialchars($row['care_instructions']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">ลิงก์รูปภาพ</label>
                    <input type="text" class="form-control" name="image_url" value="<?= htmlspecialchars($row['image_url']); ?>" required>
                </div>
                
                <div class="mb-3 text-center">
                    <img src="<?= htmlspecialchars($row['image_url']); ?>" alt="รูปภาพสายพันธุ์แมว" class="img-fluid rounded" style="max-width: 300px;">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="is_visible" <?= htmlspecialchars((string)$row['is_visible'], ENT_QUOTES, 'UTF-8') ? 'checked' : ''; ?>>
                    <label class="form-check-label">แสดงผลข้อมูล</label>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">🔙 ย้อนกลับ</a>
                    <button type="submit" class="btn btn-success">✅ บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
