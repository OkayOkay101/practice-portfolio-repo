<?php
session_start();
require("dbconnect.php");
if (isset($_POST['username'])) {
  //รับค่าเข้ามาจากฟอร์ม login
  $username = $_POST['username'] ?? '';
  $password = md5($_POST['password'] ?? ''); // คง MD5 ตามข้อมูลเดิมใน employee.emp_pass

  $stmt = mysqli_prepare($con, "SELECT * FROM employee WHERE emp_user = ? AND emp_pass = ? LIMIT 1");
  mysqli_stmt_bind_param($stmt, "ss", $username, $password);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $_SESSION["emp_id"] = $row["emp_id"];
    $_SESSION["emp_user"] = $row["emp_name"] . " " . $row["empp_username"];
    $_SESSION["emp_level"] = $row["emp_level"];
    if ($_SESSION["emp_level"] == "a") { // ถ้าเป็น a ให้กระโดดไปหน้า admin_page.php
      header("location:admin_page.php");
    }
    if ($_SESSION["emp_level"] == "u") {
      header("location:user_page.php");
    }
  } else {
    echo "<script>";
    echo "alert(\"ชื่อเข้าระบบหรือรหัสผ่านไม่ถูกต้อง\");";
    echo "window.history.back()";
    echo "</script>";
  }
} else {
  header("location:login.php");
}
