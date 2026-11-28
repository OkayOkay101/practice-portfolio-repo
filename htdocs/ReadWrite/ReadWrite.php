<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $nickname = $_POST['nickname'];
    
    $data = "$name, $nickname\n";
    file_put_contents("student.txt", $data, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บันทึกข้อมูลนักเรียน</title>
</head>
<body>
    <h2>แบบฟอร์มบันทึกข้อมูล</h2>
    <form method="post">
        <label for="name">ชื่อ:</label>
        <input type="text" id="name" name="name" required><br><br>
        
        <label for="nickname">ชื่อเล่น:</label>
        <input type="text" id="nickname" name="nickname" required><br><br>
        
        <button type="submit">Submit</button>
    </form>

    <h2>ข้อมูลที่บันทึกไว้</h2>
    <pre><?php echo file_exists("student.txt") ? file_get_contents("student.txt") : "ยังไม่มีข้อมูล"; ?></pre>
</body>
</html>
