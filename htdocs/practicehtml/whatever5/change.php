<?php
$sql = "UPDATE users SET email='new@example.com' WHERE name='Alice'";
if ($conn->query($sql) === TRUE) {
    echo "✅ Record updated";
} else {
    echo "❌ Error updating record: " . $conn->error;
}
?>
