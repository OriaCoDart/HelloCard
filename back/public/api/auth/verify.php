<?php

/**
 * @file verify.php
 * @brief Token verification endpoint
 * @details Validates JWT token and returns user data
 * @author HelloCard Team
 * @version 1.0
 */

header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

try {
    // Get token from Authorization header
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';

    if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        throw new Exception('No token provided');
    }

    $token = $matches[1];

    // Decode token
    $decoded = json_decode(base64_decode($token), true);

    if (!$decoded) {
        throw new Exception('Invalid token');
    }

    // Check expiration
    if ($decoded['exp'] < time()) {
        throw new Exception('Token expired');
    }

    // Return user data
    echo json_encode([
        'success' => true,
        'user' => [
            'id' => $decoded['user_id'],
            'email' => $decoded['email'],
            'role' => $decoded['role']
        ]
    ]);
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
