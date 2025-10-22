<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(60);

session_start();
$_SESSION['user_id'] = 1;

echo "<pre style='background:#000;color:#0f0;padding:20px;'>";
echo "╔════════════════════════════════════════╗\n";
echo "║        TEST UPDATE API                 ║\n";
echo "╚════════════════════════════════════════╝\n\n";

require_once __DIR__ . '/../app/Services/Database.php';
require_once __DIR__ . '/../app/Models/Card.php';

$card = new Card();

// Récupérer la première carte
$cards = $card->getByUserId(1);
if (empty($cards)) {
    echo "❌ Aucune carte\n";
    exit;
}

$testCardId = $cards[0]['id_card'];
echo "📝 Carte à modifier : ID $testCardId\n";
echo "Nom actuel : " . $cards[0]['card_name'] . "\n";
echo "Couleur actuelle : " . $cards[0]['text_color'] . "\n\n";

// UPDATE
echo "Modification en cours...\n";
$newName = 'MODIFIÉ ' . date('H:i:s');
$success = $card->update($testCardId, [
    'card_name' => $newName,
    'text_color' => '#ff0000',
    'status' => 'draft'
]);

if ($success) {
    echo "✅ UPDATE réussi !\n\n";

    // Vérification
    $updated = $card->getById($testCardId);
    echo "Nouveau nom : " . $updated['card_name'] . "\n";
    echo "Nouvelle couleur : " . $updated['text_color'] . "\n";
    echo "Nouveau statut : " . $updated['status'] . "\n\n";

    if ($updated['card_name'] === $newName) {
        echo "✅ CONFIRMATION : Modification bien enregistrée en BDD\n";
    }
} else {
    echo "❌ Échec UPDATE\n";
}

echo "\n╔════════════════════════════════════════╗\n";
echo "║  ✅ TEST UPDATE TERMINÉ                ║\n";
echo "╚════════════════════════════════════════╝\n";
echo "</pre>";
