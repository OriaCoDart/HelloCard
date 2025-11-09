<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(60);

session_start();
$_SESSION['user_id'] = 1;

echo "<pre style='background:#000;color:#0f0;padding:20px;'>";
echo "╔════════════════════════════════════════╗\n";
echo "║        TEST DELETE API                 ║\n";
echo "╚════════════════════════════════════════╝\n\n";

require_once __DIR__ . '/../app/Services/Database.php';
require_once __DIR__ . '/../app/Models/Card.php';

$card = new Card();

// Compter avant
$cardsBefore = $card->getByUserId(1);
$countBefore = count($cardsBefore);
echo "📊 Cartes avant suppression : $countBefore\n\n";

if (empty($cardsBefore)) {
    echo "❌ Aucune carte à supprimer\n";
    exit;
}

// Prendre la dernière carte (pour ne pas supprimer la première)
$testCardId = $cardsBefore[count($cardsBefore) - 1]['id_card'];
$testCardName = $cardsBefore[count($cardsBefore) - 1]['card_name'];

echo "🗑️  Carte à supprimer : ID $testCardId\n";
echo "Nom : $testCardName\n\n";

// DELETE
echo "Suppression en cours...\n";
$success = $card->delete($testCardId);

if ($success) {
    echo "✅ DELETE réussi !\n\n";

    // Vérification
    $cardsAfter = $card->getByUserId(1);
    $countAfter = count($cardsAfter);

    echo "📊 Cartes après suppression : $countAfter\n\n";

    if ($countAfter == $countBefore - 1) {
        echo "✅ CONFIRMATION : 1 carte supprimée\n";
    } else {
        echo "⚠️ Incohérence dans le comptage\n";
    }

    // Vérifier que la carte n'existe plus
    $deleted = $card->getById($testCardId);
    if (!$deleted) {
        echo "✅ CONFIRMATION : Carte introuvable (bien supprimée)\n";
    }
} else {
    echo "❌ Échec DELETE\n";
}

echo "\n╔════════════════════════════════════════╗\n";
echo "║  ✅ TEST DELETE TERMINÉ                ║\n";
echo "╚════════════════════════════════════════╝\n";
echo "</pre>";
