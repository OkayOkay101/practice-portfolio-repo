<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Tell PHPMailer to use SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp-relay.brevo.com';   // Brevo SMTP relay
    $mail->SMTPAuth   = true;
    $mail->Username = getenv('BREVO_SMTP_USER') ?: 'your_brevo_user@smtp-brevo.com';   // Your Brevo SMTP username
    $mail->Password = getenv('BREVO_SMTP_PASS') ?: 'your_secret_here';      // Your Brevo SMTP password (set via env var)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;                         // or 2525 if 587 is blocked

    // Disable verbose debug output in production
    $mail->SMTPDebug   = 0;

    // Set the sender and recipient
    $mail->setFrom('tanatep23@gmail.com', 'Your Name');
    $mail->addAddress('robotobot101@gmail.com', 'Recipient Name');

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Brevo Test via PHPMailer';
    $mail->Body    = '<strong>Hello!</strong> This message was sent through Brevo SMTP relay.';
    $mail->AltBody = 'Hello! This message was sent through Brevo SMTP relay.';

    $mail->send();
    echo 'Message sent via Brevo!';
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
