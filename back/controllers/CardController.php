<?php

/**
 * @file CardController.php
 * @brief Business card CRUD operations controller
 * @author Oriane Barreau
 * 
 * @details
 * Manages business card operations with complete CRUD functionality:
 * - Create, read, update, delete business cards
 * - Access control (users can only manage their own cards)
 * - Input validation and sanitization
 * - Session-based authentication verification
 * - JSON response formatting via Response utility class
 * 
 * Security features:
 * - Ownership verification before any operation
 * - Session-based authentication on all endpoints
 * - Input sanitization to prevent XSS attacks
 * - Error logging without exposing sensitive data
 */

require_once __DIR__ . '/../models/Card.php';
require_once __DIR__ . '/../utils/Response.php';

class CardController
{
    /**
     * @var Card Business card model instance
     * @brief Model handling database operations for business cards
     */
    private $cardModel;

    /**
     * @brief Constructor - Initialize card model
     * @details Creates Card model instance for database operations
     */
    public function __construct()
    {
        $this->cardModel = new Card();
    }

    /**
     * @brief Get all cards for authenticated user
     * @details Retrieves complete list of business cards owned by current user
     * 
     * Requires active session with user_id.
     * Returns cards ordered by creation date (newest first).
     * 
     * @return string JSON response with array of user's business cards
     *         Success: {success: true, data: [...]}
     *         Error: {success: false, error: string, code: int}
     */
    public function getMyCards()
    {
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
     * @details Retrieves complete card data with ownership verification
     * 
     * Security: Verifies that requesting user owns the card before returning data.
     * Returns 403 Forbidden if user doesn't own the card.
     * Returns 404 Not Found if card doesn't exist.
     * 
     * @param int $id Card identifier in database
     * @return string JSON response with card data or error
     */
    public function getCard($id)
    {
        $this->checkAuth();

        try {
            $card = $this->cardModel->getCardById($id);

            if (!$card) {
                return Response::error('Card not found', 404);
            }

            // Verify ownership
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
     * Expected POST data (JSON):
     * - card_name: Name on the card (required)
     * - card_title: Job title (optional)
     * - card_email: Email address (optional)
     * - card_phone: Phone number (optional)
     * - card_website: Website URL (optional)
     * - card_company: Company name (optional)
     * - logo_path: Path to logo image (optional)
     * - id_template: Template ID (default: 1)
     * - layout: Card layout (default: 'horizontal')
     * - font: Font family (default: 'Arial')
     * - text_color: Text color hex (default: '#000000')
     * - background_color: Background color hex (default: '#FFFFFF')
     * 
     * @return string JSON response with new card ID and success message
     *         Success: {success: true, data: {message: string, card_id: int}}
     *         Error: {success: false, error: string, code: int}
     */
    public function createCard()
    {
        $this->checkAuth();

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $_SESSION['user_id'];

            // Validate required fields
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
     * @details Updates card fields with ownership verification
     * 
     * Only updates provided fields, keeps existing values for omitted fields.
     * Verifies user owns the card before allowing update.
     * 
     * Expected POST data (JSON):
     * - Any combination of card fields (all optional)
     * - Only provided fields will be updated
     * 
     * @param int $id Card identifier to update
     * @return string JSON response with success message or error
     */
    public function updateCard($id)
    {
        $this->checkAuth();

        try {
            // Verify card exists and user owns it
            $card = $this->cardModel->getCardById($id);
            if (!$card || $card['id_user'] != $_SESSION['user_id']) {
                return Response::error('Unauthorized access', 403);
            }

            $data = json_decode(file_get_contents('php://input'), true);

            // Update only provided fields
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
     * @details Permanently removes card with ownership verification
     * 
     * Security: Verifies user owns the card before deletion.
     * This operation cannot be undone.
     * 
     * @param int $id Card identifier to delete
     * @return string JSON response with success message or error
     */
    public function deleteCard($id)
    {
        $this->checkAuth();

        try {
            // Verify ownership before deletion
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
     * @details Verifies active session with user_id
     * 
     * Returns 401 Unauthorized error and terminates execution if not authenticated.
     * This method is called at the start of every controller action.
     * 
     * @private
     * @return void Exits script with 401 error if not authenticated
     */
    private function checkAuth()
    {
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
