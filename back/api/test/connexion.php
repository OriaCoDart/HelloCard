<?php
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Utiliser votre configuration de base existante
require_once __DIR__ . '/../../app/Services/Database.php';

try {
    $pdo = Database::getConnection();

    // Test des nouvelles colonnes
    $stmt = $pdo->query("SELECT template_id, custom_data FROM business_card LIMIT 1");
    $test = $stmt->fetch();

    echo json_encode([
        'success' => true,
        'message' => 'API HelloCard fonctionne parfaitement',
        'timestamp' => date('Y-m-d H:i:s'),
        'database' => 'Connected to baor1819_hellocard',
        'new_columns' => 'template_id et custom_data détectées'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur connexion: ' . $e->getMessage()
    ]);
}
