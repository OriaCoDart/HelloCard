<?php

/**
 * @file save.php
 * @brief API endpoint to save business card data
 * @author HelloCard Team
 */

require_once '../../../app/Services/Database.php';

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate
    if (empty($input['name']) || empty($input['email'])) {
        throw new Exception('Name and email required');
    }

    $pdo = Database::getConnection();

    $cardName = $input['name'] . ' - ' . $input['title'];
    $customData = json_encode($input);

    $stmt = $pdo->prepare("
        INSERT INTO business_card 
        (card_name, text_color, background_color, status, id_user, template_id, custom_data)
        VALUES (?, ?, ?, 'draft', 1, 'classic', ?)
    ");

    $stmt->execute([
        $cardName,
        $input['colors']['text'] ?? '#333333',
        $input['colors']['background'] ?? '#ffffff',
        $customData
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Card saved',
        'card_id' => $pdo->lastInsertId()
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
