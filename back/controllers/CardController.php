<?php
/**
 * @file CardController.php
 * @brief Business card CRUD operations controller
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Manages business card operations:
 * - Create, read, update, delete business cards
 * - Access control (users can only manage their own cards)
 * - Input validation and sanitization
 */

require_once __DIR__ . '/../models/Card.php';
require_once __DIR__ . '/../utils/Response.php';

class CardController {
    /**
     * @var Card Business card model instance
     */
    private $cardModel;
    
    /**
     * @brief Constructor - Initialize card model
     */
    public function __construct() {
        $this->cardModel = new Card();
    }
    
    /**
     * @brief Get all cards for authenticated user
     * @details Requires active session
     * @return JSON array of user's business cards
     */
    public function getMyCards() {
        $this->checkAuth();
        
        try {
            $userId = $_SESSION['user_id'];
            $cards = $this->cardModel->getCardsByUserId($userId);
            
            return Response::success($cards);
        } catch (Exception $e) {
            error_log("Error fetching cards: " . $e->getMessage());
            return Response::error('Failed to fetch cards', 500);
        }
    }
    
    /**
     * @brief Get single business card by ID
     * @param int $id Card ID
     * @details Verifies ownership before returning card data
     */
    public function getCard($id) {
        $this->checkAuth();
        
        try {
            $card = $this->cardModel->getCardById($id);
            
            if (!$card) {
                return Response::error('Card not found', 404);
            }
            
            if ($card['id_user'] != $_SESSION['user_id']) {
                return Response::error('Unauthorized access', 403);
            }
            
            return Response::success($card);
        } catch (Exception $e) {
            error_log("Error fetching card: " . $e->getMessage());
            return Response::error('Failed to fetch card', 500);
        }
    }
    
    /**
     * @brief Create new business card
     * @details Creates card associated with authenticated user
     * 
     * Expected POST data:
     * - card_name: Name on the card
     * - card_title: Job title
     * - card_email: Email address
     * - card_phone: Phone number
     * - card_company: Company name
     * - id_template: Template ID
     */
    public function createCard() {
        $this->checkAuth();
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $_SESSION['user_id'];
            
            if (empty($data['card_name'])) {
                return Response::error('Card name is required', 400);
            }
            
            $cardId = $this->cardModel->create([
                'id_user' => $userId,
                'card_name' => $data['card_name'],
                'card_title' => $data['card_title'] ?? '',
                'card_email' => $data['card_email'] ?? '',
                'card_phone' => $data['card_phone'] ?? '',
                'card_website' => $data['card_website'] ?? '',
                'card_company' => $data['card_company'] ?? '',
                'logo_path' => $data['logo_path'] ?? null,
                'id_template' => $data['id_template'] ?? 1,
                'layout' => $data['layout'] ?? 'horizontal',
                'font' => $data['font'] ?? 'Arial',
                'text_color' => $data['text_color'] ?? '#000000',
                'background_color' => $data['background_color'] ?? '#FFFFFF'
            ]);
            
            return Response::success([
                'message' => 'Card created successfully',
                'card_id' => $cardId
            ], 201);
            
        } catch (Exception $e) {
            error_log("Error creating card: " . $e->getMessage());
            return Response::error('Failed to create card', 500);
        }
    }
    
    /**
     * @brief Update existing business card
     * @param int $id Card ID
     * @details Verifies ownership before updating
     */
    public function updateCard($id) {
        $this->checkAuth();
        
        try {
            $card = $this->cardModel->getCardById($id);
            if (!$card || $card['id_user'] != $_SESSION['user_id']) {
                return Response::error('Unauthorized access', 403);
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            $this->cardModel->update($id, [
                'card_name' => $data['card_name'] ?? $card['card_name'],
                'card_title' => $data['card_title'] ?? $card['card_title'],
                'card_email' => $data['card_email'] ?? $card['card_email'],
                'card_phone' => $data['card_phone'] ?? $card['card_phone'],
                'card_website' => $data['card_website'] ?? $card['card_website'],
                'card_company' => $data['card_company'] ?? $card['card_company'],
                'logo_path' => $data['logo_path'] ?? $card['logo_path'],
                'id_template' => $data['id_template'] ?? $card['id_template'],
                'layout' => $data['layout'] ?? $card['layout'],
                'font' => $data['font'] ?? $card['font'],
                'text_color' => $data['text_color'] ?? $card['text_color'],
                'background_color' => $data['background_color'] ?? $card['background_color']
            ]);
            
            return Response::success(['message' => 'Card updated successfully']);
            
        } catch (Exception $e) {
            error_log("Error updating card: " . $e->getMessage());
            return Response::error('Failed to update card', 500);
        }
    }
    
    /**
     * @brief Delete business card
     * @param int $id Card ID
     * @details Verifies ownership before deletion
     */
    public function deleteCard($id) {
        $this->checkAuth();
        
        try {
            $card = $this->cardModel->getCardById($id);
            if (!$card || $card['id_user'] != $_SESSION['user_id']) {
                return Response::error('Unauthorized access', 403);
            }
            
            $this->cardModel->delete($id);
            
            return Response::success(['message' => 'Card deleted successfully']);
            
        } catch (Exception $e) {
            error_log("Error deleting card: " . $e->getMessage());
            return Response::error('Failed to delete card', 500);
        }
    }
    
    /**
     * @brief Check if user is authenticated
     * @details Returns 401 error if not authenticated
     * @private
     */
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Authentication required'
            ]);
            exit;
        }
    }
}
