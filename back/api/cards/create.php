<?php
/**
 * @file create.php
 * @brief API endpoint for creating business cards (authenticated users only)
 * @author HelloCard Team
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://hellocard.ecographiste.fr');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Services/JWTService.php';

// Only POST method allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    // Get database connection
    $db = getDbConnection();
    
    // Get JWT token from Authorization header
    $headers = getallheaders();
    $token = null;
    
    if (isset($headers['Authorization'])) {
        $authHeader = $headers['Authorization'];
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = $matches[1];
        }
    }
    
    // Verify token
    if (!$token) {
        http_response_code(401);
        echo json_encode(['error' => 'Token manquant. Veuillez vous connecter.']);
        exit;
    }
    
    $jwtService = new JWTService();
    $decoded = $jwtService->verifyToken($token);
    
    if (!$decoded) {
        http_response_code(401);
        echo json_encode(['error' => 'Token invalide ou expiré']);
        exit;
    }
    
    // Get user_id from token
    $user_id = $decoded->user_id;
    
    // Get JSON data
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Données invalides']);
        exit;
    }
    
    // Validate required fields
    if (empty($input['card_name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Le nom est requis']);
        exit;
    }
    
    // Get template_id (default to 1 if not provided)
    $template_id = $input['template_id'] ?? 1;
    
    // Prepare INSERT query
    $stmt = $db->prepare("
        INSERT INTO business_card (
            card_name,
            card_title,
            card_email,
            card_phone,
            card_website,
            card_company,
            font,
            text_color,
            background_color,
            image,
            logo_path,
            social_icons,
            layout,
            status,
            id_user,
            id_template
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        $input['card_name'] ?? '',
        $input['card_title'] ?? null,
        $input['card_email'] ?? null,
        $input['card_phone'] ?? null,
        $input['card_website'] ?? null,
        $input['card_company'] ?? null,
        $input['font'] ?? 'Arial',
        $input['text_color'] ?? '#000000',
        $input['background_color'] ?? '#FFFFFF',
        $input['image'] ?? null,
        $input['logo_path'] ?? null,
        $input['social_icons'] ? json_encode($input['social_icons']) : null,
        $input['layout'] ?? 'horizontal',
        'saved', // Default status
        $user_id, // From JWT token
        $template_id
    ]);
    
    if ($result) {
        $card_id = $db->lastInsertId();
        
        // Log the action
        $logStmt = $db->prepare("
            INSERT INTO logs (user_id, action, target, details)
            VALUES (?, ?, ?, ?)
        ");
        $logStmt->execute([
            $user_id,
            'card_created',
            'business_card',
            json_encode(['card_id' => $card_id])
        ]);
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Carte créée avec succès',
            'card_id' => $card_id
        ]);
    } else {
        throw new Exception('Erreur lors de la création de la carte');
    }
    
} catch (Exception $e) {
    error_log("Card creation error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erreur serveur lors de la création de la carte'
    ]);
}
