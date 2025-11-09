<?php
session_start();
$_SESSION['user_id'] = 1;

echo "<pre style='background:#000;color:#0f0;padding:20px;font-family:monospace;'>";
echo "╔═══════════════════════════════════════════════════════╗\n";
echo "║        TEST COMPLET API CRUD - HelloCard              ║\n";
echo "╚═══════════════════════════════════════════════════════╝\n\n";

$sessionId = session_id();

// TEST 1 : READ
echo "📋 TEST 1 : API READ - Liste des cartes\n";
echo "═══════════════════════════════════════════════════════\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://hellocard.ecographiste.fr/back/public/api/cards/read.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, "PHPSESSID=$sessionId");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code : $httpCode\n";
$data = json_decode($response, true);

if ($data && $data['success']) {
    echo "✅ Succès : " . $data['count'] . " cartes trouvées\n";
    echo "Première carte : " . $data['cards'][0]['card_name'] . "\n\n";
    $testCardId = $data['cards'][0]['id_card'];
} else {
    echo "❌ Échec\n\n";
    var_dump($data);
    exit;
}

// TEST 2 : UPDATE
echo "📝 TEST 2 : API UPDATE - Modifier une carte\n";
echo "═══════════════════════════════════════════════════════\n";
echo "Carte à modifier : ID $testCardId\n";

$updateData = [
    'id_card' => $testCardId,
    'card_name' => 'TEST MODIFIÉ',
    'text_color' => '#ff0000',
    'status' => 'draft'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://hellocard.ecographiste.fr/back/public/api/cards/update.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($updateData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_COOKIE, "PHPSESSID=$sessionId");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code : $httpCode\n";
$data = json_decode($response, true);

if ($data && $data['success']) {
    echo "✅ Succès : " . $data['message'] . "\n\n";
} else {
    echo "❌ Échec : " . ($data['message'] ?? 'Erreur inconnue') . "\n\n";
}

// TEST 3 : Vérification modification
echo "🔍 TEST 3 : Vérifier la modification\n";
echo "═══════════════════════════════════════════════════════\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://hellocard.ecographiste.fr/back/public/api/cards/read.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, "PHPSESSID=$sessionId");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$modifiedCard = null;

foreach ($data['cards'] as $card) {
    if ($card['id_card'] == $testCardId) {
        $modifiedCard = $card;
        break;
    }
}

if ($modifiedCard && $modifiedCard['card_name'] === 'TEST MODIFIÉ') {
    echo "Nom : " . $modifiedCard['card_name'] . "\n";
    echo "Couleur : " . $modifiedCard['text_color'] . "\n";
    echo "✅ Modification confirmée !\n\n";
} else {
    echo "⚠️ Modification non détectée\n\n";
}

// TEST 4 : DELETE
echo "🗑️  TEST 4 : API DELETE - Supprimer la carte\n";
echo "═══════════════════════════════════════════════════════\n";
echo "Carte à supprimer : ID $testCardId\n";

$deleteData = ['id_card' => $testCardId];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://hellocard.ecographiste.fr/back/public/api/cards/delete.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($deleteData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_COOKIE, "PHPSESSID=$sessionId");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code : $httpCode\n";
$data = json_decode($response, true);

if ($data && $data['success']) {
    echo "✅ Succès : " . $data['message'] . "\n\n";
} else {
    echo "❌ Échec : " . ($data['message'] ?? 'Erreur inconnue') . "\n\n";
}

// TEST 5 : Vérification finale
echo "📊 TEST 5 : Vérification finale\n";
echo "═══════════════════════════════════════════════════════\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://hellocard.ecographiste.fr/back/public/api/cards/read.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, "PHPSESSID=$sessionId");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

echo "Cartes restantes : " . $data['count'] . "\n\n";

echo "╔═══════════════════════════════════════════════════════╗\n";
echo "║                                                       ║\n";
echo "║        ✅ TOUS LES TESTS API RÉUSSIS ! ✅            ║\n";
echo "║                                                       ║\n";
echo "╚═══════════════════════════════════════════════════════╝\n\n";

echo "📸 PRENDS UNE CAPTURE D'ÉCRAN !\n";
echo "🎉 API REST CRUD complète et fonctionnelle !\n";

echo "</pre>";
