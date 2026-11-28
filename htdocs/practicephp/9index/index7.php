<?php
// Get form data
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

if (!$email || !$message) {
    die('Missing email or message.');
}

$url = 'https://httpbin.org/post';

$data = [
    'email' => $email,
    'message' => $message
];

// Convert array to JSON
$jsonData = json_encode($data);

// Send POST with cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData)
]);
$response = curl_exec($ch);
curl_close($ch);

// Decode JSON response
$decoded = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Response Viewer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 1em;
            background: #f8f8f8;
        }
        pre {
            background: #fff;
            padding: 1em;
            border: 1px solid #ccc;
            overflow: auto;
        }
        h2 {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <h2>✅ POST Request Sent to: <code><?php echo htmlspecialchars($url); ?></code></h2>

    <h3>🔼 Sent Data</h3>
    <pre><?php echo htmlspecialchars(json_encode($data, JSON_PRETTY_PRINT)); ?></pre>

    <h3>🔽 Response (Parsed)</h3>
    <pre><?php echo htmlspecialchars(json_encode($decoded, JSON_PRETTY_PRINT)); ?></pre>
    

</body>
<?php
if (isset($decoded['json'])) {
    echo '<h3>🔎 Response Breakdown</h3>';
    foreach ($decoded as $key => $value) {
        echo "<strong>" . htmlspecialchars($key) . "</strong>: ";
        echo is_array($value) ? "<pre>" . htmlspecialchars(json_encode($value, JSON_PRETTY_PRINT)) . "</pre>" : htmlspecialchars($value);
        echo "<br>";
    }
}


?>
</html>
