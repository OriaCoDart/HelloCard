<?php

/**
 * @file create.php
 * @brief Create a new business card
 * @author Oriane Barreau
 * @version 1.0
 */

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: https://hellocard.ecographiste.fr');
header('Access-Control-Allow-Methods: POST, OPTIONS');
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

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validation
if (empty($data['card_name'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Le nom de la carte est obligatoire'
    ]);
    exit();
}

require_once __DIR__ . '/../../../app/Services/Database.php';
require_once __DIR__ . '/../../../app/Models/Card.php';

try {
    $card = new Card();

    // Ajouter l'ID utilisateur
    $data['id_user'] = $_SESSION['user_id'];

    // Valeurs par défaut si non fournies
    $data['font'] = $data['font'] ?? 'Arial';
    $data['text_color'] = $data['text_color'] ?? '#000000';
    $data['background_color'] = $data['background_color'] ?? '#FFFFFF';
    $data['status'] = $data['status'] ?? 'draft';
    $data['price_ht'] = $data['price_ht'] ?? 0.00;
    $data['template_id'] = $data['template_id'] ?? 'classic';
    $data['id_template'] = $data['id_template'] ?? 1;

    // Créer la carte
    $newCardId = $card->create($data);

    if ($newCardId) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Carte créée avec succès',
            'card_id' => $newCardId
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Échec de la création'
        ]);
    }
} catch (Exception $e) {
    error_log("API create.php error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur'
    ]);
}
