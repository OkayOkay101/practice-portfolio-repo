<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); guard_require_post(); ?>
<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
include 'config.php';
include 'header.php';  

$product_name = trim($_POST['product_name'] ?? ''); 
$price = trim($_POST['price'] ?? '0');
$detail = trim($_POST['detail'] ?? '');
$image_name = basename($_FILES['profile_image']['name'] ?? '');
$ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowed, true)) {
    $_SESSION['message'] = "Invalid image file type";
    header("location: product.php");
    exit;
}

$image_temp = $_FILES['profile_image']['tmp_name'] ?? '';
$folder = "upload_image/";
$safe_name = uniqid('img_', true) . '.' . $ext;
$image_location = $folder . $safe_name;

$stmt = mysqli_prepare($conn, "INSERT INTO product(product_name, price, detail, image) VALUES(?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $product_name, $price, $detail, $image_location);
$query = mysqli_stmt_execute($stmt);

if ($query) {
    move_uploaded_file($image_temp, $image_location);
    $_SESSION['message'] = "Product Added Successfully";
    header("location: product.php");
}else {
        $_SESSION['message'] = "Product Not Added";
        header("location: product.php");
    }
