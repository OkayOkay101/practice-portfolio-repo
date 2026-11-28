<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); guard_require_post(); ?>
<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
include 'config.php';
include 'header.php';  

$product_name = trim($_POST['product_name'] ?? ''); 
$price = trim($_POST['price'] ?? '0');
$detail = trim($_POST['detail'] ?? '');
$upload = $_FILES['profile_image'] ?? null;
$image_name = basename($upload['name'] ?? '');
$ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
// [guess] MIME ที่อนุญาต ตรงกับนามสกุลใน $allowed; ตรวจเนื้อไฟล์จริงด้วย getimagesize() ไม่เชื่อแค่นามสกุล
$allowed_mime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

$image_temp = $upload['tmp_name'] ?? '';
$upload_ok = $upload !== null
    && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
    && is_uploaded_file($image_temp);
$img_info = $upload_ok ? @getimagesize($image_temp) : false;

if (!in_array($ext, $allowed, true) || !$img_info || !in_array($img_info['mime'] ?? '', $allowed_mime, true)) {
    $_SESSION['message'] = "Invalid image file type";
    header("location: product.php");
    exit;
}

$folder = "upload_image/";
$safe_name = uniqid('img_', true) . '.' . $ext;
$image_location = $folder . $safe_name;

// ย้ายไฟล์ก่อน แล้วค่อยบันทึกลงฐานข้อมูล เพื่อไม่ให้มีแถวชี้ไปยังไฟล์ที่ไม่มี
if (!move_uploaded_file($image_temp, $image_location)) {
    $_SESSION['message'] = "Product Not Added";
    header("location: product.php");
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO product(product_name, price, detail, image) VALUES(?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $product_name, $price, $detail, $image_location);
$query = mysqli_stmt_execute($stmt);

if ($query) {
    $_SESSION['message'] = "Product Added Successfully";
    header("location: product.php");
} else {
    @unlink($image_location);
    $_SESSION['message'] = "Product Not Added";
    header("location: product.php");
}
exit;
