<?php
require __DIR__ . "/vendor/autoload.php";   // PHPMailer autoload
require __DIR__ . "/config.mail.php";      // Load centralized mail config

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = $mail_host;
    $mail->SMTPAuth   = true;
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = 'html';
    $mail->Username   = $mail_username;
    $mail->Password   = $mail_password;
    $mail->SMTPSecure = $mail_smtp_secure;
    $mail->Port       = $mail_port;

    // Recipients
    $mail->setFrom($mail_from, $mail_from_name);
    $mail->addReplyTo($mail_reply_to, "Support HelloCard");
    $mail->addAddress("contact@ecographiste.fr"); // pour les tests

    // Content
    $mail->isHTML(true);
    $mail->Subject = "Test email depuis HelloCard";
    $mail->Body    = "<p>Ceci est un test depuis <b>HelloCard</b>. Tout fonctionne.</p>";

    $mail->send();
    echo "✅ Email envoyé avec succès !";
} catch (Exception $e) {
    echo "❌ Email non envoyé. Erreur : {$mail->ErrorInfo}";
}
