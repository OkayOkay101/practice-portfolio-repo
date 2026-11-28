<?php require_once __DIR__ . '/../../../_security/guard.php'; p101_require_manage(); guard_require_post(); ?>
<?php
//เชื่อมต่อฐานข้อมูล
require('dbconnect.php');

//รับค่าที่ส่งมาจากฟอร์ม
$emp_title = $_POST["emp_title"] ?? '';
$emp_name = $_POST["emp_name"] ?? '';
$emp_surname = $_POST["emp_surname"] ?? '';
$emp_birthday = $_POST["emp_birthday"] ?? '';
$emp_adr = $_POST["emp_adr"] ?? '';
$emp_skill = $_POST["emp_skill"] ?? '';
$emp_tel = $_POST["emp_tel"] ?? '';
$emp_user = $_POST["emp_user"] ?? '';
$emp_pass = p101_hash_for_storage((string)($_POST["emp_pass"] ?? ''), p101_pass_column_len($con)); // MD5 until migrate_emp_pass.sql runs, then password_hash
$emp_level = p101_safe_level((string)($_POST["emp_level"] ?? 'u')); // only 'a' or 'u'; only admins reach this page

//บันทึกข้อมูลด้วย Prepared Statement
$stmt = mysqli_prepare($con, "INSERT INTO employee(emp_title,emp_name,emp_surname,emp_birthday,emp_adr,emp_skill,emp_tel,emp_user,emp_pass,emp_level) VALUES(?,?,?,?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "ssssssssss", $emp_title, $emp_name, $emp_surname, $emp_birthday, $emp_adr, $emp_skill, $emp_tel, $emp_user, $emp_pass, $emp_level);
$result = mysqli_stmt_execute($stmt);

//ตรวจสอบการทำงานของคำสั่ง Insert
if ($result) {
  header("location:index.php");
  exit(0);
} else {
  echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
}
