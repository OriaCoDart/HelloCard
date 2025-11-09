<?php

/**
 * @file index.php
 * @brief API entry point for HelloCard backend
 * @author Oriane Barreau
 * 
 * @details
 * Main entry point for the HelloCard REST API.
 * Handles routing, CORS, session management, and error handling.
 * All requests are routed through this file using .htaccess rewrite rules.
 */

// Error handling configuration
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Start secure session
require_once __DIR__ . '/config/SessionConfig.php';

// CORS middleware
require_once __DIR__ . '/config/Cors.php';
Cors::handle();

// Load router
require_once __DIR__ . '/config/Router.php';

// Route the request
$router = new Router();
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

try {
    $router->route($method, $path);
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error',
        'debug' => $e->getMessage()
    ]);
    error_log('Router error: ' . $e->getMessage());
}
