<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
<?php
// Initialize cURL session
$ch = curl_init();

// Set the URL
curl_setopt($ch, CURLOPT_URL, "https://v2.jokeapi.dev/joke/Any");

// Return the transfer as a string
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
} else {
    echo 'Response: ' . $response;
    $data = json_decode($response, true); // decode JSON to array
}

if (isset($data['type'])){
  if (isset($data['flags'])) {
        echo "<h3>Flags:</h3><ul>";
        foreach ($data['flags'] as $flag => $value) {
            $status = $value ? '✅' : '❌'; // or use ✅ / ❌
            echo "<li><strong>$flag:</strong> $status</li>";
        }
        echo "</ul>";
    }
}
// Close cURL session
curl_close($ch);
?>

</html>