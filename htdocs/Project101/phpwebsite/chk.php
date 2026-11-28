<?php
require_once __DIR__ . '/../../../_security/guard.php';
guard_session();
require("dbconnect.php");
if (isset($_POST['username'])) {
  //รับค่าเข้ามาจากฟอร์ม login
  $username = (string)($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');

  // ดึงแถวตามชื่อผู้ใช้ แล้วตรวจรหัสผ่านใน PHP (รองรับทั้ง MD5 เดิมและ password_hash ใหม่)
  $stmt = mysqli_prepare($con, "SELECT * FROM employee WHERE emp_user = ? LIMIT 1");
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_array($result);

  if ($row && p101_verify_password($password, (string)$row["emp_pass"])) {
    // อัปเกรด MD5 เป็น password_hash เมื่อคอลัมน์กว้างพอแล้ว (หลังรัน migrate_emp_pass.sql)
    $colLen = p101_pass_column_len($con);
    if (p101_should_upgrade((string)$row["emp_pass"], $colLen)) {
      $newHash = p101_hash_for_storage($password, $colLen);
      $up = mysqli_prepare($con, "UPDATE employee SET emp_pass = ? WHERE emp_id = ?");
      mysqli_stmt_bind_param($up, "si", $newHash, $row["emp_id"]);
      mysqli_stmt_execute($up);
    }

    session_regenerate_id(true);
    $_SESSION["emp_id"] = $row["emp_id"];
    $_SESSION["emp_user"] = $row["emp_name"] . " " . $row["emp_surname"];
    $_SESSION["emp_level"] = $row["emp_level"];
    if ($_SESSION["emp_level"] == "a") { // ถ้าเป็น a ให้กระโดดไปหน้า admin_page.php
      header("location:admin_page.php");
      exit;
    }
    header("location:user_page.php");
    exit;
  } else {
    echo "<script>";
    echo "alert(\"ชื่อเข้าระบบหรือรหัสผ่านไม่ถูกต้อง\");";
    echo "window.history.back()";
    echo "</script>";
  }
} else {
  header("location:login.php");
  exit;
}
