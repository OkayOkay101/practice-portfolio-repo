<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ทดสอบส่งค่าโดยใช้ Method GET</title>
</head>
<body>
    <h2>ทดสอบรับค่าจาก method GET (ผ่าน URL)</h2>
    <?php
        echo htmlspecialchars($_GET['subject'] ?? '', ENT_QUOTES, 'UTF-8')."<br>";
        echo htmlspecialchars($_GET['web'] ?? '', ENT_QUOTES, 'UTF-8')."<br>";
        //echo "ศึกษาเรื่อง : ".$_GET['subject']." ได้ที่ ".$_GET['web'];
    ?>
</body>
</html>