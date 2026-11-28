<?php
// verify-token.php

// Start a PHP session to store user data
session_start();

// Include the Composer autoloader
require __DIR__ . '/vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Exception\Auth\InvalidIdToken;

// ✅ The path to your service account key file, located above the web root.
$serviceAccountKeyPath = __DIR__ . '/../credentials/firebase-service-account.json';

try {
    $factory = (new Factory)->withServiceAccount($serviceAccountKeyPath);
    $auth = $factory->createAuth();

    // Get the JSON payload from the POST request
    $jsonPayload = file_get_contents('php://input');
    $data = json_decode($jsonPayload);

    // Check if the idToken is present
    if (!isset($data->idToken)) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'ID Token not provided.']);
        exit();
    }

    $idTokenString = $data->idToken;

    // Verify the ID token
    $verifiedIdToken = $auth->verifyIdToken($idTokenString);

    // Get the user's unique ID (UID) from the verified token
    $uid = $verifiedIdToken->claims()->get('sub');

    // Retrieve user data
    $user = $auth->getUser($uid);

    // --- Authentication Successful ---
    // Store user information in the PHP session.
    $_SESSION['firebase_uid'] = $user->uid;
    $_SESSION['user_email'] = $user->email;
    $_SESSION['user_display_name'] = $user->displayName;

    // Send a success response back to the client
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => 'User verified and session created.',
        'uid' => $user->uid
    ]);

} catch (InvalidIdToken $e) {
    // The token is invalid, expired, or revoked.
    http_response_code(401); // Unauthorized
    echo json_encode(['status' => 'error', 'message' => 'Invalid ID Token: ' . $e->getMessage()]);
} catch (\Throwable $e) {
    // Catch any other errors, including if the key file is not found.
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'An unexpected error occurred: ' . $e->getMessage()]);
}