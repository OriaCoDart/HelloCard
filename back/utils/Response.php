<?php
/**
 * @file Response.php
 * @brief JSON response utility class
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Provides standardized JSON response formatting for API endpoints.
 * Handles success and error responses with appropriate HTTP status codes.
 */

class Response {
    /**
     * @brief Send success response
     * @param mixed $data Response data
     * @param int $code HTTP status code (default: 200)
     */
    public static function success($data = [], $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    
    /**
     * @brief Send error response
     * @param string $message Error message
     * @param int $code HTTP status code (default: 400)
     * @param array $errors Additional error details
     */
    public static function error($message, $code = 400, $errors = []) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        
        $response = [
            'success' => false,
            'error' => $message
        ];
        
        if (!empty($errors)) {
            $response['errors'] = $errors;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
