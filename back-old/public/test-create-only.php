<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$_SESSION['user_id'] = 1;

echo "<pre style='background:#000;color:#0f0;padding:20px;'>";
echo "╔════════════════════════════════════════╗\n";
echo "║        TEST CREATE API                 ║\n";
echo "╚════════════════════════════════════════╝\n\n";

require_once __DIR__ . '/../app/Services/Database.php';
require_once __DIR__ . '/../app/Models/Card.php';

$card = new Card();

// Compter avant
$cardsBefore = $card->getByUserId(1);
$countBefore = count($cardsBefore);
echo "📊 Cartes avant création : $countBefore\n\n";

// Données de la nouvelle carte
$newCardData = [
    'id_user' => 1,
    'card_name' => 'Nouvelle Carte TEST ' . date('H:i:s'),
    'font' => 'Roboto',
    'text_color' => '#0066cc',
    'background_color' => '#ffffff',
    'status' => 'draft',
    'price_ht' => 0.00,
    'template_id' => 'modern',
    'id_template' => 2,
    'custom_data' => json_encode([
        'company' => 'Test Company',
        'position' => 'Développeur',
        'email' => 'test@test.fr'
    ])
];

echo "📝 Création d'une nouvelle carte...\n";
echo "Nom : " . $newCardData['card_name'] . "\n\n";

// CREATE
$newCardId = $card->create($newCardData);

if ($newCardId) {
    echo "✅ CREATE réussi !\n";
    echo "Nouvel ID : $newCardId\n\n";

    // Vérification
    $cardsAfter = $card->getByUserId(1);
    $countAfter = count($cardsAfter);

    echo "📊 Cartes après création : $countAfter\n\n";

    if ($countAfter == $countBefore + 1) {
        echo "✅ CONFIRMATION : 1 carte ajoutée\n";
    }

    // Récupérer la carte créée
    $createdCard = $card->getById($newCardId);
    if ($createdCard) {
        echo "\n📋 Détails de la carte créée :\n";
        echo "ID : " . $createdCard['id_card'] . "\n";
        echo "Nom : " . $createdCard['card_name'] . "\n";
        echo "Font : " . $createdCard['font'] . "\n";
        echo "Couleur : " . $createdCard['text_color'] . "\n";
        echo "Statut : " . $createdCard['status'] . "\n";
    }
} else {
    echo "❌ Échec CREATE\n";
}

echo "\n╔════════════════════════════════════════╗\n";
echo "║  ✅ TEST CREATE TERMINÉ                ║\n";
echo "╚════════════════════════════════════════╝\n";
echo "</pre>";
