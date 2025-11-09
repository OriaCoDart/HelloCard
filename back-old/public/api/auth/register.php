<?php

/**
 * @file register.php
 * @brief User registration endpoint
 * @details Handles new user account creation with validation and security
 * @author HelloCard Team
 * @version 1.0
 */

require_once '../../app/Services/Database.php';

// CORS headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate required fields
    if (empty($input['email']) || empty($input['password']) || empty($input['first_name']) || empty($input['last_name'])) {
        throw new Exception('All fields are required');
    }

    // Validate email format
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    // Validate password strength (min 8 chars)
    if (strlen($input['password']) < 8) {
        throw new Exception('Password must be at least 8 characters');
    }

    // Check GDPR consent
    if (empty($input['gdpr_consent'])) {
        throw new Exception('GDPR consent required');
    }

    $pdo = Database::getConnection();

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id_user FROM user_account WHERE email = ?");
    $stmt->execute([$input['email']]);
    if ($stmt->fetch()) {
        throw new Exception('Email already registered');
    }

    // Hash password securely
    $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $pdo->prepare("
        INSERT INTO user_account 
        (first_name, last_name, email, password, gdpr_consent, consent_date, id_role)
        VALUES (?, ?, ?, ?, 1, NOW(), 2)
    ");

    $stmt->execute([
        $input['first_name'],
        $input['last_name'],
        $input['email'],
        $hashedPassword
    ]);

    $userId = $pdo->lastInsertId();

    // Return success with user data (no password)
    echo json_encode([
        'success' => true,
        'message' => 'Account created successfully',
        'user' => [
            'id' => $userId,
            'email' => $input['email'],
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name']
        ]
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
