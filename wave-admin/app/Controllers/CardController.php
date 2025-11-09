<?php

/**
 * @file CardController.php
 * @brief Controller for business card management (CRUD operations)
 * @author HelloCard Team
 * @version 1.0
 */

/**
 * CardController class
 * Handles all business card operations in the admin panel
 */
class CardController
{
    /**
     * @var PDO Database connection instance
     */
    private $db;

    /**
     * Constructor
     * Initialize database connection
     */
    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * Display list of all business cards
     * @return void
     */
    public function index(): void
    {
        // Check admin authentication
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: index.php?route=login');
            exit;
        }

        try {
            // Fetch all cards with user information
            $stmt = $this->db->query("
                SELECT 
                    bc.*,
                    ua.email as user_email,
                    ua.first_name,
                    ua.last_name,
                    t.template_name
                FROM business_card bc
                LEFT JOIN user_account ua ON bc.id_user = ua.id_user
                LEFT JOIN template t ON bc.id_template = t.id_template
                ORDER BY bc.created_at DESC
            ");

            $cards = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching cards: " . $e->getMessage());
            $cards = [];
        }

        // Display cards view
        include __DIR__ . '/../Views/cards.php';
    }

    /**
     * Display single card details
     * @param int $id Card ID
     * @return void
     */
    public function show(int $id): void
    {
        // Check admin authentication
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: index.php?route=login');
            exit;
        }

        try {
            // Fetch card with user and template info
            $stmt = $this->db->prepare("
                SELECT 
                    bc.*,
                    CONCAT(ua.first_name, ' ', ua.last_name) as user_name,
                    ua.email as user_email,
                    t.template_name
                FROM business_card bc
                LEFT JOIN user_account ua ON bc.id_user = ua.id_user
                LEFT JOIN template t ON bc.id_template = t.id_template
                WHERE bc.id_card = :id
            ");
            $stmt->execute(['id' => $id]);
            $card = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$card) {
                $_SESSION['error'] = "Carte introuvable";
                header('Location: index.php?route=cards');
                exit;
            }
        } catch (PDOException $e) {
            error_log("Error fetching card: " . $e->getMessage());
            $_SESSION['error'] = "Erreur lors de la récupération des données";
            header('Location: index.php?route=cards');
            exit;
        }

        // Display card detail view
        include __DIR__ . '/../Views/card-detail.php';
    }

    /**
     * Delete a business card
     * @param int $id Card ID to delete
     * @return void
     */
    public function delete(int $id): void
    {
        // Check admin authentication
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: index.php?route=login');
            exit;
        }

        try {
            // Begin transaction
            $this->db->beginTransaction();

            // Delete associated orders first
            $stmt = $this->db->prepare("DELETE FROM orders WHERE card_id = :card_id");
            $stmt->execute(['card_id' => $id]);

            // Delete the card
            $stmt = $this->db->prepare("DELETE FROM business_card WHERE id_card = :id");
            $stmt->execute(['id' => $id]);

            // Commit transaction
            $this->db->commit();

            $_SESSION['success'] = "Carte supprimée avec succès";
        } catch (PDOException $e) {
            // Rollback on error
            $this->db->rollBack();
            error_log("Error deleting card: " . $e->getMessage());
            $_SESSION['error'] = "Erreur lors de la suppression";
        }

        header('Location: index.php?route=cards');
        exit;
    }

    /**
     * Get card statistics
     * @return array Statistics data
     */
    public function getStats(): array
    {
        try {
            $stats = [];

            // Total cards
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM business_card");
            $stats['total_cards'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            // Cards created today
            $stmt = $this->db->query("
                SELECT COUNT(*) as count 
                FROM business_card 
                WHERE DATE(created_at) = CURDATE()
            ");
            $stats['today_cards'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            // Cards by status
            $stmt = $this->db->query("
                SELECT status, COUNT(*) as count 
                FROM business_card 
                GROUP BY status
            ");
            $statusCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stats['draft'] = 0;
            $stats['published'] = 0;
            $stats['archived'] = 0;

            foreach ($statusCounts as $row) {
                $stats[$row['status']] = $row['count'];
            }

            return $stats;
        } catch (PDOException $e) {
            error_log("Error getting card stats: " . $e->getMessage());
            return [
                'total_cards' => 0,
                'today_cards' => 0,
                'draft' => 0,
                'published' => 0,
                'archived' => 0
            ];
        }
    }

    /**
     * Export cards to JSON for frontend
     * @return array Result of export operation
     */
    public function exportToJson(): array
    {
        try {
            // Fetch all published cards
            $stmt = $this->db->query("
                SELECT 
                    bc.id_card,
                    bc.card_name,
                    bc.font,
                    bc.text_color,
                    bc.background_color,
                    bc.image,
                    bc.social_icons,
                    bc.created_at,
                    ua.first_name,
                    ua.last_name
                FROM business_card bc
                LEFT JOIN user_account ua ON bc.id_user = ua.id_user
                WHERE bc.status = 'published'
                ORDER BY bc.created_at DESC
            ");

            $cards = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Prepare JSON data
            $jsonData = [
                'exported_at' => date('Y-m-d H:i:s'),
                'total_cards' => count($cards),
                'cards' => $cards
            ];

            // Define export path (adjust based on your server structure)
            $exportPath = __DIR__ . '/../../public/data/cards.json';

            // Create directory if not exists
            $dir = dirname($exportPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            // Write JSON file
            $result = file_put_contents(
                $exportPath,
                json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            if ($result === false) {
                throw new Exception("Failed to write JSON file");
            }

            return [
                'success' => true,
                'message' => 'Export réussi',
                'cards_count' => count($cards),
                'file_path' => $exportPath,
                'timestamp' => date('Y-m-d H:i:s')
            ];
        } catch (Exception $e) {
            error_log("Export JSON error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Erreur lors de l\'export',
                'message' => $e->getMessage()
            ];
        }
    }
}
