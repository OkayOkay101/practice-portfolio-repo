
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['fileToUpload'])) {
  echo "No file uploaded.";
  exit;
}

if ($_FILES['fileToUpload']['error'] !== UPLOAD_ERR_OK) {
  echo "Upload error.";
  exit;
}

$target_dir = "uploads/";
if (!is_dir($target_dir)) {
  mkdir($target_dir, 0755, true);
}

$original_name = basename($_FILES["fileToUpload"]["name"]);
$imageFileType = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
$uploadOk = 1;

// Check if image file is an actual image
$check = @getimagesize($_FILES["fileToUpload"]["tmp_name"]);
if ($check !== false) {
  echo "File is an image - " . htmlspecialchars($check["mime"], ENT_QUOTES, 'UTF-8') . ".";
} else {
  echo "File is not an image.";
  $uploadOk = 0;
}

// Check file size (2MB max)
if ($_FILES["fileToUpload"]["size"] > 2000000) {
  echo "Sorry, your file is too large.";
  $uploadOk = 0;
}

// Allow certain file formats
if (!in_array($imageFileType, $allowed_ext, true)) {
  echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
  $uploadOk = 0;
}

// Generate safe randomized filename to prevent overwrite/path traversal
$safe_filename = uniqid('img_', true) . '.' . $imageFileType;
$target_file = $target_dir . $safe_filename;

if ($uploadOk == 0) {
  echo "Sorry, your file was not uploaded.";
} else {
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    echo "The file " . htmlspecialchars($original_name, ENT_QUOTES, 'UTF-8') . " has been uploaded.";
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
}
?>
