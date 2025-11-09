<?php
/**
 * @file Card.php
 * @brief Business card model for database operations
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Handles all business card database operations using prepared statements.
 * Implements CRUD operations for business_card table.
 * Includes template relationship handling.
 */

require_once __DIR__ . '/../config/Database.php';

class Card {
    /**
     * @var PDO Database connection
     */
    private $db;
    
    /**
     * @var string Table name
     */
    private $table = 'business_card';
    
    /**
     * @brief Constructor - Initialize database connection
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * @brief Get all cards for a specific user
     * @param int $userId User ID
     * @return array Array of business cards with template information
     */
    public function getCardsByUserId($userId) {
        $stmt = $this->db->prepare("
            SELECT c.*, t.template_name, t.default_font, t.default_text_color, t.default_background_color
            FROM {$this->table} c
            LEFT JOIN template t ON c.id_template = t.id_template
            WHERE c.id_user = :user_id
            ORDER BY c.created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * @brief Get single card by ID
     * @param int $id Card ID
     * @return array|false Card data or false if not found
     */
    public function getCardById($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, t.template_name
            FROM {$this->table} c
            LEFT JOIN template t ON c.id_template = t.id_template
            WHERE c.id_card = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * @brief Create new business card
     * @param array $data Card data
     * @return int New card ID
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} 
            (id_user, card_name, card_title, card_email, card_phone, card_website, 
             card_company, logo_path, id_template, layout, font, text_color, 
             background_color, status)
            VALUES 
            (:id_user, :card_name, :card_title, :card_email, :card_phone, :card_website, 
             :card_company, :logo_path, :id_template, :layout, :font, :text_color, 
             :background_color, :status)
        ");
        
        $stmt->execute([
            'id_user' => $data['id_user'],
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
            'background_color' => $data['background_color'] ?? '#FFFFFF',
            'status' => $data['status'] ?? 'draft'
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * @brief Update business card
     * @param int $id Card ID
     * @param array $data Updated card data
     * @return bool True on success
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET card_name = :card_name,
                card_title = :card_title,
                card_email = :card_email,
                card_phone = :card_phone,
                card_website = :card_website,
                card_company = :card_company,
                logo_path = :logo_path,
                id_template = :id_template,
                layout = :layout,
                font = :font,
                text_color = :text_color,
                background_color = :background_color
            WHERE id_card = :id
        ");
        
        return $stmt->execute([
            'id' => $id,
            'card_name' => $data['card_name'],
            'card_title' => $data['card_title'],
            'card_email' => $data['card_email'],
            'card_phone' => $data['card_phone'],
            'card_website' => $data['card_website'],
            'card_company' => $data['card_company'],
            'logo_path' => $data['logo_path'],
            'id_template' => $data['id_template'],
            'layout' => $data['layout'],
            'font' => $data['font'],
            'text_color' => $data['text_color'],
            'background_color' => $data['background_color']
        ]);
    }
    
    /**
     * @brief Delete business card
     * @param int $id Card ID
     * @return bool True on success
     */
    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id_card = :id"
        );
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * @brief Increment view count
     * @param int $id Card ID
     * @return bool True on success
     */
    public function incrementViewCount($id) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET view_count = view_count + 1 WHERE id_card = :id"
        );
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * @brief Increment download count
     * @param int $id Card ID
     * @return bool True on success
     */
    public function incrementDownloadCount($id) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET download_count = download_count + 1 WHERE id_card = :id"
        );
        return $stmt->execute(['id' => $id]);
    }
}
