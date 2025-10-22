<?php
session_start();
$_SESSION['user_id'] = 1;

echo "<pre style='background:#000;color:#0f0;padding:20px;'>";
echo "=== TEST UPDATE SIMPLE ===\n\n";

// Récupérer l'ID de la première carte
require_once __DIR__ . '/../app/Services/Database.php';
require_once __DIR__ . '/../app/Models/Card.php';

$card = new Card();
$cards = $card->getByUserId(1);

if (empty($cards)) {
    echo "❌ Aucune carte trouvée\n";
    exit;
}

$testCardId = $cards[0]['id_card'];
echo "Carte à modifier : ID $testCardId\n";
echo "Nom actuel : " . $cards[0]['card_name'] . "\n\n";

// Tester UPDATE
echo "Modification en cours...\n";

$success = $card->update($testCardId, [
    'card_name' => 'TEST MODIFIÉ ' . date('H:i:s'),
    'text_color' => '#ff0000'
]);

if ($success) {
    echo "✅ Modification réussie !\n\n";

    // Vérifier
    $updated = $card->getById($testCardId);
    echo "Nouveau nom : " . $updated['card_name'] . "\n";
    echo "Nouvelle couleur : " . $updated['text_color'] . "\n";
} else {
    echo "❌ Échec de la modification\n";
}

echo "</pre>";
