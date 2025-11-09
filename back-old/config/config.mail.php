<?php
// ====================================================
// Mail configuration file for HelloCard
// Centralized SMTP settings (used by PHPMailer)
// ====================================================

// SMTP host provided by o2switch (often "localhost")
$mail_host = "hellocard.ecographiste.fr";

// SMTP port (587 for TLS, 465 for SSL)
$mail_port = 465;

// Use TLS (true) or SSL (false)
$mail_smtp_secure = "ssl";

// Authentication
$mail_username = "no-reply@hellocard.ecographiste.fr";
$mail_password = "4EW58mpKA2#By22";

// Default addresses
$mail_from = "no-reply@hellocard.ecographiste.fr";
$mail_from_name = "HelloCard";

$mail_reply_to = "contact@ecographiste.fr"; // where users can reply if needed
