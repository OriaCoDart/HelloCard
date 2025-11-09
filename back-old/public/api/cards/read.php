<?php

/**
 * @file read.php
 * @brief Get all cards for logged user
 * @author Oriane Barreau
 * @version 1.0
 */

// Headers CORS et JSON
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: https://hellocard.ecographiste.fr');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Start session
session_start();

// Check if user is authenticated
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Non authentifié. Veuillez vous connecter.'
    ]);
    exit();
}

// Load dependencies
require_once __DIR__ . '/../../../app/Services/Database.php';
require_once __DIR__ . '/../../../app/Models/Card.php';

try {
    // Get user's cards
    $card = new Card();
    $cards = $card->getByUserId($_SESSION['user_id']);

    // Return success response
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'count' => count($cards),
        'cards' => $cards
    ]);
} catch (Exception $e) {
    // Log error
    error_log("API read.php error: " . $e->getMessage());

    // Return error response
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des cartes'
    ]);
}
