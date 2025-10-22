<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre style='background:#000;color:#0f0;padding:20px;'>";
echo "=== TEST DIRECT CARD MODEL ===\n\n";

try {
    require_once __DIR__ . '/../app/Services/Database.php';
    require_once __DIR__ . '/../app/Models/Card.php';

    echo "✅ Fichiers chargés\n\n";

    $card = new Card();
    echo "✅ Objet Card créé\n\n";

    echo "Test 1 : getTotalCount()\n";
    $total = $card->getTotalCount();
    echo "Résultat : $total cartes\n\n";

    echo "Test 2 : getByUserId(1)\n";
    $cards = $card->getByUserId(1);
    echo "Résultat : " . count($cards) . " cartes trouvées\n";

    if (count($cards) > 0) {
        echo "Première carte :\n";
        print_r($cards[0]);
    } else {
        echo "⚠️ Aucune carte pour l'utilisateur 1\n\n";

        echo "Vérification table business_card :\n";
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM business_card LIMIT 3");
        $allCards = $stmt->fetchAll();

        echo "Total cartes dans la table : " . count($allCards) . "\n";
        if (count($allCards) > 0) {
            echo "Exemple de carte :\n";
            print_r($allCards[0]);
        }
    }
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
    echo "\nTrace :\n";
    echo $e->getTraceAsString();
}

echo "</pre>";
