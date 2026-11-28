<?php
require_once 'vendor/autoload.php'; // Make sure Composer's autoloader is included

use Twilio\Rest\Client;

// Your Twilio credentials
$sid    = 'YOUR_TWILIO_ACCOUNT_SID';
$token  = 'your_secret_here';
$twilio = new Client($sid, $token);

$message = $twilio->messages->create(
    '+66963068134', // Destination phone number (in E.164 format)
    [
        'from' => '+10987654321', // Your Twilio number
        'body' => 'Hello from Twilio and PHP!'
    ]
);

echo "Message SID: " . $message->sid;
