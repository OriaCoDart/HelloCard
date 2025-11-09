<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/env.php';

use App\Services\EmailService;

try {
    $emailService = new EmailService();
    $result = $emailService->sendConfirmationEmail(
        'contact@ecographiste.fr',
        'Oriane Test',
        'test-token-123'
    );

    echo $result ? "EMAIL ENVOYÉ !\n" : "Échec\n";
} catch (Exception $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
}
