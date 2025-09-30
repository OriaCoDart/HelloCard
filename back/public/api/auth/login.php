<?php

/**
 * @file login.php
 * @brief User authentication endpoint
 * @details Validates credentials and generates JWT token
 * @author HelloCard Team
 * @version 1.0
 */

require_once '../../app/Services/Database.php';

// CORS headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input
    if (empty($input['email']) || empty($input['password'])) {
        throw new Exception('Email and password required');
    }

    $pdo = Database::getConnection();

    // Get user by email
    $stmt = $pdo->prepare("
        SELECT id_user, first_name, last_name, email, password, id_role 
        FROM user_account 
        WHERE email = ?
    ");
    $stmt->execute([$input['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists
    if (!$user) {
        throw new Exception('Invalid credentials');
    }

    // Verify password
    if (!password_verify($input['password'], $user['password'])) {
        throw new Exception('Invalid credentials');
    }

    // Generate simple JWT-like token (for MVP)
    // In production, use a proper JWT library
    $token = base64_encode(json_encode([
        'user_id' => $user['id_user'],
        'email' => $user['email'],
        'role' => $user['id_role'],
        'exp' => time() + (7 * 24 * 60 * 60) // 7 days
    ]));

    // Return success with token and user data
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'token' => $token,
        'user' => [
            'id' => $user['id_user'],
            'email' => $user['email'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'role' => $user['id_role']
        ]
    ]);
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
