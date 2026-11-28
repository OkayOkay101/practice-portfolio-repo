<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Yes/No</p>
    <form method="POST">
    Cookie: <input type="text" name="yesno" required>
    <button type="submit" name="runapi">Add</button>
    </form>
</body>
<?php


if (isset($_POST['runapi'])) {
    runApi();
}

function runApi(){
$yesno =  $_POST['yesno'];

$ch = curl_init();

// Set the URL
curl_setopt($ch, CURLOPT_URL, "https://yesno.wtf/api?force=$yesno");

// Return the transfer as a string
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
} else {
    echo "Response: " . $response . "<br><br>";
    $data = json_decode($response, true);// decode JSON to array
}


        foreach ($data as $key => $value) {
            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            }

            if ($key === 'image') {
                echo "<br><strong>$key:</strong><br><img src='$value' alt='API image' style='max-width:300px;'><br>";
            } else {
                echo "<strong>$key</strong>: $value<br>";
            }
        }
    


// Close cURL session
curl_close($ch);
}

?>

</html>