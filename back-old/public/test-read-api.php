<?php
session_start();

// Simuler un utilisateur connecté
$_SESSION['user_id'] = 1;

echo "<pre style='background:#000;color:#0f0;padding:20px;'>";
echo "=== TEST API READ ===\n\n";

echo "Session user_id : " . ($_SESSION['user_id'] ?? 'NON DÉFINI') . "\n\n";

// Inclure directement le code (bypass HTTP)
$_SERVER['REQUEST_METHOD'] = 'GET';

// Capturer la sortie
ob_start();

try {
    include __DIR__ . '/api/cards/read.php';
    $output = ob_get_clean();

    echo "Réponse brute :\n";
    echo $output . "\n\n";

    $data = json_decode($output, true);

    if ($data) {
        echo "Réponse décodée :\n";
        print_r($data);
    } else {
        echo "❌ Impossible de décoder le JSON\n";
        echo "Erreur : " . json_last_error_msg() . "\n";
    }
} catch (Exception $e) {
    ob_end_clean();
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
}

echo "</pre>";
