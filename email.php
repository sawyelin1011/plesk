<?php
use PHPMailer\PHPMailer\PHPMailer;
require_once __DIR__ . '/config/config.php';
require 'vendor/autoload.php';
$mail = new PHPMailer;
$mail->isSMTP();
$mail->SMTPDebug = 0;
$mail->Host = SMTP_HOST;
$mail->Port = SMTP_PORT;
$mail->SMTPAuth = true;
$mail->Username = SMTP_USERNAME;
$mail->Password = SMTP_PASSWORD;
$fromEmail = SMTP_FROM_EMAIL !== '' ? SMTP_FROM_EMAIL : SMTP_USERNAME;
$fromName = SMTP_FROM_NAME !== '' ? SMTP_FROM_NAME : 'Admin';
$mail->setFrom($fromEmail, $fromName);
$mail->addReplyTo($fromEmail, $fromName);
$mail->addAddress('azegsm.com', 'azegsm.com');
$mail->Subject = 'Testing PHPMailer';
$mail->msgHTML(file_get_contents('message.html'), __DIR__);
$mail->Body = 'This is a plain text message body';
//$mail->addAttachment('test.txt');
if (!$mail->send()) {
echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
echo 'The email message was sent.';
}
?>
