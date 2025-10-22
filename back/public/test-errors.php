<?php
// Afficher TOUTES les erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre style='background:#000;color:#0f0;padding:20px;'>";
echo "=== TEST AVEC ERREURS ACTIVÉES ===\n\n";

echo "1. Fichier Database.php existe ? ";
if (file_exists(__DIR__ . '/../app/Services/Database.php')) {
    echo "✅ OUI\n";
} else {
    echo "❌ NON\n";
    exit;
}

echo "2. Inclusion Database.php...\n";
require_once __DIR__ . '/../app/Services/Database.php';
echo "   ✅ OK\n";

echo "3. Fichier Card.php existe ? ";
if (file_exists(__DIR__ . '/../app/Models/Card.php')) {
    echo "✅ OUI\n";
} else {
    echo "❌ NON\n";
    exit;
}

echo "4. Inclusion Card.php...\n";
require_once __DIR__ . '/../app/Models/Card.php';
echo "   ✅ OK\n";

echo "5. Connexion BDD...\n";
try {
    $db = Database::getConnection();
    echo "   ✅ Connexion réussie\n";
} catch (Exception $e) {
    echo "   ❌ ERREUR : " . $e->getMessage() . "\n";
    exit;
}

echo "6. Création objet Card...\n";
try {
    $card = new Card();
    echo "   ✅ Objet créé\n";
} catch (Exception $e) {
    echo "   ❌ ERREUR : " . $e->getMessage() . "\n";
    exit;
}

echo "7. Test getByUserId(1)...\n";
try {
    $cards = $card->getByUserId(1);
    echo "   ✅ " . count($cards) . " cartes récupérées\n";
} catch (Exception $e) {
    echo "   ❌ ERREUR : " . $e->getMessage() . "\n";
    exit;
}

echo "\n✅ TOUT FONCTIONNE !\n";
echo "</pre>";
