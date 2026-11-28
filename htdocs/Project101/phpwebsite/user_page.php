<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_session(); ?>
<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require("dbconnect.php");
if ($_SESSION['emp_level'] != "u") {
  echo "<center>หน้าสำหรับผู้ใช้งานระบบ <a href=login.php>กรุณาเข้าสู่ระบบก่อน</a></center>";
  exit();
}
if (!$_SESSION["emp_id"]) {
  header("location:login.php");
} else {

  $sqllogin = "SELECT * FROM employee WHERE emp_id='" . $_SESSION["emp_id"] . "'";
  $result = mysqli_query($con, $sqllogin);
  $row = mysqli_fetch_assoc($result);

?>
  <!doctype html>
  <html lang="en">

  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <title>Member</title>
  </head>

  <body>
    <div class="container">
      <h2>ยินดีต้อนรับสมาชิก</h2>
      <p><i class='bx bx-user-voice'></i> สวัสดีคุณ <?php echo htmlspecialchars((string)$row["emp_title"], ENT_QUOTES, 'UTF-8');
                                                    echo htmlspecialchars((string)$row["emp_name"], ENT_QUOTES, 'UTF-8');
                                                    echo "&nbsp";
                                                    echo htmlspecialchars((string)$row["emp_surname"], ENT_QUOTES, 'UTF-8'); ?> <a href="logout.php" class="bth btn-danger btn-sm"><i class='bx bx-lock-open bx-flashing'></i> Log Out</a></p>
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>คำนำหน้า</th>
            <th>ชื่อ</th>
            <th>สกุล</th>
            <th>วันเกิด</th>
            <th>ที่อยู่ปัจจุบัน</th>
            <th>ทักษะความสามารถ</th>
            <th>เบอร์โทรศัพท์</th>
            <th>แก้ไข</th>
            <th>แก้ไข</th>

          </tr>
        </thead>
        <tbody>
          <tr>
            <td><?php echo htmlspecialchars((string)$row["emp_title"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$row["emp_name"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$row["emp_surname"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$row["emp_birthday"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$row["emp_adr"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$row["emp_skill"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$row["emp_tel"], ENT_QUOTES, 'UTF-8'); ?></td>
            <!--แก้ไขข้อมูล-->
            <td><a href="editformdata.php?emp_id=<?php echo htmlspecialchars((string)$row["emp_id"], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-success">แก้ไข</a></td>
            <td><form method="post" action="deletedata.php" style="display:inline" onsubmit="return confirm('คุณต้องการลบข้อมูลนี้หรือไม่?');"><?= guard_csrf_field() ?><input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$row["emp_id"], ENT_QUOTES, 'UTF-8'); ?>"><button type="submit" class="btn btn-danger btn-sm">ลบ</button></form></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
    -->
  </body>
<?php  } ?>

  </html>