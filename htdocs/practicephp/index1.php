<?php require_once __DIR__ . '/../../_security/guard.php'; guard_session(); if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { guard_require_admin(); guard_require_post(); } ?>
<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API</title>
    <h2>Collect data from api and put in database</h2>
    <p></p>
</head>
<body>
    
    <form method="POST">
        <?= guard_csrf_field() ?>
    <button type="submit" name="doit">DO IT</button>
    </form>
</body>
</html>


<?php 
// Initialize cURL session
$ch = curl_init();

// Set the URL
curl_setopt($ch, CURLOPT_URL, "https://zenquotes.io/api/random");

// Return the transfer as a string
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
} else {
    //echo "Response: " . $response;
    $data = json_decode($response, true); // decode JSON to array
}
        foreach ($data['0'] as $flag => $value) {
            if ($flag == "q") {
            $data1 = $value;
            echo "<li></strong> $value</li>";
            
        } elseif ($flag == "a"){
            $data2 = $value;
        }
    }


// Close cURL session
curl_close($ch);

if (isset($_POST['doit'])) {
    $stmt = $conn->prepare("INSERT INTO Quotes (Quote, Author) VALUES (?, ?)");
    $stmt->bind_param("ss", $data1, $data2);

    // Execute the prepared statement
    if ($stmt->execute()) {
        echo "New record created successfully. Last inserted ID is: " . $conn->insert_id;
        
        // Optional redirect to prevent resubmission
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
const firebaseConfig = {
  apiKey: "YOUR_FIREBASE_API_KEY",
  authDomain: "clear-scene-465423-g4.firebaseapp.com",
  databaseURL: "https://clear-scene-465423-g4-default-rtdb.firebaseio.com",
  projectId: "clear-scene-465423-g4",
  storageBucket: "clear-scene-465423-g4.firebasestorage.app",
  messagingSenderId: "398657967564",
  appId: "1:398657967564:web:efed552c82704bc250f969",
};