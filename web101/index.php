<?php require_once __DIR__ . '/../_security/guard.php'; guard_session(); ?>
<?php
error_reporting(0);
ini_set('display_errors', 0);
include 'db.php';

$sql = "SELECT * FROM catbreeds";
$result = $conn->query($sql);

if (!$result) {
    die("❌ Query Error: " . $conn->error);
} else {
    echo "✅ Query executed successfully.<br>";
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลแมวยอดนิยม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="text-center mb-4">📋 จัดการข้อมูลแมวยอดนิยม</h2>

    <div class="d-flex justify-content-end mb-3">
        <a href="add.php" class="btn btn-success">➕ เพิ่มสายพันธุ์</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>ชื่อไทย</th>
                        <th>ชื่ออังกฤษ</th>
                        <th>รายละเอียด</th>
                        <th>ลักษณะ</th>
                        <th>คำแนะนำในการดูแล</th>
                        <th>รูปภาพ</th>
                        <th>แสดงผล</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name_th']); ?></td>
                            <td><?= htmlspecialchars($row['name_en']); ?></td>
                            <td><?= nl2br(htmlspecialchars($row['description'])); ?></td>
                            <td><?= nl2br(htmlspecialchars($row['characteristics'])); ?></td>
                            <td><?= nl2br(htmlspecialchars($row['care_instructions'])); ?></td>
                            <td>
                                <?php if (!empty($row['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($row['image_url']); ?>" alt="รูปแมว" class="img-thumbnail" style="width: 100px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">ไม่มีรูปภาพ</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn toggle-visibility <?= $row['is_visible'] ? 'btn-success' : 'btn-danger'; ?>" 
                                        data-id="<?= $row['id']; ?>">
                                    <?= $row['is_visible'] ? '✅ แสดง' : '❌ ซ่อน'; ?>
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm view-details" data-id="<?= $row['id']; ?>">🔍 ดูรายละเอียด</button>
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">✏️ แก้ไข</a>
                                <form method="post" action="delete.php" style="display:inline" onsubmit="return confirm('ยืนยันการลบสายพันธุ์นี้?');"><?= guard_csrf_field() ?><input type="hidden" name="id" value="<?= $row['id']; ?>"><button type="submit" class="btn btn-danger btn-sm">🗑️ ลบ</button></form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal สำหรับแสดงรายละเอียด -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">รายละเอียดสายพันธุ์</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detailsContent">
                    <p class="text-center">⏳ กำลังโหลด...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $(".toggle-visibility").click(function() {
        let button = $(this);
        let catId = button.data("id");

        $.ajax({
            url: "toggle_visibility.php",
            type: "POST",
            data: { id: catId, csrf_token: <?= json_encode($_SESSION["guard_csrf"]) ?> },
            success: function(response) {
                if (response === "1") {
                    button.removeClass("btn-danger").addClass("btn-success").text("✅ แสดง");
                } else {
                    button.removeClass("btn-success").addClass("btn-danger").text("❌ ซ่อน");
                }
            },
            error: function() {
                alert("เกิดข้อผิดพลาด! กรุณาลองใหม่");
            }
        });
    });

    $(".view-details").click(function() {
        let catId = $(this).data("id");

        $("#detailsContent").html("<p class='text-center'>⏳ กำลังโหลด...</p>");

        $.ajax({
            url: "view_details.php",
            type: "POST",
            data: { id: catId, csrf_token: <?= json_encode($_SESSION["guard_csrf"]) ?> },
            success: function(response) {
                $("#detailsContent").html(response);
                $("#detailsModal").modal("show");
            },
            error: function() {
                $("#detailsContent").html("<p class='text-center text-danger'>❌ โหลดข้อมูลไม่สำเร็จ</p>");
            }
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
