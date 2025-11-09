<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config.mail.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = $mail_host;
    $mail->SMTPAuth   = true;
    $mail->Username   = $mail_username;
    $mail->Password   = $mail_password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL/TLS
    $mail->Port       = $mail_port;

    // Recipients
    $mail->setFrom($mail_from, $mail_from_name);
    $mail->addAddress("contact@ecographiste.fr"); // pour les tests

    // Content
    $mail->isHTML(true);
    $mail->Subject = "✅ Test HelloCard SMTP";
    $mail->Body    = "Ceci est un <b>test</b> de l’email SMTP configuré via o2switch.";

    $mail->send();
    echo "✅ Email envoyé avec succès !";
} catch (Exception $e) {
    echo "❌ Email non envoyé. Erreur : {$mail->ErrorInfo}";
}
