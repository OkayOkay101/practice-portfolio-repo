<?php
require 'vendor/autoload.php'; // Make sure to install PHPMailer via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';       // Use Gmail SMTP
    $mail->SMTPAuth = true;
    $mail->Username = getenv('SMTP_USER') ?: 'your_email@gmail.com';    // Your Gmail address
    $mail->Password = getenv('SMTP_PASS') ?: 'your_secret_here';       // App password (set via env var)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('tanatep23@gmail.com', 'Your Name');
    $mail->addAddress('robotobot101@gmail.com', 'Recipient Name');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email with PHPMailer';
    $mail->Body    = '<b>This is a test email sent with PHPMailer!</b>';
    $mail->AltBody = 'This is a test email sent with PHPMailer!';

    $mail->send();
    echo 'Email sent successfully!';
} catch (Exception $e) {
    echo "Error: {$mail->ErrorInfo}";
}

?>