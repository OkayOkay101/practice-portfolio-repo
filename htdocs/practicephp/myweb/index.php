<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_session(); if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { guard_require_admin(); guard_require_post(); } ?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Simple CRUD</title></head>
<body>
  <h1>Embedded Website Example</h1>
  <iframe
    src="https://streaming.udoncity.go.th/"
    width="1000"
    height="600"
    style="border:1px solid #000;"
    title="Embedded Site"
  ></iframe>
<h2>Add User</h2>
<form method="POST">
    <?= guard_csrf_field() ?>
    Name: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    Password: <input type="text" name="password" value="defaultpass" required>
    <button type="submit" name="submit">Add</button>
</form>
    <div id="clock"></div>

<form method="POST">
    <?= guard_csrf_field() ?>
        <button type="submit" name="adddata">Add Some Data</button>
</form>

<?php
// Assuming $conn is already defined (your DB connection)

if (isset($_POST['adddata'])) {
    // Assign values before using them
    $name = "hasheduser";
    $email = "hasheduser@email.com";
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and bind the statement
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);

    // Execute the prepared statement
    if ($stmt->execute()) {
        echo "New record created successfully. Last inserted ID is: " . $conn->insert_id;
        
        // Optional redirect to prevent resubmission
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
}
?>

<?php
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed_password = password_hash('defaultpass', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    if ($stmt->execute()) {
        echo "New user added successfully.";
        $stmt->close();
    } else {
        echo "Error: " . $stmt->error;
    }
    
}
?>

<h2>User List</h2>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th><th>Action</th></tr>
<?php
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()) {
    $uid = (int)$row['id'];
    $uname = htmlspecialchars((string)$row['name'], ENT_QUOTES, 'UTF-8');
    $uemail = htmlspecialchars((string)$row['email'], ENT_QUOTES, 'UTF-8');
    // Never print password hashes on a public page.
    echo "<tr>
        <td>{$uid}</td>
        <td>{$uname}</td>
        <td>{$uemail}</td>
        <td>••••••</td>
        <td>
            <a href='edit.php?id={$uid}'>Edit</a> |
            <form method='post' action='delete.php' style='display:inline' onsubmit='return confirm(\"Are you sure?\")'>" . guard_csrf_field() . "<input type='hidden' name='id' value='" . (int)$row['id'] . "'><button type='submit'>Delete</button></form>
        </td>
    </tr>";
}
?>
</table>
<?php
// 1. Get the visitor's IP address
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

$ip = getUserIP();

// 2. Use ip-api.com to get geolocation
$geoData = @file_get_contents("http://ip-api.com/json/{$ip}");

if ($geoData !== false) {
    $geo = json_decode($geoData);

    if ($geo->status === "success") {
        echo "<h2>Geolocation Info</h2>";
        echo "IP Address: " . htmlspecialchars($geo->query) . "<br>";
        echo "Country: " . htmlspecialchars($geo->country) . "<br>";
        echo "Region: " . htmlspecialchars($geo->regionName) . "<br>";
        echo "City: " . htmlspecialchars($geo->city) . "<br>";
        echo "ZIP: " . htmlspecialchars($geo->zip) . "<br>";
        echo "Latitude: " . htmlspecialchars($geo->lat) . "<br>";
        echo "Longitude: " . htmlspecialchars($geo->lon) . "<br>";
        echo "ISP: " . htmlspecialchars($geo->isp) . "<br>";
    } else {
        echo "Failed to retrieve geolocation: " . htmlspecialchars($geo->message);
    }
} else {
    echo "Could not connect to geolocation service.";
}
?>
<script>
    function updateClock() {
    const now = new Date();
    const time = now.toLocaleTimeString();
    document.getElementById('clock').textContent = "Current time: " + time;
}
setInterval(updateClock, 1000);
updateClock(); // run immediately
</script>
<a href="send_email.php">Send Email</a>
<a href="test.php">Test</a>
<a href="login.php">Login</a>
<a href="api.php">Use API</a>
</body>
</html>
<?php $conn->close(); ?>