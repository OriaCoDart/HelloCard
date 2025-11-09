<?php

/**
 * @file export_json.php
 * @brief Export cards to JSON for frontend
 * @author Oriane Barreau
 */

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

try {
    $pdo = new PDO(
        "mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'] . ";charset=utf8mb4",
        $_ENV['DB_USER'],
        $_ENV['DB_PASSWORD']
    );

    $stmt = $pdo->query("
        SELECT c.*, t.template_name 
        FROM business_card c 
        LEFT JOIN template t ON c.id_template = t.id_template
        WHERE c.status = 'active'
    ");

    $cards = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Write to JSON file
    file_put_contents(__DIR__ . '/cards.json', json_encode($cards, JSON_PRETTY_PRINT));

    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => count($cards), 'file' => 'cards.json']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
