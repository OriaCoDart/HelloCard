<?php
ob_start(); // Capturer tous les outputs parasites

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../app/Services/Database.php';

try {
    $pdo = Database::getConnection();
    $stmt = $pdo->query("SELECT template_id, custom_data FROM business_card LIMIT 1");

    ob_clean(); // Nettoyer les outputs parasites

    echo json_encode([
        'success' => true,
        'message' => 'API HelloCard fonctionne parfaitement !',
        'timestamp' => date('Y-m-d H:i:s'),
        'database' => 'baor1819_hellocard connectée',
        'columns_test' => 'template_id et custom_data OK'
    ]);
} catch (Exception $e) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
    ]);
}
