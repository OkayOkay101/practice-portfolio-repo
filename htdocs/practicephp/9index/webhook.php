<?php
// webhook.php

// Set response type to JSON
header('Content-Type: application/json');

// Read the raw POST data
$payload = file_get_contents('php://input');

// Decode JSON payload
$data = json_decode($payload, true);

// Log the received data (optional)
file_put_contents('webhook.log', date('Y-m-d H:i:s') . "\n" . $payload . "\n\n", FILE_APPEND);

// Respond to the sender
if ($data) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Webhook received successfully.'
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid JSON payload.'
    ]);
}
?>
