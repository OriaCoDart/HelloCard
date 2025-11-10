<?php

/**
 * @file test-email.php
 * @brief Manual test script for EmailService with Brevo SMTP
 * @author Oriane Barreau
 * 
 * @details
 * This script manually tests the EmailService configuration with Brevo.
 * It verifies SMTP credentials, connection, and actual email delivery.
 * 
 * Unlike PHPUnit automated tests, this is a one-time validation script
 * used during development and deployment to ensure email functionality.
 * 
 * Usage: php tests/test-email.php
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Services/EmailService.php';

// Load environment variables from .env
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

echo "╔════════════════════════════════════════════╗\n";
echo "║  🧪 TEST EMAILSERVICE AVEC BREVO SMTP     ║\n";
echo "╚════════════════════════════════════════════╝\n\n";

try {
    // Initialize EmailService
    echo "📦 Initialisation EmailService...\n";
    $emailService = new EmailService();
    echo "   ✅ Service initialisé avec succès\n\n";

    // Display configuration (without sensitive data)
    echo "🔧 Configuration SMTP détectée :\n";
    echo "   • Host : " . ($_ENV['BREVO_SMTP_HOST'] ?? 'NON CONFIGURÉ') . "\n";
    echo "   • Port : " . ($_ENV['BREVO_SMTP_PORT'] ?? 'NON CONFIGURÉ') . "\n";
    echo "   • User : " . (isset($_ENV['BREVO_SMTP_USER']) ? '✅ Configuré' : '❌ Manquant') . "\n";
    echo "   • Pass : " . (isset($_ENV['BREVO_SMTP_PASS']) ? '✅ Configuré' : '❌ Manquant') . "\n\n";

    // Prompt for test email
    echo "📧 Adresse email de test : ";
    $testEmail = trim(fgets(STDIN));

    if (empty($testEmail) || !filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Adresse email invalide");
    }

    echo "\n📨 Envoi email de bienvenue à : $testEmail\n";
    echo "   Patientez...\n\n";

    // Send test welcome email
    $result = $emailService->sendWelcomeEmail(
        $testEmail,
        'Test Certification DWWM',
        []
    );

    if ($result) {
        echo "╔════════════════════════════════════════════╗\n";
        echo "║           ✅ EMAIL ENVOYÉ !                ║\n";
        echo "╚════════════════════════════════════════════╝\n\n";
        echo "👉 Vérifiez votre boîte mail :\n";
        echo "   • Inbox (boîte de réception)\n";
        echo "   • Spam / Courrier indésirable\n";
        echo "   • Promotions (Gmail)\n\n";
        echo "📧 Expéditeur : no-reply@hellocard.ecographiste.fr\n";
        echo "📬 Sujet : Bienvenue sur HelloCard !\n\n";
    } else {
        echo "╔════════════════════════════════════════════╗\n";
        echo "║         ❌ ÉCHEC D'ENVOI                   ║\n";
        echo "╚════════════════════════════════════════════╝\n\n";
        echo "⚠️  Vérifiez :\n";
        echo "   • Configuration .env (credentials Brevo)\n";
        echo "   • Connexion internet\n";
        echo "   • Logs PHP (error_log)\n\n";
    }
} catch (Exception $e) {
    echo "╔════════════════════════════════════════════╗\n";
    echo "║             ❌ ERREUR                      ║\n";
    echo "╚════════════════════════════════════════════╝\n\n";
    echo "Message : " . $e->getMessage() . "\n\n";
    echo "Vérifiez la configuration dans .env\n";
}

echo "════════════════════════════════════════════════\n";
echo "Test terminé.\n";
