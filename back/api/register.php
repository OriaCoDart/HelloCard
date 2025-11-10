<?php

/**
 * @file register.php
 * @brief User registration endpoint
 * @author HelloCard Team
 * @version 1.1 - Fixed to accept first_name and last_name
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Load env
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Get JSON input
$raw_input = file_get_contents('php://input');
error_log("RAW INPUT: " . $raw_input);

$data = json_decode($raw_input, true);
error_log("DECODED DATA: " . json_encode($data));
error_log("HAS EMAIL: " . (isset($data['email']) ? 'YES' : 'NO'));
error_log("HAS PASSWORD: " . (isset($data['password']) ? 'YES' : 'NO'));
error_log("HAS FIRST_NAME: " . (isset($data['first_name']) ? 'YES' : 'NO'));

// Validate required fields
if (!isset($data['email']) || !isset($data['password']) || !isset($data['first_name'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Champs requis manquants',
        'debug' => [
            'raw' => substr($raw_input, 0, 100),
            'data' => $data
        ]
    ]);
    exit;
}

// Validate email
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Email invalide']);
    exit;
}

// Hash password
$hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);

// Get user data
$firstName = $data['first_name'];
$lastName = isset($data['last_name']) ? $data['last_name'] : '';
$gdprConsent = isset($data['gdpr_consent']) && $data['gdpr_consent'] ? 1 : 0;

try {
    // Connect to database
    $pdo = new PDO(
        "mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'] . ";charset=utf8mb4",
        $_ENV['DB_USER'],
        $_ENV['DB_PASSWORD'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Insert user
    $stmt = $pdo->prepare("
        INSERT INTO user_account (email, password, first_name, last_name, id_role, gdpr_consent, consent_date, created_at) 
        VALUES (?, ?, ?, ?, 2, ?, NOW(), NOW())
    ");

    $stmt->execute([
        $data['email'],
        $hashedPassword,
        $firstName,
        $lastName,
        $gdprConsent
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Compte créé avec succès',
        'user_id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        http_response_code(409);
        echo json_encode(['success' => false, 'error' => 'Cet email existe déjà']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
    }
}
