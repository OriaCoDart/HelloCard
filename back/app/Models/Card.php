<?php

/**
 * @file Card.php
 * @brief Business card model for HelloCard
 * @author Oriane Barreau
 * @version 2.0 - Adapted to real database structure
 */

class Card
{
    private $pdo;

    public function __construct()
    {
        require_once __DIR__ . '/../Services/Database.php';
        $this->pdo = Database::getConnection();
    }

    /**
     * Get all cards for a specific user
     * @param int $userId User ID
     * @return array List of cards
     */
    public function getByUserId($userId)
    {
        $query = "SELECT * FROM business_card WHERE id_user = ? ORDER BY id_card DESC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Get a single card by ID
     * @param int $cardId Card ID
     * @return array|false Card data or false
     */
    public function getById($cardId)
    {
        $query = "SELECT * FROM business_card WHERE id_card = ?";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$cardId]);
        return $stmt->fetch();
    }

    /**
     * Create a new card
     * @param array $data Card data
     * @return int|false New card ID or false
     */
    public function create($data)
    {
        $query = "INSERT INTO business_card (
        id_user, 
        card_name, 
        font, 
        text_color, 
        background_color, 
        image, 
        social_icons, 
        status, 
        price_ht, 
        id_template, 
        template_id, 
        custom_data
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // Si id_template n'est pas fourni, utiliser 1 par défaut (template classic)
        $idTemplate = $data['id_template'] ?? 1;

        $stmt = $this->pdo->prepare($query);
        $success = $stmt->execute([
            $data['id_user'],
            $data['card_name'],
            $data['font'] ?? 'Arial',
            $data['text_color'] ?? '#000000',
            $data['background_color'] ?? '#FFFFFF',
            $data['image'] ?? null,
            $data['social_icons'] ?? null,
            $data['status'] ?? 'draft',
            $data['price_ht'] ?? 0.00,
            $idTemplate,  // ID numérique du template
            $data['template_id'] ?? 'classic',  // Nom du template
            $data['custom_data'] ?? null
        ]);

        return $success ? $this->pdo->lastInsertId() : false;
    }

    /**
     * Update an existing card
     * @param int $cardId Card ID
     * @param array $data Updated data
     * @return bool Success status
     */
    public function update($cardId, $data)
    {
        $fields = [];
        $values = [];

        $allowedFields = [
            'card_name',
            'font',
            'text_color',
            'background_color',
            'image',
            'social_icons',
            'status',
            'price_ht',
            'id_template',
            'template_id',
            'custom_data'
        ];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $cardId;

        $query = "UPDATE business_card SET " . implode(', ', $fields) . " WHERE id_card = ?";
        $stmt = $this->pdo->prepare($query);

        return $stmt->execute($values);
    }

    /**
     * Delete a card
     * @param int $cardId Card ID
     * @return bool Success status
     */
    public function delete($cardId)
    {
        $query = "DELETE FROM business_card WHERE id_card = ?";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute([$cardId]);
    }

    /**
     * Get total count of cards
     * @return int Total number of cards
     */
    public function getTotalCount()
    {
        $query = "SELECT COUNT(*) as total FROM business_card";
        $stmt = $this->pdo->query($query);
        $result = $stmt->fetch();
        return (int)$result['total'];
    }

    /**
     * Get cards by status
     * @param string $status Status ('draft', 'saved', 'ordered')
     * @param int $userId Optional user ID filter
     * @return array List of cards
     */
    public function getByStatus($status, $userId = null)
    {
        if ($userId) {
            $query = "SELECT * FROM business_card WHERE status = ? AND id_user = ? ORDER BY id_card DESC";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$status, $userId]);
        } else {
            $query = "SELECT * FROM business_card WHERE status = ? ORDER BY id_card DESC";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$status]);
        }

        return $stmt->fetchAll();
    }

    /**
     * Update card status
     * @param int $cardId Card ID
     * @param string $status New status
     * @return bool Success status
     */
    public function updateStatus($cardId, $status)
    {
        $query = "UPDATE business_card SET status = ? WHERE id_card = ?";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute([$status, $cardId]);
    }
}
