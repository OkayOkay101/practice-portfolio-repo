<?php
$to = "tanatep23@gmail.com";
$subject = "Test Email from PHP";
$message = "This is a test email sent using PHP.";
$headers = "From: sender@example.com";

if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Failed to send email.";
}
?>
