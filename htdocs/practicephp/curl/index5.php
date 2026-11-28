<?php
// URL of the image
$url = 'https://picsum.photos/600/400';

// Local file path to save the downloaded image
$savePath = 'placeholder.png';

// Open file handle for writing
$fp = fopen($savePath, 'w+');

// Check if the file was opened successfully
if (!$fp) {
    die("Failed to open file for writing.");
}

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_FILE, $fp);                // Write output to file
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);     // Follow redirects
curl_setopt($ch, CURLOPT_TIMEOUT, 30);              // Timeout after 30 seconds

// Execute cURL request
curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Download error: ' . curl_error($ch);
} else {
    echo 'Image downloaded successfully as placeholder.png!';
}

// Close resources
curl_close($ch);
fclose($fp);
?>
