<?php

/**
 * @file test_brevo.php
 * @brief Test Brevo email sending
 * @author HelloCard Team
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/env.php';

use Brevo\Client\Configuration;
use Brevo\Client\Api\TransactionalEmailsApi;
use Brevo\Client\Model\SendSmtpEmail;
use GuzzleHttp\Client;

try {
    echo "🔧 Configuration Brevo...\n";

    // Get API key from .env
    $apiKey = $_ENV['BREVO_API_KEY'] ?? null;

    if (!$apiKey) {
        throw new Exception('❌ BREVO_API_KEY not found in .env file');
    }

    echo "✅ API Key loaded: " . substr($apiKey, 0, 10) . "...\n\n";

    // Configure Brevo API
    $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', $apiKey);
    $apiInstance = new TransactionalEmailsApi(new Client(), $config);

    echo "📧 Sending test email...\n";

    // Prepare email
    $sendSmtpEmail = new SendSmtpEmail([
        'sender' => [
            'name' => 'HelloCard',
            'email' => 'no-reply@hellocard.ecographiste.fr'
        ],
        'to' => [[
            'email' => 'contact@ecographiste.fr',  // TON EMAIL ICI
            'name' => 'Test User'
        ]],
        'subject' => '🎴 Test Brevo - HelloCard',
        'htmlContent' => '<html><body>
            <h1>✅ Brevo fonctionne parfaitement !</h1>
            <p>Ceci est un email de test envoyé depuis HelloCard via Brevo API.</p>
            <p><strong>Date:</strong> ' . date('d/m/Y H:i:s') . '</p>
        </body></html>',
        'textContent' => 'Test Brevo - HelloCard fonctionne !'
    ]);

    // Send email
    $result = $apiInstance->sendTransacEmail($sendSmtpEmail);

    echo "✅ Email envoyé avec succès !\n";
    echo "📬 Message ID: " . $result->getMessageId() . "\n";
    echo "📧 Vérifie ta boîte mail: contact@ecographiste.fr\n";
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "\n";
    echo "💡 Vérifications:\n";
    echo "   1. La clé API est correcte dans config/.env\n";
    echo "   2. Le domaine est authentifié dans Brevo\n";
    echo "   3. L'adresse email existe: no-reply@hellocard.ecographiste.fr\n";
}
