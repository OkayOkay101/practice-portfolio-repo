<?php require_once __DIR__ . '/../../../_security/guard.php'; p101_require_edit((int)($_POST['emp_id'] ?? 0)); guard_require_post(); ?>
<?php
require('dbconnect.php');

// ตรวจสอบว่าได้รับค่าจากฟอร์มแบบ POST หรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // รับค่าจากฟอร์ม
    // [guess] ไม่ใช้ฟังก์ชัน escape ของ mysqli ก่อนส่งเข้า prepared statement (bind_param รับค่าดิบได้อยู่แล้ว)
    // การ escape ซ้ำทำให้ค่าที่มี ' ถูกบันทึกเป็น \'
    $emp_id = intval($_POST['emp_id'] ?? 0);
    $emp_title = $_POST['emp_title'] ?? '';
    $emp_name = $_POST['emp_name'] ?? '';
    $emp_surname = $_POST['emp_surname'] ?? '';
    $emp_birthday = $_POST['emp_birthday'] ?? '';
    $emp_adr = $_POST['emp_adr'] ?? '';
    $emp_skill = $_POST['emp_skill'] ?? '';
    $emp_tel = $_POST['emp_tel'] ?? '';

    // สร้างคำสั่ง SQL สำหรับอัปเดตข้อมูล
    $sql = "UPDATE employee 
            SET emp_title = ?, emp_name = ?, emp_surname = ?, emp_birthday = ?, emp_adr = ?, emp_skill = ?, emp_tel = ?
            WHERE emp_id = ?";
    
    // ใช้ prepared statement เพื่อความปลอดภัย
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssssssi", $emp_title, $emp_name, $emp_surname, $emp_birthday, $emp_adr, $emp_skill, $emp_tel, $emp_id);

    // ตรวจสอบการทำงาน
    if ($stmt->execute()) {
        header("Location: index.php?message=updated");
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "คำขอไม่ถูกต้อง";
}
?>
