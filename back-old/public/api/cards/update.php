<?php

/**
 * @file update.php
 * @brief Update existing business card
 * @author Oriane Barreau
 * @version 1.0
 */

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: https://hellocard.ecographiste.fr');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Non authentifié. Veuillez vous connecter.'
    ]);
    exit();
}

// Get PUT data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (empty($data['id_card'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'ID de carte manquant'
    ]);
    exit();
}

require_once __DIR__ . '/../../../app/Services/Database.php';
require_once __DIR__ . '/../../../app/Models/Card.php';

try {
    $card = new Card();

    // Check card exists and belongs to user
    $existingCard = $card->getById($data['id_card']);

    if (!$existingCard) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Carte introuvable'
        ]);
        exit();
    }

    if ($existingCard['id_user'] != $_SESSION['user_id']) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Accès interdit. Cette carte ne vous appartient pas.'
        ]);
        exit();
    }

    // Update card
    $success = $card->update($data['id_card'], $data);

    if ($success) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Carte mise à jour avec succès'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Échec de la mise à jour'
        ]);
    }
} catch (Exception $e) {
    error_log("API update.php error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur'
    ]);
}
