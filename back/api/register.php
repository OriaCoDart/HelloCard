<?php

/**
 * @file register.php
 * @brief User registration endpoint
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
$data = json_decode(file_get_contents('php://input'), true);

// Validate
if (!isset($data['email']) || !isset($data['password']) || !isset($data['username'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Champs requis manquants']);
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

// Use username as first_name for simplicity
$firstName = $data['username'];
$lastName = isset($data['last_name']) ? $data['last_name'] : '';

try {
    // Connect to database
    $pdo = new PDO(
        "mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'] . ";charset=utf8mb4",
        $_ENV['DB_USER'],
        $_ENV['DB_PASS'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Insert user (gdpr_consent automatically set to 1)
    $stmt = $pdo->prepare("
        INSERT INTO user_account (email, password, first_name, last_name, id_role, gdpr_consent, consent_date, created_at) 
        VALUES (?, ?, ?, ?, 2, 1, NOW(), NOW())
    ");

    $stmt->execute([$data['email'], $hashedPassword, $firstName, $lastName]);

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
