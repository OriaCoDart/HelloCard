<?php
/**
 * @file Router.php
 * @brief API routing system
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Maps HTTP requests to appropriate controller methods.
 * Supports RESTful routing with dynamic parameters.
 */

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/CardController.php';

class Router {
    /**
     * @var AuthController Authentication controller instance
     */
    private $authController;
    
    /**
     * @var CardController Business card controller instance
     */
    private $cardController;
    
    /**
     * @brief Constructor - Initialize controllers
     */
    public function __construct() {
        $this->authController = new AuthController();
        $this->cardController = new CardController();
    }
    
    /**
     * @brief Route incoming request to appropriate controller
     * @param string $method HTTP method (GET, POST, PUT, DELETE)
     * @param string $path Request URI path
     */
    public function route($method, $path) {
        $path = strtok($path, '?');
        $path = rtrim($path, '/');
        
        // Authentication routes
        if ($path === '/api/register' && $method === 'POST') {
            return $this->authController->register();
        }
        
        if ($path === '/api/login' && $method === 'POST') {
            return $this->authController->login();
        }
        
        if ($path === '/api/logout' && $method === 'POST') {
            return $this->authController->logout();
        }
        
        // Business card routes
        if ($path === '/api/cards/my-cards' && $method === 'GET') {
            return $this->cardController->getMyCards();
        }
        
        if (preg_match('/^\/api\/cards\/(\d+)$/', $path, $matches) && $method === 'GET') {
            return $this->cardController->getCard($matches[1]);
        }
        
        if ($path === '/api/cards/create' && $method === 'POST') {
            return $this->cardController->createCard();
        }
        
        if (preg_match('/^\/api\/cards\/(\d+)$/', $path, $matches) && $method === 'PUT') {
            return $this->cardController->updateCard($matches[1]);
        }
        
        if (preg_match('/^\/api\/cards\/(\d+)$/', $path, $matches) && $method === 'DELETE') {
            return $this->cardController->deleteCard($matches[1]);
        }
        
        // 404 Not Found
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => 'Route not found'
        ]);
    }
}
