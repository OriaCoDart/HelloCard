<?php
/**
 * @file Cors.php
 * @brief CORS (Cross-Origin Resource Sharing) configuration
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Handles CORS headers to allow frontend (Next.js) to communicate with backend API.
 * Implements whitelist of allowed origins for security.
 * Handles preflight OPTIONS requests.
 */

class Cors {
    /**
     * @brief Handle CORS headers
     * @details Sets appropriate headers for cross-origin requests
     */
    public static function handle() {
        $allowedOrigins = [
            'https://hellocard.ecographiste.fr',
            'http://localhost:3000'
        ];
        
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        if (in_array($origin, $allowedOrigins)) {
            header("Access-Control-Allow-Origin: $origin");
        }
        
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Max-Age: 3600");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}
