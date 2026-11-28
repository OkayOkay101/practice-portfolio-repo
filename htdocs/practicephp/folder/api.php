<form method="POST">
    Name: <input type="text" name="name" required>
    <button type="submit" name="submit">Add</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $username = $_POST['name'];
    $url = "https://api.github.com/users/$username";

// Initialize cURL
$ch = curl_init($url);

// GitHub API requires a User-Agent header
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'My-GitHub-App'); // Required
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
    curl_close($ch);
    exit;
}

curl_close($ch);

// Decode JSON response
$data = json_decode($response, true);

// Output some details
if (isset($data['message']) && $data['message'] === 'Not Found') {
    echo "User not found.";
    exit;
}
echo "<h2>GitHub User Info</h2>";
echo "Username: " . $data['login'] . "<br>";
echo "Name: " . ($data['name'] ?? "N/A") . "<br>";
echo "Bio: " . ($data['bio'] ?? "N/A") . "<br>";
echo "Public Repos: " . $data['public_repos'] . "<br>";
echo "Followers: " . $data['followers'] . "<br>";
echo "Profile: <a href='" . $data['html_url'] . "'>" . $data['html_url'] . "</a>";
} 
?>