<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Simple CRUD</title></head>
<body>

<h2>Add User</h2>
<form method="POST">
    Name: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    <button type="submit" name="submit">Add</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>

<h2>User List</h2>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
<?php
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()) {
    $uid = (int)$row['id'];
    $uname = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
    $uemail = htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8');
    echo "<tr>
        <td>{$uid}</td>
        <td>{$uname}</td>
        <td>{$uemail}</td>
        <td>
            <a href='edit.php?id={$uid}'>Edit</a> | 
            <a href='delete.php?id={$uid}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
