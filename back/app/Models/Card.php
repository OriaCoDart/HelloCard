<?php

/**
 * @file Card.php
 * @brief Business card model for HelloCard
 * @details Handles CRUD operations for business cards
 * @author Oriane Barreau
 * @version 1.0
 */

/**
 * @class Card
 * @brief Business card data access layer
 */
class Card
{
    private $pdo;

    /**
     * @brief Constructor - initializes database connection
     */
    public function __construct()
    {
        require_once __DIR__ . '/../Services/Database.php';
        $this->pdo = Database::getConnection();
    }

    /**
     * @brief Get all cards for a specific user
     * @param int $userId User ID
     * @return array List of user's business cards
     */
    public function getByUserId($userId)
    {
        $query = "SELECT * FROM business_card WHERE id_user = ? ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * @brief Get a single card by ID
     * @param int $cardId Card ID
     * @return array|false Card data or false if not found
     */
    public function getById($cardId)
    {
        $query = "SELECT * FROM business_card WHERE id_card = ?";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$cardId]);
        return $stmt->fetch();
    }

    /**
     * @brief Create a new business card
     * @param array $data Card data (name, company, email, phone, etc.)
     * @return int|false Inserted card ID or false on failure
     */
    public function create($data)
    {
        $query = "INSERT INTO business_card (id_user, card_name, company, position, email, phone, website, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->pdo->prepare($query);
        $success = $stmt->execute([
            $data['id_user'],
            $data['card_name'],
            $data['company'] ?? null,
            $data['position'] ?? null,
            $data['email'],
            $data['phone'] ?? null,
            $data['website'] ?? null
        ]);

        return $success ? $this->pdo->lastInsertId() : false;
    }

    /**
     * @brief Update an existing business card
     * @param int $cardId Card ID to update
     * @param array $data New card data
     * @return bool Success status
     */
    public function update($cardId, $data)
    {
        $query = "UPDATE business_card 
                  SET card_name = ?, company = ?, position = ?, 
                      email = ?, phone = ?, website = ?, updated_at = NOW()
                  WHERE id_card = ?";

        $stmt = $this->pdo->prepare($query);
        return $stmt->execute([
            $data['card_name'],
            $data['company'] ?? null,
            $data['position'] ?? null,
            $data['email'],
            $data['phone'] ?? null,
            $data['website'] ?? null,
            $cardId
        ]);
    }

    /**
     * @brief Delete a business card
     * @param int $cardId Card ID to delete
     * @return bool Success status
     */
    public function delete($cardId)
    {
        $query = "DELETE FROM business_card WHERE id_card = ?";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute([$cardId]);
    }

    /**
     * @brief Get total number of cards for statistics
     * @return int Total card count
     */
    public function getTotalCount()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM business_card");
        return (int)$stmt->fetchColumn();
    }
}
